# PRD - IAAI.az PHP Sayt

## Orijinal Problem
İstifadəçinin statik HTML saytı (iaai.az - Amerikadan Azərbaycana avtomobil idxalı, Copart/IAAI daşınma kalkulyatoru) var idi. Tələblər:
1. Saytı PHP-də admin panel ilə yenidən qurmaq (qiymətləri admin paneldən idarə etmək)
2. Gömrük hesablamasını API şəklində öz saytında etmək (rəsmi e.customs.gov.az-ın açıq API-si yoxdur)

## İstifadəçi Seçimləri
- **Mütləq PHP + MySQL** (React/Python təklifi rədd edildi) — öz hostinqinə yükləyəcək, preview/deploy bu platformada işləməyəcəyini qəbul etdi
- Gömrük hesablaması öz saytında düsturla (rüsum + aksiz + ƏDV)
- Sadə login/parol admin girişi
- Admin paneldə: qiymətlər + sayt mətnləri
- Mətn əsaslı logo

## Arxitektura
- Plain PHP 8 + MySQL (PDO), yer: `/app/php-site/`
- Lokal test: PHP built-in server http://127.0.0.1:8090 + MariaDB (db: iaai_az)
- React/FastAPI scaffold (port 3000/8001) BU LAYİHƏDƏ İSTİFADƏ OLUNMUR

## Nə hazırlanıb (2026-06)
- `index.php`: əsas sayt (hero, daşınma kalkulyatoru, gömrük kalkulyatoru, xidmətlər, əlaqə) - dinamik, DB-dən
- API-lər: `api/locations.php`, `api/calculate.php`, `api/customs.php` (CORS açıq, kənar saytlardan çağırıla bilər)
- Gömrük qaydaları: rüsum ($/sm³, yeni/işlənmiş, ≤1500/>1500), aksiz pillələri (0.30₼/sm³...), 7+ yaş əmsalı (benzin 1.5, dizel 2.0), ƏDV 18%, elektrik tam azad, hibrid güzəşti (≤2500sm³, ≤3 yaş)
- Admin panel: login (bcrypt, CSRF, brute-force 5 cəhd/15dəq), lokasiya CRUD + axtarış (202 Copart + 196 IAAI), sayt ayarları, gömrük dərəcələri, şifrə dəyişmə
- `install.php`: bir dəfəlik quraşdırıcı; `database.sql`: sxem + bütün qiymətlər; `README.md`: cPanel quraşdırma təlimatı (Azərbaycanca)
- Test: testing agent 19/19 (2 minor fix edildi: condition validasiyası; $2y$ bcrypt false-positive idi)

## Giriş
- admin@iaai.az / iaai2025admin (istifadəçi girişdən sonra dəyişməlidir)

## Backlog / Növbəti
- P1: Logo faylı (istifadəçi mətn logo seçdi, sonra şəkil yükləyə bilər)
- P2: Sayt xidmət kartlarının (features) admin paneldən redaktəsi
- P2: Əlaqə forması / WhatsApp düyməsi
- P2: Sifariş sorğu formu (müştəri VIN/lot göndərsin)
