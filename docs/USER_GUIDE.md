# Panduan Pengguna

Panduan singkat untuk pengguna aplikasi PAO Semantic (mesin pencarian informasi administrasi
kependudukan).

## Peran

| Peran | Akses utama |
| --- | --- |
| `administrator` | Semua fitur, termasuk administrasi pengguna, audit log, ontologi |
| `operator` | Pencarian penduduk, detail penduduk, detail/riwayat dokumen |
| `data_manager` | Dashboard, sumber data, status, akun (tanpa pencarian/dokumen individual) |
| `researcher` | Dashboard, sumber data, status, akun, audit log, ontologi (tanpa pencarian/dokumen individual) |

## Masuk

1. Buka `/login`.
2. Masukkan email dan kata sandi.
3. Setelah berhasil Anda diarahkan ke dashboard.

Jika salah kata sandi berkali-kali, login akan dibatasi sementara (rate limit).

## Dashboard

Menampilkan ringkasan agregat:
- jumlah pencarian, hasil ditemukan, ambigu, tidak ditemukan;
- status PostgreSQL dan Fuseki;
- sumber data terbaru;
- aktivitas pencarian terbaru (untuk administrator).

Dashboard tidak menampilkan identitas individu.

## Mencari Penduduk

Menu: **Pencarian** (`/search`).

1. Isi minimal **dua** atribut: nama lengkap, tanggal lahir, nama ibu kandung, dan/atau nomor
   identitas.
2. Klik **Cari**. Tombol akan menampilkan status proses.
3. Hasil menampilkan status: `exact_match`, `strong_match`, `ambiguous_match`, atau `no_match`.

Catatan penting:
- Satu atribut saja tidak cukup (akan ditolak).
- Hasil ambigu berarti ada lebih dari satu kandidat; lakukan verifikasi manual, sistem tidak
  memilih otomatis.
- Nomor identitas ditampilkan tersamarkan (hanya 4 digit terakhir).
- Hasil dapat disertai informasi semantik (kategori/tipe/status dokumen, provenance). Jika
  Fuseki tidak tersedia, pencarian tetap berjalan dan status semantik ditandai tidak tersedia.

## Detail Penduduk

Dari hasil pencarian, buka tautan kandidat untuk melihat:
- referensi penduduk (pseudonim),
- identitas tersamarkan,
- wilayah lahir,
- hubungan keluarga,
- dokumen terkait.

## Dokumen dan Riwayat

Halaman dokumen menampilkan klasifikasi, status terkini, provenance sumber, instansi/wilayah,
tanggal terbit/kedaluwarsa, dan subjek pseudonim.

Halaman riwayat menampilkan seluruh perubahan status (append-only) dengan masa berlaku, waktu
pencatatan, sumber, dan catatan.

Nomor dokumen sensitif tidak ditampilkan.

## Sumber Data dan Status Sistem

- **Sumber data**: daftar sumber, tipe, jumlah dokumen, waktu sinkronisasi, status sinkronisasi.
- **Status sistem**: kesehatan PostgreSQL/Fuseki dan metadata aplikasi.

## Administrasi (Administrator)

- **Pengguna**: daftar akun dan peran (read-only).
- **Audit log**: ringkasan dan daftar pencarian (waktu, pengguna, tipe, jumlah atribut, hasil)
  tanpa menyimpan nilai identitas mentah.
- **Ontologi**: metadata namespace/versi dan artefak OWL/TTL/SHACL.

## Keamanan & Privasi

- Gunakan akun sesuai peran; jangan berbagi kredensial.
- Jangan memasukkan data pribadi nyata kecuali pada lingkungan resmi yang disetujui.
- Data yang ditampilkan pada lingkungan pengembangan adalah data sintetis.
- Logout setelah selesai menggunakan aplikasi.
