import json

copart = {"AL-BIRMINGHAM":1742,"AL-COPART-ALABAMA CTU":1738,"AL-DOTHAN":1713,"AL-MOBILE":1743,"AL-MOBILE SOUTH":1660,"AL-MONTGOMERY":1743,"AL-TANNER":1793,"AK-ANCHORAGE":4635,"AK-ANCHORAGE SOUTH":4635,"AR-FAYETTEVILLE":1958,"AR-LITTLE ROCK":1968,"AZ-PHOENIX":2383,"AZ-PHOENIX NORTH":2915,"AZ-TUCSON":2560,"CA-ADELANTO":2273,"CA-ANTELOPE":2478,"CA-BAKERSFIELD":2338,"CA-FRESNO":2418,"CA-HAYWARD":2338,"CA-LONG BEACH":2273,"CA-LOS ANGELES":2164,"CA-MARTINEZ":2473,"CA-MENTONE":2288,"CA-NAPA":2975,"CA-RANCHO CUCAMONGA":2263,"CA-REDDING":2688,"CA-SACRAMENTO":2488,"CA-SAN BERNARDINO":2303,"CA-SAN DIEGO":2338,"CA-SAN JOSE":2533,"CA-SO SACRAMENTO":2428,"CA-SUN VALLEY":2253,"CA-VALLEJO":2523,"CA-VAN NUYS":2288,"CO-COLORADO SPRINGS":2178,"CO-DENVER":2113,"CO-DENVER CENTRAL":2113,"CO-DENVER SOUTH":2113,"CT-HARTFORD":1680,"CT-HARTFORD SPRINGFIELD":1680,"DE-SEAFORD":1720,"FL-FT. PIERCE":1753,"FL-JACKSONVILLE NORTH":1583,"FL-MIAMI CENTRAL":1160,"FL-MIAMI NORTH":1778,"FL-MIAMI SOUTH":1778,"FL-OCALA":1753,"FL-ORLANDO NORTH":1668,"FL-ORLANDO SOUTH":1628,"FL-PUNTA GORDA SOUTH":1703,"FL-TALLAHASSEE":1753,"FL-TAMPA SOUTH":1660,"FL-WEST PALM BEACH":1753,"GA-ATLANTA EAST":1663,"GA-ATLANTA NORTH":1663,"GA-ATLANTA SOUTH":1663,"GA-ATLANTA WEST":1663,"GA-AUGUSTA":1638,"GA-CARTERSVILLE":1678,"GA-FAIRBURN":1628,"GA-MACON":1628,"GA-SAVANNAH":1310,"GA-TIFTON":1618,"HI-HONOLULU":5400,"ID-BOISE":2693,"IL-CHICAGO NORTH":1765,"IL-CHICAGO SOUTH":1765,"IL-PEORIA":1865,"IL-SOUTHERN ILLINOIS":1865,"IL-WHEELING":1865,"IN-CICERO":1875,"IN-DYER":1875,"IN-FORT WAYNE":1875,"IN-INDIANAPOLIS":1375,"IA-DAVENPORT":1790,"IA-DES MOINES":1840,"KS-KANSAS CITY":2098,"KS-WICHITA":2043,"KY-EARLINGTON":1868,"KY-LEXINGTON EAST":1928,"KY-LEXINGTON WEST":1928,"KY-LOUISVILLE":1928,"KY-WALTON":1928,"LA-BATON ROUGE":1858,"LA-NEW ORLEANS":1903,"LA-SHREVEPORT":1858,"ME-LYMAN":1845,"ME-WINDHAM":1850,"MD-BALTIMORE":1730,"MD-BALTIMORE EAST":1730,"DC-WASHINGTON DC":1720,"MA-FREETOWN":1750,"MA-NORTH BOSTON":1745,"MA-SOUTH BOSTON":1735,"MA-WEST WARREN":1745,"MI-DETROIT":2010,"MI-FLINT":2070,"MI-IONIA":2070,"MI-KINCHELOE":2040,"MI-LANSING":2070,"MI-WAYLAND":2070,"MN-MINNEAPOLIS":1895,"MN-MINNEAPOLIS NORTH":1785,"MN-ST. CLOUD":1785,"MS-GRENADA":1833,"MS-JACKSON":1833,"MO-COLUMBIA":1928,"MO-SIKESTON":1948,"MO-SPRINGFIELD":1948,"MO-ST. LOUIS":1948,"MT-BILLINGS":2988,"MT-HELENA":2988,"NE-LINCOLN":1865,"NV-57 STORAGE":2373,"NV-LAS VEGAS":2373,"NV-LAS VEGAS WEST":2363,"NV-RENO":2543,"NH-CANDIA":1770,"NJ-GLASSBORO EAST":1445,"NJ-GLASSBORO WEST":1645,"NJ-SOMERVILLE":1130,"NJ-TRENTON":1450,"NM-ALBUQUERQUE":2088,"NY-ALBANY":1660,"NY-BUFFALO":1895,"NY-LONG ISLAND":1695,"NY-NEWBURGH":1650,"NY-ROCHESTER":1825,"NY-SYRACUSE":1780,"NC-CHINA GROVE":1658,"NC-CONCORD":1658,"NC-GASTONIA":1593,"NC-LUMBERTON":1668,"NC-MEBANE":1658,"NC-MOCKSVILLE":1653,"NC-RALEIGH":1668,"NC-RALEIGH NORTH":1668,"ND-BISMARCK":2190,"OH-AKRON":1905,"OH-CLEVELAND EAST":1920,"OH-CLEVELAND WEST":1900,"OH-COLUMBUS":1900,"OH-DAYTON":1845,"OK-OKLAHAMA CITY":1938,"OK-TULSA":1938,"OR-EUGENE":2690,"OR-PORTLAND NORTH":2690,"OR-PORTLAND SOUTH":2720,"PA-ALTOONA":1850,"PA-CHAMBERSBURG":1750,"PA-HARRISBURG":1705,"PA-PHILADELPHIA":1585,"PA-PHILADELPHIA EAST":1645,"PA-PHILADELPHIA EAST SUBLOT":1645,"PA-PITTSBURG NORTH":1855,"PA-PITTSBURG SOUTH":1855,"PA-PITTSBURG WEST":1855,"PA-SCRANTON":1770,"PA-YORK HAVEN":1705,"RI-EXETER":1720,"SC-COLUMBIA":1608,"SC-NORTH CHARLESTON":1593,"SC-SPARTANBURG":1653,"SD-RAPID CITY":2240,"TN-KNOXVILLE":1773,"TN-MEMPHIS":1828,"TN-NASHVILLE":1793,"TX-ABILENE":1888,"TX-AMARILLO":2003,"TX-ANDREWS":1943,"TX-AUSTIN":1813,"TX-CORPUS CHRISTI":1803,"TX-CRASHEDTOYS DALLAS":1813,"TX-DALLAS":1813,"TX-DALLAS SOUTH":1813,"TX-EL PASO":1938,"TX-FT. WORTH":1813,"TX-HOUSTON":1698,"TX-HOUSTON EAST":1698,"TX-LONGVIEW":1818,"TX-LUFKIN":1798,"TX-MCALLEN":1858,"TX-SAN ANTONIO":1813,"TX-WACO":1798,"UT-OGDEN":2463,"UT-SALT LAKE CITY":2463,"VT-RUTLAND":1950,"VA-DANVILLE":1820,"VA-HAMPTON":1845,"VA-FREDERICKSBURG":1770,"VA-RICHMOND":1790,"VA-RICHMOND EAST":1491,"WA-GRAHAM":2640,"WA-NORTH SEATTLE":2765,"WA-PASCO":2665,"WA-SPOKANE":2690,"WV-CHARLESTONE":1995,"WI-APPLETON":1765,"WI-MADISON SOUTH":1775,"WI-MILWAUKEE NORTH":1755,"WI-MILWAUKEE SOUTH":1790,"WY-CASPER":2340}

