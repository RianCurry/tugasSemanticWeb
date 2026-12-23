# Laporan Dokumentasi CRUD Admin

## Hasil Audit CRUD

Berdasarkan `routes/web.php`, `routes/api.php`, dan controller yang tersedia, tidak ada modul dengan CRUD lengkap (Create-Read-Update-Delete) yang dapat diakses Admin melalui antarmuka web.

| Modul | Read | Create | Update | Delete | Keterangan |
|---|---|---|---|---|---|
| Pendaftaran petugas | Ada: `GET /admin/staff-registrations` dan `GET /admin/staff-registrations/{id}` | Ada, tetapi formulir publik: `GET/POST /pendaftaran-petugas` | Ada: `PATCH .../approve`, `PATCH .../reject` (status + peran/akun) | Tidak ada | Paling mendekati alur CRUD; documented sebagai 5 kondisi. |
| Pengguna | Ada: `GET /admin/users` | Tidak ada form web | Tidak ada form web | Tidak ada | Read-only. |
| Penduduk | Detail baca-saja `GET /citizens/{reference}` | Tidak ada | Tidak ada | Tidak ada | Tidak dibuat folder `penduduk/`. |
| Dokumen | Detail + riwayat baca-saja | Tidak ada | Tidak ada | Tidak ada | Tidak dibuat folder `dokumen/`. |

## Item Terdokumentasi

| Modul | Kondisi | Wireframe | Implementasi | Status |
|---|---|---|---|---|
| staff-registration | Read | `wireframes/staff-registration/CRUD-01-Read.png` | `implementation/staff-registration/CRUD-01-Read.png` | Tersedia |
| staff-registration | Create | `wireframes/staff-registration/CRUD-02-Create.png` | `implementation/staff-registration/CRUD-02-Create.png` | Tersedia (form publik) |
| staff-registration | Update | `wireframes/staff-registration/CRUD-03-Update.png` | `implementation/staff-registration/CRUD-03-Update.png` | Tersedia (approve/reject) |
| staff-registration | Delete | `wireframes/staff-registration/CRUD-04-Delete.png` | `implementation/staff-registration/CRUD-04-Delete.png` | Tidak tersedia; wireframe menandakan tidak ada aksi hapus |
| staff-registration | Sukses | `wireframes/staff-registration/CRUD-05-Success.png` | `implementation/staff-registration/CRUD-05-Success.png` |redirect/notifikasi tersedia; aksi perubahan tidak dijalankan saat capture |
| users | Read | `wireframes/users/CRUD-01-Read.png` | `implementation/users/CRUD-01-Read.png` | Tersedia |
| users | Create | `wireframes/users/CRUD-02-Create.png` | `implementation/users/CRUD-02-Create.png` | Tidak tersedia |
| users | Update | `wireframes/users/CRUD-03-Update.png` | `implementation/users/CRUD-03-Update.png` | Tidak tersedia |
| users | Delete | `wireframes/users/CRUD-04-Delete.png` | `implementation/users/CRUD-04-Delete.png` | Tidak tersedia |

## Jumlah

| Keterangan | Jumlah |
|---|---:|
| Modul CRUD dengan dokumentasi | 2 |
| Wireframe CRUD | 9 |
| Screenshot implementasi CRUD | 9 |
| Kondisi CRUD benar-benar mendukung operasi | Read + Update + Create publik (3 kategori) |
| Kondisi Delete benar-benar tersedia | 0 |

## Catatan Pengambilan Gambar

- Screenshot implementasi CRUD diambil dari aplikasi aktual menggunakan Playwright/Chromium 1440x900.
- Untuk halaman yang tidak mendukung operasi, screenshot implementasi diambil dari halaman daftar/detail terkait; wireframe secara eksplisit memberi label "tidak tersedia".
- Tidak ada perubahan data produksi. Satu record dummy lokal dipakai untuk merender detail pendaftaran petugas.
- Aksi approve/reject tidak dijalankan saat capture untuk menghindari perubahan status pengujian lebih lanjut.
