# Hasil Konsistensi OWL

- Tanggal pemeriksaan: 2026-12-18 13:16:55 WIB
- Alat yang diperiksa: Apache Jena (riot/shacl/arq) tersedia; HermiT/Pellet/OWL reasoner tidak ditemukan dalam dependensi proyek (`tools/validation/pom.xml` hanya berisi jena-arq, jena-shacl, jena-cmds).

## Hasil

| Aspek | Status | Keterangan |
|---|---|---|
| Ketersediaan reasoner OWL | Tidak Tersedia | Tidak ada dependensi/skrip reasoner (HermiT/Pellet/Openllet) di repository. |
| Pemuatan ontologi oleh parser RDF/OWL (riot) | Berhasil | Ontologi TTL/OWL dapat diparsing dan dihitung triple-nya (lihat OWL-02/OWL-10). |
| Pemeriksaan konsistensi OWL oleh reasoner | Tidak Dapat Diuji | Reasoner OWL tidak tersedia di lingkungan/proyek; tidak ada klaim ontologi konsisten secara reasoning OWL. |
| Pemeriksaan unsatisfiable class | Tidak Dapat Diuji | Membutuhkan reasoner OWL. |
| SHACL conformance (bukan konsistensi OWL) | Berhasil | Data sintetis conforms terhadap SHACL; lihat `hasil-validasi-shacl.md`. |

## Kesimpulan

Pengujian konsistensi OWL berbasis reasoner **belum dapat dinyatakan lulus** karena reasoner tidak tersedia. Yang berhasil diverifikasi adalah validitas sintaks RDF, keterbacaan graph, dan validasi SHACL. Untuk pengujian konsistensi OWL penuh diperlukan penambahan dependensi reasoner (mis. HermiT/Openllet) dan skrip pengujian terpisah.
