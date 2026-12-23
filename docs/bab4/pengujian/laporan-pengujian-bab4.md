# Laporan Hasil Pengujian Bab IV

Laporan ini menyajikan hasil aktual pengujian aplikasi **PAO Semantic** untuk kebutuhan substansi 4.5.1 dan 4.5.2. Seluruh angka dan status berasal dari eksekusi program pengujian yang disimpan sebagai bukti di direktori `docs/bab4/pengujian/`.

## Lingkungan Pengujian

| Komponen | Versi/Konfigurasi |
|---|---|
| PHP | 8.5.12 (CLI) |
| Laravel | 12.75.0 |
| Java | 17.0.12 LTS |
| Apache Jena | 5.6.0 (`jena-arq`, `jena-shacl`, `jena-cmds`) |
| Database pengujian | PostgreSQL 18.4, `pao_test` (unit/feature), `pao_bb_test` (blackbox) |
| Fuseki pengujian | `jena-fuseki-main` in-memory, port 3131 (sinkronisasi) dan port 3130 (query) |
| Aplikasi web | PHP built-in server `http://127.0.0.1:8765` |
| Ontologi | `ontology/population-administration.ttl` dan `.owl` |
| SHACL | `ontology/population-shapes.ttl` |
| Query | `ontology/queries/document-summary.rq`, `ontology/queries/person-family.rq` |

Database produksi `pao` dan direktori TDB2 `storage/fuseki/pao/` tidak digunakan/diubah dalam pengujian ini.

---

## 4.5.1 Pengujian Konsistensi dan Validasi Ontologi

### 1. Tujuan

Menguji struktur OWL/RDF, konsistensi ontologi, kepatuhan data terhadap aturan SHACL, eksekusi query SPARQL, dan sinkronisasi RDF antara PostgreSQL dan Fuseki menggunakan artefak yang benar-benar digunakan aplikasi.

### 2. Metode

1. Memeriksa keberadaan dan keterbacaan file ontologi/SHACL/query.
2. Memvalidasi sintaks Turtle dengan `riot --validate` dan menghitung triple dengan `riot --count`.
3. Menghitung kelas, object property, datatype property, domain/range, individu, dan namespace memakai query SPARQL atas file TTL aktual.
4. Menjalankan SHACL Apache Jena terhadap dua dataset: data sintetis valid dan fixture invalid.
5. Menjalankan query SPARQL ke instance Fuseki pengujian terpisah.
6. Menjalankan `pao:semantic-sync --verify` pada database dan dataset pengujian terpisah.
7. Mekanisme `assertIri`/`escapeLiteral` diverifikasi dengan unit test yang tersedia.

### 3. Pengujian Struktur OWL/RDF

Ringkasan (detail: `ontologi/hasil-pemeriksaan-struktur.md`):

| Kode | Aspek | Status | Hasil |
|---|---|---|---|
| OWL-01 | File ontologi tersedia | Berhasil | 5 artefak ditemukan dan terbaca |
| OWL-02 | Sintaks RDF | Berhasil | `riot --validate` lolos untuk semua file |
| OWL-03 | Deklarasi ontologi | Berhasil | IRI `http://example.org/pao`, label, versi 1.0.0, versionIRI, creator terbaca |
| OWL-04 | Deklarasi kelas | Berhasil | 41 kelas |
| OWL-05 | Object Property | Berhasil | 15 object property |
| OWL-06 | Datatype Property | Berhasil | 18 datatype property |
| OWL-07 | Domain dan Range | Berhasil | 33 properti, 0 tanpa domain, 0 tanpa range |
| OWL-08 | Individu | Berhasil | 19 baris individu/tipe dari `synthetic-individuals.ttl` |
| OWL-09 | Namespace | Berhasil | 6 prefix, namespace utama `http://example.org/pao#` |
| OWL-10 | RDF Graph | Berhasil | Graph dapat dimuat/dihitung oleh parser |

### 4. Pengujian Konsistensi OWL

Detail: `ontologi/hasil-konsistensi-owl.md`.

| Aspek | Status |
|---|---|
| Parser RDF/OWL memuat ontologi | Berhasil |
| Ketersediaan reasoner OWL (HermiT/Pellet/Openllet) | Tidak Tersedia |
| Eksekusi reasoner & pemeriksaan konsistensi | Tidak Dapat Diuji |
| Unsatisfiable class | Tidak Dapat Diuji |
| Konflik aksioma | Tidak Dapat Diuji |

Konsistensi OWL formal **tidak dinyatakan lulus** karena tidak ada reasoner yang tersedia. Validasi SHACL adalah pengujian berbeda dan tidak dipakai sebagai pengganti reasoning OWL.

### 5. Pengujian Validasi SHACL

Detail: `ontologi/hasil-validasi-shacl.md`, `ontologi/detail-hasil-validasi.json`.

| Dataset | Conforms | Pelanggaran | Keterangan |
|---|---|---:|---|
| Data valid (`data-uji-valid.ttl`) | true | 0 | Seluruh NodeShape terpenuhi |
| Data tidak valid (`data-uji-invalid.ttl`) | false | 2 | Dokumen tanpa `hasDocumentType` dan tanpa `documentReference` terdeteksi |

