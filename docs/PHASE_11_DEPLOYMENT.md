# PHASE 11 — Deployment & Documentation

**Status:** DONE
**Tanggal:** 2026-12-11
**Cakupan:** panduan deployment native (tanpa Docker), konfigurasi produksi, backup/restore,
logging, dokumentasi API/pengguna/teknis, dan finalisasi changelog.

---

## 1. Tujuan

Menutup siklus implementasi dengan artefak operasional yang memungkinkan aplikasi dijalankan
ulang dari dokumentasi di lingkungan bersih, tanpa ketergantungan Docker.

Deliverable:

1. `docs/DEPLOYMENT.md` — panduan deployment native end-to-end.
2. `docs/API.md` — kontrak endpoint API.
3. `docs/USER_GUIDE.md` — panduan penggunaan per peran.
4. `tools/backup/backup-db.sh` dan `tools/backup/restore-db.sh`.
5. `.env.example`/README diperbarui untuk produksi.
6. CHANGELOG/plan/status proyek diperbarui.

---

## 2. Topologi Deployment (Native)

```
Browser
  -> Reverse proxy HTTPS (Nginx/Caddy) [disarankan produksi]
    -> Laravel (PHP-FPM / artisan serve untuk dev)
      -> PostgreSQL 127.0.0.1:5432 (data operasional, PII terenkripsi)
      -> Apache Jena Fuseki 127.0.0.1:3030 (RDF pseudonim, internal only)
```

Prinsip:
- PostgreSQL adalah sumber kebenaran operasional.
- Fuseki internal-only; tidak diekspos publik.
- RDF hanya berisi referensi pseudonim (tanpa PII).
- Fuseki down tidak mematikan pencarian dasar (FT-09).

---

## 3. Konfigurasi Produksi

Perubahan/dokumen konfigurasi:

- `.env.example` ditambah panduan produksi (APP_DEBUG false, SESSION_SECURE_COOKIE, LOG_CHANNEL
  daily) dan komentar bahaya `PAO_DEMO_PASSWORD`.
- `config/pao.php` tetap menjadi sumber konfigurasi ontologi/Fuseki/PII/search/rate limit.
- Secret penting: `APP_KEY` (Laravel) dan `PII_HMAC_KEY` (fingerprint PII/audit) wajib berbeda.

Checklist produksi ada di `docs/DEPLOYMENT.md` §12.

---

## 4. Backup & Restore

Script:

| Script | Fungsi |
| --- | --- |
| `tools/backup/backup-db.sh [out_dir]` | `pg_dump -Fc` ke `storage/backups/postgres/` |
| `tools/backup/restore-db.sh <dump> [--create]` | `pg_restore --clean --if-exists` |

Karakteristik:
- Membaca kredensial dari `.env` (tidak hardcode).
- Output dump berisi data operasional (termasuk PII terenkripsi) sehingga harus disimpan aman.
- Dataset Fuseki/TDB2 dapat direbuild: `pao:semantic-sync --verify`. Backup fisik TDB2 dilakukan
  saat Fuseki berhenti.

`/storage/backups` ditambahkan ke `.gitignore`.

---

## 5. Logging & Observability

- Aplikasi: `storage/logs/laravel.log` (atau `daily` via `LOG_CHANNEL`).
- Fuseki: `storage/logs/fuseki.log`.
- Audit pencarian: tabel `search_audit_logs` (fingerprint HMAC, tanpa nilai identitas mentah).
- Health: `GET /health`, `GET /api/v1/health` memeriksa DB dan Fuseki.

---

## 6. Dokumentasi

| Dokumen | Isi |
| --- | --- |
| `README.md` | ringkasan proyek, setup cepat, pointer dokumen |
| `docs/DEPLOYMENT.md` | deployment native, produksi, backup, logging, checklist |
| `docs/API.md` | endpoint, auth, request/response, error, contoh cURL |
| `docs/USER_GUIDE.md` | alur penggunaan per peran |
| `docs/TECHNICAL_DECISIONS.md` | ADR-001 s.d. ADR-019 |
| `docs/CHANGELOG.md` | riwayat perubahan per fase |
| `docs/PHASE_01..11_*.md` | laporan fase |

---

## 7. Known Issues / Batasan Operasional

- Tidak ada konfigurasi Docker/Compose (keputusan native; Docker opsional masa depan).
- Tidak ada CI pipeline dalam repo; verifikasi dilakukan lewat perintah `php artisan test`, Pint,
  dan tool Jena/HermiT.
- Akun produksi harus dibuat manual; seeder demo hanya untuk local/testing.
- Fuseki tanpa autentikasi aplikasi-level selain binding localhost; jika dipindah host, wajib
  jaringan privat + auth/reverse proxy.
- Backup belum terjadwal otomatis (cron/systemd timer) — script disediakan, penjadwalan
  diserahkan ke lingkungan deploy.

---

## 8. Acceptance

| Kriteria PHASE 11 | Status |
| --- | --- |
| Panduan deployment native tanpa Docker | TERPENUHI (`docs/DEPLOYMENT.md`) |
| Konfigurasi produksi terdokumentasi | TERPENUHI (`.env.example`, deployment checklist) |
| Backup/restore terdokumentasi dan disediakan | TERPENUHI (`tools/backup/*`) |
| Logging/health terdokumentasi | TERPENUHI |
| Dokumentasi API/user/teknis | TERPENUHI (`docs/API.md`, `docs/USER_GUIDE.md`) |
| CHANGELOG diperbarui | TERPENUHI |
| Aplikasi dapat dijalankan ulang dari dokumentasi | TERPENUHI (prosedur end-to-end) |

**PHASE 11 selesai.**
