# Pengujian Pencarian

## Aturan yang diverifikasi

- Pencarian publik membutuhkan minimal dua atribut identitas.
- Pencarian publik menolak `identity_number`; validasi menghasilkan redirect dengan error session.
- Hasil publik menyembunyikan referensi, sumber data, nama lengkap, dan tanggal lahir mentah.
- Endpoint `POST /api/v1/search/citizens` membutuhkan autentikasi; operator dengan izin `search-citizens` boleh memakai `identity_number`.
- Format respons API yang benar adalah `data.match_status` dan `data.semantic.status`; kunci internal `semantic_status` tidak diekspos sebagai kunci datar.
- Bila Fuseki hidup dan mapping tersedia, `data.semantic.status = available`.
- Bila Fuseki mati, pencarian PostgreSQL tetap berjalan dan status menjadi `unavailable`.

## Variasi input

Black box menguji:

- dua atribut valid;
- lebih dari dua atribut;
- satu atribut dan atribut kosong;
- data tidak ditemukan;
- huruf besar;
- spasi berlebih;
- nama sebagian;
- kombinasi tanggal lahir + nama ibu;
- penolakan `identity_number` pada pencarian web publik;
- penerimaan `identity_number` pada API oleh operator.

Semuanya berstatus `Berhasil` pada hasil akhir.

## CSRF

POST `/search` adalah rute web Laravel dan memerlukan token CSRF. Skrip black box awal mengirim POST tanpa token sehingga mendapat `419`. `tools/testing/blackbox-audit.sh:67-75` sekarang:

1. mengambil cookie jar;
2. membuka `/search`;
3. membaca `_token` dari HTML;
4. mengirim token dan cookie pada setiap POST web.

## Keamanan input

Injeksi SQL dan SPARQL diuji sebagai input string biasa pada API yang sudah terautentikasi. Keduanya menghasilkan `200` dengan status `no_match`, bukan `422` dan bukan eksekusi query berbahaya. Test `SecurityTest::test_search_input_cannot_inject_sql()` juga menegaskan perilaku ini. Endpoint `/api/v1/sparql` tetap tidak tersedia (`404`).

## Hasil

Perintah:

```bash
php artisan test tests/Feature/PublicSearchAndRegistrationTest.php \
  tests/Feature/CitizenSearchTest.php \
  tests/Feature/SemanticSearchTest.php \
  tests/Feature/WebFrontendTest.php --no-progress
```

Hasil pada `search.txt`:

```text
Tests: 48 passed (182 assertions)
```

Black box baris 19–34 seluruhnya `Berhasil`; baris 45–47 mengonfirmasi injeksi SQL/SPARQL tidak mengeksekusi query dan endpoint SPARQL tidak terekspos.
