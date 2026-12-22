# Deploy Gratis PAO Semantic (Render + Neon)

Panduan ini menyiapkan PAO Semantic di hosting gratis dengan arsitektur:
- **App Laravel**: Render Web Service (Docker, dari repo ini)
- **PostgreSQL**: Neon (gratis, eksternal/persisten)
- **Fuseki**: opsional (default non-aktif; demo tidak persisten di free tier)

> Jangan gunakan data penduduk asli. Jangan commit `.env`/secret.

## Prasyarat
- Akun GitHub, Render, dan Neon.
- Repo ini sudah ada di GitHub.
- Tidak perlu Docker di laptop untuk deploy Render (Render yang build image). Docker lokal hanya untuk uji lokal.

## 1. Push repo ke GitHub
Pastikan `.env` tidak ikut ter-commit (`.gitignore` sudah mengabaikannya).

```bash
git status
git add docker-compose.yml render.yaml Dockerfile docker/ .dockerignore .env.example config/pao.php config/database.php README.md docs/deployment
git commit -m "Prepare Docker/Render deployment config"
git remote add origin <URL_REPO_GITHUB>
git push -u origin <nama-branch>
```

Jika repo sudah ada di GitHub, cukup push branch terbaru.

## 2. Buat PostgreSQL gratis di Neon
1. Buat project/database baru di Neon.
2. Catat kredensial:
   - Host
   - Database
   - User
   - Password
   - Port (`5432`)
3. Pastikan SSL aktif. Untuk Laravel/Neon gunakan `DB_SSLMODE=require`.

Catatan: simpan kredensial hanya di dashboard Render/secret manager, bukan di repo.

## 3. Deploy aplikasi ke Render
Ada 2 cara:

### Opsi A — Blueprint (disarankan)
1. Render Dashboard → **New +** → **Blueprint**.
2. Pilih repo GitHub yang berisi `render.yaml`.
3. Render akan membaca konfigurasi service.
4. Isi env vars yang masih kosong (`sync: false`) di dashboard.

### Opsi B — Web Service manual
1. Render Dashboard → **New +** → **Web Service**.
2. Hubungkan repo GitHub.
3. Pilih **Runtime: Docker**.
4. Set:
   - **Dockerfile Path**: `./Dockerfile`
   - **Health Check Path**: `/health`
5. Isi environment variables (lihat langkah 4).

## 4. Isi Environment Variables (Render Dashboard)
Set nilai berikut (jangan commit ke repo):

```env
APP_NAME=PAO Semantic
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<nama-service>.onrender.com

# APP_KEY: biarkan generateValue dari render.yaml, atau isi manual:
# php artisan key:generate --show

LOG_CHANNEL=stderr
LOG_LEVEL=warning

DB_CONNECTION=pgsql
DB_HOST=<host-neon>
DB_PORT=5432
DB_DATABASE=<db-neon>
DB_USERNAME=<user-neon>
DB_PASSWORD=<password-neon>
DB_SSLMODE=require
# Alternatif: DB_URL=postgres://user:pass@host:5432/db?sslmode=require

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
TRUSTED_PROXIES=*

PII_HMAC_KEY=<secret-random-beda-dari-app-key>
RUN_MIGRATIONS=true
SEED_REFERENCE=false

# Fuseki opsional (kosongkan jika belum ada Fuseki private/aman)
FUSEKI_BASE_URL=
FUSEKI_DATASET=pao
FUSEKI_QUERY_PATH=/query
FUSEKI_UPDATE_PATH=/update
FUSEKI_TIMEOUT=5
```

Cara membuat secret random untuk `PII_HMAC_KEY` (lokal):

```bash
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Catatan penting:
- `APP_KEY` dan `PII_HMAC_KEY` harus berbeda.
- `APP_DEBUG` wajib `false` di produksi.
- Jangan isi `PAO_DEMO_PASSWORD` di produksi publik.

## 5. Deploy dan verifikasi
1. Klik **Deploy** / tunggu auto deploy selesai.
2. Cek health endpoint:

```bash
curl https://<nama-service>.onrender.com/health
```

Hasil yang diharapkan:
- `status: ok`
- `checks.database.status: ok`
- `checks.fuseki.status: unconfigured` (normal jika Fuseki tidak di-set)

3. Buka aplikasi:
- `https://<nama-service>.onrender.com/` (beranda)
- `https://<nama-service>.onrender.com/login`
- `https://<nama-service>.onrender.com/status` (halaman status, butuh login admin)

## 6. Buat admin produksi
Jalankan sekali lewat **Render Shell** (atau shell hosting yang aman):

```bash
php artisan pao:bootstrap-admin --name="Admin" --email="admin@contoh.com" --password="PasswordKuatMinimal12"
```

Aturan:
- Password minimal 12 karakter.
- Jangan pakai password demo.
- Jangan simpan password di repo/commit.

Setelah itu login lewat `/login`.

## 7. (Opsional) Aktifkan Fuseki
Default aman: tanpa Fuseki. Aplikasi tetap berjalan dengan PostgreSQL; pencarian semantik ditandai tidak tersedia.

Jika butuh Fuseki:
1. Deploy Fuseki sebagai service terpisah (demo: `docker/fuseki.Dockerfile`).
2. **Jangan expose publik tanpa auth**. Batasi akses jaringan / pakai auth/proxy.
3. Set env app:
   ```env
   FUSEKI_BASE_URL=https://<fuseki-private-atau-internal>
   FUSEKI_DATASET=pao
   FUSEKI_QUERY_PATH=/query
   FUSEKI_UPDATE_PATH=/update
   FUSEKI_USERNAME=<jika ada>
   FUSEKI_PASSWORD=<jika ada>
   ```
4. Muat graph RDF:
   ```bash
   php artisan pao:rdf:publish
   php artisan pao:rdf:verify
   ```

Peringatan: `docker/fuseki.Dockerfile` demo bersifat in-memory/ephemeral. Pada Render free tier, data bisa hilang saat restart/redeploy.

## 8. Batasan Free Tier
- Render free: service bisa sleep saat idle (cold start lambat), filesystem ephemeral.
- Neon free: ada batas resource/kuota sesuai paket.
- Fuseki demo: tidak persisten di free tier.
- Jangan jalankan `php artisan migrate:fresh` di produksi.

## 9. Troubleshooting singkat
- **Build gagal**: cek log Render; pastikan Dockerfile path benar.
- **DB error / SSL**: pastikan `DB_SSLMODE=require` dan kredensial Neon benar.
- **APP_KEY missing**: set `APP_KEY` (`php artisan key:generate --show`).
- **502/timeout saat cold start**: tunggu service bangun (free tier sleep).
- **Fuseki unavailable**: normal jika `FUSEKI_BASE_URL` kosong atau service Fuseki down; cek `/health`.
- **Asset tidak muncul**: pastikan build image sukses (Vite build dijalankan di Dockerfile).
- **Session/login bermasalah**: pastikan `APP_URL` HTTPS benar, `SESSION_SECURE_COOKIE=true`, `TRUSTED_PROXIES=*`.

## Referensi
- `render.yaml`
- `Dockerfile`
- `docker-compose.yml` (local dev only)
- `docs/deployment/README.md`
- `docs/deployment/09-environment-variables.md`
- `docs/deployment/08-fuseki-deployment.md`
