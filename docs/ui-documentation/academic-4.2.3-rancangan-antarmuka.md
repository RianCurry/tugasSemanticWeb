# 4.2.3 Rancangan Antarmuka

Bagian ini menampilkan rancangan antarmuka (mockup) aplikasi PAO Semantic. Mockup menggambarkan desain sebelum/acu penerapan dan disusun berdasarkan halaman yang diimplementasikan pada aplikasi.

## Gambar 4.10 Mockup Halaman Pencarian Publik

- ID: `UI-01`
- Route: `GET /`
- Aktor: Publik
- Fungsi: Pintu masuk layanan; form pencarian informasi kependudukan publik (minimal 2 atribut).

![Gambar 4.10 Mockup Halaman Pencarian Publik](mockups/screenshots/UI-01-mockup.png)

Gambar 4.10 menampilkan rancangan antarmuka halaman pencarian publik yang digunakan untuk pintu masuk layanan; form pencarian informasi kependudukan publik (minimal 2 atribut).

## Gambar 4.11 Mockup Halaman Login

- ID: `UI-02`
- Route: `GET /login`
- Aktor: Tamu
- Fungsi: Autentikasi petugas/admin untuk masuk ke sistem.

![Gambar 4.11 Mockup Halaman Login](mockups/screenshots/UI-02-mockup.png)

Gambar 4.11 menampilkan rancangan antarmuka halaman login yang digunakan untuk autentikasi petugas/admin untuk masuk ke sistem.

## Gambar 4.12 Mockup Halaman Pendaftaran Petugas

- ID: `UI-03`
- Route: `GET /pendaftaran-petugas`
- Aktor: Tamu
- Fungsi: Form pengajuan pendaftaran akun petugas baru.

![Gambar 4.12 Mockup Halaman Pendaftaran Petugas](mockups/screenshots/UI-03-mockup.png)

Gambar 4.12 menampilkan rancangan antarmuka halaman pendaftaran petugas yang digunakan untuk form pengajuan pendaftaran akun petugas baru.

## Gambar 4.13 Mockup Halaman Pendaftaran Berhasil

- ID: `UI-04`
- Route: `GET /pendaftaran-petugas/berhasil`
- Aktor: Tamu
- Fungsi: Konfirmasi pengajuan pendaftaran diterima dan menunggu verifikasi.

![Gambar 4.13 Mockup Halaman Pendaftaran Berhasil](mockups/screenshots/UI-04-mockup.png)

Gambar 4.13 menampilkan rancangan antarmuka halaman pendaftaran berhasil yang digunakan untuk konfirmasi pengajuan pendaftaran diterima dan menunggu verifikasi.

## Gambar 4.14 Mockup Dashboard

- ID: `UI-05`
- Route: `GET /dashboard`
- Aktor: Pengguna terautentikasi
- Fungsi: Ringkasan statistik pencarian, status layanan, sumber data, aktivitas terbaru.

![Gambar 4.14 Mockup Dashboard](mockups/screenshots/UI-05-mockup.png)

Gambar 4.14 menampilkan rancangan antarmuka dashboard yang digunakan untuk ringkasan statistik pencarian, status layanan, sumber data, aktivitas terbaru.

## Gambar 4.15 Mockup Halaman Hasil Pencarian

- ID: `UI-06`
- Route: `POST /search`
- Aktor: Publik / Petugas
- Fungsi: Menampilkan status kecocokan, kandidat, dan dokumen terkait secara tersamarkan.

![Gambar 4.15 Mockup Halaman Hasil Pencarian](mockups/screenshots/UI-06-mockup.png)

Gambar 4.15 menampilkan rancangan antarmuka halaman hasil pencarian yang digunakan untuk menampilkan status kecocokan, kandidat, dan dokumen terkait secara tersamarkan.

## Gambar 4.16 Mockup Halaman Detail Penduduk

- ID: `UI-07`
- Route: `GET /citizens/{reference}`
- Aktor: Petugas (search-citizens)
- Fungsi: Profil penduduk tersamarkan, hubungan keluarga, identitas, dokumen terkait.

![Gambar 4.16 Mockup Halaman Detail Penduduk](mockups/screenshots/UI-07-mockup.png)

Gambar 4.16 menampilkan rancangan antarmuka halaman detail penduduk yang digunakan untuk profil penduduk tersamarkan, hubungan keluarga, identitas, dokumen terkait.

## Gambar 4.17 Mockup Halaman Detail Dokumen

- ID: `UI-08`
- Route: `GET /documents/{document}`
- Aktor: Petugas (DocumentPolicy)
- Fungsi: Klasifikasi, status terkini, provenance, dan subjek dokumen.

![Gambar 4.17 Mockup Halaman Detail Dokumen](mockups/screenshots/UI-08-mockup.png)

Gambar 4.17 menampilkan rancangan antarmuka halaman detail dokumen yang digunakan untuk klasifikasi, status terkini, provenance, dan subjek dokumen.

