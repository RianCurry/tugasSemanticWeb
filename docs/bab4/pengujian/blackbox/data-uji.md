# Data Uji BlackBox

Seluruh data uji berasal dari seeder bawaan aplikasi pada database pengujian terpisah `pao_bb_test`. Database produksi `pao` tidak digunakan dan tidak diubah.

## Kondisi Awal

- Database `pao_bb_test` dibuat baru di instance PostgreSQL pengujian `127.0.0.1:55432`.
- Migrasi dijalankan hanya pada database pengujian tersebut.
- Seeder dijalankan: `RoleSeeder`, `DemoUserSeeder`, `ReferenceDataSeeder`, `SyntheticDataSeeder`.
- Jumlah data awal: 8 warga, 3 keluarga, 6 dokumen, 6 akun demo.

## Akun Uji

| Email | Role | Kata Sandi | Penggunaan |
|---|---|---|---|
| `superadmin@pao.test` | `super_admin` | `password` (demo) | Login, admin, audit, ontologi |
| `operator@pao.test` | `operator` | `password` (demo) | Detail warga/detail dokumen/riwayat |

Kata sandi di atas adalah kata sandi demo bawaan aplikasi untuk lingkungan `local`/`testing`, bukan kredensial produksi.

## Data Warga Sintetis (contoh yang dipakai)

| Referensi (pseudonim) | Nama sintetis | Tanggal lahir |
|---|---|---|
| `2c5d13db-784b-44f0-ba6d-d8f103517bf7` | Jacklyn Schuster | `1998-03-01` |

Nama di atas berasal dari generator data sintetis aplikasi, bukan data warga nyata. NIK tidak dimasukkan dalam pengujian; skenario BB-10 justru menguji penolakan atribut `identity_number` pada mode publik.

## Fuseki

- Skenario tidak tersedia: `FUSEKI_BASE_URL=http://127.0.0.1:39999` saat menjalankan server aplikasi pengujian.
- Skenario tersedia: instance Fuseki pengujian in-memory `http://127.0.0.1:3131/pao` dipakai oleh `pao:semantic-sync --verify` pada database `pao_bb_test`.

## Bukti

- HTML hasil HTTP tersimpan di `screenshots/` (bukan tiruan; berasal dari server aplikasi yang dijalankan). File PNG adalah render dari HTML respons asli tersebut, termasuk untuk halaman yang memerlukan sesi login.
- Ringkasan request/response aktual ada di `hasil-blackbox.json` dan `hasil-blackbox.md`.
