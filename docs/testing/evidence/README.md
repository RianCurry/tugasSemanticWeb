# Dokumentasi Bukti Pengujian Ontologi PAO Semantic

## Tujuan Pengujian
Mendokumentasikan bukti eksekusi nyata pengujian validasi ontologi dan pemeriksaan konsistensi/inferensi reasoner HermiT pada proyek PAO Semantic. Bukti ini dihasilkan dari output skrip aktual (bukan simulasi/manual).

## Waktu Eksekusi
- 2026-12-20 10:50:55 WIB

## Perintah yang Dijalankan
1. Validasi ontologi (Apache Jena riot/shacl/arq):
   ```bash
   ./tools/validation/validate.sh
   ```
2. Konsistensi + inferensi ontologi (HermiT/OWL API):
   ```bash
   ./tools/reasoner/run.sh
   ```

## File Output Hasil Pengujian
- `docs/testing/evidence/ontology-validation.txt` — log lengkap validasi ontologi (output aktual).
- `docs/testing/evidence/reasoner-hermit.txt` — log lengkap HermiT (output aktual).
- `docs/testing/evidence/ontology-test-report.html` — halaman dokumentasi yang menampilkan log aktual.
- `docs/testing/evidence/_shot-validation.html` — halaman render untuk screenshot validasi.
- `docs/testing/evidence/_shot-hermit.html` — halaman render untuk screenshot HermiT.
- `docs/testing/evidence/_shot-summary.html` — halaman render untuk screenshot ringkasan.

## Daftar Screenshot
- `docs/testing/screenshots/01-validasi-ontologi.png` (1366x2400) — perintah + sintaks Turtle + kesetaraan OWL/TTL + SHACL valid/invalid + 2 kueri SPARQL + kesimpulan.
- `docs/testing/screenshots/02-konsistensi-ontologi-hermit.png` (1366x1800) — perintah HermiT + Consistent + Unsatisfiable Classes + inferensi ElectronicIdentityCard + inferensi document_001.
- `docs/testing/screenshots/03-ringkasan-pengujian-ontologi.png` (1366x1200) — ringkasan status akhir berdasarkan output aktual.

## Ringkasan Hasil Validasi
- Status: **BERHASIL / SEMUA VALIDASI LULUS (sesuai output skrip)**
- Sintaks Turtle (.ttl): lulus (riot validate untuk 4 file).
- Kesetaraan OWL RDF/XML dan Turtle: lulus (tidak ada diff).
- SHACL data sintetis valid: conforms (lulus).
- SHACL data tidak valid (fixture invalid): violation terdeteksi (lulus).
- Kueri SPARQL: `ontology/queries/document-summary.rq` OK, `ontology/queries/person-family.rq` OK.
- Kalimat akhir skrip: `SEMUA VALIDASI LULUS.` (muncul dari skrip, bukan ditambahkan manual).

## Ringkasan Hasil HermiT
- Status: **BERHASIL**
- Consistent: `true`
- Unsatisfiable classes: `0`
- Inferensi `ElectronicIdentityCard`: mencakup `owl#Thing`, `pao#IdentityDocument`, `pao#PopulationDocument`.
- Inferensi individu `document_001`: mencakup `owl#Thing`, `pao#ElectronicIdentityCard`, `pao#IdentityDocument`, `pao#PopulationDocument`.

## Catatan
- Pengujian dijalankan nyata via skrip proyek yang sudah ada; tidak ada perubahan pada ontologi/SHACL/data/kode aplikasi.
- Screenshot diambil dengan Chromium headless dari halaman HTML yang merender log aktual.
- Data yang digunakan adalah data sintetis/fixture proyek; tidak ada data pribadi penduduk nyata yang ditampilkan.
- Dependensi proyek utama tidak diubah untuk pengambilan screenshot.
