# Hasil Pengujian BlackBox

- Tanggal eksekusi: 18 Des 2026
- Metode: HTTP request langsung ke aplikasi yang berjalan di `http://127.0.0.1:8765` (PHP built-in server), dengan sesi web dan CSRF token asli dari halaman aplikasi.
- Bukti mentah: `hasil-blackbox.json`; bukti tampilan: `screenshots/*.html`.

| No. | Kode | Modul | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil Aktual | Status |
|---:|---|---|---|---|---|---|---|
| 1 | BB-01 | Halaman utama | Membuka halaman utama aplikasi | - | HTTP 200, form pencarian tampil | HTTP 200, form=True | Berhasil |
| 2 | BB-02 | Login | Login dengan akun valid | `superadmin@pao.test` / `password` | Redirect ke `/dashboard` | HTTP 302, Location `/dashboard` | Berhasil |
| 3 | BB-03 | Login | Login dengan password salah | `superadmin@pao.test` / `wrong` | Redirect ke `/login` dengan error | HTTP 302, Location `/login` | Berhasil |
| 4 | BB-04 | Login | Form login tanpa field wajib | hanya `_token` | Redirect `/login`, error validasi | HTTP 302, Location `/login` | Berhasil |
| 5 | BB-05 | Logout | Mengakhiri sesi pengguna | sesi aktif | Redirect ke `/login` | HTTP 302, Location `/login` | Berhasil |
| 6 | BB-06 | Pencarian publik | Mencari dengan atribut diizinkan | `Jacklyn Schuster` + `1998-03-01` | HTTP 200, hasil tersamarkan | HTTP 200, masked=True | Berhasil |
| 7 | BB-07 | Pencarian publik | Kurang dari jumlah atribut minimum | hanya `full_name` | Error minimal 2 atribut | Error: "Pencarian membutuhkan minimal 2 atribut identitas." | Berhasil |
| 8 | BB-08 | Pencarian publik | Mengirim input kosong | tanpa input | Error validasi | Error: "Pencarian membutuhkan minimal 2 atribut identitas." | Berhasil |
| 9 | BB-09 | Pencarian publik | Format tidak sesuai | `birth_date=not-a-date` | Error format tanggal | Error: "Format tanggal lahir tidak valid." | Berhasil |
| 10 | BB-10 | Pencarian publik | Atribut identitas dilarang | menyertakan `identity_number` | Error prohibited | Error: "The identity number field is prohibited." | Berhasil |
| 11 | BB-11 | Pencarian internal | Petugas melakukan pencarian sesuai hak akses | `Jacklyn Schuster` + `1998-03-01`, sesi operator | HTTP 200 hasil pencarian | HTTP 200, panjang body 17598 | Berhasil |
| 12 | BB-12 | Hasil pencarian | Menampilkan kandidat hasil pencarian | hasil BB-11 | Teks hasil/kandidat tampil | Kandidat terdeteksi | Berhasil |
| 13 | BB-13 | Detail warga | Petugas membuka detail warga | `2c5d13db-...` | HTTP 200 | HTTP 200 | Berhasil |
| 14 | BB-14 | Detail dokumen | Membuka ringkasan dokumen | referensi dokumen dari BB-13 | HTTP 200 | HTTP 200 | Berhasil |
| 15 | BB-15 | Riwayat dokumen | Membuka riwayat dokumen | referensi dokumen dari BB-13 | HTTP 200 | HTTP 200 | Berhasil |
| 16 | BB-16 | Fuseki | Pencarian ketika Fuseki tersedia | dataset uji `3131/pao` | Status semantik tersedia | Verifikasi sinkronisasi: Fuseki available, jumlah cocok 8/3/6 | Berhasil |
| 17 | BB-17 | Fuseki | Memeriksa perilaku saat Fuseki tidak tersedia | `39999` (sengaja mati) | HTTP 200, status `Tidak tersedia` | HTTP 200, halaman status menampilkan "Tidak tersedia" | Berhasil |
| 18 | BB-18 | Hak akses | Guest mengakses halaman petugas | tanpa login | Redirect `/login` | HTTP 302, Location `/login` | Berhasil |
| 19 | BB-19 | Administrator | Mengakses fungsi administrasi | sesi superadmin | HTTP 200 | HTTP 200 pada dashboard, `/admin/users`, `/admin/ontology`, `/admin/staff-registrations` | Berhasil |
| 20 | BB-20 | Audit | Memeriksa pencatatan aktivitas | sesi superadmin | HTTP 200 audit log | HTTP 200 | Berhasil |

## Catatan Bukti

- File HTML bukti dihasilkan oleh server aplikasi yang sedang berjalan, bukan tiruan. `screenshots/*.html` dapat dibuka sebagai bukti tampilan.
- Untuk API, pengujian ini memakai antarmuka web; bukti request/response ringkas ada pada `hasil-blackbox.json` (status HTTP, Location, dan potongan error).
- Tidak ada data pribadi nyata yang ditampilkan. Nama yang muncul adalah nama sintetis dari seeder aplikasi.
