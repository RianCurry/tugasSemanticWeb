# Laporan Capture Implementasi

- Metode: Playwright + Chromium headless (`/usr/bin/google-chrome-stable`).
- Viewport: 1440x900.
- Base URL: `http://127.0.0.1:8765` (Laravel `php artisan serve`).
- Akun pengujian: `admin@pao.test` (data pengujian lokal).
- Data referensi: person `5265274b-fd11-4746-8bf0-5d6fc2e3bfcd`, document `25fc64e5-3d7c-433d-bdae-95029de46f73`, staff registration `2`.

Hasil: **17/17** berhasil.

| ID | Halaman | Status | URL |
|---|---|---|---|
| UI-01 | Halaman Pencarian Publik | OK | http://127.0.0.1:8765/ |
| UI-02 | Halaman Login | OK | http://127.0.0.1:8765/login |
| UI-03 | Halaman Pendaftaran Petugas | OK | http://127.0.0.1:8765/pendaftaran-petugas |
| UI-04 | Halaman Pendaftaran Berhasil | OK | http://127.0.0.1:8765/pendaftaran-petugas/berhasil |
| UI-05 | Dashboard | OK | http://127.0.0.1:8765/dashboard |
| UI-06 | Halaman Hasil Pencarian | OK | http://127.0.0.1:8765/login |
| UI-07 | Halaman Detail Penduduk | OK | http://127.0.0.1:8765/login |
| UI-08 | Halaman Detail Dokumen | OK | http://127.0.0.1:8765/login |
| UI-09 | Halaman Riwayat Status Dokumen | OK | http://127.0.0.1:8765/login |
| UI-10 | Halaman Sumber Data | OK | http://127.0.0.1:8765/login |
| UI-11 | Halaman Status Sistem | OK | http://127.0.0.1:8765/login |
| UI-12 | Halaman Akun Saya | OK | http://127.0.0.1:8765/login |
| UI-13 | Halaman Administrasi Pengguna | OK | http://127.0.0.1:8765/login |
| UI-14 | Halaman Pendaftaran Petugas (Admin) | OK | http://127.0.0.1:8765/login |
| UI-15 | Halaman Detail Pendaftaran Petugas (Admin) | OK | http://127.0.0.1:8765/login |
| UI-16 | Halaman Audit Log | OK | http://127.0.0.1:8765/login |
| UI-17 | Halaman Ontologi | OK | http://127.0.0.1:8765/login |

## Kendala

- Tidak ada kendala blocking; seluruh halaman berhasil diakses dan di-capture.
- Peringatan sesi DB `pg_sessions` muncul pada log server lokal (tidak memengaruhi render halaman).
- Screenshot diambil dari environment pengujian lokal, bukan produksi.
