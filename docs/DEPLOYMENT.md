# Panduan Deployment (Native, Tanpa Docker)

Dokumen ini menjelaskan cara menjalankan PAO Semantic di lingkungan bersih tanpa Docker.
Arsitektur: Laravel (web/API) + PostgreSQL (operasional) + Apache Jena Fuseki (RDF internal).

## 1. Prasyarat

- Linux dengan shell `bash`
- PHP >= 8.5 + ekstensi: `pgsql`, `pdo_pgsql`, `mbstring`, `openssl`, `curl`, `xml`, `tokenizer`, `fileinfo`, `zip`, `intl`
- Composer 2.x
- Node.js + npm (untuk build aset; halaman tetap bisa dirender tanpa build karena CSS inline)
- PostgreSQL 18 (server + client)
- Java 17 (untuk Fuseki dan tool validasi Jena/HermiT)
- Maven 3.9 (mengunduh dependensi tool Jena/Fuseki saat pertama kali)

Verifikasi:

```bash
php -v
php -m | grep -Ei 'pgsql|pdo_pgsql|intl|mbstring|openssl|curl'
composer --version
node --version && npm --version
psql --version
java -version
mvn -version
```

## 2. Pasang Aplikasi

```bash
git clone <repo> pao-semantic
cd pao-semantic
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Untuk pengembangan gunakan `composer install` (tanpa `--no-dev`).

Set permission direktori tulis:

```bash
chmod -R ug+rw storage bootstrap/cache
```

## 3. Konfigurasi `.env` (Produksi)

Wajib disesuaikan:

```dotenv
APP_NAME="PAO Semantic"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://pao.example.go.id

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pao
DB_USERNAME=pao
DB_PASSWORD=<password-kuat>

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=database
CACHE_STORE=database

# Fuseki internal only (jangan diekspos publik)
FUSEKI_BASE_URL=http://127.0.0.1:3030
FUSEKI_DATASET=pao
FUSEKI_TIMEOUT=5

# Secret terpisah dari APP_KEY (wajib di produksi)
PII_HMAC_KEY=<random-64-char-hex>

SANCTUM_TOKEN_EXPIRATION=1440
AUTH_LOGIN_MAX_ATTEMPTS=5
API_RATE_PER_MINUTE=60
SEARCH_RATE_PER_MINUTE=30

# Jangan pakai password demo di produksi
PAO_DEMO_PASSWORD=
```

Catatan keamanan:
- `APP_DEBUG=false` di produksi.
- `PII_HMAC_KEY` harus rahasia dan terpisah dari `APP_KEY`. Mengubahnya akan mengubah fingerprint
  pencarian/audit; rencanakan rotasi dengan hati-hati.
- `FUSEKI_*` hanya menunjuk ke localhost/internal. Jangan buka port Fuseki ke publik.
- `.env` tidak boleh di-commit.

## 4. PostgreSQL Native

Jalankan PostgreSQL sebagai service OS atau cluster milik user.

Contoh cluster milik user (tanpa root):

```bash
PGROOT="$HOME/.local/share/pao-pg"
PGDATA="$PGROOT/data"
mkdir -p "$PGROOT"

initdb -D "$PGDATA" -U "$USER" --auth-local=trust --auth-host=scram-sha-256 --encoding=UTF8 --locale=C
pg_ctl -D "$PGDATA" -l "$PGROOT/postgres.log" -o "-p 5432 -k /tmp" start

