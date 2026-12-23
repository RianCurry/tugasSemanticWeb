# Inventarisasi Halaman Antarmuka

| No. | ID | Nama Halaman | Route | Aktor | Fungsi | Status Implementasi |
|---:|---|---|---|---|---|---|
| 1 | UI-01 | Halaman Pencarian Publik | `GET /` | Publik | Pintu masuk layanan; form pencarian informasi kependudukan publik (minimal 2 atribut). | Ada |
| 2 | UI-02 | Halaman Login | `GET /login` | Tamu | Autentikasi petugas/admin untuk masuk ke sistem. | Ada |
| 3 | UI-03 | Halaman Pendaftaran Petugas | `GET /pendaftaran-petugas` | Tamu | Form pengajuan pendaftaran akun petugas baru. | Ada |
| 4 | UI-04 | Halaman Pendaftaran Berhasil | `GET /pendaftaran-petugas/berhasil` | Tamu | Konfirmasi pengajuan pendaftaran diterima dan menunggu verifikasi. | Ada |
| 5 | UI-05 | Dashboard | `GET /dashboard` | Pengguna terautentikasi | Ringkasan statistik pencarian, status layanan, sumber data, aktivitas terbaru. | Ada |
| 6 | UI-06 | Halaman Hasil Pencarian | `POST /search` | Publik / Petugas | Menampilkan status kecocokan, kandidat, dan dokumen terkait secara tersamarkan. | Ada |
| 7 | UI-07 | Halaman Detail Penduduk | `GET /citizens/{reference}` | Petugas (search-citizens) | Profil penduduk tersamarkan, hubungan keluarga, identitas, dokumen terkait. | Ada |
| 8 | UI-08 | Halaman Detail Dokumen | `GET /documents/{document}` | Petugas (DocumentPolicy) | Klasifikasi, status terkini, provenance, dan subjek dokumen. | Ada |
| 9 | UI-09 | Halaman Riwayat Status Dokumen | `GET /documents/{document}/history` | Petugas (DocumentPolicy) | Jejak perubahan status dokumen secara kronologis. | Ada |
| 10 | UI-10 | Halaman Sumber Data | `GET /sources` | Pengguna terautentikasi | Daftar sumber data, provenance, dan status sinkronisasi. | Ada |
| 11 | UI-11 | Halaman Status Sistem | `GET /status` | Pengguna terautentikasi | Status PostgreSQL, Fuseki, dan informasi aplikasi. | Ada |
| 12 | UI-12 | Halaman Akun Saya | `GET /account` | Pengguna terautentikasi | Profil akun, peran, dan ringkasan hak akses. | Ada |
| 13 | UI-13 | Halaman Administrasi Pengguna | `GET /admin/users` | Administrator | Daftar akun pengguna dan peran. | Ada |
| 14 | UI-14 | Halaman Pendaftaran Petugas (Admin) | `GET /admin/staff-registrations` | Administrator | Daftar pengajuan pendaftaran petugas untuk verifikasi. | Ada |
| 15 | UI-15 | Halaman Detail Pendaftaran Petugas (Admin) | `GET /admin/staff-registrations/{id}` | Administrator | Detail pengajuan dan tindakan setujui/tolak pendaftaran petugas. | Ada |
| 16 | UI-16 | Halaman Audit Log | `GET /admin/audit-logs` | Administrator (view-audit-logs) | Ringkasan dan jejak pencarian tanpa nilai identitas mentah. | Ada |
| 17 | UI-17 | Halaman Ontologi | `GET /admin/ontology` | Administrator (view-ontology) | Metadata dan artefak ontologi PAO. | Ada |

Total halaman: **17** (mockup = implementasi = 17).

## Catatan Audit

- Sumber audit: `routes/web.php`, controller `app/Http/Controllers/Web/*` & `Auth/*`, dan seluruh view `resources/views/*.blade.php`.
- Halaman yang tidak dihitung sebagai halaman antarmuka terpisah: endpoint JSON `/health`, aksi POST/PATCH (`login.store`, `logout`, `search.perform`, approve/reject pendaftaran), dan komponen parsial (`layouts/app`, `partials/pagination`).
- `welcome.blade.php` ada di repo namun route `/` saat ini merender `search.index` (halaman pencarian publik); inventarisasi memakai perilaku route aktual.
- Halaman detail pendaftaran petugas (`admin/staff-registrations/{id}`) disertakan karena memiliki route GET + view sendiri dan dipakai pada alur verifikasi admin.
- Screenshot implementasi diambil dari aplikasi lokal yang berjalan (`php artisan serve`) dengan data pengujian lokal; tidak ada data produksi/PII nyata.
