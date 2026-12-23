# Hasil Automated Test

## Suite lengkap

Perintah:

```bash
php artisan test --no-progress > docs/testing/evidence/automated-all.txt 2>&1
```

Exit code: `0`.

Hasil akhir:

```text
Tests:    181 passed (1903 assertions)
Duration: 139.59s
```

Sebagai perbandingan, baseline sebelum perubahan sesi ini adalah `162 passed, 1834 assertions, 139.98s`.

## Test yang ditambahkan pada sesi ini

| Berkas | Fokus | Hasil |
|---|---|---|
| `tests/Feature/DocumentPolicyTest.php` | Akses dokumen untuk Super Admin, Administrator, Operator, role terbatas, guest | 5 passed (24 assertions) |
| `tests/Feature/TestingAdminSeederTest.php` | Seeder admin uji, password hash, login, idempotensi, environment guard | 6 passed (14 assertions) |
| `tests/Feature/FusekiIntegrationTest.php` | Publish/verify, SPARQL, stored query, fallback Fuseki mati, query failure | 6 passed (29 assertions) |
| `tests/Feature/CitizenServiceTest.php` | Referensi penduduk invalid mengembalikan `null` | termasuk dalam suite lengkap |
| `tests/Feature/WebFrontendTest.php` | Detail penduduk invalid mengembalikan 404 | termasuk dalam suite lengkap |

Bukti terpisah:

- `document-policy-after-fix.txt`: 5 passed (24 assertions).
- `authentication.txt`: 15 passed (64 assertions).
- `search.txt`: 48 passed (182 assertions).
- `fuseki-integration.txt`: 6 passed (29 assertions).

## Lint / style

Perintah:

```bash
vendor/bin/pint --test
```

Exit code: `0`.

Bukti `pint.txt`:

```json
{"tool":"pint","result":"passed"}
```

Dua berkas test baru sempat terdeteksi belum sesuai Pint, lalu diperbaiki dengan `vendor/bin/pint`, setelah itu seluruh pemeriksaan lulus.

## Catatan

Tidak ada static type checker terkonfigurasi di proyek ini. Pemeriksaan yang tersedia dan dijalankan adalah PHPUnit dan Laravel Pint. Suite PHPUnit memakai `RefreshDatabase`, sehingga `pao_test` dikosongkan pada setiap putaran; lakukan seed ulang sebelum menjalankan black box.
