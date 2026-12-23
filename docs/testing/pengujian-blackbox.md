# Pengujian Black Box

Pengujian dijalankan terhadap stack pengujian yang sudah di-seed:

- aplikasi: `http://127.0.0.1:8000` (`APP_ENV=testing`, `DB_DATABASE=pao_test`);
- Fuseki: `http://127.0.0.1:3031`, dataset `pao_test`;
- skrip: `tools/testing/blackbox-audit.sh`;
- hasil mentah: `docs/testing/evidence/blackbox-results.tsv`;
- log: `docs/testing/evidence/blackbox-run.log`.

## Ringkasan

| Putaran | Berhasil | Gagal | Keterangan |
|---|---:|---:|---|
| Awal | 33 | 16 | Kegagalan terutama karena skrip tidak mengirim CSRF token, salah endpoint untuk aturan publik, dan salah membaca struktur respons API. Satu bug aplikasi nyata: referensi penduduk invalid menghasilkan 500. |
| Akhir | 49 | 0 | Setelah perbaikan aplikasi dan koreksi skrip, semua skenario berstatus `Berhasil`. |

Bug aplikasi yang diperbaiki: `CitizenService::findByReference()` sekarang mengembalikan `null` untuk referensi bukan UUID sehingga `CitizenController` mengembalikan 404, bukan 500.

Koreksi skrip yang dilakukan:

- POST web `/search` mengirim cookie dan `_token` CSRF.
- Skenario `identity_number` publik diuji melalui `/search` web, bukan API yang memang memerlukan autentikasi.
- Pemeriksaan status semantik memakai `data.semantic.status`.
- Injeksi SQL/SPARQL diuji dengan token operator dan ekspektasi `200`/`no_match`.

## Hasil akhir per skenario

| No | Fitur | Skenario | Diharapkan | Aktual | Status |
|---:|---|---|---|---|---|
| 1 | Health | GET /api/v1/health | 200 | 200 | Berhasil |
| 2 | Health | Status database ok | mengandung:"status":"ok" | ditemukan | Berhasil |
| 3 | Health | Fuseki testing reachable | mengandung:"status":"reachable" | ditemukan | Berhasil |
| 4 | Halaman utama | GET / tanpa login | 200 | 200 | Berhasil |
| 5 | Halaman utama | GET /login | 200 | 200 | Berhasil |
| 6 | Autentikasi | GET /dashboard tanpa login | 302 | 302 | Berhasil |
| 7 | Autentikasi | Login admin pengujian (web) | 302 | 302 | Berhasil |
| 8 | Autentikasi | Login password salah | 302 | 302 | Berhasil |
| 9 | Autentikasi | Login admin pengujian (API) | 200 | 200 | Berhasil |
| 10 | Autentikasi | Token API diterbitkan | non-kosong | non-kosong | Berhasil |
| 11 | Autentikasi | GET /api/v1/auth/me | 200 | 200 | Berhasil |
| 12 | Autentikasi | Logout API | 200 | 200 | Berhasil |
| 13 | Autentikasi | Token setelah logout ditolak | 401 | 401 | Berhasil |
| 14 | Otorisasi | Dashboard admin tanpa login | 302 | 302 | Berhasil |
| 15 | Otorisasi | Operator ke /admin/users (sesi) | 403 | 403 | Berhasil |
| 16 | Otorisasi | Administrator ke /admin/users | 200 | 200 | Berhasil |
| 17 | Otorisasi | Administrator ke /admin/audit-logs | 200 | 200 | Berhasil |
| 18 | Otorisasi | Researcher ke /admin/users | 403 | 403 | Berhasil |
| 19 | Pencarian | Public dua atribut valid | 200 | 200 | Berhasil |
| 20 | Pencarian | Hasil publik dua atribut | mengandung:Cocok penuh | ditemukan | Berhasil |
| 21 | Pencarian | Public lebih dari dua atribut | 200 | 200 | Berhasil |
| 22 | Pencarian | Public satu atribut | 302 | 302 | Berhasil |
| 23 | Pencarian | Public atribut kosong | 302 | 302 | Berhasil |
| 24 | Pencarian | Public data tidak ditemukan | 200 | 200 | Berhasil |
| 25 | Pencarian | Status tidak ditemukan | mengandung:Tidak ditemukan | ditemukan | Berhasil |
| 26 | Pencarian | Variasi huruf besar | 200 | 200 | Berhasil |
| 27 | Pencarian | Spasi berlebih | 200 | 200 | Berhasil |
| 28 | Pencarian | Nama mirip | 200 | 200 | Berhasil |
| 29 | Pencarian | Kombinasi berbeda | 200 | 200 | Berhasil |
| 30 | Pencarian | Public menolak identity_number (web) | 302 | 302 | Berhasil |
| 31 | Pencarian | Operator menerima identity_number (API) | 200 | 200 | Berhasil |
| 32 | Pencarian | Pencarian API tanpa login | 401 | 401 | Berhasil |
| 33 | Pencarian | Enrichment tersedia saat Fuseki hidup | 200 | 200 | Berhasil |
| 34 | Pencarian | Status semantik available | mengandung:"semantic":{"status":"available" | ditemukan | Berhasil |
| 35 | Detail penduduk | Operator membuka detail | 200 | 200 | Berhasil |
| 36 | Detail dokumen | Operator membuka detail | 200 | 200 | Berhasil |
| 37 | Detail dokumen | Menampilkan referensi | mengandung:3cacecc8-0f57-4777-b68a-64dee26ff0b6 | ditemukan | Berhasil |
| 38 | Detail dokumen | Operator membuka riwayat | 200 | 200 | Berhasil |
| 39 | Detail dokumen | Super Admin membuka detail | 200 | 200 | Berhasil |
| 40 | Detail dokumen | Researcher ditolak | 403 | 403 | Berhasil |
| 41 | Detail dokumen | API dokumen berdasarkan ID numerik | 200 | 200 | Berhasil |
| 42 | Detail dokumen | ID dokumen dimanipulasi | 404 | 404 | Berhasil |
| 43 | Detail penduduk | ID penduduk dimanipulasi | 404 | 404 | Berhasil |
| 44 | Keamanan | Tanpa autentikasi ke API dokumen | 401 | 401 | Berhasil |
| 45 | Keamanan | Injeksi SQL pada pencarian | 200 | 200 | Berhasil |
| 46 | Keamanan | Injeksi SPARQL pada pencarian | 200 | 200 | Berhasil |
| 47 | Keamanan | Endpoint SPARQL tidak terekspos | 404 | 404 | Berhasil |
| 48 | Keamanan | Respons API dokumen | 200 | 200 | Berhasil |
| 49 | Keamanan | Nomor dokumen sensitif tidak bocor | tidak mengandung:"document_number" | tidak ditemukan | Berhasil |

Status akhir: **49 Berhasil, 0 Gagal, 0 Belum Diuji**.
