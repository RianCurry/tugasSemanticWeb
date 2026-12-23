# Mockup Antarmuka PAO Semantic

Dokumen ini mendeskripsikan mockup antarmuka web PAO Semantic berdasarkan implementasi Blade saat ini (`resources/views/*`, route `routes/web.php`). Fokusnya: pencarian informasi administrasi kependudukan yang aman (masking data sensitif), berbasis peran, dan operasional tanpa build frontend.

## Prinsip Antarmuka

- Sederhana, teks-jelas, mobile-friendly (layout responsif, tabel dengan scroll horizontal).
- Data sensitif disamarkan: referensi dipotong (`xxxxxxxx…xxxx`), identitas ditampilkan masked, nomor dokumen terenkripsi tidak ditampilkan.
- Akses berbasis peran/gate; halaman admin hanya untuk peran berwenang.
- Status sistem jujur: Fuseki bisa tidak tersedia, pencarian PostgreSQL tetap berjalan.
- Tanpa dependensi build untuk render (CSS inline di layout bersama).

## Peta Navigasi

| Halaman | Route | Akses | View |
|---|---|---|---|
| Landing publik | `GET /` | Publik | `welcome.blade.php` / `search.index` (publik) |
| Login | `GET/POST /login` | Tamu | `auth/login.blade.php` |
| Pendaftaran petugas | `GET/POST /pendaftaran-petugas` | Tamu | `auth/register-staff*.blade.php` |
| Dashboard | `GET /dashboard` | Auth aktif | `dashboard.blade.php` |
| Pencarian | `GET/POST /search` | Publik (terbatas) / auth (`search-citizens` untuk internal) | `search/index.blade.php`, `search/results.blade.php` |
| Detail penduduk | `GET /citizens/{reference}` | `search-citizens` | `citizens/show.blade.php` |
| Detail dokumen | `GET /documents/{document}` | `DocumentPolicy` | `documents/show.blade.php` |
| Riwayat dokumen | `GET /documents/{document}/history` | `DocumentPolicy` | `documents/history.blade.php` |
| Sumber data | `GET /sources` | Auth aktif | `sources/index.blade.php` |
| Status sistem | `GET /status` | Auth aktif | `status/show.blade.php` |
| Akun saya | `GET /account` | Auth aktif | `account/show.blade.php` |
| Admin pengguna | `GET /admin/users` | `access-admin` | `admin/users.blade.php` |
| Admin pendaftaran petugas | `GET /admin/staff-registrations*` | Admin | `admin/staff-registrations/*` |
| Audit log | `GET /admin/audit-logs` | `view-audit-logs` | `admin/audit-logs.blade.php` |
| Ontologi | `GET /admin/ontology` | `view-ontology` | `admin/ontology.blade.php` |
| Health JSON | `GET /health` | Publik | JSON |

## Layout Bersama

Sumber: `resources/views/layouts/app.blade.php`.

```text
+----------------------------------------------------------------------------------+
| [PAO] PAO Semantic   Dashboard  Pencarian  Sumber  Status  (Admin...)  User [Keluar] |
+----------------------------------------------------------------------------------+
|  Breadcrumb (opsional)                                                           |
|  Judul Halaman                                                    [Aksi utama]   |
|  Subjudul/deskripsi singkat                                                      |
|                                                                                  |
|  +------------------------------+  +-----------------------------------------+   |
|  | Card / konten utama          |  | Card pendukung / panduan                |   |
|  +------------------------------+  +-----------------------------------------+   |
|                                                                                  |
|  Footer: PAO Semantic · ringkasan akses                                          |
+----------------------------------------------------------------------------------+
```

Komponen UI: `.card`, `.badge` (success/info/warning/danger/muted), `.table-wrap table`, `.kv` (key-value), `.alert`, `.btn`/`.btn-primary`, `.form-actions`, `.pagination`.

## 1. Landing / Beranda Publik

Tujuan: pintu masuk layanan publik dan login petugas.

```text
[PAO] PAO Semantic                                      [Pendaftaran petugas] [Masuk]

  SEMANTIC WEB · ADMINISTRASI KEPENDUDUKAN
  Pencarian informasi administrasi yang akurat dan terlindungi.

  [Mulai pencarian] [Masuk petugas] [Status layanan]

  +------------------------+ +------------------------+ +------------------------+
  | Pencarian multi-atribut| | Resolusi entitas       | | Provenance & audit     |
  | minimal 2 atribut      | | ambigu tidak dipilih   | | jejak tanpa nilai      |
  |                        | | otomatis               | | identitas mentah       |
  +------------------------+ +------------------------+ +------------------------+

  ! Aplikasi menggunakan data sintetis. Akses sesuai peran.
```

