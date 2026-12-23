# Laporan Akhir Pengujian — PAO Semantic

Tanggal: 2026-12-18. Lingkungan: Linux, PHP 8.5.12, Laravel 12.75.0, PostgreSQL, Apache Jena Fuseki 5.6.0, Java 17.0.12, Maven 3.9.16.

## A. Ringkasan eksekusi

| Area | Status |
|---|---|
| Automated test | **Berhasil** — 181 passed, 1903 assertions, 139.59s |
| Laravel Pint | **Berhasil** — `{"tool":"pint","result":"passed"}` |
| Black box | **Berhasil** — 49/49 skenario, 0 Gagal, 0 Belum Diuji |
| Validasi ontologi | **Berhasil** — semua validasi lulus |
| Reasoner HermiT | **Berhasil** — konsisten, 0 unsatisfiable class |
| Integrasi Fuseki/RDF/SPARQL | **Berhasil** — publish/verify dan query aktual lulus |
| Produksi live | **Belum Diuji** — sengaja tidak dipakai |

## B. Lingkungan dan isolasi

- Database pengujian: `pao_test`.
- Fuseki pengujian: `http://127.0.0.1:3031`, dataset `pao_test`, TDB2 `storage/fuseki-testing/pao_test`.
- Aplikasi pengujian: `http://127.0.0.1:8000`.
- Database produksi `pao`, Fuseki produksi port 3030, dan `storage/fuseki/pao/**` tidak dipakai atau diubah.
- Tidak ada `migrate:fresh`, `db:wipe`, `db:reset`, atau perintah destruktif terhadap produksi.
- Tidak ada kredensial produksi atau data pribadi nyata yang dicantumkan dalam dokumentasi.

## C. Temuan dan perbaikan

1. **DocumentPolicy**: Super Admin sebelumnya mendapat 403 pada detail dokumen. `app/Policies/DocumentPolicy.php:29` sekarang memasukkan `RoleName::SuperAdmin`.
2. **Referensi penduduk invalid**: input bukan UUID memicu 500 karena PostgreSQL menolak cast UUID. `app/Services/Citizen/CitizenService.php:97` sekarang mengembalikan `null` lebih awal sehingga halaman menghasilkan 404.
3. **Isolasi Fuseki**: `phpunit.xml` dan `tools/fuseki/run-testing.sh` sekarang secara eksplisit memakai port/dataset/TDB2 pengujian; path produksi ditolak.
4. **Akun uji**: `TestingAdminSeeder` membuat akun `admin@pao.test` secara idempotent dengan environment guard; password tidak didokumentasikan.
5. **Skrip black box**: perbaikan CSRF token, endpoint publik, struktur respons API, dan autentikasi untuk skenario injeksi.

Rincian ada di `temuan-dan-perbaikan.md`.

## D. Pengujian otomatis

- Suite lengkap: `181 passed (1903 assertions)`.
- Pint: passed.
- Bukti: `evidence/automated-all.txt`, `evidence/pint.txt`, `evidence/document-policy-after-fix.txt`, `evidence/authentication.txt`, `evidence/search.txt`, `evidence/fuseki-integration.txt`.

Rincian ada di `hasil-automated-test.md`.

## E. Pengujian black box

- 49 skenario dijalankan terhadap aplikasi dan Fuseki pengujian yang sudah di-seed.
- Hasil akhir: **49 Berhasil**.
- Bug aplikasi yang ditemukan black box (500 untuk referensi penduduk invalid) sudah diperbaiki dan diverifikasi ulang menjadi 404.
- Kegagalan awal akibat konfigurasi skrip black box sudah dikoreksi dan tidak disamarkan sebagai keberhasilan aplikasi.

Tabel lengkap ada di `pengujian-blackbox.md`; data mentah ada di `evidence/blackbox-results.tsv`.

## F. Ontologi, RDF, dan SPARQL

- Validasi Turtle, OWL/Turtle equivalence, SHACL valid/invalid, dan SPARQL contoh: lulus.
- HermiT: `Consistent: true`, `Unsatisfiable classes: 0`, inferensi `ElectronicIdentityCard → IdentityDocument → PopulationDocument` terverifikasi.
- Sync PostgreSQL ke Fuseki: 8 warga, 3 keluarga, 6 dokumen pada kedua sumber; graph 38383 byte dengan 9 mapping.
- Fallback saat Fuseki mati tetap menghasilkan pencarian PostgreSQL dengan status `unavailable`.

Rincian ada di `pengujian-ontologi.md` dan `pengujian-integrasi-rdf-sparql.md`.

## G. Keamanan dan PII

- Token Sanctum dicabut saat logout; token lama ditolak.
- Role terbatas tidak dapat masuk halaman admin/detail dokumen.
- `identity_number` ditolak pada pencarian publik tetapi diterima pada API oleh operator.
- Injeksi SQL/SPARQL tidak mengeksekusi query; endpoint SPARQL tidak terekspos.
- Nomor identitas dan dokumen sensitif tidak muncul pada respons API maupun halaman web.
- Graph RDF hanya memakai referensi pseudonim dan metadata.

## H. Status akhir

| Item | Status |
|---|---|
| Semua test otomatis | Berhasil |
| Semua skenario black box | Berhasil |
| Validasi ontologi dan reasoner | Berhasil |
| Integrasi Fuseki test | Berhasil |
| Isolasi produksi | Berhasil |
| Deploy produksi / regression produksi | Belum Diuji |
| Commit git | Tidak dilakukan |

Tidak ada item yang dinyatakan Berhasil tanpa bukti eksekusi. Satu-satunya area yang sengaja `Belum Diuji` adalah produksi live, sesuai batasan pengujian.

## I. Catatan dan rekomendasi

- Jalankan seed ulang `pao_test` dan `pao:semantic-sync --verify` sebelum black box, karena `RefreshDatabase` mengosongkan database.
- Selalu gunakan `tools/fuseki/run-testing.sh`, bukan `tools/fuseki/run.sh`, untuk pengujian.
- Sebelum produksi, jalankan regresi terpisah dengan kredensial dan endpoint produksi yang dikelola tim deploy; jangan memakai prosedur destruktif.
- Pertimbangkan menambah validasi format referensi di level FormRequest/route binding agar kontrak URL lebih eksplisit, meskipun perlindungan di service sudah mencegah 500.
- Working tree masih memiliki perubahan dari sesi sebelumnya dan sesi ini; tinjau `git status` sebelum membuat commit.
