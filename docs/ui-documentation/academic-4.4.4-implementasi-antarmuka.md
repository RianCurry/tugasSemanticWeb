# 4.4.4 Implementasi Antarmuka

Bagian ini menampilkan screenshot implementasi aktual aplikasi PAO Semantic. Urutan dan identitas halaman mengikuti rancangan antarmuka pada bagian 4.2.3.

## Gambar 4.30 Implementasi Halaman Pencarian Publik

- ID: `UI-01`
- Route: `GET /`
- Aktor: Publik
- Fungsi: Pintu masuk layanan; form pencarian informasi kependudukan publik (minimal 2 atribut).

![Gambar 4.30 Implementasi Halaman Pencarian Publik](implementation/screenshots/UI-01-implementation.png)

Gambar 4.30 menunjukkan hasil implementasi halaman pencarian publik pada aplikasi PAO Semantic sesuai route `GET /`.

## Gambar 4.31 Implementasi Halaman Login

- ID: `UI-02`
- Route: `GET /login`
- Aktor: Tamu
- Fungsi: Autentikasi petugas/admin untuk masuk ke sistem.

![Gambar 4.31 Implementasi Halaman Login](implementation/screenshots/UI-02-implementation.png)

Gambar 4.31 menunjukkan hasil implementasi halaman login pada aplikasi PAO Semantic sesuai route `GET /login`.

## Gambar 4.32 Implementasi Halaman Pendaftaran Petugas

- ID: `UI-03`
- Route: `GET /pendaftaran-petugas`
- Aktor: Tamu
- Fungsi: Form pengajuan pendaftaran akun petugas baru.

![Gambar 4.32 Implementasi Halaman Pendaftaran Petugas](implementation/screenshots/UI-03-implementation.png)

Gambar 4.32 menunjukkan hasil implementasi halaman pendaftaran petugas pada aplikasi PAO Semantic sesuai route `GET /pendaftaran-petugas`.

## Gambar 4.33 Implementasi Halaman Pendaftaran Berhasil

- ID: `UI-04`
- Route: `GET /pendaftaran-petugas/berhasil`
- Aktor: Tamu
- Fungsi: Konfirmasi pengajuan pendaftaran diterima dan menunggu verifikasi.

![Gambar 4.33 Implementasi Halaman Pendaftaran Berhasil](implementation/screenshots/UI-04-implementation.png)

Gambar 4.33 menunjukkan hasil implementasi halaman pendaftaran berhasil pada aplikasi PAO Semantic sesuai route `GET /pendaftaran-petugas/berhasil`.

## Gambar 4.34 Implementasi Dashboard

- ID: `UI-05`
- Route: `GET /dashboard`
- Aktor: Pengguna terautentikasi
- Fungsi: Ringkasan statistik pencarian, status layanan, sumber data, aktivitas terbaru.

![Gambar 4.34 Implementasi Dashboard](implementation/screenshots/UI-05-implementation.png)

Gambar 4.34 menunjukkan hasil implementasi dashboard pada aplikasi PAO Semantic sesuai route `GET /dashboard`.

## Gambar 4.35 Implementasi Halaman Hasil Pencarian

- ID: `UI-06`
- Route: `POST /search`
- Aktor: Publik / Petugas
- Fungsi: Menampilkan status kecocokan, kandidat, dan dokumen terkait secara tersamarkan.

![Gambar 4.35 Implementasi Halaman Hasil Pencarian](implementation/screenshots/UI-06-implementation.png)

Gambar 4.35 menunjukkan hasil implementasi halaman hasil pencarian pada aplikasi PAO Semantic sesuai route `POST /search`.

## Gambar 4.36 Implementasi Halaman Detail Penduduk

- ID: `UI-07`
- Route: `GET /citizens/{reference}`
- Aktor: Petugas (search-citizens)
- Fungsi: Profil penduduk tersamarkan, hubungan keluarga, identitas, dokumen terkait.

![Gambar 4.36 Implementasi Halaman Detail Penduduk](implementation/screenshots/UI-07-implementation.png)

Gambar 4.36 menunjukkan hasil implementasi halaman detail penduduk pada aplikasi PAO Semantic sesuai route `GET /citizens/{reference}`.

## Gambar 4.37 Implementasi Halaman Detail Dokumen

- ID: `UI-08`
- Route: `GET /documents/{document}`
- Aktor: Petugas (DocumentPolicy)
- Fungsi: Klasifikasi, status terkini, provenance, dan subjek dokumen.

