# PAO Semantic — Informasi Administrasi Kependudukan

Aplikasi pencarian informasi administrasi kependudukan berbasis ontologi (Semantic Web).
Laravel sebagai backend/API, PostgreSQL sebagai database operasional, dan Apache Jena Fuseki
sebagai RDF triplestore. Sistem ini adalah **mesin pencarian informasi**, bukan sistem
pendaftaran, pengajuan, perubahan, atau penerbitan dokumen kependudukan.

> Status: **PHASE 11 — Deployment & Documentation selesai**. Seluruh fase implementasi
> (PHASE 0–11) selesai; aplikasi siap dijalankan ulang dari dokumentasi di lingkungan bersih.
> Sumber kebutuhan: `docs/PRD.md` dan `docs/SDD.md`.

## Teknologi

- PHP 8.5 / Laravel 12
- PostgreSQL 18
- Laravel Sanctum (token API), session (web)
- Apache Jena Fuseki + OWL 2 DL + SPARQL + SHACL (fase semantik)
- Blade + HTML/CSS/JS (Vite)
- PHPUnit

## Prasyarat

- PHP >= 8.5 dengan ekstensi `pgsql`, `pdo_pgsql`, `intl`, `mbstring`, `openssl`, `curl`, `zip`
- Composer 2.x
- Node.js + npm
- PostgreSQL 18 (server)
- Java 17 (untuk Fuseki pada fase integrasi semantik; HermiT/Jena untuk validasi ontologi)
- Maven 3.9 (opsional, untuk membangun toolchain validasi ontologi)

Verifikasi ekstensi:

```bash
php -m | grep -Ei 'pgsql|intl'
```

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database pada `.env`:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pao
DB_USERNAME=pao
DB_PASSWORD=<password-lokal>
```

Jalankan migrasi dan server:

```bash
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Aset frontend (opsional):

```bash
npm install
npm run dev
```

## PostgreSQL Lokal (tanpa Docker)

Jika tidak memakai Docker, PostgreSQL dapat dijalankan sebagai cluster milik user. Contoh:

```bash
PGROOT="$HOME/.local/share/pao-pg"
PGDATA="$PGROOT/data"

# Inisialisasi (sekali saja)
initdb -D "$PGDATA" -U "$USER" --auth-local=trust --auth-host=scram-sha-256 --encoding=UTF8 --locale=C

# Mulai / hentikan
pg_ctl -D "$PGDATA" -l "$PGROOT/postgres.log" -o "-p 5432 -k /tmp" start
pg_ctl -D "$PGDATA" stop

# Role dan database
psql -h /tmp -p 5432 -U "$USER" -d postgres -c "CREATE ROLE pao LOGIN PASSWORD '<password>';"
psql -h /tmp -p 5432 -U "$USER" -d postgres -c "CREATE DATABASE pao OWNER pao;"
psql -h /tmp -p 5432 -U "$USER" -d postgres -c "CREATE DATABASE pao_test OWNER pao;"
```

Jika port 5432 terpakai, gunakan port lain dan sesuaikan `DB_PORT`.

## Docker (Local Development)

`docker-compose.yml` hanya untuk pengembangan lokal (bukan produksi).

```bash
cp .env.example .env
# isi APP_KEY dan PII_HMAC_KEY
docker compose up --build
# App: http://localhost:8080
# Health: http://localhost:8080/health
```

Catatan:
- Service: `app` (Laravel+Nginx+PHP-FPM), `db` (PostgreSQL 16), `fuseki` (demo, in-memory).
- Data PostgreSQL memakai volume `pgdata`; data Fuseki demo tidak persisten.
- Untuk bootstrap admin lokal: `docker compose exec app php artisan pao:bootstrap-admin --name="Admin" --email="admin@example.com" --password="<password-kuat>"`.

## Health Check

- `GET /health` — health check aplikasi (web)
- `GET /api/v1/health` — health check via API (kanonik)
- `GET /api/health` — alias non-versioned

Contoh respons:

```json
{
  "status": "ok",
  "application": { "name": "PAO Semantic", "laravel": "12.75.0", "php": "8.5.12" },
  "checks": {
    "database": { "status": "ok", "latency_ms": 1 },
    "fuseki": { "status": "unavailable", "latency_ms": 59 }
  }
}
```

Fuseki yang belum tersedia tidak dianggap kegagalan fatal (SDD 12.2); statusnya dilaporkan
terpisah dan fitur semantik ditandai tidak tersedia.

## Variabel Lingkungan Penting

