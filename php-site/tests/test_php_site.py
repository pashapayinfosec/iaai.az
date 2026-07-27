"""Regression tests for the PHP public APIs, admin authentication, and persisted admin settings."""

import json
import os
import re
import subprocess
from pathlib import Path

import pytest
import requests

BASE_URL = os.environ.get("PHP_SITE_URL")
ADMIN_EMAIL = os.environ.get("TEST_ADMIN_EMAIL")
ADMIN_PASSWORD = os.environ.get("TEST_ADMIN_PASSWORD")

if not BASE_URL:
    raise RuntimeError("PHP_SITE_URL must be supplied by the test environment")
BASE_URL = BASE_URL.rstrip("/")


def csrf_from(html: str) -> str:
    match = re.search(r'name="csrf"\s+value="([^"]+)"', html)
    assert match, "CSRF token not found in response"
    return match.group(1)


def db_scalar(sql: str) -> str:
    completed = subprocess.run(
        ["/usr/bin/mariadb", "iaai_az", "-N", "-e", sql],
        check=True,
        capture_output=True,
        text=True,
    )
    return completed.stdout.strip()


@pytest.fixture(scope="session")
def admin_credentials():
    if not ADMIN_EMAIL or not ADMIN_PASSWORD:
        pytest.skip("Admin credentials were not supplied through TEST_ADMIN_EMAIL/TEST_ADMIN_PASSWORD")
    return ADMIN_EMAIL, ADMIN_PASSWORD


@pytest.fixture
def admin_session(admin_credentials):
    email, password = admin_credentials
    session = requests.Session()
    login_page = session.get(f"{BASE_URL}/admin/login.php", timeout=10)
    assert login_page.status_code == 200
    response = session.post(
        f"{BASE_URL}/admin/login.php",
        data={"csrf": csrf_from(login_page.text), "email": email, "password": password},
        allow_redirects=False,
        timeout=10,
    )
    assert response.status_code == 302
    assert response.headers.get("Location") == "index.php"
    assert "httponly" in response.headers.get("Set-Cookie", "").lower()
    yield session
    session.get(f"{BASE_URL}/admin/logout.php", timeout=10)
    session.close()


# Public page sections and API calculations.
class TestPublicAndApi:
    def test_public_page_has_all_required_sections(self):
        response = requests.get(f"{BASE_URL}/index.php", timeout=10)
        assert response.status_code == 200
        for marker in ('class="hero"', 'id="calculator"', 'id="customs"', 'class="features"', 'id="contact"'):
            assert marker in response.text

    def test_locations_api_returns_filterable_iaai_data(self):
        response = requests.get(f"{BASE_URL}/api/locations.php", params={"auction": "iaai"}, timeout=10)
        assert response.status_code == 200
        data = response.json()
        assert data["auction"] == "iaai"
        assert isinstance(data["locations"], list)
        dallas = next(row for row in data["locations"] if row["name"] == "Dallas (TX)")
        assert int(dallas["price"]) == 1813

    def test_shipping_calculation_dallas(self):
        response = requests.get(
            f"{BASE_URL}/api/calculate.php",
            params={"auction": "iaai", "location": "Dallas (TX)"},
            timeout=10,
        )
        assert response.status_code == 200
        data = response.json()
        assert data == {
            "auction": "iaai",
            "location": "Dallas (TX)",
            "auction_fee": 200,
            "inland_fee": 1813,
            "ocean_fee": 294,
            "total": 2307,
            "currency": "USD",
        }

    def test_customs_expected_used_petrol_result(self):
        response = requests.get(
            f"{BASE_URL}/api/customs.php",
            params={"price": 15000, "engine": 2500, "year": 2015, "fuel": "benzin", "condition": "islenmis"},
            timeout=10,
        )
        assert response.status_code == 200
        data = response.json()
        assert data["input"]["price_usd"] == 15000
        assert data["input"]["engine_cc"] == 2500
        assert data["duty_azn"] == 5100
        assert data["excise_azn"] == 4650
        assert data["vat_azn"] == 6345
        assert data["total_azn"] == 16095

    def test_electric_vehicle_is_exempt(self):
        response = requests.get(
            f"{BASE_URL}/api/customs.php",
            params={"price": 20000, "engine": 0, "year": 2023, "fuel": "elektrik"},
            timeout=10,
        )
        assert response.status_code == 200
        data = response.json()
        for field in ("duty_azn", "excise_azn", "vat_azn", "total_azn", "total_usd"):
            assert data[field] == 0
        assert data["customs_value_azn"] == 34000

    @pytest.mark.parametrize(
        "path,params,expected_status",
        [
            ("/api/locations.php", {"auction": "other"}, 400),
            ("/api/calculate.php", {"auction": "iaai", "location": "TEST_MISSING"}, 404),
            ("/api/customs.php", {"price": -1, "engine": 2500, "year": 2015}, 400),
            ("/api/customs.php", {"price": 10000, "engine": 1000, "year": 2020, "fuel": "invalid"}, 400),
            ("/api/customs.php", {"price": 10000, "engine": 1000, "year": 2020, "fuel": "benzin", "condition": "invalid"}, 400),
        ],
    )
    def test_api_validation(self, path, params, expected_status):
        response = requests.get(f"{BASE_URL}{path}", params=params, timeout=10)
        assert response.status_code == expected_status
        data = response.json()
        assert isinstance(data.get("error"), str) and data["error"]


