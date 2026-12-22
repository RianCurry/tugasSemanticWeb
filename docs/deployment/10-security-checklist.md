# 10 — Security Checklist

## Konfigurasi
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_KEY` kuat, diset via secret hosting
- [ ] `PII_HMAC_KEY` kuat dan berbeda dari APP_KEY
- [ ] `APP_URL` HTTPS
- [ ] `SESSION_SECURE_COOKIE=true`
- [ ] `TRUSTED_PROXIES` dikonfigurasi benar

## Secret & Repo
- [ ] `.env` tidak ter-commit
- [ ] Tidak ada password/token/API key di Dockerfile/render.yaml/docs
- [ ] Rotasi secret jika pernah bocor ke git history

## Akses Aplikasi
- [ ] Route admin pakai auth + active + policy/gate
- [ ] Rate limit login/search/API aktif
- [ ] Tidak ada akun demo/password default aktif di produksi publik
- [ ] Password bootstrap admin sementara dihapus dari env setelah dipakai

## Data
- [ ] Hanya data sintetis untuk demo publik
- [ ] Tidak ada dump data pribadi di repo
- [ ] Backup disimpan terenkripsi di lokasi aman

## Fuseki / Semantik
- [ ] Endpoint Fuseki tidak publik tanpa kontrol akses
- [ ] Update SPARQL tidak terbuka publik
- [ ] Laravel bertindak sebagai gateway
- [ ] Jika Fuseki down, UI menampilkan status sebenarnya (tidak palsu)

## Web Hardening
- [ ] HTTPS aktif
- [ ] Header/proxy aman (trusted proxies)
- [ ] Tidak expose stack trace (APP_DEBUG false)
- [ ] CORS tidak dibuka liar
- [ ] Storage/framework tidak dapat diakses publik
- [ ] Validasi input aktif (FormRequest)

## Batasan
- Free hosting dapat sleep/restart; jangan simpan data penting di filesystem ephemeral.
- Jangan gunakan untuk data kependudukan asli.
