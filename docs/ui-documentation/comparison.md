# Perbandingan Mockup dan Implementasi

| No. | ID | Nama Halaman | Route | Screenshot Mockup | Screenshot Implementasi | Status |
|---:|---|---|---|---|---|---|
| 1 | UI-01 | Halaman Pencarian Publik | `GET /` | `mockups/screenshots/UI-01-mockup.png` | `implementation/screenshots/UI-01-implementation.png` | Sesuai (pasangan 1:1) |
| 2 | UI-02 | Halaman Login | `GET /login` | `mockups/screenshots/UI-02-mockup.png` | `implementation/screenshots/UI-02-implementation.png` | Sesuai (pasangan 1:1) |
| 3 | UI-03 | Halaman Pendaftaran Petugas | `GET /pendaftaran-petugas` | `mockups/screenshots/UI-03-mockup.png` | `implementation/screenshots/UI-03-implementation.png` | Sesuai (pasangan 1:1) |
| 4 | UI-04 | Halaman Pendaftaran Berhasil | `GET /pendaftaran-petugas/berhasil` | `mockups/screenshots/UI-04-mockup.png` | `implementation/screenshots/UI-04-implementation.png` | Sesuai (pasangan 1:1) |
| 5 | UI-05 | Dashboard | `GET /dashboard` | `mockups/screenshots/UI-05-mockup.png` | `implementation/screenshots/UI-05-implementation.png` | Sesuai (pasangan 1:1) |
| 6 | UI-06 | Halaman Hasil Pencarian | `POST /search` | `mockups/screenshots/UI-06-mockup.png` | `implementation/screenshots/UI-06-implementation.png` | Sesuai (pasangan 1:1) |
| 7 | UI-07 | Halaman Detail Penduduk | `GET /citizens/{reference}` | `mockups/screenshots/UI-07-mockup.png` | `implementation/screenshots/UI-07-implementation.png` | Sesuai (pasangan 1:1) |
| 8 | UI-08 | Halaman Detail Dokumen | `GET /documents/{document}` | `mockups/screenshots/UI-08-mockup.png` | `implementation/screenshots/UI-08-implementation.png` | Sesuai (pasangan 1:1) |
| 9 | UI-09 | Halaman Riwayat Status Dokumen | `GET /documents/{document}/history` | `mockups/screenshots/UI-09-mockup.png` | `implementation/screenshots/UI-09-implementation.png` | Sesuai (pasangan 1:1) |
| 10 | UI-10 | Halaman Sumber Data | `GET /sources` | `mockups/screenshots/UI-10-mockup.png` | `implementation/screenshots/UI-10-implementation.png` | Sesuai (pasangan 1:1) |
| 11 | UI-11 | Halaman Status Sistem | `GET /status` | `mockups/screenshots/UI-11-mockup.png` | `implementation/screenshots/UI-11-implementation.png` | Sesuai (pasangan 1:1) |
| 12 | UI-12 | Halaman Akun Saya | `GET /account` | `mockups/screenshots/UI-12-mockup.png` | `implementation/screenshots/UI-12-implementation.png` | Sesuai (pasangan 1:1) |
| 13 | UI-13 | Halaman Administrasi Pengguna | `GET /admin/users` | `mockups/screenshots/UI-13-mockup.png` | `implementation/screenshots/UI-13-implementation.png` | Sesuai (pasangan 1:1) |
| 14 | UI-14 | Halaman Pendaftaran Petugas (Admin) | `GET /admin/staff-registrations` | `mockups/screenshots/UI-14-mockup.png` | `implementation/screenshots/UI-14-implementation.png` | Sesuai (pasangan 1:1) |
| 15 | UI-15 | Halaman Detail Pendaftaran Petugas (Admin) | `GET /admin/staff-registrations/{id}` | `mockups/screenshots/UI-15-mockup.png` | `implementation/screenshots/UI-15-implementation.png` | Sesuai (pasangan 1:1) |
| 16 | UI-16 | Halaman Audit Log | `GET /admin/audit-logs` | `mockups/screenshots/UI-16-mockup.png` | `implementation/screenshots/UI-16-implementation.png` | Sesuai (pasangan 1:1) |
| 17 | UI-17 | Halaman Ontologi | `GET /admin/ontology` | `mockups/screenshots/UI-17-mockup.png` | `implementation/screenshots/UI-17-implementation.png` | Sesuai (pasangan 1:1) |

## Hasil Pemeriksaan

- Jumlah mockup = jumlah implementasi = 17.
- Setiap ID memiliki pasangan mockup dan implementasi.
- Nama halaman, route, dan aktor mengikuti inventarisasi route/view aktual.
- Perbedaan visual minor mungkin ada (data runtime, status Fuseki/DB, timestamp) karena implementasi diambil dari aplikasi berjalan.
