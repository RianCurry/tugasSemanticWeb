# Ringkasan Pengujian Ontologi

| Kelompok | Total | Berhasil | Gagal | Tidak Dapat Diuji | Tidak Tersedia |
|---|---:|---:|---:|---:|---:|
| Struktur OWL/RDF (OWL-01..OWL-10) | 10 | 10 | 0 | 0 | 0 |
| Konsistensi OWL (reasoner) | 5 aspek | 1 | 0 | 2 | 2* |
| Validasi SHACL | 2 dataset | 2 | 0 | 0 | 0 |
| SPARQL (SPARQL-01..SPARQL-08) | 8 | 8 | 0 | 0 | 0 |
| Sinkronisasi RDF | 1 siklus + 3 pemeriksaan | 4 | 0 | 0 | 0 |

*) Dua aspek (unsatisfiable class, konflik aksioma) bergantung pada reasoner yang tidak tersedia; satu aspek ketersediaan reasoner ditandai Tidak Tersedia, dan satu aspek eksekusi reasoner ditandai Tidak Dapat Diuji.

## Temuan Penting

- Ontologi aktual berisi 41 kelas, 15 object property, 18 datatype property, 19 individu sintetis (dari file `synthetic-individuals.ttl`), 6 prefix, dan seluruh properti memiliki domain/range.
- OWL RDF/XML (`.owl`) dan Turtle (`.ttl`) ekuivalen sebagai RDF menurut pemeriksaan `riot` + `diff` pada pipeline validasi proyek.
- SHACL: 5 NodeShape aktif. Data valid `conforms=true` dengan 0 pelanggaran; fixture invalid terdeteksi dengan 2 pelanggaran.
- SPARQL: endpoint pengujian menjalankan SELECT, ASK, dua query proyek, dan menghasilkan SPARQL JSON. Mekanisme `assertIri` dan `escapeLiteral` teruji melalui unit test.
- Sinkronisasi: pada dataset dan database pengujian, perintah `pao:semantic-sync --verify` berhasil dan jumlah PostgreSQL vs Fuseki cocok (8/3/6). TDB2/dataset produksi tidak disentuh.

## Keterbatasan

- Pengujian konsistensi OWL berbasis reasoner (HermiT/Pellet/Openllet) belum dapat dilakukan karena dependensi tidak tersedia. Ini bukan kegagalan ontologi, melainkan keterbatasan lingkungan pengujian.
- Endpoint Fuseki utama (`127.0.0.1:3030`) tidak aktif saat pengujian; pengujian endpoint memakai instance Fuseki terpisah agar tidak mengganggu data utama.

## Rekomendasi

- Tambahkan dependensi reasoner OWL (mis. HermiT melalui Jena OWL API/Openllet) jika laporan akademik memerlukan bukti konsistensi OWL formal.
- Simpan `detail-hasil-validasi.json` sebagai lampiran bukti validasi SHACL.
- Untuk reproduksi penuh, jalankan `bash tools/validation/validate.sh` dan test suite Laravel dengan database pengujian terpisah.
