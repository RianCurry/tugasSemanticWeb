# 13 — Laporan Deployment (Akademik)

## A. Tujuan Deployment
Menyiapkan aplikasi PAO Semantic agar dapat diakses melalui internet untuk kebutuhan demonstrasi/pengujian akademik dengan biaya Rp0, tanpa melemahkan kontrol keamanan dan tanpa menggunakan data kependudukan asli.

## B. Arsitektur Deployment
- Aplikasi: Laravel 12 (PHP 8.2 runtime container) + Blade/Vite.
- Database: PostgreSQL (target Neon Free).
- Semantic layer: Apache Jena Fuseki (RDF/OWL/SPARQL/SHACL) sebagai komponen opsional; target utama mode jujur bila tidak tersedia.
- Hosting target: Render Web Service Docker (free).
- Repository: GitHub (belum di-push dari environment ini).

## C. Tahapan Deployment
1. Audit proyek (dependency, env, DB, Fuseki, auth, routes).
2. Evaluasi hosting gratis (Render/Neon/Fuseki).
3. Penyiapan artefak deployment: Dockerfile, nginx, entrypoint, `.dockerignore`, `render.yaml`.
4. Hardening config: trusted proxies, env contoh produksi.
5. Dokumentasi deployment/operasi.
6. Pengujian lokal terbatas (unit test). Pengujian URL publik tertunda karena belum ada deployment aktual.

## D. Konfigurasi Sistem
Konfigurasi dilakukan via environment variables (lihat `09-environment-variables.md`). Secret (`APP_KEY`, `DB_PASSWORD`, `PII_HMAC_KEY`, kredensial Fuseki/admin bootstrap) tidak disimpan di repo.

## E. Hasil Deployment
- URL aplikasi: **belum tersedia**.
- Laravel Docker build artefak: siap di repo.
- PostgreSQL publik: belum dibuat.
- Fuseki publik: belum dideploy; direkomendasikan opsional/non-persisten.

## F. Pengujian Aplikasi Online
Belum ada pengujian URL publik. Pengujian lokal: unit test PASS (12 tests). Lihat `03-online-testing.md`.

## G. Keterbatasan Hosting Gratis
- Render free: sleep 15 menit idle, cold start, RAM 512MB, filesystem ephemeral, no persistent disk.
- Neon free: 1GB/project, 100 CU-hours/project/bulan, 5GB egress/project/bulan, scale-to-zero.
- Fuseki pada free container: tidak persisten; risiko data graph hilang saat restart.
- Tidak cocok untuk data produksi/kependudukan asli.

## H. Kesimpulan
Persiapan deployment gratis telah dibuat di repository (audit, evaluasi, Docker, config, dokumentasi). Namun **deployment publik belum dapat dinyatakan berhasil** karena belum ada push GitHub + provisioning Render/Neon + URL publik yang diuji. Langkah berikutnya membutuhkan aksi manual pengguna (akun/login/provider dashboard).