![Gambar 4.37 Implementasi Halaman Detail Dokumen](implementation/screenshots/UI-08-implementation.png)

Gambar 4.37 menunjukkan hasil implementasi halaman detail dokumen pada aplikasi PAO Semantic sesuai route `GET /documents/{document}`.

## Gambar 4.38 Implementasi Halaman Riwayat Status Dokumen

- ID: `UI-09`
- Route: `GET /documents/{document}/history`
- Aktor: Petugas (DocumentPolicy)
- Fungsi: Jejak perubahan status dokumen secara kronologis.

![Gambar 4.38 Implementasi Halaman Riwayat Status Dokumen](implementation/screenshots/UI-09-implementation.png)

Gambar 4.38 menunjukkan hasil implementasi halaman riwayat status dokumen pada aplikasi PAO Semantic sesuai route `GET /documents/{document}/history`.

## Gambar 4.39 Implementasi Halaman Sumber Data

- ID: `UI-10`
- Route: `GET /sources`
- Aktor: Pengguna terautentikasi
- Fungsi: Daftar sumber data, provenance, dan status sinkronisasi.

![Gambar 4.39 Implementasi Halaman Sumber Data](implementation/screenshots/UI-10-implementation.png)

Gambar 4.39 menunjukkan hasil implementasi halaman sumber data pada aplikasi PAO Semantic sesuai route `GET /sources`.

## Gambar 4.40 Implementasi Halaman Status Sistem

- ID: `UI-11`
- Route: `GET /status`
- Aktor: Pengguna terautentikasi
- Fungsi: Status PostgreSQL, Fuseki, dan informasi aplikasi.

![Gambar 4.40 Implementasi Halaman Status Sistem](implementation/screenshots/UI-11-implementation.png)

Gambar 4.40 menunjukkan hasil implementasi halaman status sistem pada aplikasi PAO Semantic sesuai route `GET /status`.

## Gambar 4.41 Implementasi Halaman Akun Saya

- ID: `UI-12`
- Route: `GET /account`
- Aktor: Pengguna terautentikasi
- Fungsi: Profil akun, peran, dan ringkasan hak akses.

![Gambar 4.41 Implementasi Halaman Akun Saya](implementation/screenshots/UI-12-implementation.png)

Gambar 4.41 menunjukkan hasil implementasi halaman akun saya pada aplikasi PAO Semantic sesuai route `GET /account`.

## Gambar 4.42 Implementasi Halaman Administrasi Pengguna

- ID: `UI-13`
- Route: `GET /admin/users`
- Aktor: Administrator
- Fungsi: Daftar akun pengguna dan peran.

![Gambar 4.42 Implementasi Halaman Administrasi Pengguna](implementation/screenshots/UI-13-implementation.png)

Gambar 4.42 menunjukkan hasil implementasi halaman administrasi pengguna pada aplikasi PAO Semantic sesuai route `GET /admin/users`.

## Gambar 4.43 Implementasi Halaman Pendaftaran Petugas (Admin)

- ID: `UI-14`
- Route: `GET /admin/staff-registrations`
- Aktor: Administrator
- Fungsi: Daftar pengajuan pendaftaran petugas untuk verifikasi.

![Gambar 4.43 Implementasi Halaman Pendaftaran Petugas (Admin)](implementation/screenshots/UI-14-implementation.png)

Gambar 4.43 menunjukkan hasil implementasi halaman pendaftaran petugas (admin) pada aplikasi PAO Semantic sesuai route `GET /admin/staff-registrations`.

## Gambar 4.44 Implementasi Halaman Detail Pendaftaran Petugas (Admin)

- ID: `UI-15`
- Route: `GET /admin/staff-registrations/{id}`
- Aktor: Administrator
- Fungsi: Detail pengajuan dan tindakan setujui/tolak pendaftaran petugas.

![Gambar 4.44 Implementasi Halaman Detail Pendaftaran Petugas (Admin)](implementation/screenshots/UI-15-implementation.png)

Gambar 4.44 menunjukkan hasil implementasi halaman detail pendaftaran petugas (admin) pada aplikasi PAO Semantic sesuai route `GET /admin/staff-registrations/{id}`.

## Gambar 4.45 Implementasi Halaman Audit Log

- ID: `UI-16`
- Route: `GET /admin/audit-logs`
- Aktor: Administrator (view-audit-logs)
- Fungsi: Ringkasan dan jejak pencarian tanpa nilai identitas mentah.

![Gambar 4.45 Implementasi Halaman Audit Log](implementation/screenshots/UI-16-implementation.png)

