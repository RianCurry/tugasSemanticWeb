# Pengujian Ontologi

Semua hasil di bawah berasal dari eksekusi nyata, bukan klaim statis.

## Validasi Turtle, OWL, SHACL, dan SPARQL

Perintah:

```bash
./tools/validation/validate.sh > docs/testing/evidence/ontology-validation.txt 2>&1
```

Exit code: `0`.

Bukti `ontology-validation.txt` menunjukkan:

1. Sintaks Turtle untuk `population-administration.ttl`, `population-shapes.ttl`, `synthetic-individuals.ttl`, dan `fixtures/invalid-document.ttl` lulus.
2. Kesetaraan representasi OWL RDF/XML dan Turtle lulus.
3. SHACL pada data sintetis `conforms`.
4. SHACL pada fixture invalid menghasilkan violation sesuai harapan.
5. `document-summary.rq` dan `person-family.rq` dapat dieksekusi.
6. Baris akhir: `SEMUA VALIDASI LULUS.`

## Reasoner HermiT

Perintah:

```bash
./tools/reasoner/run.sh > docs/testing/evidence/reasoner-hermit.txt 2>&1
```

Exit code: `0`.

Bukti `reasoner-hermit.txt` menunjukkan:

- `Consistent: true`
- `Unsatisfiable classes: 0`
- `ElectronicIdentityCard` memiliki superclass `owl#Thing`, `pao#IdentityDocument`, dan `pao#PopulationDocument`.
- `document_001` di-infer sebagai `owl#Thing`, `pao#ElectronicIdentityCard`, `pao#IdentityDocument`, dan `pao#PopulationDocument`.

Dengan demikian, klaim konsistensi ontologi dan inferensi hierarki kategori dokumen dapat dipakai dalam laporan akhir.

## Hubungan dengan aplikasi

`FusekiIntegrationTest` memastikan query SPARQL dan stored query dapat dijalankan terhadap graph pengujian, sedangkan `SemanticSearchTest` memastikan status `available` hanya dipakai saat kolaborasi Fuseki berhasil. Bila Fuseki mati, pencarian PostgreSQL tetap berjalan dengan status `unavailable`.
