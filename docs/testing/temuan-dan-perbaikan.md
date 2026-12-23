# Temuan dan Perbaikan

Tanggal: 2026-12-18. Dokumen ini merangkum temuan yang benar-benar diuji pada sesi audit dan perbaikan yang sudah diterapkan. Bukti mentah ada di `docs/testing/evidence/`.

## Ringkasan temuan

| No | Temuan | Bukti awal | Perbaikan | Status akhir |
|---|---|---|---|---|
| 1 | Akun dengan role `super_admin` saja mendapat 403 pada detail dan riwayat dokumen, padahal dokumentasi bisnis menyatakan Super Admin memiliki semua fitur. | `document-policy-before-fix.txt`: 2 failed, `Expected response status code [200] but received 403.` | `app/Policies/DocumentPolicy.php:29` menambahkan `RoleName::SuperAdmin` ke `canView()`. | `document-policy-after-fix.txt`: 5 passed (24 assertions). |
| 2 | Referensi penduduk berformat bukan UUID memicu `PDOException 22P02` dan respons 500, bukan 404. | Black box awal baris 43: diharapkan 404, aktual 500; error `invalid input syntax for type uuid: "not-a-reference"`. | `app/Services/Citizen/CitizenService.php:97` menolak referensi bukan UUID lebih awal dan mengembalikan `null`; controller sudah `abort_if($person === null, 404)`. | Black box akhir baris 43: 404; test baru di `CitizenServiceTest` dan `WebFrontendTest` lulus. |
| 3 | PHPUnit belum mengarahkan Fuseki ke instance pengujian, sehingga berisiko menyentuh Fuseki produksi. | `phpunit.xml` sebelum perubahan tidak memiliki `FUSEKI_BASE_URL`/`FUSEKI_DATASET`. | `phpunit.xml:32-37` menetapkan `http://127.0.0.1:3031`, dataset `pao_test`, dan `PII_HMAC_KEY` khusus testing. | `FusekiIntegrationTest` memverifikasi konfigurasi terisolasi. |
| 4 | Tidak ada launcher Fuseki pengujian yang benar-benar terpisah dari TDB2 produksi. | `tools/fuseki/run.sh` memakai port 3030, `storage/fuseki/pao`, dan PID file bersama. | `tools/fuseki/run-testing.sh` memakai port 3031, `storage/fuseki-testing/pao_test`, PID dan log terpisah, serta menolak `FUSEKI_DATA` produksi. | Guard menolak path produksi; instance test aktif dan ping 200. |
| 5 | Belum ada akun admin pengujian idempotent dengan environment guard sesuai permintaan. | Audit awal: `admin@pao.test` hanya dibuat `DemoUserSeeder` dengan password demo. | `database/seeders/TestingAdminSeeder.php` ditambahkan dan didaftarkan setelah `DemoUserSeeder`; hanya `local`/`testing`, `Hash::make()`, role `administrator`, `updateOrCreate`. | `TestingAdminSeederTest`: 6 passed (14 assertions). |
| 6 | Skrip black box awal salah menguji CSRF, format respons API, dan endpoint publik. | 16 kegagalan awal, termasuk 419 pada POST `/search`, 401 untuk API tanpa token, dan pemeriksaan `semantic_status` yang sebenarnya berada di `data.semantic.status`. | `tools/testing/blackbox-audit.sh:67-75` mengambil token CSRF dan cookie; skenario disesuaikan dengan kontrak aktual; injeksi diuji dengan token operator. | Black box akhir: 49/49 Berhasil. |
| 7 | Style dua berkas test baru belum sesuai Pint. | `vendor/bin/pint --test` awalnya fail. | `vendor/bin/pint` diterapkan pada dua berkas tersebut. | `pint.txt`: `{"tool":"pint","result":"passed"}`. |

## Perubahan kode utama

- `app/Policies/DocumentPolicy.php`: Super Admin diizinkan melihat dokumen dan riwayat; role terbatas tetap ditolak.
- `app/Services/Citizen/CitizenService.php`: validasi UUID pada `findByReference()` mencegah kesalahan Cast/DB untuk input berbahaya.
- `database/seeders/TestingAdminSeeder.php`: akun uji dibuat/diperbarui hanya di `local`/`testing`; password tidak didokumentasikan.
- `database/seeders/DatabaseSeeder.php`: seeder uji didaftarkan setelah seeder demo.
- `phpunit.xml`: isolation environment untuk database, Fuseki, dan HMAC uji.
- `tests/Feature/DocumentPolicyTest.php`: regresi hak akses Super Admin.
- `tests/Feature/TestingAdminSeederTest.php`: regresi seeder uji dan login.
- `tests/Feature/FusekiIntegrationTest.php`: regresi publish/verify, SPARQL, query tersimpan, fallback, dan kegagalan query.
- `tests/Feature/CitizenServiceTest.php` dan `tests/Feature/WebFrontendTest.php`: regresi referensi penduduk invalid.
- `tools/fuseki/run-testing.sh` dan `tools/testing/blackbox-audit.sh`: infrastruktur pengujian terpisah.

## Yang tidak diubah

- Database produksi `pao` tidak dipakai untuk pengujian dan tidak dijalankan `migrate:fresh`, `db:wipe`, atau perintah destruktif lain.
- `storage/fuseki/pao/**` tidak disentuh; TDB2 pengujian berada di `storage/fuseki-testing/pao_test`.
- Port produksi 3030 tidak dipakai; black box memakai aplikasi testing di port 8000 dan Fuseki testing di port 3031.
- Tidak ada commit yang dibuat.
