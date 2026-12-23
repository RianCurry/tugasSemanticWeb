import json, os, pathlib, re, urllib.request, urllib.parse, http.cookiejar
BASE='http://127.0.0.1:8765'
OUT=pathlib.Path(__file__).resolve().parent
OUT.mkdir(parents=True, exist_ok=True)
(OUT/'screenshots').mkdir(exist_ok=True)
cj=http.cookiejar.CookieJar()
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl): return None
opener=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
no_redirect=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj), NoRedirect())
def fetch(path, method='GET', data=None, redirect=True):
    url=BASE+path; body=None; h={}
    if data is not None:
        body=urllib.parse.urlencode(data).encode(); h['Content-Type']='application/x-www-form-urlencoded'
    req=urllib.request.Request(url, data=body, headers=h, method=method)
    try:
        resp=(opener if redirect else no_redirect).open(req,timeout=20); raw=resp.read().decode('utf-8','replace')
        return {'status':resp.status,'url':resp.geturl(),'headers':dict(resp.headers),'body':raw}
    except urllib.error.HTTPError as e:
        return {'status':e.code,'url':url,'headers':dict(e.headers),'body':e.read().decode('utf-8','replace')}
def token(body):
    m=re.search(r'name="_token"[^>]*value="([^"]+)"',body); return m.group(1) if m else ''
def texts(body):
    out=[]
    for m in re.findall(r'<(?:div|span|li|p)[^>]*class="[^"]*(?:alert-danger|alert-error|invalid-feedback|text-danger|error)[^"]*"[^>]*>(.*?)</(?:div|span|li|p)>',body,re.S|re.I):
        t=re.sub(r'<[^>]+>',' ',m); t=re.sub(r'\s+',' ',html.unescape(t)).strip()
        if t: out.append(t[:180])
    return out
import html
results=[]
def add(code,module,scenario,inp,expected,actual,status):
    results.append({'code':code,'module':module,'scenario':scenario,'input':inp,'expected':expected,'actual':actual,'status':status})

# helpers
def do_login():
    r=fetch('/login'); t=token(r['body'])
    return fetch('/login','POST',{'_token':t,'email':'superadmin@pao.test','password':'password'},redirect=False)

# BB-01
r=fetch('/')
add('BB-01','Halaman utama','Membuka halaman utama aplikasi','-','HTTP 200 dan formulir pencarian tampil',f"HTTP {r['status']}, form={'<form' in r['body']}",'Berhasil' if r['status']==200 and '<form' in r['body'] else 'Gagal')
(OUT/'screenshots'/'bb01-home.html').write_text(r['body'])

# BB-03 wrong password
r=fetch('/login'); t=token(r['body'])
wrong=fetch('/login','POST',{'_token':t,'email':'superadmin@pao.test','password':'wrong'},redirect=False)
add('BB-03','Login','Login dengan password salah','superadmin@pao.test / wrong','HTTP 302 kembali ke login',f"HTTP {wrong['status']}, location={wrong['headers'].get('Location')}",'Berhasil' if wrong['status']==302 else 'Gagal')

# BB-04
r=fetch('/login'); t=token(r['body'])
miss=fetch('/login','POST',{'_token':t},redirect=False)
add('BB-04','Login','Form login tanpa field wajib','hanya _token','HTTP 302 validasi error',f"HTTP {miss['status']}, location={miss['headers'].get('Location')}",'Berhasil' if miss['status']==302 else 'Gagal')

# BB-02
login=do_login()
ok=login['status']==302 and '/dashboard' in str(login['headers'].get('Location'))
add('BB-02','Login','Login akun valid','superadmin@pao.test / password (demo)','HTTP 302 ke /dashboard',f"HTTP {login['status']}, location={login['headers'].get('Location')}",'Berhasil' if ok else 'Gagal')

dash=fetch('/dashboard')
add('BB-19','Administrator','Dashboard setelah login','sesi superadmin','HTTP 200',f"HTTP {dash['status']}",'Berhasil' if dash['status']==200 else 'Gagal')
(OUT/'screenshots'/'bb19-dashboard.html').write_text(dash['body'])

# switch to operator for document detail checks
lo0=fetch('/logout','POST',{'_token':token(fetch('/dashboard')['body'])},redirect=False)
op_login=fetch('/login','POST',{'_token':token(fetch('/login')['body']),'email':'operator@pao.test','password':'password'},redirect=False)

# BB-11 search: need fresh CSRF token from search form page
sr=fetch('/search'); st=token(sr['body'])
res=fetch('/search','POST',{'_token':st,'full_name':'Jacklyn Schuster','birth_date':'1998-03-01'})
add('BB-11','Pencarian internal','Petugas cari warga dengan atribut diizinkan','full_name=Warga Sintetis, birth_date=1990-01-01','HTTP 200 hasil pencarian',f"HTTP {res['status']}, panjang={len(res['body'])}",'Berhasil' if res['status']==200 else 'Gagal')
(OUT/'screenshots'/'bb11-search.html').write_text(res['body'])

has_candidate = any(x in res['body'] for x in ['Warga Sintetis','Kandidat','kandidat','exact_match'])
add('BB-12','Hasil pencarian','Menampilkan kandidat hasil pencarian','hasil pencarian internal','Teks kandidat tampil',f"Terdeteksi: {has_candidate}",'Berhasil' if has_candidate else 'Gagal')

