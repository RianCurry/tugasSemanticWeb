# 01 — Audit Proyek (Deployment)

Tanggal audit: 2026-12-20 (berdasarkan pemeriksaan lokal repository)

## Ringkasan
PAO Semantic adalah aplikasi Laravel 12 (PHP 8.5 lokal) untuk pencarian informasi administrasi kependudukan berbasis PostgreSQL + lapisan semantik Apache Jena Fuseki (RDF/OWL/SPARQL/SHACL). Audit ini fokus pada kesiapan deployment gratis dan risiko operasional.

## 1. Identitas & Stack Aktual
- Backend: Laravel `laravel/framework ^12.0` (`composer.json`), versi terpasang lokal `Laravel Framework 12.75.0`.
- PHP: `^8.2` (composer), lingkungan lokal `PHP 8.5.12`.
- Auth/API: `laravel/sanctum ^4.0`.
- Frontend: Blade + Vite 7 + Tailwind 4 (`package.json`, `vite.config.js`).
- DB operasional: PostgreSQL (`config/database.php` default env `DB_CONNECTION=pgsql`; migrasi 15 file).
- Semantik: Apache Jena Fuseki internal (`config/pao.php`, `app/Services/Semantic/FusekiClient.php`), ontologi di `ontology/`, tool validasi/reasoner di `tools/validation` dan `tools/reasoner`.
- Test: PHPUnit (`phpunit.xml`), test feature/unit tersedia.

## 2. Konfigurasi Environment (Aktual)
Sumber: `.env.example`, `config/pao.php`.
- App: `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`.
- DB: `DB_CONNECTION/DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD`, `DB_SSLMODE` didukung (`config/database.php`).
- Session/queue/cache: default `database` (butuh tabel migrasi; sudah ada).
- Fuseki: `FUSEKI_BASE_URL`, `FUSEKI_DATASET`, `FUSEKI_QUERY_PATH`, `FUSEKI_UPDATE_PATH`, `FUSEKI_USERNAME`, `FUSEKI_PASSWORD`, `FUSEKI_TIMEOUT`.
- PII: `PII_HMAC_KEY` (wajib terpisah dari APP_KEY; digunakan fingerprint/HMAC).
- Auth/search/rate-limit: `SANCTUM_TOKEN_EXPIRATION`, `AUTH_LOGIN_MAX_ATTEMPTS`, `SEARCH_*`.
- Demo/admin bootstrap: `PAO_DEMO_PASSWORD`, `PAO_SUPER_ADMIN_*` (server-only, jangan default produksi).

## 3. Dependency Sistem / Ekstensi PHP
Dari audit lokal (`php -m`): `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `curl`, `intl`, `xml`, `zip` tersedia.
Ekstensi yang perlu ada di image production: `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `curl`, `intl`, `zip`, `xml`, `fileinfo` (umum Laravel), `bcmath` (aman), `opcache` (disarankan).

## 4. Komponen Runtime
- Web Laravel: HTTP routes web+API (`routes/web.php`, `routes/api.php`), health endpoint `/health` dan `/api/v1/health`.
- PostgreSQL: sumber kebenaran operasional (persons, identities, documents, audit, sessions, jobs, cache, tokens).
- Fuseki: endpoint internal SPARQL query/update; digunakan untuk publish/sync RDF dan verifikasi. Jika tidak tersedia, `HealthCheckService` menandai `unavailable` tetapi status aplikasi utama tetap `ok` bila DB ok (degradasi terkontrol).
- Queue: default `database`; tidak ada job custom/ShouldQueue terdeteksi (`rg dispatch/ShouldQueue` kosong), tapi tabel jobs ada. Scheduler: hanya command `inspire` bawaan.
- Storage/file upload: tidak ada alur upload file pengguna terdeteksi; storage lokal standar.

## 5. Temuan Kesiapan Deployment
### Siap / Positif
- `.gitignore` sudah mengabaikan `.env`, vendor, node_modules, build, storage keys/backups/fuseki, target tools.
- `.env.example` tersedia dan relatif lengkap.
- Koneksi PostgreSQL mendukung `DB_SSLMODE`.
- Health check memisahkan status DB dan Fuseki; Fuseki down tidak memalsukan status aktif.
- Ada mekanisme bootstrap super admin via command/env (`PAO_SUPER_ADMIN_*`) dan seeder demo dibatasi `local/testing`.
- Route admin dilindungi middleware `auth`, `active`, policy/gate/role.

### Gap Deployment (harus ditangani)
- Tidak ada `Dockerfile`, `.dockerignore`, `render.yaml`, atau workflow CI/CD.
- Tidak ada konfigurasi trusted proxies; di balik reverse proxy hosting HTTPS bisa salah terdeteksi (scheme/secure cookie).
- `public/build` tidak ada di repo (asset perlu dibangun saat deploy).
- Session/cache/queue memakai database: perlu migrasi dijalankan saat deploy.
- Fuseki butuh Java + persistent storage; free hosting umumnya ephemeral (risiko data graph hilang/restart). Fuseki juga harus tetap internal (jangan publik tanpa auth).
- Tidak ada mekanisme otomatis publish RDF setelah deploy kecuali command manual.

## 6. Risiko Keamanan / Operasional
- Kredensial/secret tidak boleh masuk repo; `.env` lokal ada tapi di-ignore (tidak tracked).
- `PII_HMAC_KEY` wajib di production; jika kosong fingerprint PII tidak aman/konsisten.
- Endpoint SPARQL Fuseki jangan diekspos publik; Laravel harus jadi gateway.
- Jangan gunakan data kependudukan asli untuk demo publik; gunakan data sintetis.
- Free tier: sleep/cold start, batas RAM/CPU/storage, DB bisa expire (Render Postgres free 30 hari; perlu verifikasi saat deploy).

## 7. Keputusan Audit
- Laravel + PostgreSQL dapat di-deploy gratis dengan kombinasi layanan free (dengan batasan).
- Fuseki kemungkinan **tidak stabil/gratis persisten** pada free tier umum; perlu arsitektur demo: Laravel+Postgres tetap online, Fuseki opsional/terpisah dengan status jujur.
- Tidak ada perubahan arsitektur fungsional yang dibutuhkan; yang dibutuhkan adalah packaging deployment, env hardening, dan dokumentasi.