Gambar 4.45 menunjukkan hasil implementasi halaman audit log pada aplikasi PAO Semantic sesuai route `GET /admin/audit-logs`.

## Gambar 4.46 Implementasi Halaman Ontologi

- ID: `UI-17`
- Route: `GET /admin/ontology`
- Aktor: Administrator (view-ontology)
- Fungsi: Metadata dan artefak ontologi PAO.

![Gambar 4.46 Implementasi Halaman Ontologi](implementation/screenshots/UI-17-implementation.png)

Gambar 4.46 menunjukkan hasil implementasi halaman ontologi pada aplikasi PAO Semantic sesuai route `GET /admin/ontology`.

## 4.4.4.1 Pengelolaan Data oleh Admin

Aplikasi tidak menyediakan CRUD lengkap pada modul administrasi. Satu-satunya alur pengelolaan data yang dapat diverifikasi adalah pendaftaran petugas: pembuatan data dummy melalui formulir publik, pembacaan daftar/detail oleh Admin, dan pembaruan status melalui persetujuan atau penolakan. Tidak tersedia operasi hapus, sehingga tidak ditampilkan screenshot konfirmasi atau keberhasilan penghapusan.

### Gambar 4.47 Tampilan Formulir Penambahan Data Petugas

![Gambar 4.47 Tampilan Formulir Penambahan Data Petugas](implementation/crud-admin/staff-registration/01-create-form.png)

Gambar 4.47 menunjukkan formulir pendaftaran petugas yang dipakai untuk membuat data dummy. Formulir ini tersedia untuk publik karena Admin tidak memiliki halaman create terpisah.

### Gambar 4.48 Tampilan Notifikasi Create Berhasil

![Gambar 4.48 Tampilan Notifikasi Create Berhasil](implementation/crud-admin/staff-registration/02-create-success.png)

Gambar 4.48 menunjukkan halaman sukses setelah data dummy dikirim dan berstatus menunggu verifikasi.

### Gambar 4.49 Tampilan Daftar Data Pendaftaran Petugas oleh Admin

![Gambar 4.49 Tampilan Daftar Data Pendaftaran Petugas oleh Admin](implementation/crud-admin/staff-registration/03-read-list.png)

Gambar 4.49 menunjukkan halaman daftar permohonan pendaftaran petugas yang diakses Admin.

### Gambar 4.50 Tampilan Detail Data Pendaftaran Petugas

![Gambar 4.50 Tampilan Detail Data Pendaftaran Petugas](implementation/crud-admin/staff-registration/04-read-detail.png)

Gambar 4.50 menunjukkan detail data dummy beserta area keputusan verifikasi.

### Gambar 4.51 Tampilan Formulir Perubahan Data Pendaftaran Petugas

![Gambar 4.51 Tampilan Formulir Perubahan Data Pendaftaran Petugas](implementation/crud-admin/staff-registration/05-update-form.png)

Gambar 4.51 menunjukkan formulir keputusan Admin berupa pilihan role, tombol setujui, dan tombol tolak. Ini merupakan bentuk update yang benar-benar tersedia, bukan edit seluruh field.

### Gambar 4.52 Tampilan Update Berhasil

![Gambar 4.52 Tampilan Update Berhasil](implementation/crud-admin/staff-registration/06-update-success.png)

Gambar 4.52 menunjukkan data setelah disetujui: status berubah menjadi disetujui dan notifikasi keberhasilan ditampilkan.

### Gambar 4.53 Tampilan Ketersediaan Fitur Hapus

![Gambar 4.53 Tampilan Ketersediaan Fitur Hapus](implementation/crud-admin/staff-registration/07-delete-unavailable.png)

Gambar 4.53 menunjukkan bahwa tidak ada tombol atau dialog konfirmasi penghapusan pada halaman detail setelah pemrosesan.

### Gambar 4.54 Tampilan Daftar Data Pengguna oleh Admin

![Gambar 4.54 Tampilan Daftar Data Pengguna oleh Admin](implementation/crud-admin/pengguna/03-read-list.png)

Gambar 4.54 menunjukkan halaman daftar pengguna yang bersifat read-only.

### Gambar 4.55 Tampilan Ketersediaan Operasi Pengguna

![Gambar 4.55 Tampilan Ketersediaan Operasi Pengguna](implementation/crud-admin/pengguna/07-unavailable-operations.png)

Gambar 4.55 menunjukkan bahwa halaman pengguna tidak menyediakan operasi tambah, ubah, atau hapus.
