<?php
require_once __DIR__ . '/includes/functions.php';
$s = get_settings();
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta name="keywords" content="amerikadan avtomobil, amerikadan maşın gətirmək, iaai.az, IAAI Azərbaycan, Copart Azərbaycan, amerikan maşın idxalı, avtomobil idxalı, IAAI maşınları, Copart maşınları, ABŞ avtomobil auksionu, buy car from IAAI, import cars from USA, USA car import to Azerbaijan, buy car from Copart, amerikadan elektrik avtomobil, Tesla amerikan maşın, salvage car USA, clean title car USA, Amerikadan avtomobil, maşın gətirmək, copartdan maşın almaq, IAAI dan maşın almaq, Copart Azərbaycan, amerikadan maşın gətirmək, IAAI Azərbaycan, VIN yoxlama, carfax yoxlama, car shipping to Baku, car delivery Azerbaijan, avtomobil daşınması Amerikadan, gömrük xidmətləri avtomobil, auksion avtomobil Azərbaycan, Toyota Camry Amerikadan, Toyota Corolla USA, Tesla Model 3 IAAI, Ford F-150 import, Chevrolet Equinox Amerikadan, Lexus RX import, used cars from USA, cheap cars from USA, IAAI bid registration, Copart bid process, salvage cars import, USA auction cars Baku, how to import a car from USA, vehicle auction USA, american used cars export" />
    <meta name="description" content="Amerikadan Azərbaycana avtomobil idxalı. Copart və IAAI hərraclarından maşın alışı, daşınma və gömrük xidmətləri. Qiymət kalkulyatoru.">
    <link rel="icon" type="image/png" href="favicon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IAAI.az - Amerikadan Azərbaycana Maşın Gətirmə</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .header { background: white; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .logo-text { font-size: 2em; font-weight: 800; color: #e30613; text-decoration: none; letter-spacing: 1px; }
        .logo-text span { color: #1a1a1a; }
        .hero { background: linear-gradient(135deg, #e30613 0%, #c00510 50%, #e30613 100%); padding: 100px 20px; color: white; text-align: center; min-height: 500px; display: flex; align-items: center; justify-content: center; }
        .hero h1 { font-size: 3em; margin-bottom: 20px; }
        .hero p { font-size: 1.5em; margin-bottom: 30px; }
        .btn { display: inline-block; padding: 15px 40px; background: white; color: #e30613; text-decoration: none; border-radius: 8px; font-size: 1.2em; font-weight: 600; }
        .calculator-section { padding: 80px 20px; background: white; }
        .calculator-section h2 { text-align: center; font-size: 2.5em; margin-bottom: 50px; color: #e30613; }
        .calculator { max-width: 700px; margin: 0 auto; background: #f8f9fa; padding: 40px; border-radius: 15px; box-shadow: 0 8px 20px rgba(227,6,19,0.15); border: 2px solid #e30613; }
        .calc-group { margin-bottom: 25px; position: relative; }
        .calc-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 1.1em; }
        .calc-group select, .calc-group input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 1em; }
        .calc-group input { background: white; }
        .calc-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .location-dropdown { position: absolute; top: 100%; left: 0; right: 0; background: white; border: 2px solid #e30613; border-radius: 8px; max-height: 300px; overflow-y: auto; display: none; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 5px; }
        .location-dropdown.show { display: block; }
        .location-item { padding: 12px; cursor: pointer; border-bottom: 1px solid #eee; transition: background 0.2s; }
        .location-item:hover { background: #f8f9fa; }
        .location-item:last-child { border-bottom: none; }
        .calc-btn { width: 100%; padding: 15px; background: #e30613; color: white; border: none; border-radius: 8px; font-size: 1.2em; font-weight: 600; cursor: pointer; margin-top: 10px; }
        .calc-btn:hover { background: #c00510; }
        .error { color: #e30613; font-weight: 600; margin-top: 15px; text-align: center; display: none; }
        .error.show { display: block; }
        .calc-result { margin-top: 25px; padding: 20px; background: white; border-radius: 8px; border: 2px solid #e30613; display: none; }
        .calc-result.show { display: block; }
        .calc-result h3 { color: #e30613; margin-bottom: 15px; font-size: 1.5em; }
        .calc-result-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .calc-result-item:last-child { border-bottom: none; font-weight: 600; font-size: 1.2em; color: #e30613; margin-top: 10px; padding-top: 15px; border-top: 2px solid #e30613; }
        .calc-note { margin-top: 12px; font-size: 0.9em; color: #666; }
        .customs-section { padding: 80px 20px; background: #f8f9fa; }
        .customs-section h2 { text-align: center; font-size: 2.5em; margin-bottom: 15px; color: #e30613; }
        .customs-section .sub { text-align: center; margin-bottom: 40px; color: #666; }
        .customs-section .calculator { background: white; }
        .features { padding: 80px 20px; background: #f8f9fa; }
        .features h2 { text-align: center; font-size: 2.5em; margin-bottom: 50px; color: #e30613; }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto; }
        .feature-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-top: 4px solid #e30613; }
        .feature-card h3 { color: #e30613; margin-bottom: 15px; font-size: 1.5em; }
        .contact { padding: 80px 20px; background: #e30613; color: white; text-align: center; }
        .contact h2 { font-size: 2.5em; margin-bottom: 30px; }
        .contact-info { font-size: 1.3em; margin-bottom: 15px; }
        footer { background: #1a1a1a; color: white; text-align: center; padding: 20px; }
        @media (max-width: 600px) { .calc-row { grid-template-columns: 1fr; } .hero h1 { font-size: 2em; } }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php" class="logo-text">IAAI<span>.az</span></a>
    </div>

    <section class="hero">
        <div>
            <h1><?= esc($s['hero_title'] ?? 'Amerikadan Azərbaycana') ?></h1>
            <p><?= esc($s['hero_subtitle'] ?? 'Etibarlı və Sürətli Maşın Daşınması') ?></p>
            <a href="#calculator" class="btn">Qiyməti Hesabla</a>
        </div>
    </section>

    <section id="calculator" class="calculator-section">
        <h2>Qiymət Kalkulyatoru</h2>
        <div class="calculator">
            <div class="calc-group">
                <label>Hərrac (Auction)</label>
                <select id="auction">
                    <option value="">Hərrac seçin</option>
                    <option value="copart">Copart - $<?= esc($s['auction_fee'] ?? 200) ?></option>
                    <option value="iaai">IAAI - $<?= esc($s['auction_fee'] ?? 200) ?></option>
                </select>
            </div>

            <div class="calc-group">
                <label>Məkan (Location)</label>
                <input type="text" id="locationSearch" placeholder="Əvvəlcə hərrac seçin" disabled autocomplete="off">
                <div id="locationDropdown" class="location-dropdown"></div>
                <input type="hidden" id="locationValue">
            </div>

            <button class="calc-btn" id="calcBtn">Hesabla</button>
            <div id="error" class="error"></div>

            <div id="result" class="calc-result">
                <h3>Daşınma Xərcləri</h3>
                <div class="calc-result-item"><span>Auksion haqqı:</span><span id="resultAuctionFee">$0</span></div>
                <div class="calc-result-item"><span>Daşıma haqqı:</span><span id="resultInland">$0</span></div>
                <div class="calc-result-item"><span>Poti-Bakı:</span><span id="resultOcean">$0</span></div>
                <div class="calc-result-item"><span>ÜMUMİ CƏM:</span><span id="resultTotal">$0</span></div>
            </div>
        </div>
    </section>

    <section id="customs" class="customs-section">
        <h2>Gömrük Kalkulyatoru</h2>
        <p class="sub">Azərbaycan gömrük qaydalarına əsasən rüsum, aksiz və ƏDV hesablaması</p>
        <div class="calculator">
            <div class="calc-row">
                <div class="calc-group">
                    <label>Avtomobilin dəyəri (USD)</label>
                    <input type="number" id="cPrice" min="1" placeholder="Məs: 15000">
                </div>
                <div class="calc-group">
                    <label>Mühərrik həcmi (sm³)</label>
                    <input type="number" id="cEngine" min="0" placeholder="Məs: 2500">
                </div>
            </div>
            <div class="calc-row">
                <div class="calc-group">
                    <label>İstehsal ili</label>
                    <input type="number" id="cYear" min="1950" max="<?= date('Y') + 1 ?>" placeholder="Məs: 2020">
                </div>
                <div class="calc-group">
                    <label>Yanacaq növü</label>
                    <select id="cFuel">
                        <option value="benzin">Benzin</option>
                        <option value="dizel">Dizel</option>
                        <option value="hibrid">Hibrid</option>
                        <option value="elektrik">Elektrik</option>
                    </select>
                </div>
            </div>
            <div class="calc-group">
                <label>Vəziyyət</label>
                <select id="cCondition">
                    <option value="islenmis">İşlənmiş</option>
                    <option value="yeni">Yeni</option>
                </select>
            </div>

            <button class="calc-btn" id="customsBtn">Gömrük Xərcini Hesabla</button>
            <div id="cError" class="error"></div>

            <div id="cResult" class="calc-result">
                <h3>Gömrük Xərcləri</h3>
                <div class="calc-result-item"><span>Gömrük rüsumu:</span><span id="cDuty">0 ₼</span></div>
                <div class="calc-result-item"><span>Aksiz vergisi:</span><span id="cExcise">0 ₼</span></div>
                <div class="calc-result-item"><span>ƏDV (<?= esc($s['vat_percent'] ?? 18) ?>%):</span><span id="cVat">0 ₼</span></div>
                <div class="calc-result-item"><span>ÜMUMİ CƏM:</span><span id="cTotal">0 ₼</span></div>
                <div class="calc-note" id="cNotes"></div>
            </div>
        </div>

        <div style="margin-top: 30px; text-align: center;">
            <a href="https://e.customs.gov.az/for-individuals/calculator" target="_blank"
               style="display: inline-block; padding: 15px 30px; background: #1a1a1a; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                🚗 Gömrük Rüsumunu Hesabla (Rəsmi Kalkulyator)
            </a>
        </div>
    </section>

    <section class="features">
        <h2>Niyə IAAI.az?</h2>
        <div class="feature-grid">
            <div class="feature-card"><h3>🚗 Hərraclar</h3><p>Birbaşa Copart və IAAI hərraclarından avtomobil seçimi. Geniş çeşid və əlverişli qiymətlər.</p></div>
            <div class="feature-card"><h3>💰 Şəffaf Qiymət</h3><p>Heç bir gizli ödəniş yoxdur. Bütün xərclər əvvəlcədən məlumdur.</p></div>
            <div class="feature-card"><h3>🌍 Tam Xidmət</h3><p>Hərracdan tutmuş qapınıza qədər bütün prosesi biz idarə edirik.</p></div>
            <div class="feature-card"><h3>📋 Gömrük Rəsmiləşdirilməsi</h3><p>Bütün lazımi sənədlər sizə öncədən təqdim olunur və gömrük prosedurlarında sizə dəstək göstərə bilirik.</p></div>
            <div class="feature-card"><h3>⚡ Sürətli Çatdırılma</h3><p>55-95 gün ərzində avtomobiliniz Azərbaycanda olacaq.</p></div>
            <div class="feature-card"><h3>🔒 Təhlükəsizlik</h3><p>İllərin təcrübəsi və yüzlərlə məmnun müştəri. Tam sığorta təminatı.</p></div>
        </div>
    </section>

    <section id="contact" class="contact">
        <h2>Bizimlə Əlaqə</h2>
        <div class="contact-info">
            <p>📞 Telefon: <?= esc($s['phone'] ?? '') ?></p>
            <p>📧 Email: <?= esc($s['email'] ?? '') ?></p>
            <p>📍 Ünvan: <?= esc($s['address'] ?? '') ?></p>
        </div>
    </section>

    <footer>
        <p>&copy; <?= date('Y') ?> IAAI.az - Bütün hüquqlar qorunur</p>
    </footer>

<script>
var currentLocations = {};
var locationSearch = document.getElementById('locationSearch');
var locationDropdown = document.getElementById('locationDropdown');
var locationValue = document.getElementById('locationValue');

function displayLocations(filtered) {
    locationDropdown.innerHTML = '';
    var locations = filtered || Object.keys(currentLocations);
    locations.forEach(function(key){
        var div = document.createElement('div');
        div.className = 'location-item';
        div.textContent = key + ' - $' + currentLocations[key];
        div.addEventListener('click', function(){
            locationSearch.value = key;
            locationValue.value = key;
            locationDropdown.classList.remove('show');
        });
        locationDropdown.appendChild(div);
    });
}

document.getElementById('auction').addEventListener('change', function(){
    var type = this.value;
    currentLocations = {};
    locationSearch.value = '';
    locationValue.value = '';
    locationDropdown.classList.remove('show');
    if (type) {
        locationSearch.disabled = true;
        locationSearch.placeholder = 'Yüklənir...';
        fetch('api/locations.php?auction=' + type)
            .then(function(r){ return r.json(); })
            .then(function(data){
                data.locations.forEach(function(l){ currentLocations[l.name] = l.price; });
                locationSearch.disabled = false;
                locationSearch.placeholder = 'Məkan axtarın və ya seçin...';
            })
            .catch(function(){ locationSearch.placeholder = 'Xəta baş verdi'; });
    } else {
        locationSearch.disabled = true;
        locationSearch.placeholder = 'Əvvəlcə hərrac seçin';
    }
});

locationSearch.addEventListener('focus', function(){
    if (Object.keys(currentLocations).length > 0) {
        var search = this.value.toLowerCase();
        if (search.length > 0) {
            displayLocations(Object.keys(currentLocations).filter(function(k){ return k.toLowerCase().indexOf(search) !== -1; }));
        } else {
            displayLocations();
        }
        locationDropdown.classList.add('show');
    }
});

locationSearch.addEventListener('input', function(){
    var search = this.value.toLowerCase();
    if (search.length === 0) {
        displayLocations();
        locationDropdown.classList.add('show');
        return;
    }
    var filtered = Object.keys(currentLocations).filter(function(k){ return k.toLowerCase().indexOf(search) !== -1; });
    displayLocations(filtered);
    locationDropdown.classList.toggle('show', filtered.length > 0);
});

document.addEventListener('click', function(e){
    if (e.target !== locationSearch && !locationDropdown.contains(e.target)) {
        locationDropdown.classList.remove('show');
    }
});

document.getElementById('calcBtn').addEventListener('click', function(){
    var a = document.getElementById('auction').value;
    var l = locationValue.value;
    var e = document.getElementById('error');
    var r = document.getElementById('result');
    e.textContent = '';
    e.classList.remove('show');
    if (!a || !l) {
        e.textContent = 'Zəhmət olmasa bütün sahələri doldurun!';
        e.classList.add('show');
        r.classList.remove('show');
        return;
    }
    fetch('api/calculate.php?auction=' + encodeURIComponent(a) + '&location=' + encodeURIComponent(l))
        .then(function(res){ return res.json(); })
        .then(function(d){
            if (d.error) { e.textContent = d.error; e.classList.add('show'); return; }
            document.getElementById('resultAuctionFee').textContent = '$' + d.auction_fee;
            document.getElementById('resultInland').textContent = '$' + d.inland_fee;
            document.getElementById('resultOcean').textContent = '$' + d.ocean_fee;
            document.getElementById('resultTotal').textContent = '$' + d.total;
            r.classList.add('show');
        })
        .catch(function(){ e.textContent = 'Xəta baş verdi, yenidən cəhd edin.'; e.classList.add('show'); });
});

document.getElementById('customsBtn').addEventListener('click', function(){
    var price = document.getElementById('cPrice').value;
    var engine = document.getElementById('cEngine').value;
    var year = document.getElementById('cYear').value;
    var fuel = document.getElementById('cFuel').value;
    var condition = document.getElementById('cCondition').value;
    var e = document.getElementById('cError');
    var r = document.getElementById('cResult');
    e.textContent = '';
    e.classList.remove('show');
    if (!price || !year || (fuel !== 'elektrik' && !engine)) {
        e.textContent = 'Zəhmət olmasa bütün sahələri doldurun!';
        e.classList.add('show');
        r.classList.remove('show');
        return;
    }
    var params = 'price=' + price + '&engine=' + (engine || 0) + '&year=' + year + '&fuel=' + fuel + '&condition=' + condition;
    fetch('api/customs.php?' + params)
        .then(function(res){ return res.json(); })
        .then(function(d){
            if (d.error) { e.textContent = d.error; e.classList.add('show'); return; }
            document.getElementById('cDuty').textContent = d.duty_azn.toLocaleString() + ' ₼';
            document.getElementById('cExcise').textContent = d.excise_azn.toLocaleString() + ' ₼';
            document.getElementById('cVat').textContent = d.vat_azn.toLocaleString() + ' ₼';
            document.getElementById('cTotal').textContent = d.total_azn.toLocaleString() + ' ₼ (~$' + d.total_usd.toLocaleString() + ')';
            document.getElementById('cNotes').innerHTML = (d.notes || []).join('<br>') + (d.notes.length ? '<br>' : '') + d.disclaimer;
            r.classList.add('show');
        })
        .catch(function(){ e.textContent = 'Xəta baş verdi, yenidən cəhd edin.'; e.classList.add('show'); });
});
</script>
</body>
</html>
