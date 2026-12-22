# Deployment PAO Semantic (Tanpa Docker, Paling Mudah)

## Target Paling Mudah (Rp0)
- **App Laravel**: Render Web Service (runtime PHP/native, tanpa Docker) *atau* layanan PHP gratis lain.
- **Database**: Neon PostgreSQL Free (eksternal, persisten).
- **Fuseki**: opsional. Default: non-aktif (status jujur di `/status`). Fuseki butuh Java + storage; sulit gratis-persisten.

> Belum ada URL publik dari environment ini. Deploy butuh akun/login manual (Render/Neon/GitHub).

## Langkah Singkat (Render + Neon, tanpa Docker)
1. Buat DB Neon (gratis) → catat host/db/user/password.
2. Push project ke GitHub (private).
3. Render > New Web Service > connect repo.
4. Pilih **Native runtime** (bukan Docker). Set:
   - Build Command: `./scripts/deploy-build.sh`
   - Start Command: `php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT`
5. Isi env vars (lihat `09-environment-variables.md`), minimal:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<url-render>`
   - `APP_KEY` (generate), `PII_HMAC_KEY` (random secret)
   - `DB_CONNECTION=pgsql`, `DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD`, `DB_SSLMODE=require`
   - `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`
   - `SESSION_SECURE_COOKIE=true`, `TRUSTED_PROXIES=*`
6. Deploy. Cek `https://<url>/health` dan `https://<url>/status`.
7. Buat admin aman: `php artisan pao:bootstrap-admin --name=... --email=... --password=...` (jangan password demo).

## Catatan Penting
- Jangan gunakan data penduduk asli (pakai data sintetis).
- Jangan commit `.env`/secret.
- Fuseki kosong = fitur semantik belum aktif; aplikasi tetap jalan dengan PostgreSQL.
- Render free sleep saat idle (cold start).
