import requests,json,sys,time
out=sys.argv[1]
B="28.39,77.29,28.645,77.53"
Q={
'sectors':f'[out:json][timeout:120];(nwr["place"]["name"~"Sector",i]({B});nwr["landuse"]["name"~"Sector",i]({B});nwr["boundary"]["name"~"Sector",i]({B}););out tags center bb;',
'hosp':f'[out:json][timeout:120];(nwr["amenity"~"^(hospital|clinic|nursing_home)$"]({B});nwr["healthcare"~"hospital|dialysis|blood"]({B}););out tags center;',
'metro':f'[out:json][timeout:120];(nwr["railway"="station"]({B});nwr["public_transport"="station"]({B}););out tags center;',
'res':f'[out:json][timeout:120];(nwr["landuse"="residential"]["name"]({B});nwr["building"="apartments"]["name"]({B});nwr["residential"]["name"]({B});nwr["place"~"village|hamlet|neighbourhood|suburb|quarter"]["name"]({B}););out tags center;',
'poi':f'[out:json][timeout:120];(nwr["shop"="mall"]["name"]({B});nwr["amenity"~"university|college|school|police|fire_station|courthouse"]["name"]({B});nwr["leisure"~"stadium|park|sports_centre"]["name"]({B});nwr["office"]["name"]({B});nwr["tourism"~"attraction|museum"]["name"]({B}););out tags center;',
'roads':f'[out:json][timeout:120];way["highway"~"motorway|trunk|primary|secondary|tertiary"]["name"]({B});out tags geom;',
}
EPS=['https://overpass-api.de/api/interpreter','https://overpass.kumi.systems/api/interpreter','https://overpass.private.coffee/api/interpreter']
for k,q in Q.items():
    for i in range(6):
        ep=EPS[i%3]
        try:
            r=requests.post(ep,data={'data':q},headers={'User-Agent':'map-data-script/1.0'},timeout=150)
            if r.ok:
                d=r.json(); json.dump(d,open(f'{out}/{k}.json','w',encoding='utf8')); print(k,len(d['elements']),d['osm3s']['timestamp_osm_base']); break
            print(k,ep,r.status_code)
        except Exception as e: print(k,ep,str(e)[:100])
        time.sleep(5)
    time.sleep(3)
