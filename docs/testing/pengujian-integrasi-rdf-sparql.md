# Pengujian Integrasi RDF/SPARQL

## Test integrasi

Perintah:

```bash
php artisan test tests/Feature/FusekiIntegrationTest.php --no-progress
```

Hasil pada `fuseki-integration.txt`:

```text
Tests: 6 passed (29 assertions)
```

Skenario:

1. konfigurasi test benar-benar mengarah ke instance terisolasi;
2. publish dan verify terhadap graph uji berhasil;
3. SPARQL dan stored query mengembalikan dokumen semantik dan relasi keluarga;
4. replace/update graph dapat diamati;
5. saat Fuseki mati, pencarian PostgreSQL tetap berjalan dan status semantic menjadi `unavailable`;
6. kegagalan query melempar `SemanticUnavailableException`.

## Sync aplikasi ke Fuseki

`pao:semantic-sync --verify` dijalankan dengan DB `pao_test` dan Fuseki `pao_test`. Hasil `semantic-sync-testing.txt`:

- graph: 38383 byte;
- 9 mapping baru;
- PostgreSQL: 8 warga, 3 keluarga, 6 dokumen;
- Fuseki: 8 warga, 3 keluarga, 6 dokumen.

Jumlah yang sama membuktikan publish tidak kehilangan entitas pada dataset uji.

## PII

`RdfGraphBuilder` hanya menulis referensi pseudonim dan metadata yang diizinkan. Tidak ada nama, tanggal lahir, atau nomor identitas/dokumen mentah yang ditulis ke graph. Pengujian keamanan juga memastikan nomor sensitif tidak muncul pada respons API atau halaman web.

## Black box terkait

- Baris 33: enrichment tersedia saat Fuseki hidup → `Berhasil`.
- Baris 34: `data.semantic.status = available` → `Berhasil`.
- Baris 47: endpoint SPARQL tidak terekspos → `Berhasil`.