## 2. Login

Tujuan: autentikasi petugas/admin.

```text
                 +--------------------------------------+
                 | PAO Semantic                         |
                 | Masuk untuk mengakses informasi...   |
                 |                                      |
                 | Email      [______________________]  |
                 | Kata sandi [______________________]  |
                 | [ ] Ingat saya                       |
                 | [            Masuk               ]   |
                 |                                      |
                 | Petugas baru? Ajukan pendaftaran     |
                 +--------------------------------------+
```

## 3. Dashboard

Tujuan: ringkasan agregat dan pintasan kerja.

```text
Dashboard                                              [Mulai pencarian] [Status sistem]

+-----------+ +-----------+ +-----------+ +-----------+
| Total     | | Ditemukan | | Ambigu    | | Tidak     |
| pencarian | |           | |           | | ditemukan |
+-----------+ +-----------+ +-----------+ +-----------+

+---------------------------+ +---------------------------+
| PostgreSQL  [Terhubung]   | | Fuseki [Tidak tersedia]   |
| Latensi ... ms            | | Pencarian dasar tetap jalan|
+---------------------------+ +---------------------------+

Pembaruan sumber data                                      [Lihat semua sumber]
+--------------------------------------------------------------------------+
| Sumber | Tipe | Dokumen | Sinkronisasi terakhir                         |
+--------------------------------------------------------------------------+

Aktivitas pencarian terbaru (admin)                           [Buka audit log]
+--------------------------------------------------------------------------+
| Waktu | Pengguna | Tipe | Atribut | Hasil                               |
+--------------------------------------------------------------------------+
```

## 4. Pencarian (Form)

Tujuan: input minimal 2 atribut; publik tanpa field identitas.

```text
Pencarian penduduk / Cari Informasi Layanan Kependudukan

+-------------------------------+  +----------------------------------+
| Kriteria pencarian            |  | Panduan penggunaan / Info layanan |
| Nama lengkap  [_____________] |  | - Minimal 2 atribut              |
| Tanggal lahir [__/__/____]    |  | - Gunakan nama sesuai dokumen    |
| Nama ibu      [_____________] |  | - Nama ibu mempersempit hasil    |
| Nomor identitas [__________]  |  | - Hasil: penuh/kuat/ambigu/none  |
| (khusus internal)             |  | [Akses terbatas]                 |
| [Cari] [Batal]                |  |                                  |
+-------------------------------+  +----------------------------------+
```

Perilaku: tombol submit berubah jadi "Mencari…" dan dinonaktifkan saat submit.

## 5. Hasil Pencarian

Tujuan: tampilkan status resolusi, kandidat, dan dokumen terkait secara aman.

```text
Pencarian · Hasil                                [Pencarian baru]

[Cocok penuh/kuat/ambigu/tidak ditemukan]  [Semantic: tersedia/tidak tersedia]
Catatan status...
! Ambigu: perlu verifikasi manual, tambah atribut.

+--------------------------------------------------------------------------+
| Nama Kandidat                                [Skor 1.00] [Detail penduduk] |
| Ref: a1b2c3d4…ef90 (internal)                                             |
| Tgl lahir: ...  Jenis kelamin: ...  Atribut cocok: [Nama] [Tgl lahir]     |
| Dokumen terkait                                                           |
| Ref | Jenis | Kategori | Status | Sumber | Pembaruan | [Lihat]             |
+--------------------------------------------------------------------------+

Kosong: "Tidak ada kandidat yang sesuai."
```

Mode publik: tanpa referensi pseudonim, tanpa tautan detail, tanpa sumber/pembaruan/aksi dokumen.

## 6. Detail Penduduk

Tujuan: profil tersamarkan + hubungan keluarga + identitas masked + dokumen.

```text
Pencarian · Detail penduduk                          [Pencarian baru]
Nama Lengkap
Ref pseudonim a1b2c3d4…ef90 (nomor identitas tersamarkan)

+----------------------------+ +----------------------------+
| Profil                     | | Hubungan keluarga          |
| Nama, tgl lahir, gender,   | | Ibu: ...                   |
| wilayah lahir, referensi   | | Ayah: ...                  |
+----------------------------+ +----------------------------+

Identitas tersamarkan
+----------------------------------------------------------+
| Tipe | Nomor (disamarkan) | Berlaku dari | Berlaku sampai |
+----------------------------------------------------------+

Dokumen kependudukan
+-------------------------------------------------------------------+
| Referensi | Jenis | Kategori | Status | Sumber | Pembaruan | Aksi |
| ...                                            [Detail][Riwayat]   |
+-------------------------------------------------------------------+
```

