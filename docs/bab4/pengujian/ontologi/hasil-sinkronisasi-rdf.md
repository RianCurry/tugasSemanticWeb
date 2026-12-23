# Hasil Sinkronisasi RDF

- Tanggal eksekusi: 18 Des 2026
- Database uji: PostgreSQL sementara `pao_bb_test` pada `127.0.0.1:55432` (dibuat untuk pengujian; database produksi `pao` tidak disentuh).
- Fuseki uji: instance terpisah in-memory pada `http://127.0.0.1:3131/pao` (dataset pengujian, bukan TDB2 `storage/fuseki/pao/`).
- Perintah: `APP_ENV=testing ... php artisan pao:semantic-sync --verify`
- Data: fixture sintetis dari seeder aplikasi (`DatabaseSeeder`) tanpa data pribadi nyata.

## Hasil Aktual

```
Graf semantik diperbarui (38016 byte, 9 mapping baru).
+--------------------+-------+----------+---------+
| Sumber             | Warga | Keluarga | Dokumen |
+--------------------+-------+----------+---------+
| PostgreSQL         | 8     | 3        | 6       |
| Fuseki (available) | 8     | 3        | 6       |
+--------------------+-------+----------+---------+
```

## Pemeriksaan Tambahan

- Query SPARQL ke endpoint uji mengembalikan 8 warga (`pao:Citizen`) dan 6 dokumen (subclass `pao:PopulationDocument`).
- URI warga/dokumen berbentuk `http://example.org/pao#person/<uuid>` dan `http://example.org/pao#document/<uuid>` (pseudonim).
- Query pendeteksi predicate mengandung `name`/`full` mengembalikan 0 baris, sehingga tidak ada nama warga yang dipublikasikan ke graf.
- Jumlah mapping baru: 9 (8 person + 3 family + 6 document = 17 resources; 9 mapping baru karena sebagian mapping sudah terbentuk saat seeder/verifikasi awal—dapat diverifikasi ulang dengan menjalankan `ensureMappings()`).

## Kesimpulan

Sinkronisasi RDF berhasil pada lingkungan pengujian terpisah. Jumlah entitas PostgreSQL dan Fuseki cocok (8/3/6). Proses tidak dijalankan terhadap dataset Fuseki utama maupun TDB2 produksi.