## Gambar 4.18 Mockup Halaman Riwayat Status Dokumen

- ID: `UI-09`
- Route: `GET /documents/{document}/history`
- Aktor: Petugas (DocumentPolicy)
- Fungsi: Jejak perubahan status dokumen secara kronologis.

![Gambar 4.18 Mockup Halaman Riwayat Status Dokumen](mockups/screenshots/UI-09-mockup.png)

Gambar 4.18 menampilkan rancangan antarmuka halaman riwayat status dokumen yang digunakan untuk jejak perubahan status dokumen secara kronologis.

## Gambar 4.19 Mockup Halaman Sumber Data

- ID: `UI-10`
- Route: `GET /sources`
- Aktor: Pengguna terautentikasi
- Fungsi: Daftar sumber data, provenance, dan status sinkronisasi.

![Gambar 4.19 Mockup Halaman Sumber Data](mockups/screenshots/UI-10-mockup.png)

Gambar 4.19 menampilkan rancangan antarmuka halaman sumber data yang digunakan untuk daftar sumber data, provenance, dan status sinkronisasi.

## Gambar 4.20 Mockup Halaman Status Sistem

- ID: `UI-11`
- Route: `GET /status`
- Aktor: Pengguna terautentikasi
- Fungsi: Status PostgreSQL, Fuseki, dan informasi aplikasi.

![Gambar 4.20 Mockup Halaman Status Sistem](mockups/screenshots/UI-11-mockup.png)

Gambar 4.20 menampilkan rancangan antarmuka halaman status sistem yang digunakan untuk status PostgreSQL, Fuseki, dan informasi aplikasi.

## Gambar 4.21 Mockup Halaman Akun Saya

- ID: `UI-12`
- Route: `GET /account`
- Aktor: Pengguna terautentikasi
- Fungsi: Profil akun, peran, dan ringkasan hak akses.

![Gambar 4.21 Mockup Halaman Akun Saya](mockups/screenshots/UI-12-mockup.png)

Gambar 4.21 menampilkan rancangan antarmuka halaman akun saya yang digunakan untuk profil akun, peran, dan ringkasan hak akses.

## Gambar 4.22 Mockup Halaman Administrasi Pengguna

- ID: `UI-13`
- Route: `GET /admin/users`
- Aktor: Administrator
- Fungsi: Daftar akun pengguna dan peran.

![Gambar 4.22 Mockup Halaman Administrasi Pengguna](mockups/screenshots/UI-13-mockup.png)

Gambar 4.22 menampilkan rancangan antarmuka halaman administrasi pengguna yang digunakan untuk daftar akun pengguna dan peran.

## Gambar 4.23 Mockup Halaman Pendaftaran Petugas (Admin)

- ID: `UI-14`
- Route: `GET /admin/staff-registrations`
- Aktor: Administrator
- Fungsi: Daftar pengajuan pendaftaran petugas untuk verifikasi.

![Gambar 4.23 Mockup Halaman Pendaftaran Petugas (Admin)](mockups/screenshots/UI-14-mockup.png)

Gambar 4.23 menampilkan rancangan antarmuka halaman pendaftaran petugas (admin) yang digunakan untuk daftar pengajuan pendaftaran petugas untuk verifikasi.

## Gambar 4.24 Mockup Halaman Detail Pendaftaran Petugas (Admin)

- ID: `UI-15`
- Route: `GET /admin/staff-registrations/{id}`
- Aktor: Administrator
- Fungsi: Detail pengajuan dan tindakan setujui/tolak pendaftaran petugas.

![Gambar 4.24 Mockup Halaman Detail Pendaftaran Petugas (Admin)](mockups/screenshots/UI-15-mockup.png)

Gambar 4.24 menampilkan rancangan antarmuka halaman detail pendaftaran petugas (admin) yang digunakan untuk detail pengajuan dan tindakan setujui/tolak pendaftaran petugas.

## Gambar 4.25 Mockup Halaman Audit Log

- ID: `UI-16`
- Route: `GET /admin/audit-logs`
- Aktor: Administrator (view-audit-logs)
- Fungsi: Ringkasan dan jejak pencarian tanpa nilai identitas mentah.

![Gambar 4.25 Mockup Halaman Audit Log](mockups/screenshots/UI-16-mockup.png)

Gambar 4.25 menampilkan rancangan antarmuka halaman audit log yang digunakan untuk ringkasan dan jejak pencarian tanpa nilai identitas mentah.

## Gambar 4.26 Mockup Halaman Ontologi

- ID: `UI-17`
- Route: `GET /admin/ontology`
- Aktor: Administrator (view-ontology)
- Fungsi: Metadata dan artefak ontologi PAO.

![Gambar 4.26 Mockup Halaman Ontologi](mockups/screenshots/UI-17-mockup.png)

Gambar 4.26 menampilkan rancangan antarmuka halaman ontologi yang digunakan untuk metadata dan artefak ontologi PAO.