psql -h /tmp -p 5432 -U "$USER" -d postgres -c "CREATE ROLE pao LOGIN PASSWORD '<password>';"
psql -h /tmp -p 5432 -U "$USER" -d postgres -c "CREATE DATABASE pao OWNER pao;"
```

Verifikasi:

```bash
pg_isready -h 127.0.0.1 -p 5432
```

## 5. Migrasi dan Seed

```bash
php artisan migrate --force
```

Seeder referensi/role (aman untuk lingkungan mana pun, idempotent):

```bash
php artisan db:seed --class=Database\\Seeders\\RoleSeeder --force
php artisan db:seed --class=Database\\Seeders\\ReferenceDataSeeder --force
```

`DatabaseSeeder` hanya membuat akun demo pada `local/testing`. **Jangan jalankan `db:seed`
default di produksi** kecuali Anda paham isinya.

## 6. Fuseki (Internal)

```bash
./tools/fuseki/run.sh start
curl -fsS http://127.0.0.1:3030/$/ping
```

Sinkronisasi graf pseudonim dari PostgreSQL:

```bash
php artisan pao:semantic-sync --verify
```

Hentikan:

```bash
./tools/fuseki/run.sh stop
```

Catatan:
- Dataset TDB2 disimpan di `storage/fuseki/pao` (diabaikan Git).
- Fuseki hanya bind `localhost`.
- Jika Fuseki mati, pencarian PostgreSQL tetap berjalan dan respons menandai semantik
  `unavailable` (FT-09).

## 7. Menjalankan Aplikasi

Pengembangan:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Produksi (contoh minimal): jalankan di belakang reverse proxy (Nginx/Caddy) dengan PHP-FPM.

Contoh Nginx (ringkas):

```nginx
server {
    listen 443 ssl;
    server_name pao.example.go.id;
    root /opt/pao-semantic/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php-fpm/php-fpm.sock;
    }
    location ~ /\.(?!well-known).* { deny all; }
}
```

Jangan pernah mengekspos port Fuseki (3030) ke internet.

## 8. Optimasi Produksi

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

Setelah perubahan konfigurasi/kode:

```bash
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## 9. Logging

Konfigurasi default Laravel ada di `config/logging.php`. Untuk produksi disarankan:

```dotenv
LOG_CHANNEL=daily
LOG_LEVEL=warning
LOG_DAILY_DAYS=14
```

Log aplikasi: `storage/logs/laravel.log` (atau `laravel-YYYY-MM-DD.log` untuk `daily`).
Log Fuseki: `storage/logs/fuseki.log`.

Audit pencarian disimpan di tabel `search_audit_logs` (fingerprint, tanpa PII mentah).

## 10. Backup & Restore

### PostgreSQL

```bash
./tools/backup/backup-db.sh
./tools/backup/restore-db.sh storage/backups/postgres/pao-YYYYMMDD-HHMMSS.dump
```

`backup-db.sh` membaca kredensial dari `.env` dan menghasilkan dump format custom (`pg_dump -Fc`).
Simpan backup di lokasi aman terenkripsi; dump dapat berisi PII terenkripsi.

### Fuseki / RDF

Graf RDF dapat dibangun ulang dari PostgreSQL (sumber kebenaran operasional):

```bash
./tools/fuseki/run.sh start
php artisan pao:semantic-sync --verify
```

Untuk backup dataset TDB2, hentikan Fuseki lalu salin `storage/fuseki/pao/`.

## 11. Health Check

```bash
curl -s http://127.0.0.1:8000/health
curl -s http://127.0.0.1:8000/api/v1/health
```

Status `fuseki=unavailable` berarti layanan semantik tidak tersedia tetapi aplikasi/DB tetap
sehat; pencarian dasar tetap berjalan.

## 12. Checklist Go-Live

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` benar.
- [ ] `APP_KEY` dan `PII_HMAC_KEY` terisi secret acak yang kuat.
- [ ] Password DB kuat; DB tidak terekspos publik.
- [ ] Migrasi dijalankan; role/reference di-seed.
- [ ] Akun admin produksi dibuat manual (bukan akun demo).
- [ ] Fuseki bind localhost saja; port 3030 tidak publik.
- [ ] HTTPS aktif; cookie secure.
- [ ] Rate limit aktif (`login`, `api`, `search`).
- [ ] Backup PostgreSQL terjadwal dan teruji restore.
- [ ] Log dipantau; `storage/` tidak dapat diakses publik.
- [ ] `php artisan test` lulus pada lingkungan rilis.
