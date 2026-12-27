"""Checks all Noida sector pages: python tools/noida/audit.py  (exit 1 on errors)
Render errors, one H1, unique title/meta/H1, title/meta length, links, images, noindex state, text similarity."""
import subprocess,re,glob,os,sys,html,itertools
from concurrent.futures import ThreadPoolExecutor
R=os.path.abspath(os.path.join(os.path.dirname(__file__),'..','..'))
urls=['/ambulance/noida/sectors/']+['/ambulance/noida/'+os.path.basename(p)+'/' for p in glob.glob(R+'/ambulance/noida/sector-*')]
def render(u):
    p=subprocess.run(['php','tools/routes/render.php',u],cwd=R,capture_output=True,timeout=40,shell=(os.name=='nt'))
    m=re.search(rb'STATUS (\d+)',p.stderr); return int(m[1]) if m else 0,p.stdout.decode('utf8','replace')
def text(h):
    m=re.search(r'<main.*?</main>',h,re.S)[0]; m=re.sub(r'<script.*?</script>|<svg.*?</svg>','',m,flags=re.S)
    return html.unescape(re.sub(r'\s+',' ',re.sub(r'<[^>]+>',' ',m)))
err=[];warn=[];sh={};words={};seen={}
with ThreadPoolExecutor(6) as ex:
    pages=dict(zip(urls,ex.map(render,urls)))
    links={l for c,h in pages.values() if c==200 for l in re.findall(r'href="(/[^"#?]*)',re.search(r'<main.*?</main>',h,re.S)[0])}
    ext=sorted(l for l in links if l not in pages)
    st=dict(zip(ext,(c for c,_ in ex.map(render,ext))))
for l,c in st.items():
    if c!=200: err.append(f'link {l} -> {c}')
for u,(c,h) in pages.items():
    if c!=200 or re.search(r'(Warning|Notice|Fatal error|Deprecated)</?b?>?:',h): err.append(f'{u} status {c} or PHP message'); continue
    if h.count('<h1')!=1: err.append(f'{u} h1 count {h.count("<h1")}')
    ti=html.unescape(re.search(r'<title>(.*?)</title>',h)[1]); me=html.unescape(re.search(r'name="description" content="(.*?)"',h)[1]); h1=re.sub('<.*?>','',re.search(r'<h1.*?</h1>',h,re.S)[0])
    for k,v in(('title',ti),('meta',me),('h1',h1)):
        if (k,v) in seen: err.append(f'{u} same {k} as {seen[k,v]}')
        seen[k,v]=u
    if len(ti)>60: warn.append(f'{u} title {len(ti)}')
    if not 110<=len(me)<=160: warn.append(f'{u} meta {len(me)}')
    if 'sectors/' not in u and 'id="nearest"' not in h: err.append(f'{u} no hospital block')
    for s in re.findall(r'<img src="([^"]+)"',h):
        if not os.path.isfile(R+s): err.append(f'{u} missing {s}')
    if re.search(r'\{[a-z0-9-]+\}|\*\*|^## ',text(h)): err.append(f'{u} raw markup left')
    w=re.findall(r'[a-z0-9]+',text(h).lower()); words[u]=len(w); sh[u]={tuple(w[i:i+5]) for i in range(len(w)-4)}
sim=sorted(((len(a&b)/len(a|b),x,y) for (x,a),(y,b) in itertools.combinations(sh.items(),2)),reverse=True)
if sim and sim[0][0]>.2: err.append('similarity above 0.20')
print(len(pages),'pages, words min/avg/max',min(words.values()),sum(words.values())//len(words),max(words.values()))
print('most similar:',[(round(s,3),x[17:],y[17:]) for s,x,y in sim[:4]])
print('indexable today:',sum('content="index' in h for _,h in pages.values()))
print('\n'.join(['ERROR '+e for e in err]+['warn '+w for w in warn]) or 'no errors, no warnings'); sys.exit(bool(err))