# Admin login protection, authorization, and installer protection.
class TestAdminSecurity:
    def test_unauthenticated_locations_redirects_to_login(self):
        response = requests.get(f"{BASE_URL}/admin/locations.php", allow_redirects=False, timeout=10)
        assert response.status_code == 302
        assert response.headers.get("Location") == "login.php"

    def test_wrong_password_error_then_valid_login(self, admin_credentials):
        email, password = admin_credentials
        session = requests.Session()
        page = session.get(f"{BASE_URL}/admin/login.php", timeout=10)
        wrong = session.post(
            f"{BASE_URL}/admin/login.php",
            data={"csrf": csrf_from(page.text), "email": email, "password": password + "_wrong"},
            timeout=10,
        )
        assert wrong.status_code == 200
        assert "Email və ya şifrə yanlışdır." in wrong.text

        valid = session.post(
            f"{BASE_URL}/admin/login.php",
            data={"csrf": csrf_from(wrong.text), "email": email, "password": password},
            allow_redirects=False,
            timeout=10,
        )
        assert valid.status_code == 302
        assert valid.headers.get("Location") == "index.php"
        assert "httponly" in valid.headers.get("Set-Cookie", "").lower()
        dashboard = session.get(f"{BASE_URL}/admin/index.php", timeout=10)
        assert dashboard.status_code == 200
        assert "İdarə Paneli" in dashboard.text
        assert email in dashboard.text

    def test_brute_force_lockout_after_five_failures(self):
        email = "TEST_lockout@example.test"
        identifier = f"127.0.0.1:{email.lower()}"
        escaped = identifier.replace("'", "''")
        db_scalar(f"DELETE FROM login_attempts WHERE identifier='{escaped}'")
        session = requests.Session()
        try:
            last = None
            for _ in range(5):
                page = session.get(f"{BASE_URL}/admin/login.php", timeout=10)
                last = session.post(
                    f"{BASE_URL}/admin/login.php",
                    data={"csrf": csrf_from(page.text), "email": email, "password": "TEST_wrong"},
                    timeout=10,
                )
                assert "Email və ya şifrə yanlışdır." in last.text
            page = session.get(f"{BASE_URL}/admin/login.php", timeout=10)
            locked = session.post(
                f"{BASE_URL}/admin/login.php",
                data={"csrf": csrf_from(page.text), "email": email, "password": "TEST_wrong"},
                timeout=10,
            )
            assert "Çox sayda uğursuz cəhd. 15 dəqiqə sonra yenidən yoxlayın." in locked.text
            assert db_scalar(f"SELECT COUNT(*) FROM login_attempts WHERE identifier='{escaped}'") == "5"
        finally:
            db_scalar(f"DELETE FROM login_attempts WHERE identifier='{escaped}'")

    def test_installer_is_protected_after_installation(self):
        response = requests.get(f"{BASE_URL}/install.php", timeout=10)
        assert response.status_code == 200
        assert "artıq quraşdırılıb" in response.text

    def test_csrf_rejects_admin_post_without_token(self, admin_session):
        response = admin_session.post(
            f"{BASE_URL}/admin/settings.php",
            data={"ocean_fee": "999"},
            timeout=10,
        )
        assert response.status_code == 403
        assert "CSRF xətası" in response.text


