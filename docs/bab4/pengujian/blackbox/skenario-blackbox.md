# Skenario Pengujian BlackBox

Pengujian BlackBox dilakukan melalui antarmuka web aplikasi PAO Semantic yang dijalankan dengan PHP built-in server pada `http://127.0.0.1:8765`, menggunakan database PostgreSQL pengujian `pao_bb_test` dan data sintetis dari seeder aplikasi.

## Data Pengujian

- Akun demo (lingkungan testing): `superadmin@pao.test`, `admin@pao.test`, `operator@pao.test` dengan kata sandi demo `password`.
- Data warga sintetis dari `DatabaseSeeder` (tanpa NIK/data pribadi nyata).
- Fuseki untuk skenario tidak tersedia: `http://127.0.0.1:39999` (endpoint sengaja tidak aktif).
- Fuseki untuk skenario tersedia: `http://127.0.0.1:3131/pao` (dataset pengujian terpisah, hasil verifikasi sinkronisasi).

## Skenario

| Kode | Modul | Skenario | Data Masukan | Hasil Diharapkan |
|---|---|---|---|---|
| BB-01 | Halaman utama | Membuka halaman utama | - | HTTP 200, form pencarian tampil |
| BB-02 | Login | Login akun valid | `superadmin@pao.test` / `password` | Redirect ke `/dashboard` |
| BB-03 | Login | Password salah | `superadmin@pao.test` / `wrong` | Redirect ke `/login` dengan error |
| BB-04 | Login | Field wajib kosong | hanya `_token` | Redirect ke `/login` dengan error validasi |
| BB-05 | Logout | Mengakhiri sesi | sesi aktif | Redirect ke `/login` |
| BB-06 | Pencarian publik | Atribut diizinkan | `full_name` + `birth_date` | HTTP 200, data tersamarkan |
| BB-07 | Pencarian publik | Kurang dari minimum atribut | hanya `full_name` | Error minimal 2 atribut |
| BB-08 | Pencarian publik | Input kosong | tanpa input | Error validasi |
| BB-09 | Pencarian publik | Format tidak sesuai | `birth_date=not-a-date` | Error format tanggal |
| BB-10 | Pencarian publik | Atribut identitas dilarang | menyertakan `identity_number` | Error prohibited |
| BB-11 | Pencarian internal | Pencarian petugas | `full_name` + `birth_date` | HTTP 200 hasil pencarian |
| BB-12 | Hasil pencarian | Kandidat tampil | hasil BB-11 | Teks kandidat/hasil tampil |
| BB-13 | Detail warga | Detail warga oleh petugas | `person_reference` dari hasil | HTTP 200 |
| BB-14 | Detail dokumen | Ringkasan dokumen | `document_reference` dari detail | HTTP 200 |
| BB-15 | Riwayat dokumen | Riwayat dokumen | `document_reference` dari detail | HTTP 200 |
| BB-16 | Fuseki | Pencarian saat Fuseki tersedia | dataset uji 3131 | status semantik tersedia |
| BB-17 | Fuseki | Fuseki tidak tersedia | endpoint 39999 | status `Tidak tersedia`, aplikasi tetap berfungsi |
| BB-18 | Hak akses | Guest mengakses halaman petugas | tanpa login | Redirect ke `/login` |
| BB-19 | Administrator | Fungsi administrasi | sesi superadmin | HTTP 200 pada halaman admin |
| BB-20 | Audit | Melihat audit log | sesi superadmin | HTTP 200 |

Catatan: BB-19 dijalankan pada empat endpoint administrasi (dashboard, `/admin/users`, `/admin/ontology`, `/admin/staff-registrations`) dan BB-20 pada `/admin/audit-logs`.
