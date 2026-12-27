"""
Road distances from UP districts and their towns to Lucknow hospitals (Nominatim + OSRM).
  python tools/routes/measure/measure-lucknow.py   -> measured-lucknow.json (re-runs reuse geo-cache-2.json)
Same rules as measure-up.php: a geocoded HQ must lie within 8 km of its reference point and a town within 75 km of
its HQ; anything else is printed as SUSPECT and left out. At most one request a second per server.
"""
import json, math, os, sys, time, urllib.parse, urllib.request
D = os.path.dirname(os.path.abspath(__file__))
CF = D + '/geo-cache-2.json'
gc = json.load(open(CF, encoding='utf-8'))
last = {}
def get(url):
    h = urllib.parse.urlparse(url).netloc
    w = 1.1 - (time.time() - last.get(h, 0))
    if w > 0: time.sleep(w)
    try:
        r = json.load(urllib.request.urlopen(urllib.request.Request(url, headers={'User-Agent': 'route-distance-check/1.0', 'Accept-Language': 'en'}), timeout=25))
    except Exception as e: r = None; print('GET FAIL', url[:90], e, flush=True)
    last[h] = time.time(); return r
def osrm(path):
    for b in ('https://router.project-osrm.org', 'https://routing.openstreetmap.de/routed-car'):
        r = get(b + path)
        if r and r.get('code') == 'Ok': return r
def hav(a, b):
    p = math.radians; x = math.sin(p(b[0]-a[0])/2)**2 + math.cos(p(a[0]))*math.cos(p(b[0]))*math.sin(p(b[1]-a[1])/2)**2
    return 12742 * math.asin(math.sqrt(x))
def geocode(key, q, ref, mx, settle=True):
    if key not in gc:
        best = None
        for g in get('https://nominatim.openstreetmap.org/search?format=json&limit=5&countrycodes=in' + ('&featureType=settlement' if settle else '') + '&q=' + urllib.parse.quote(q)) or []:
            d = hav((float(g['lat']), float(g['lon'])), ref)
            if d <= mx and (not best or d < best[0]): best = (d, g)
        if not best: print('SUSPECT', key, q, flush=True); return None
        gc[key] = {'lat': float(best[1]['lat']), 'lon': float(best[1]['lon']), 'display': best[1]['display_name'], 'src': 'nominatim'}
        json.dump(gc, open(CF, 'w', encoding='utf-8'), ensure_ascii=False, indent=4)
    return (gc[key]['lat'], gc[key]['lon'])
# HQs not measured by measure-up.php: slug => [town, reference lat, lon]
HQ = {'auraiya': ['Auraiya', 26.467, 79.513], 'bareilly': ['Bareilly', 28.364, 79.415], 'etawah': ['Etawah', 26.777, 79.021], 'farrukhabad': ['Fatehgarh', 27.366, 79.631],
 'hamirpur': ['Hamirpur', 25.955, 80.150], 'jalaun': ['Orai', 25.990, 79.453], 'kannauj': ['Kannauj', 27.055, 79.918], 'kanpur-dehat': ['Akbarpur', 26.383, 79.955],
 'mahoba': ['Mahoba', 25.292, 79.872], 'mainpuri': ['Mainpuri', 27.235, 79.021], 'pilibhit': ['Pilibhit', 28.633, 79.804], 'shahjahanpur': ['Shahjahanpur', 27.880, 79.905],
 'budaun': ['Budaun', 28.038, 79.126], 'firozabad': ['Firozabad', 27.151, 78.395], 'rampur': ['Rampur', 28.810, 79.026]}