iaai = {"Abilene (TX)":1885,"ACE - Carson (CA)":2288,"ACE - Perris (CA)":2313,"ACE - Perris 2 (CA)":2313,"Akron-Canton (OH)":1910,"Albany (NY)":1330,"Albuquerque (NM)":2098,"Altoona (PA)":1780,"Amarillo (TX)":2018,"Anaheim (CA)":2288,"Anaheim Consolidated (CA)":2288,"Anchorage (AK)":5185,"Appleton (WI)":1790,"Asheville (NC)":1628,"Ashland (KY)":1928,"Atlanta (GA)":1653,"Atlanta East (GA)":1653,"Atlanta North (GA)":1653,"Atlanta South (GA)":1653,"Austin (TX)":1813,"Avenel New Jersey (NJ)":1595,"Baltimore (MD)":1755,"Baton Rouge (LA)":1728,"Billings (MT)":2885,"Birmingham (AL)":1410,"Boise (ID)":2818,"Boston - Shirley (MA)":1760,"Bowling Green (KY)":1903,"Bridgeport (PA)":1645,"Buckhannon (WV)":1945,"Buffalo (NY)":1880,"Burlington (VT)":1930,"Casper (WY)":2687,"Central New Jersey (NJ)":1134,"Charleston (SC)":1340,"Charlotte (NC)":1673,"Chattanooga (TN)":1753,"Chicago-North (IL)":1800,"Chicago-South (IL)":1800,"Chicago-West (IL)":1800,"Cincinnati (OH)":1910,"Cincinnati-South (OH)":1910,"Clearwater (FL)":1960,"Cleveland (OH)":1910,"Colorado Springs (CO)":2138,"Colton (CA)":2328,"Columbus (OH)":1910,"Concord (NC)":1663,"Corpus Christi (TX)":1638,"Culpeper (VA)":1805,"Dallas (TX)":1813,"Dallas/Ft Worth (TX)":1813,"Davenport (IA)":1800,"Dayton (OH)":1945,"Denver East (CO)":2113,"Des Moines (IA)":1790,"Detroit (MI)":1530,"Dothan (AL)":1703,"Dream Rides (IL)":2065,"Dundalk (MD)":1725,"East Bay (CA)":2488,"El Paso (TX)":1998,"Elkton (MD)":1725,"Englishtown (NJ)":1330,"Erie (PA)":1895,"Eugene (OR)":2735,"Fargo (ND)":2435,"Fayetteville (AR)":1988,"Flint (MI)":2082,"Fontana (CA)":2328,"Fort Myers (FL)":1703,"Fort Pierce (FL)":1400,"Fort Wayne (IN)":1875,"Fort Worth North (TX)":1828,"Fremont (CA)":2433,"Fresno (CA)":2413,"Grand Rapids (MI)":1812,"Greensboro (NC)":1653,"Greenville (SC)":1453,"Grenada (MS)":1793,"Gulf Coast (MS)":1728,"Hartford (CT)":1530,"Hartford-South (CT)":1690,"High Desert (CA)":2328,"High Point (NC)":1683,"Honolulu (HI)":5385,"Houston (TX)":1510,"Houston South (TX)":1713,"Houston-North (TX)":1713,"Huntsville (AL)":1743,"Indianapolis (IN)":1765,"Indianapolis South (IN)":1765,"Jackson (MS)":1743,"Jacksonville (FL)":1743,"Kansas City (KS)":1693,"Kansas City East (MO)":1895,"Knoxville (TN)":1743,"Lafayette (LA)":1773,"Las Vegas (NV)":2393,"Lexington (SC)":1603,"Lincoln (IL)":1755,"Little Rock (AR)":1853,"Long Island (NY)":1695,"Longview (TX)":1828,"Los Angeles (CA)":2278,"Los Angeles South (CA)":1878,"Louisville North (KY)":1883,"Lubbock (TX)":1928,"Macon (GA)":1608,"Manchester (NH)":1770,"McAllen (TX)":1898,"Memphis (TN)":1828,"Metro DC (MD)":1725,"Miami-North (FL)":1775,"Milwaukee (WI)":1815,"Minneapolis South (MN)":1815,"Minneapolis/St. Paul (MN)":1790,"Missoula (MT)":3360,"Monticello (NY)":1705,"Nashville (TN)":1828,"New Castle (DE)":1720,"New Orleans (LA)":1783,"New Orleans East (LA)":1783,"Newburgh (NY)":1670,"North Hollywood (CA)":2343,"Northern Virginia (VA)":1770,"Oklahoma City (OK)":1913,"Omaha (NE)":2210,"Online Exclusive (ME)":1910,"Orlando (FL)":1960,"Orlando-North (FL)":1960,"Paducah (KY)":1918,"Pensacola (FL)":1918,"Permian Basin (TX)":1988,"Philadelphia (PA)":1450,"Phoenix (AZ)":2413,"Pittsburgh (PA)":1870,"Pittsburgh-North (PA)":1870,"Port Murray (NJ)":1645,"Portage (WI)":2085,"Portland (OR)":2740,"Portland - Gorham (ME)":1870,"Portland South (OR)":2740,"Portland West (OR)":2740,"Providence (RI)":1490,"Pulaski (VA)":1820,"Raleigh (NC)":1643,"REC RIDES - Online-Exclusive (IL)":2035,"Reno (NV)":2543,"Richmond (VA)":1795,"Riverside (CA)":2278,"Roanoke (VA)":1820,"Rochester (NY)":1820,"Sacramento (CA)":2473,"Salt Lake City (UT)":2488,"San Antonio-South (TX)":1550,"San Diego (CA)":2363,"Santa Clarita (CA)":2328,"Savannah (GA)":999,"Sayreville (NJ)":1595,"Scranton (PA)":1730,"Seattle (WA)":2720,"Shady Spring (WV)":1965,"Shreveport (LA)":1550,"Sioux Falls (SD)":2385,"South Bend (IN)":2060,"Southern New Jersey (NJ)":1645,"Specialty Division (IL)":2060,"Spokane (WA)":2790,"Springfield (MO)":1928,"St. Louis (IL)":2060,"Staten Island (NY)":1660,"Suffolk (VA)":1805,"Syracuse (NY)":1820,"Tampa (FL)":1870,"Tampa North (FL)":1870,"Taunton (MA)":1745,"Templeton (MA)":1745,"Tidewater (VA)":1820,"Tifton (GA)":1618,"Tucson (AZ)":2418,"Tulsa (OK)":1928,"Virtual Lane A (ME)":1870,"Virtual Lane B (ME)":1870,"Virtual Lane C (ME)":1870,"West Palm Beach (FL)":1593,"Western Colorado (CO)":2213,"Wichita (KS)":2028,"Wilmington (NC)":1678,"York Springs (PA)":1695,"STOCKTON (CA)":2610,"Provo (UT)":2690,"Austin North":2165,"St. Cloud":1900,"GA- Lake City":2015,"Omaha South (NE)":2210}