| Variabel | Keterangan |
| --- | --- |
| `DB_*` | Koneksi PostgreSQL |
| `PAO_ONTOLOGY_NAMESPACE` | Namespace ontologi (default `http://example.org/pao#`) |
| `PAO_ONTOLOGY_VERSION` | Versi ontologi aktif |
| `FUSEKI_BASE_URL` / `SPARQL_ENDPOINT` | Endpoint Fuseki internal (opsional; kosongkan jika tidak dipakai) |
| `FUSEKI_DATASET` | Nama dataset Fuseki (default `pao`) |
| `DB_URL` / `DB_*` + `DB_SSLMODE` | Koneksi PostgreSQL (production: `DB_SSLMODE=require`) |
| `PII_HMAC_KEY` | Secret HMAC untuk fingerprint PII/audit (terpisah dari `APP_KEY`) |
| `SEARCH_MIN_ATTRIBUTES` | Minimal atribut pencarian (default 2) |
| `SEARCH_PER_PAGE` / `SEARCH_MAX_PER_PAGE` | Paginasi hasil pencarian |
| `SEARCH_RATE_PER_MINUTE` | Batas request pencarian per user/IP (default 30) |
| `SANCTUM_TOKEN_EXPIRATION` | Masa berlaku token API dalam menit (default 1440) |
| `AUTH_LOGIN_MAX_ATTEMPTS` | Batas percobaan login per email+IP (default 5) |
| `API_RATE_PER_MINUTE` | Batas request API per user/IP (default 60) |
| `TRUSTED_PROXIES` | Proxy hosting (Render: `*`) |
| `RUN_MIGRATIONS` / `SEED_REFERENCE` | Kontrol startup container (default `true` / `false`) |

## Autentikasi & Role

Web memakai session, API memakai token Sanctum. Endpoint kanonik `/api/v1/auth/*`.
Role aktif: **`user`** dan **`admin`**.

| Method | Endpoint | Akses |
| --- | --- | --- |
| POST | `/login` | Form login web |
| POST | `/logout` | Web terautentikasi |
| POST | `/api/v1/auth/login` | Publik (rate limited) |
| GET | `/api/v1/auth/me` | Token/session |
| POST | `/api/v1/auth/logout` | Token/session |
| GET | `/api/v1/admin/users` | `admin` |

- Pencarian publik tersedia; hasil publik disamarkan dan `identity_number` hanya untuk admin.
- Area `/admin/*`, detail warga/dokumen, audit, ontologi, sumber, status, dan CRUD penduduk dibatasi `admin`.
- Akun demo hanya dibuat pada `local`/`testing` (`DatabaseSeeder`/`DemoUserSeeder`) dengan password `PAO_DEMO_PASSWORD` (default `password`), jangan dipakai di produksi.
- Admin produksi dibuat server-only: `php artisan pao:bootstrap-admin --name="..." --email="..." --password="..."` (atau env `PAO_ADMIN_*`; password >= 12, jangan commit).

## Halaman Web

Frontend Blade mencakup halaman publik (beranda, pencarian, hasil, login) dan area terautentikasi (dashboard user/admin, akun, administrasi pengguna, CRUD penduduk, audit log, ontologi, sumber, status, detail warga/dokumen). Navigasi/akses mengikuti gate/policy (`search-citizens`, `access-admin`, `view-audit-logs`, `view-ontology`, `manage-sources`, `view-system-status`, `DocumentPolicy`).

Alur utama: login → `/search` → hasil → detail penduduk → detail/riwayat dokumen. Nomor identitas
dan referensi penduduk selalu disamarkan; dashboard hanya menampilkan statistik agregat.
Styling memakai layout bersama dengan CSS inline sehingga halaman dapat dirender tanpa
`npm run build`. Rincian: `docs/PHASE_09_FRONTEND.md`.

## Pencarian Warga

`POST /api/v1/search/citizens` (alias `/api/search/citizens`) menerima minimal dua atribut:
`full_name`, `birth_date`, `mother_name`, `identity_number`. Nama ibu dicocokkan melalui relasi
`MOTHER` aktif, nomor identitas melalui fingerprint HMAC. Hasil diklasifikasikan sebagai
`exact_match`, `strong_match`, `ambiguous_match`, atau `no_match`, dipaginasi, dan setiap
pencarian dicatat di `search_audit_logs` (tanpa PII mentah). Akses: akun aktif (user/admin); `identity_number` hanya admin.

Saat Fuseki tersedia, setiap kandidat diperkaya dengan dokumen semantik (kategori, tipe, status,
provenance). Bila Fuseki mati/tidak dikonfigurasi, pencarian tetap berjalan dan respons memuat
`semantic.status = unavailable` (FT-09).

## Informasi Dokumen

| Method | Endpoint | Akses |
| --- | --- | --- |
| GET | `/api/v1/documents/{id}` | `admin` |
| GET | `/api/v1/documents/{id}/history` | `admin` |
| GET | `/api/documents/{id}` dan `/history` | alias non-versioned |

`{id}` menerima `document_reference` (UUID dari hasil pencarian) atau primary key numerik.
Respons memuat klasifikasi (jenis/kategori), status terkini yang dihitung dari riwayat
(`valid_from`/`valid_until` + `recorded_at`), provenance sumber, dan subjek pseudonim.
Nomor dokumen sensitif tidak pernah dikembalikan. Rincian: `docs/PHASE_08_DOCUMENT.md`.