## 7. Detail Dokumen

Tujuan: metadata dokumen + status terkini + provenance; tanpa nomor dokumen mentah.

```text
Dashboard · Detail dokumen                                   [Riwayat status (N)]
Jenis Dokumen
document-reference

+----------------------------+ +----------------------------+
| Klasifikasi                | | Status terkini             |
| kode/nama/kategori         | | [AKTIF] kode               |
| deskripsi, terbit/expiry   | | berlaku, dicatat, sumber   |
+----------------------------+ +----------------------------+

Provenance
Sumber, tipe/versi, sinkronisasi, terakhir diperbarui, penerbit, wilayah

Subjek dokumen
+----------------------------------------------------------+
| Referensi subjek (masked) | Peran | Catatan             |
+----------------------------------------------------------+
```

## 8. Riwayat Status Dokumen

Tujuan: jejak status append-only.

```text
Dashboard · Dokumen · Riwayat status
+-------------------------------------------------------------------+
| Status | Berlaku dari | Berlaku sampai | Dicatat | Sumber | Catatan |
+-------------------------------------------------------------------+
```

## 9. Sumber Data

Tujuan: provenance read-only.

```text
Informasi sumber data
+--------------------------------------------------------------------------------+
| Sumber | Tipe/versi | Dokumen | Riwayat status | Sinkronisasi | Status sinkron |
+--------------------------------------------------------------------------------+
Status badge: SUCCESS/PARTIAL/FAILED/Belum ada log
```

## 10. Status Sistem

Tujuan: health operasional.

```text
Status sistem                                      [Periksa ulang] [JSON /health]
[Layanan utama beroperasi] Lingkungan ...  Laravel ... PHP ...

+----------------------------+ +----------------------------+
| PostgreSQL                 | | Apache Jena Fuseki         |
| Terhubung / Gangguan       | | Terjangkau/Tidak tersedia  |
| Latensi ms                 | | HTTP status, latensi       |
+----------------------------+ +----------------------------+

Informasi aplikasi: nama, lingkungan, versi.
```

## 11. Akun Saya

Tujuan: profil pengguna dan ringkasan hak akses.

```text
Akun saya
+----------------------------+ +----------------------------+
| Profil                     | | Hak akses                  |
| Nama, email, peran         | | daftar gate/kemampuan      |
+----------------------------+ +----------------------------+
```

## 12. Administrasi Pengguna

Tujuan: daftar akun/peran (read-only).

```text
Administrasi pengguna                                      [N akun]
+----------------------------------------------------------+
| Nama | Email | Peran (badge) | Terdaftar                 |
+----------------------------------------------------------+
```

## 13. Audit Log

Tujuan: jejak pencarian tanpa nilai identitas mentah.

```text
Audit log
[Total] [Ditemukan] [Ambigu] [Tidak ditemukan]

+----------------------------------------------------------+
| Waktu | Pengguna | Tipe | Jumlah atribut | Hasil (badge) |
+----------------------------------------------------------+
Catatan: hanya metadata + fingerprint, tanpa nilai identitas mentah.
```

## 14. Ontologi

Tujuan: visibilitas artefak ontology.

```text
Ontologi PAO                                         [versi x]
Metadata: namespace, versi, direktori
Artefak ontology
+-----------------------------------------------+
| Berkas | Ukuran (KB) | Diubah                 |
+-----------------------------------------------+
```

## 15. Pendaftaran Petugas (Publik)

Tujuan: pengajuan akun petugas untuk diverifikasi admin.

```text
Pendaftaran petugas
Nama, email, instansi/unit, alasan/keterangan
[Kirim pendaftaran]

Sukses: "Pendaftaran diterima, menunggu verifikasi admin."
```

## Status & Komponen

| Status/kondisi | Tampilan |
|---|---|
| Cocok penuh / EXACT | badge hijau |
| Cocok kuat / STRONG | badge biru |
| Ambigu / AMBIGUOUS | badge kuning + peringatan verifikasi manual |
| Tidak ditemukan / NO_MATCH | badge netral |
| Fuseki tersedia | badge hijau "tersedia/terjangkau" |
| Fuseki tidak tersedia | badge netral/merah + pesan fallback PostgreSQL |
| Error validasi | alert merah + pesan field |
| Sukses aksi | alert hijau |
| Kosong | blok empty state |

## Catatan Keamanan UI

- Tidak menampilkan nomor identitas/dokumen mentah.
- Audit log tidak menampilkan kriteria mentah.
- Aksi sensitif terlindungi auth + gate/policy + CSRF.
- Mode publik membatasi atribut dan kolom yang dirender.