settings = {
    "auction_fee": "200",
    "ocean_fee": "294",
    "hero_title": "Amerikadan Azərbaycana",
    "hero_subtitle": "Etibarlı və Sürətli Maşın Daşınması",
    "phone": "+994 55 423 44 56",
    "email": "info@iaai.az",
    "address": "Bakı, Azərbaycan",
    "usd_rate": "1.70",
    "vat_percent": "18",
    "small_engine_limit": "1500",
    "duty_new_small": "0.40",
    "duty_used_small": "0.70",
    "duty_new_large": "0.70",
    "duty_used_large": "1.20",
    "old_age_years": "7",
    "age_coef_petrol": "1.5",
    "age_coef_diesel": "2.0",
    "hybrid_exempt_cc": "2500",
    "hybrid_exempt_age": "3",
}

schema = """-- IAAI.az verilənlər bazası sxemi və ilkin qiymətlər
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS locations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  auction ENUM('copart','iaai') NOT NULL,
  name VARCHAR(190) NOT NULL,
  price INT NOT NULL,
  UNIQUE KEY uniq_loc (auction, name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS settings (
  skey VARCHAR(100) PRIMARY KEY,
  svalue TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS login_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  identifier VARCHAR(190) NOT NULL,
  attempted_at DATETIME NOT NULL,
  KEY idx_ident (identifier)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

"""

def sq(s):
    return s.replace("'", "''")

lines = [schema]
lines.append("INSERT IGNORE INTO settings (skey, svalue) VALUES")
lines.append(",\n".join(f"('{k}', '{sq(v)}')" for k, v in settings.items()) + ";\n")

for auction, data in [("copart", copart), ("iaai", iaai)]:
    lines.append(f"INSERT IGNORE INTO locations (auction, name, price) VALUES")
    lines.append(",\n".join(f"('{auction}', '{sq(name)}', {price})" for name, price in data.items()) + ";\n")

with open("/app/php-site/database.sql", "w", encoding="utf-8") as f:
    f.write("\n".join(lines))

print(f"database.sql yaradildi: copart={len(copart)}, iaai={len(iaai)}")
