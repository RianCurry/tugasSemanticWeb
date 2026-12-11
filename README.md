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

Docker tidak diaktifkan pada lingkungan ini, sehingga PostgreSQL dijalankan sebagai cluster
milik user. Contoh:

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
| `FUSEKI_BASE_URL` | URL internal Fuseki (jangan diekspos publik) |
| `FUSEKI_DATASET` | Nama dataset Fuseki (default `pao`) |
| `PII_HMAC_KEY` | Secret HMAC untuk fingerprint PII/audit (terpisah dari `APP_KEY`) |
| `SEARCH_MIN_ATTRIBUTES` | Minimal atribut pencarian (default 2) |
| `SEARCH_PER_PAGE` | Ukuran halaman hasil pencarian (default 15) |
| `SEARCH_MAX_PER_PAGE` | Batas maksimum `per_page` (default 50) |
| `SEARCH_RATE_PER_MINUTE` | Batas request pencarian per user/IP (default 30) |
| `SANCTUM_TOKEN_EXPIRATION` | Masa berlaku token API dalam menit (default 1440) |
| `AUTH_LOGIN_MAX_ATTEMPTS` | Batas percobaan login per email+IP (default 5) |
| `API_RATE_PER_MINUTE` | Batas request API per user/IP (default 60) |
| `PAO_DEMO_PASSWORD` | Password akun demo local/testing (default `password`) |

## Autentikasi & Role

Web memakai session, API memakai token Sanctum. Endpoint kanonik `/api/v1/auth/*`.

| Method | Endpoint | Akses |
| --- | --- | --- |
| POST | `/login` | Form login web |
| POST | `/logout` | Web terautentikasi |
| POST | `/api/v1/auth/login` | Publik (rate limited) |
| GET | `/api/v1/auth/me` | Token/session |
| POST | `/api/v1/auth/logout` | Token/session |
| GET | `/api/v1/admin/users` | `administrator` |

Role: `administrator`, `operator`, `data_manager`, `researcher`. Akun demo lokal
(`php artisan migrate --seed`) memakai email `admin@pao.test`, `operator@pao.test`,
`data@pao.test`, `researcher@pao.test` dengan password `PAO_DEMO_PASSWORD`.

## Halaman Web

Frontend Blade terdiri dari 14 halaman: landing, login, dashboard, form & hasil pencarian,
detail penduduk, detail & riwayat dokumen, sumber data, status sistem, akun, administrasi
pengguna, audit log, dan ontologi. Navigasi dan akses mengikuti gate/policy yang sama dengan API
(`search-citizens`, `access-admin`, `view-audit-logs`, `view-ontology`, `DocumentPolicy`).

Alur utama: login → `/search` → hasil → detail penduduk → detail/riwayat dokumen. Nomor identitas
dan referensi penduduk selalu disamarkan; dashboard hanya menampilkan statistik agregat.
Styling memakai layout bersama dengan CSS inline sehingga halaman dapat dirender tanpa
`npm run build`. Rincian: `docs/PHASE_09_FRONTEND.md`.

## Pencarian Warga

`POST /api/v1/search/citizens` (alias `/api/search/citizens`) menerima minimal dua atribut:
`full_name`, `birth_date`, `mother_name`, `identity_number`. Nama ibu dicocokkan melalui relasi
`MOTHER` aktif, nomor identitas melalui fingerprint HMAC. Hasil diklasifikasikan sebagai
`exact_match`, `strong_match`, `ambiguous_match`, atau `no_match`, dipaginasi, dan setiap
pencarian dicatat di `search_audit_logs` (tanpa PII mentah). Akses: `administrator`, `operator`.

Saat Fuseki tersedia, setiap kandidat diperkaya dengan dokumen semantik (kategori, tipe, status,
provenance). Bila Fuseki mati/tidak dikonfigurasi, pencarian tetap berjalan dan respons memuat
`semantic.status = unavailable` (FT-09).

## Informasi Dokumen

| Method | Endpoint | Akses |
| --- | --- | --- |
| GET | `/api/v1/documents/{id}` | `administrator`, `operator` |
| GET | `/api/v1/documents/{id}/history` | `administrator`, `operator` |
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

## Dokumentasi

- `docs/PRD.md`, `docs/SDD.md`
- `docs/IMPLEMENTATION_PLAN.md`
- `docs/TECHNICAL_DECISIONS.md`
- `docs/DEPLOYMENT.md` (deployment native, backup, logging, checklist produksi)
- `docs/API.md` (kontrak endpoint API)
- `docs/USER_GUIDE.md` (panduan pengguna per peran)
- `docs/PHASE_01_FOUNDATION.md` s.d. `docs/PHASE_11_DEPLOYMENT.md` (laporan fase)

## Validasi Ontologi

Validasi OWL/SHACL/SPARQL tidak membutuhkan Fuseki:

```bash
./tools/validation/validate.sh   # sintaks, OWL vs Turtle, SHACL, SPARQL (Apache Jena)
./tools/reasoner/run.sh          # konsistensi + inferensi (HermiT)
```