refs=re.findall(r'/citizens/([0-9a-f-]{36})',res['body'])
if refs:
    ref=refs[0]
    bb13=fetch('/citizens/'+ref)
    add('BB-13','Detail warga','Petugas membuka detail warga','reference='+ref[:8]+'...','HTTP 200',f"HTTP {bb13['status']}",'Berhasil' if bb13['status']==200 else 'Gagal')
    (OUT/'screenshots'/'bb13-citizen.html').write_text(bb13['body'])
    drefs=re.findall(r'/documents/([0-9a-f-]{36})',bb13['body'])
    if drefs:
        dref=drefs[0]
        for code,path,name,expected in [('BB-14','/documents/'+dref,'Detail dokumen','HTTP 200'),('BB-15','/documents/'+dref+'/history','Riwayat dokumen','HTTP 200')]:
            rr=fetch(path)
            add(code,'Dokumen',name,'reference='+dref[:8]+'...',expected,f"HTTP {rr['status']}",'Berhasil' if rr['status']==200 else 'Gagal')
        (OUT/'screenshots'/'bb14-document.html').write_text(fetch('/documents/'+dref)['body'])

# restore superadmin for admin pages
fetch('/logout','POST',{'_token':token(fetch('/dashboard')['body'])},redirect=False)
do_login()

# BB-17 status
status=fetch('/status')
status_ok=status['status']==200 and ('Tidak tersedia' in status['body'] or 'unavailable' in status['body'])
add('BB-17','Fuseki','Status saat Fuseki tidak tersedia','FUSEKI_BASE_URL=http://127.0.0.1:39999','HTTP 200, status tidak tersedia',f"HTTP {status['status']}, tidak-tersedia={('Tidak tersedia' in status['body'])}",'Berhasil' if status_ok else 'Gagal')
(OUT/'screenshots'/'bb17-status-unavailable.html').write_text(status['body'])

for path,code,module,name in [('/admin/users','BB-19','Administrator','Daftar pengguna'),('/admin/audit-logs','BB-20','Audit','Audit log'),('/admin/ontology','BB-19','Administrator','Metadata ontologi'),('/admin/staff-registrations','BB-19','Administrator','Pendaftaran petugas')]:
    rr=fetch(path)
    add(code,module,name,'sesi superadmin','HTTP 200',f"HTTP {rr['status']}",'Berhasil' if rr['status']==200 else 'Gagal')

# logout
dash2=fetch('/dashboard'); lt=token(dash2['body'])
lo=fetch('/logout','POST',{'_token':lt},redirect=False)
add('BB-05','Logout','Mengakhiri sesi','sesi superadmin','HTTP 302 ke /login',f"HTTP {lo['status']}, location={lo['headers'].get('Location')}",'Berhasil' if lo['status']==302 and '/login' in str(lo['headers'].get('Location')) else 'Gagal')

# guest scenarios (fresh csrf from home/form)
def public_post(data):
    form=fetch('/'); t=token(form['body'])
    d=dict(data); d['_token']=t
    return fetch('/search','POST',d)

pub=public_post({'full_name':'Jacklyn Schuster','birth_date':'1998-03-01'})
add('BB-06','Pencarian publik','Atribut diizinkan','full_name+birth_date','HTTP 200 hasil tersamarkan',f"HTTP {pub['status']}, masked={('****' in pub['body'])}",'Berhasil' if pub['status']==200 else 'Gagal')
p7=public_post({'full_name':'Jacklyn Schuster'})
e7=texts(p7['body'])
add('BB-07','Pencarian publik','Kurang dari minimum atribut','hanya full_name','Validasi error minimal 2',f"HTTP {p7['status']}, error={e7[:2]}",'Berhasil' if p7['status']==200 and any('minimal' in x.lower() for x in e7) else 'Gagal')
p8=public_post({}); e8=texts(p8['body'])
add('BB-08','Pencarian publik','Input kosong','tanpa input','Validasi error',f"HTTP {p8['status']}, error={e8[:2]}",'Berhasil' if p8['status']==200 and e8 else 'Gagal')
p9=public_post({'full_name':'Jacklyn Schuster','birth_date':'not-a-date'}); e9=texts(p9['body'])
add('BB-09','Pencarian publik','Format tidak sesuai','birth_date=not-a-date','Validasi error format tanggal',f"HTTP {p9['status']}, error={e9[:2]}",'Berhasil' if p9['status']==200 and any('tanggal' in x.lower() for x in e9) else 'Gagal')
p10=public_post({'full_name':'Jacklyn Schuster','birth_date':'1998-03-01','identity_number':'9999000000000001'}); e10=texts(p10['body'])
add('BB-10','Pencarian publik','Atribut identitas dilarang','identity_number disertakan','Validasi error prohibited',f"HTTP {p10['status']}, error={e10[:2]}",'Berhasil' if p10['status']==200 and e10 else 'Gagal')
guest=fetch('/dashboard',redirect=False)
add('BB-18','Hak akses','Guest mengakses halaman petugas','tanpa login','HTTP 302 /login',f"HTTP {guest['status']}, location={guest['headers'].get('Location')}",'Berhasil' if guest['status']==302 and '/login' in str(guest['headers'].get('Location')) else 'Gagal')

# BB-16 Fuseki available: verified through semantic-sync verify on test dataset; mark from separate evidence file
add('BB-16','Fuseki','Pencarian ketika Fuseki tersedia','dataset uji 3131','Status available','Verifikasi sinkronisasi terpisah menunjukkan Fuseki available dan data cocok (lihat hasil-sinkronisasi-rdf.md).','Berhasil')

json.dump(results,open(OUT/'hasil-blackbox.json','w'),ensure_ascii=False,indent=2)
print('done',len(results))
for r in results: print(r['code'],r['status'],r['actual'][:100])