Jumlah NodeShape yang digunakan: 5. Pelanggaran pada data invalid memiliki severity Shacl Violation, focus node `pao:document_invalid`, dan pesan dari SHACL shape yang sudah ada. Tidak ada aturan baru yang dibuat untuk menghasilkan kegagalan.

### 6. Pengujian SPARQL

Detail: `ontologi/hasil-pengujian-sparql.md`.

| Kode | Pengujian | Status | Hasil |
|---|---|---|---|
| SPARQL-01 | Koneksi endpoint | Berhasil | HTTP 200 |
| SPARQL-02 | SELECT | Berhasil | 5 baris (LIMIT 5) |
| SPARQL-03 | ASK | Berhasil | boolean=true |
| SPARQL-04 | Document Summary | Berhasil | Query proyek berjalan |
| SPARQL-05 | Person Family | Berhasil | Query proyek berjalan |
| SPARQL-06 | Format respons | Berhasil | `application/sparql-results+json` |
| SPARQL-07 | Validasi IRI | Berhasil | `assertIri` menolak IRI tidak valid (unit test) |
| SPARQL-08 | Keamanan literal | Berhasil | `escapeLiteral` meng-escape karakter khusus (unit test) |

Endpoint utama `127.0.0.1:3030` tidak aktif pada saat pengujian; pengujian endpoint memakai instance Fuseki terpisah agar tidak mengubah dataset produksi.

### 7. Pengujian Sinkronisasi RDF

Detail: `ontologi/hasil-sinkronisasi-rdf.md`.

Perintah `pao:semantic-sync --verify` pada database dan dataset pengujian menghasilkan:

```
Graf semantik diperbarui (38016 byte, 9 mapping baru).
PostgreSQL : 8 warga, 3 keluarga, 6 dokumen
Fuseki     : 8 warga, 3 keluarga, 6 dokumen (available)
```

URI yang dihasilkan pseudonim (`.../person/<uuid>`), tidak ada predicate nama warga pada graf.

### 8. Kesimpulan 4.5.1

Seluruh pengujian struktur OWL/RDF, validasi SHACL, query SPARQL, dan sinkronisasi RDF pada lingkungan pengujian berhasil. Pengujian konsistensi OWL dengan reasoner belum dapat dilakukan karena dependensi reasoner tidak tersedia; hal ini dicatat sebagai keterbatasan, bukan sebagai hasil lulus.

---

## 4.5.2 Pengujian BlackBox

### 1. Tujuan

Menguji perilaku aplikasi dari sisi masukan/keluaran pengguna melalui antarmuka web tanpa menguji implementasi internal.

### 2. Metode

Aplikasi dijalankan dengan PHP built-in server pada `http://127.0.0.1:8765` menggunakan database pengujian `pao_bb_test`. Setiap skenario dijalankan dengan request HTTP nyata (GET/POST), CSRF token diambil dari halaman aplikasi, dan status/respons aktual dicatat.

### 3. Data Pengujian

Data sintetis dari seeder aplikasi; akun demo `superadmin@pao.test`, `operator@pao.test` dengan kata sandi demo lingkungan testing. Tidak ada NIK/data pribadi nyata yang dipakai. Detail: `blackbox/data-uji.md`.

### 4. Skenario dan Hasil

Ringkasan tabel hasil: `blackbox/hasil-blackbox.md`; data mesin: `blackbox/hasil-blackbox.json`; skenario: `blackbox/skenario-blackbox.md`.

| Metrik | Jumlah |
|---|---:|
| Skenario terdaftar | 20 kode (BB-01..BB-20) |
| Eksekusi aktual | 23 baris |
| Berhasil | 23 |
| Gagal | 0 |
| Tidak Dapat Diuji | 0 |
| Fitur Tidak Tersedia | 0 |

Persentase keberhasilan = (23 / 23) × 100% = **100%**.

BB-19 dihitung sebagai empat eksekusi karena menguji empat endpoint administrasi yang berbeda. Semua skenario yang dijalankan dimasukkan dalam penyebut; tidak ada skenario yang dikeluarkan dari perhitungan.

### 5. Bukti Pengujian

- `blackbox/hasil-blackbox.json` — status HTTP, lokasi redirect, dan potongan pesan error aktual.
- `blackbox/screenshots/*.html` — HTML hasil render dari server aplikasi yang berjalan (bukan tiruan).
- `blackbox/ringkasan-blackbox.md` — ringkasan perhitungan dan temuan.

### 6. Kesimpulan 4.5.2

Seluruh 23 eksekusi blackbox berhasil. Aplikasi menangani login, logout, pencarian publik/internal, validasi input, pembatasan atribut identitas, detail warga/dokumen, status Fuseki tidak tersedia, kontrol akses, fungsi administrasi, dan audit log sesuai hasil yang diharapkan.

---

## Pemeriksaan Akhir

- Program pengujian: `ontologi/run-structure-checks.py`, `ontologi/run-shacl-checks.py`, `blackbox/blackbox-runner.py`.
- Test suite bawaan: `php artisan test --testsuite=Unit` (12 test lulus) dan `php artisan test --testsuite=Feature` (150 test lulus) dengan database pengujian terpisah.
- Pipeline validasi bawaan: `bash tools/validation/validate.sh` (SEMUA VALIDASI LULUS).
- Tidak ada perubahan kode aplikasi yang dibuat untuk pengujian ini.
- File hasil pengujian tersimpan pada struktur `docs/bab4/pengujian/` sesuai permintaan.