# Admin location/settings persistence and restoration through the public API.
class TestAdminPersistence:
    def test_location_price_update_reflected_in_api_then_restored(self, admin_session):
        page = admin_session.get(f"{BASE_URL}/admin/locations.php?auction=iaai&q=Dallas+%28TX%29", timeout=10)
        assert page.status_code == 200
        token = csrf_from(page.text)
        match = re.search(
            r'name="id" value="(\d+)".*?name="name" value="Dallas \(TX\)".*?name="price" value="(\d+)"',
            page.text,
            re.S,
        )
        assert match, "Dallas location row not found"
        location_id, original = match.group(1), int(match.group(2))
        changed = original + 1
        try:
            update = admin_session.post(
                f"{BASE_URL}/admin/locations.php?auction=iaai&q=Dallas+%28TX%29",
                data={
                    "csrf": token,
                    "action": "update",
                    "auction": "iaai",
                    "id": location_id,
                    "name": "Dallas (TX)",
                    "price": str(changed),
                },
                timeout=10,
            )
            assert update.status_code == 200
            assert "Lokasiya yeniləndi." in update.text
            api = requests.get(
                f"{BASE_URL}/api/calculate.php",
                params={"auction": "iaai", "location": "Dallas (TX)"},
                timeout=10,
            ).json()
            assert api["inland_fee"] == changed
            assert api["total"] == 200 + changed + 294
        finally:
            restore_page = admin_session.get(f"{BASE_URL}/admin/locations.php?auction=iaai&q=Dallas+%28TX%29", timeout=10)
            admin_session.post(
                f"{BASE_URL}/admin/locations.php?auction=iaai&q=Dallas+%28TX%29",
                data={
                    "csrf": csrf_from(restore_page.text),
                    "action": "update",
                    "auction": "iaai",
                    "id": location_id,
                    "name": "Dallas (TX)",
                    "price": str(original),
                },
                timeout=10,
            )
        assert db_scalar("SELECT price FROM locations WHERE auction='iaai' AND name='Dallas (TX)'") == str(original)

    def test_ocean_fee_update_reflected_in_api_then_restored(self, admin_session):
        page = admin_session.get(f"{BASE_URL}/admin/settings.php", timeout=10)
        assert page.status_code == 200
        original_match = re.search(r'name="ocean_fee" value="([^"]*)"', page.text)
        assert original_match
        original = original_match.group(1)
        fields = dict(re.findall(r'name="([a-z_]+)" value="([^"]*)"', page.text))
        fields["csrf"] = csrf_from(page.text)
        fields["ocean_fee"] = "300"
        try:
            saved = admin_session.post(f"{BASE_URL}/admin/settings.php", data=fields, timeout=10)
            assert saved.status_code == 200
            assert "Ayarlar yadda saxlanıldı." in saved.text
            api = requests.get(
                f"{BASE_URL}/api/calculate.php",
                params={"auction": "iaai", "location": "Dallas (TX)"},
                timeout=10,
            ).json()
            assert api["ocean_fee"] == 300
            assert api["total"] == 2313
        finally:
            restore_page = admin_session.get(f"{BASE_URL}/admin/settings.php", timeout=10)
            restore_fields = dict(re.findall(r'name="([a-z_]+)" value="([^"]*)"', restore_page.text))
            restore_fields["csrf"] = csrf_from(restore_page.text)
            restore_fields["ocean_fee"] = original
            admin_session.post(f"{BASE_URL}/admin/settings.php", data=restore_fields, timeout=10)
        assert db_scalar("SELECT svalue FROM settings WHERE skey='ocean_fee'") == original

    def test_customs_numeric_settings_save(self, admin_session):
        page = admin_session.get(f"{BASE_URL}/admin/customs.php", timeout=10)
        assert page.status_code == 200
        assert "Gömrük Kalkulyatoru Ayarları" in page.text
        fields = dict(re.findall(r'name="([a-z_]+)" value="([^"]*)"', page.text))
        fields["csrf"] = csrf_from(page.text)
        original_rate = fields["usd_rate"]
        saved = admin_session.post(f"{BASE_URL}/admin/customs.php", data=fields, timeout=10)
        assert saved.status_code == 200
        assert "Gömrük ayarları yadda saxlanıldı." in saved.text
        assert db_scalar("SELECT svalue FROM settings WHERE skey='usd_rate'") == original_rate


# Stored password hash regression required by the auth review playbook.
def test_admin_password_hash_prefix():
    prefix = db_scalar("SELECT LEFT(password_hash,4) FROM admins WHERE email='admin@iaai.az'")
    assert prefix == "$2b$"