TOWNS = {'ambedkar-nagar': ['Tanda', 'Jalalpur'], 'amethi': ['Jagdishpur', 'Musafirkhana'], 'auraiya': ['Bidhuna', 'Dibiyapur'], 'ayodhya': ['Rudauli', 'Bikapur'],
 'azamgarh': ['Phulpur', 'Atraulia'], 'bahraich': ['Nanpara', 'Kaiserganj', 'Mahsi'], 'ballia': ['Rasra'], 'balrampur': ['Tulsipur', 'Utraula'], 'banda': ['Atarra', 'Baberu'],
 'barabanki': ['Haidergarh', 'Fatehpur', 'Ramsanehighat'], 'bareilly': ['Faridpur', 'Nawabganj', 'Baheri'], 'basti': ['Harraiya', 'Rudhauli'], 'bhadohi': ['Bhadohi', 'Aurai'],
 'chitrakoot': ['Manikpur', 'Rajapur'], 'etawah': ['Jaswantnagar', 'Bharthana'], 'farrukhabad': ['Kaimganj', 'Farrukhabad'], 'fatehpur': ['Bindki', 'Khaga'], 'gonda': ['Colonelganj', 'Mankapur', 'Tarabganj'],
 'gorakhpur': ['Sahjanwa', 'Chauri Chaura', 'Gola Bazar'], 'hamirpur': ['Rath', 'Maudaha'], 'hardoi': ['Sandila', 'Shahabad', 'Bilgram'], 'jalaun': ['Konch', 'Kalpi'], 'jaunpur': ['Shahganj', 'Badlapur', 'Machhlishahr'],
 'kannauj': ['Chhibramau', 'Tirwa'], 'kanpur-dehat': ['Pukhrayan', 'Rasulabad'], 'kanpur-nagar': ['Bilhaur', 'Ghatampur'], 'kaushambi': ['Sirathu', 'Chail'], 'lakhimpur-kheri': ['Gola Gokarannath', 'Palia Kalan', 'Dhaurahra'],
 'maharajganj': ['Nautanwa', 'Pharenda'], 'mahoba': ['Charkhari', 'Kulpahar'], 'mainpuri': ['Bhongaon', 'Karhal'], 'mirzapur': ['Chunar', 'Lalganj'], 'pilibhit': ['Puranpur', 'Bisalpur'],
 'pratapgarh': ['Kunda', 'Lalganj', 'Patti'], 'prayagraj': ['Phulpur', 'Soraon', 'Meja'], 'raebareli': ['Lalganj', 'Dalmau', 'Unchahar'], 'sant-kabir-nagar': ['Mehdawal'], 'shahjahanpur': ['Tilhar', 'Powayan', 'Jalalabad'],
 'shravasti': ['Ikauna'], 'siddharthnagar': ['Bansi', 'Domariyaganj', 'Itwa'], 'sitapur': ['Biswan', 'Laharpur', 'Mahmudabad'], 'sultanpur': ['Kadipur', 'Lambhua'], 'unnao': ['Bangarmau', 'Purwa', 'Safipur'],
 'varanasi': ['Pindra', 'Ramnagar'], 'mau': ['Ghosi'], 'ghazipur': ['Saidpur'], 'deoria': ['Salempur'], 'kushinagar': ['Kasia'], 'chandauli': [], 'jhansi': ['Mauranipur'], 'budaun': [], 'firozabad': [], 'rampur': []}
care = {'kgmu': (26.8690, 80.9160), 'sgpgi': (26.7440, 80.9460),
        'rmlims': geocode('care:rmlims', 'Dr. Ram Manohar Lohia Institute of Medical Sciences, Lucknow', (26.872, 81.010), 6, False),
        'kssci': geocode('care:kssci', 'Kalyan Singh Super Speciality Cancer Institute, Lucknow', (26.77, 81.02), 8, False)}
care = {k: v for k, v in care.items() if v}
print('care', care, flush=True)
OF = D + '/measured-lucknow.json'
only = sys.argv[1:]   # optional: just these districts, merged into the existing file
out = json.load(open(OF, encoding='utf-8')) if only else {'measured': time.strftime('%Y-%m-%d'), 'districts': {}}
for s in only or TOWNS:
    if s in HQ: p = geocode('hq:' + s, HQ[s][0] + ', Uttar Pradesh', (HQ[s][1], HQ[s][2]), 8) or geocode('hq:' + s, f'{HQ[s][0]}, {HQ[s][0]}, Uttar Pradesh', (HQ[s][1], HQ[s][2]), 8, False)
    else: p = (gc['hq:' + s]['lat'], gc['hq:' + s]['lon']) if 'hq:' + s in gc else None
    if not p: print('NO HQ', s, flush=True); continue
    names, pts = [HQ[s][0] if s in HQ else '*'], [p]
    for t in TOWNS[s]:
        k = f'town:{s}:{t}'
        q = geocode(k, f'{t}, {s.replace("-", " ").title()}, Uttar Pradesh', p, 75)
        if q: names.append(t); pts.append(q)
    c = pts + list(care.values()); f = lambda a: f'{a[1]:.5f},{a[0]:.5f}'
    n = len(pts)
    r = osrm('/table/v1/driving/' + ';'.join(map(f, c)) + '?annotations=distance,duration&sources=' + ';'.join(map(str, range(n))) + '&destinations=' + ';'.join(map(str, range(n, len(c)))))
    if not r: print('TABLE FAIL', s); continue
    rt = osrm(f'/route/v1/driving/{f(p)};{f(care["kgmu"])}?overview=simplified&geometries=geojson&steps=true')
    refs = {}
    for st in (rt['routes'][0]['legs'][0]['steps'] if rt else []):
        k = st.get('ref') or st.get('name') or '-'; refs[k] = refs.get(k, 0) + st['distance'] / 1000
    out['districts'][s] = {'hq': [round(x, 4) for x in p], 'km': {names[i]: {k: round(r['distances'][i][j] / 1000) for j, k in enumerate(care)} for i in range(n)},
        'roads': [[k, round(v)] for k, v in sorted(refs.items(), key=lambda x: -x[1]) if v >= 8][:6], 'order': [k for k, v in refs.items() if v >= 8]}
    json.dump(out, open(OF, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print(s, out['districts'][s]['km'], out['districts'][s]['order'], flush=True)
print('DONE', len(out['districts']))