## Integrasi Semantik (Fuseki)

Jalankan Apache Jena Fuseki native (tanpa Docker) lalu sinkronkan graf pseudonim:

```bash
./tools/fuseki/run.sh start          # dataset pao di 127.0.0.1:3030 (TDB2)
php artisan pao:semantic-sync --verify
./tools/fuseki/run.sh stop
```

`pao:semantic-sync` membuat `semantic_resource_mappings` idempotent, membangun ABox tanpa PII,
dan mengganti default graph Fuseki. `--verify` membandingkan jumlah warga/keluarga/dokumen
PostgreSQL dengan graf. Rincian: `docs/PHASE_07_SEMANTIC.md`.

## Struktur Modular

```
app/
├── Http/
│   ├── Controllers/        # tipis; orkestrasi saja
│   ├── Requests/           # validasi input
│   └── Resources/          # transformasi respons API
├── Models/                 # Eloquent
├── Policies/               # otorisasi
├── Enums/                  # enum domain
└── Services/
    ├── Search/             # search orchestration + entity resolution
    ├── Semantic/           # Fuseki client, SPARQL, ontology
    ├── Integration/        # adapter sintetis / resmi (nonaktif)
    ├── Audit/              # audit aktivitas
    ├── Citizen/
    ├── Document/
    └── System/             # health check
ontology/                   # OWL, Turtle, SHACL
docs/                       # PRD, SDD, rencana, keputusan teknis
```

## Pengujian

```bash
php artisan test
vendor/bin/pint --test app database tests routes bootstrap/app.php config
./tools/validation/validate.sh   # OWL/SHACL/SPARQL (Apache Jena)
./tools/reasoner/run.sh          # konsistensi + inferensi (HermiT)
```

Cakupan: unit, feature/API, integrasi PostgreSQL, integrasi semantik, performa pencarian
(p95 ≤ 3 detik), dan keamanan. Rincian: `docs/PHASE_10_TESTING.md`.

## Keamanan & Privasi

- Gunakan **dataset sintetis** selama pengembangan.
- `.env` tidak di-commit; jangan menaruh kredensial di kode.
- Akun demo hanya dibuat pada `local`/`testing`; jangan gunakan di produksi.
- Password disimpan sebagai hash; login dibatasi (429) dan token API dicabut saat logout.
- Informasi identitas sensitif akan dienkripsi + di-HMAC (lihat `docs/TECHNICAL_DECISIONS.md`).
- RDF hanya menyimpan referensi pseudonim, bukan PII.
- Endpoint Fuseki bersifat internal dan hanya diakses backend.

## Docker (Produksi / Render)

Artefak: `Dockerfile`, `docker/`, `docker-compose.yml` (local dev), `render.yaml` (Render Blueprint), `docker/fuseki.Dockerfile` (Fuseki demo/non-persisten).

Render (Docker web service):
1. Buat PostgreSQL eksternal (Neon) dan siapkan env vars (`DB_*`/`DB_URL`, `DB_SSLMODE=require`).
2. Deploy repo sebagai Docker service (health check `/health`).
3. Set secret: `APP_KEY`, `PII_HMAC_KEY`, kredensial DB, `APP_URL`, `TRUSTED_PROXIES=*`.
4. `FUSEKI_BASE_URL`/`SPARQL_ENDPOINT` opsional; kosongkan jika Fuseki tidak tersedia (fitur semantik non-aktif, pencarian PostgreSQL tetap jalan).
5. Bootstrap admin: `php artisan pao:bootstrap-admin --name=... --email=... --password=...`.

Keterbatasan: Render free sleep/ephemeral; Fuseki demo tidak persisten. Detail: `docs/deployment/`.

## GitHub

```bash
git status
git add .
git commit -m "Prepare deployment configuration"
git remote add origin <github-repo-url>
git push -u origin <branch>
```

Pastikan `.env`/secret tidak ikut ter-commit (`.gitignore` sudah menutup `.env`, key, storage sensitif).

## Dokumentasi

- `docs/PRD.md`, `docs/SDD.md`
- `docs/IMPLEMENTATION_PLAN.md`
- `docs/TECHNICAL_DECISIONS.md`
- `docs/deployment/README.md` (deployment, env vars, Render/Neon/Fuseki, troubleshooting)
- `docs/API.md` (kontrak endpoint API)
- `docs/USER_GUIDE.md` (panduan pengguna per peran)
- `docs/BLACKBOX_TESTING.md` (blackbox test + screenshot di `docs/screenshots/`)
- `docs/PHASE_01_FOUNDATION.md` s.d. `docs/PHASE_11_DEPLOYMENT.md` (laporan fase)

## Validasi Ontologi

Validasi OWL/SHACL/SPARQL tidak membutuhkan Fuseki:

```bash
./tools/validation/validate.sh   # sintaks, OWL vs Turtle, SHACL, SPARQL (Apache Jena)
./tools/reasoner/run.sh          # konsistensi + inferensi (HermiT)
```
