# PHASE 1 — Project Foundation (Laporan)

**Status:** SELESAI
**Tanggal:** 2026-12-08
**Fokus:** Fondasi proyek: Git, Laravel, PostgreSQL, konfigurasi, struktur modular, health check.

---

## 1. Implementasi

- Inisialisasi Git repository.
- Scaffold Laravel 12.75.0 (PHP 8.5.12).
- Instalasi Laravel Sanctum + API routing (`routes/api.php`, `php artisan install:api`).
- PostgreSQL 18.4 dijalankan sebagai cluster milik user (port 5432, socket `/tmp`).
  Database `pao` dan `pao_test` dibuat, role aplikasi `pao` dengan hak minimum (owner database).
- Migrasi awal dijalankan di PostgreSQL: `users`, `password_reset_tokens`, `sessions`,
  `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `personal_access_tokens`
  (10 tabel).
- Konfigurasi aplikasi: `APP_NAME`, `APP_URL`, koneksi DB, namespace ontologi, Fuseki, PII HMAC,
  parameter pencarian.
- Struktur modular awal dibuat (`Services/Search`, `Semantic`, `Integration`, `Audit`, `Citizen`,
  `Document`, `System`, `Http/Requests`, `Http/Resources`, `Policies`, `Enums`, `ontology/`).
- Health check: `GET /health`, `GET /api/v1/health`, `GET /api/health`.
- Dokumentasi setup pada `README.md`.

## 2. File Dibuat / Diubah

### Dibuat (kode)
- `app/Services/System/HealthCheckService.php`
- `app/Http/Controllers/HealthController.php`
- `config/pao.php`
- `routes/api.php` (dibuat oleh `install:api`, lalu disesuaikan)
- `config/sanctum.php` (dari `install:api`)
- `database/migrations/2026_12_08_113029_create_personal_access_tokens_table.php` (dari `install:api`)
- `.gitkeep` pada direktori modul dan `ontology/`

### Diubah
- `app/Models/User.php` — menambahkan `HasApiTokens` (+ import relasi untuk fase berikutnya)
- `routes/web.php` — route `/health`
- `.env` — konfigurasi lokal (tidak di-commit)
- `.env.example` — template konfigurasi
- `README.md` — dokumentasi setup

### Scaffold Laravel (dibuat oleh `composer create-project`)
- `app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `storage/`,
  `tests/`, `artisan`, `composer.json`, `composer.lock`, `package.json`, `phpunit.xml`,
  `vite.config.js`, `.gitignore`, `.gitattributes`, `.editorconfig`, dll.

### Dokumen
- `docs/PHASE_01_FOUNDATION.md` (dokumen ini)
- `docs/CHANGELOG.md`

## 3. Keputusan Teknis (ringkas)

- Laravel 12 stabil berjalan pada PHP 8.5.12 (ADR-005 tervalidasi).
- PostgreSQL native cluster milik user (ADR-002/003).
- Sanctum untuk API, session untuk web (ADR-014).
- Prefix API kanonik `/api/v1` + alias `/api` (ADR-009).
- Health check memisahkan status DB dan Fuseki; Fuseki tidak tersedia bukan kegagalan fatal.
- Ekstensi PHP `pgsql`, `pdo_pgsql`, `intl` diaktifkan melalui `/etc/php/conf.d/pgsql.ini`.

## 4. Hasil Pengujian

| Uji | Hasil |
| --- | --- |
| `composer create-project laravel/laravel:^12.0` | Berhasil |
| `php artisan --version` | Laravel Framework 12.75.0 |
| `php artisan install:api` | Berhasil, migration berjalan |
| `php artisan db:show` | PostgreSQL 18.4, DB `pao`, 10 tabel |
| `php artisan test` | 2 passed (2 assertions) |
| `GET /health` | HTTP 200; `database=ok`, `fuseki=unavailable` |
| `GET /api/v1/health` | HTTP 200; `database=ok`, `fuseki=unavailable` |
| `php -m` | `pgsql`, `pdo_pgsql`, `intl` aktif |

## 5. Known Issues / Batasan

1. Apache Jena Fuseki belum dipasang/berjalan — status `unavailable` (sesuai rencana, PHASE 7).
2. Cluster PostgreSQL bersifat manual (bukan systemd service); harus di-start dengan `pg_ctl`.
3. Aktivasi ekstensi PHP dilakukan di level sistem (`/etc/php/conf.d/pgsql.ini`); mesin lain
   perlu langkah yang sama.
4. Belum ada `.env.testing`/database uji terpisah; test DB `pao_test` sudah disiapkan.
5. Git repository diinisialisasi tetapi **belum di-commit** (sesuai aturan: commit hanya bila
   diminta eksplisit).
6. Official data adapter masih berupa rencana (PHASE 5/7).

## 6. Acceptance Criteria

| Kriteria | Status |
| --- | --- |
| Aplikasi dapat dijalankan | Terpenuhi (`php artisan serve`) |
| Database dapat terkoneksi | Terpenuhi (PostgreSQL 18.4, migrasi sukses) |
| Konfigurasi terdokumentasi | Terpenuhi (`README.md`, `.env.example`, `config/pao.php`) |
| Health check tersedia | Terpenuhi (`/health`, `/api/v1/health`) |
| Struktur modular tersedia | Terpenuhi |

## 7. Langkah Berikutnya

PHASE 2 — Database Development: 19 migration sesuai Finalisasi ERD, model Eloquent, relasi,
factory, seeder sintetis, constraint/index, dan uji integritas.
