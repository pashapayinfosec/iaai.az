# IAAI.az - PHP + MySQL Sayt

Amerikadan Azərbaycana avtomobil idxalı saytı: qiymət kalkulyatoru, gömrük kalkulyatoru (API) və admin panel.

## Tələblər
- PHP 7.4+ (PDO MySQL genişlənməsi ilə)
- MySQL 5.7+ / MariaDB

## Quraşdırma (cPanel və oxşar hostinqlər)

1. **Faylları yükləyin**: bu qovluğun bütün məzmununu `public_html` (və ya domen kök qovluğuna) yükləyin.

2. **MySQL bazası yaradın**: cPanel → MySQL Databases bölməsindən yeni baza, istifadəçi yaradın və istifadəçini bazaya bütün icazələrlə əlavə edin.

3. **config.php faylını redaktə edin**:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'sizin_baza_adi');
   define('DB_USER', 'sizin_istifadeci');
   define('DB_PASS', 'sizin_sifre');
   ```

4. **Quraşdırıcını işə salın**: brauzerdə `https://iaai.az/install.php` açın. Bu, cədvəlləri yaradacaq, bütün Copart/IAAI lokasiya qiymətlərini yükləyəcək və admin hesabı yaradacaq.

5. **install.php faylını silin** (təhlükəsizlik üçün mütləq!).

## Admin Panel

- Ünvan: `https://iaai.az/admin/login.php`
- İlkin giriş: `admin@iaai.az` / `iaai2025admin`
- **Girişdən sonra şifrəni mütləq dəyişin** (Admin → Şifrə).

### İmkanlar
- **Lokasiyalar**: Copart və IAAI lokasiya qiymətlərini əlavə et / dəyiş / sil, axtarış
- **Sayt Ayarları**: auksion haqqı, Poti-Bakı haqqı, başlıqlar, əlaqə məlumatları
- **Gömrük Ayarları**: USD məzənnəsi, ƏDV %, rüsum dərəcələri, aksiz əmsalları
- **Şifrə**: admin şifrəsinin dəyişdirilməsi

Təhlükəsizlik: bcrypt şifrə heşi, CSRF qoruması, brute-force qoruması (5 uğursuz cəhd = 15 dəq blok).

## API-lər

### 1. Lokasiyalar
`GET /api/locations.php?auction=copart` (və ya `iaai`)

### 2. Daşınma kalkulyatoru
`GET /api/calculate.php?auction=copart&location=TX-DALLAS`
```json
{"auction_fee":200,"inland_fee":1813,"ocean_fee":294,"total":2307,"currency":"USD"}
```

### 3. Gömrük kalkulyatoru (Azərbaycan qaydaları)
`GET /api/customs.php?price=15000&engine=2500&year=2020&fuel=benzin&condition=islenmis`

Parametrlər:
| Parametr | İzah |
|---|---|
| `price` | Avtomobilin gömrük dəyəri (USD) |
| `engine` | Mühərrik həcmi (sm³) |
| `year` | İstehsal ili |
| `fuel` | `benzin`, `dizel`, `hibrid`, `elektrik` |
| `condition` | `yeni`, `islenmis` |

Cavab: gömrük rüsumu, aksiz, ƏDV və cəm (AZN + USD). Bu API-ni istənilən saytdan çağırmaq olar (CORS açıqdır).

Hesablama qaydaları:
- **Rüsum**: ≤1500 sm³ → yeni $0.40/sm³, işlənmiş $0.70/sm³; >1500 sm³ → yeni $0.70/sm³, işlənmiş $1.20/sm³
- **Aksiz**: ≤2000 sm³ → 0.30 ₼/sm³; 2001-3000 → 600₼ + 5₼/sm³; 3001-4000 → 5600₼ + 13₼/sm³; 4001-5000 → 18600₼ + 35₼/sm³; >5000 → 53600₼ + 70₼/sm³
- **7 ildən köhnə**: aksizə əmsal (benzin ×1.5, dizel ×2.0)
- **ƏDV**: 18% × (dəyər + rüsum + aksiz)
- **Elektrik**: rüsum, aksiz və ƏDV-dən azad
- **Hibrid** (≤2500 sm³, ≤3 yaş): rüsum və ƏDV-dən azad

Bütün dərəcələr admin paneldən dəyişdirilə bilər.

## Fayl strukturu
```
├── index.php              # Əsas sayt
├── config.php             # DB parametrləri
├── install.php            # Bir dəfəlik quraşdırıcı (sonra silin!)
├── database.sql           # Sxem + bütün lokasiya qiymətləri
├── api/
│   ├── locations.php      # Lokasiya siyahısı API
│   ├── calculate.php      # Daşınma kalkulyatoru API
│   └── customs.php        # Gömrük kalkulyatoru API
├── admin/
│   ├── login.php          # Giriş
│   ├── index.php          # İdarə paneli
│   ├── locations.php      # Qiymət idarəetməsi
│   ├── settings.php       # Sayt ayarları
│   ├── customs.php        # Gömrük dərəcələri
│   ├── password.php       # Şifrə dəyişmə
│   └── logout.php
└── includes/              # DB, auth, funksiyalar (birbaşa giriş bağlıdır)
```
