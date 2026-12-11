# PHASE 03 — Ontology Development

Status: DONE
Tanggal: 2026-12-10

## Tujuan
Membangun ontologi OWL 2 DL untuk administrasi kependudukan (PAO), shapes SHACL,
individu sintetis, serta toolchain validasi (HermiT dan Apache Jena) sehingga ontologi
terbukti konsisten, dapat di-query dengan SPARQL, dan mampu mendeteksi pelanggaran
constraint sebelum integrasi ke Fuseki.

## Deliverables

### Ontologi (`ontology/`)
| File | Isi |
| --- | --- |
| `population-administration.ttl` | TBox OWL 2 DL dalam Turtle (280 triples) |
| `population-administration.owl` | Serialisasi RDF/XML yang setara dengan file Turtle |
| `population-shapes.ttl` | 5 `sh:NodeShape` untuk validasi dokumen, status, person, citizen, provenance |
| `synthetic-individuals.ttl` | ABox sintetis (pseudonim) yang mencerminkan dataset PHASE 2 |
| `fixtures/invalid-document.ttl` | Fixture sengaja tidak valid untuk menguji SHACL |
| `queries/document-summary.rq` | SPARQL ringkasan dokumen + kategori + status + provenance |
| `queries/person-family.rq` | SPARQL relasi warga dan referensi ibu |

Cakupan ontologi:

- **41 kelas**: `Person`/`Citizen`, `Identity`/`PersonalIdentity`, `Family`/`FamilyUnit`,
  hierarki `PopulationDocument` (identitas, keluarga, catatan sipil, sertifikat administrasi),
  `DocumentType`, `DocumentStatus`, `DocumentStatusAssertion`, `AdministrativeRegion`
  (province/regency/city/district/village), `GovernmentInstitution`, dan `DataProvenance`.
- **15 object property**: `hasIdentity`, `hasMother`, `hasFather`, `hasParent`, `hasChild`,
  `belongsToFamily`, `hasFamilyMember`, `hasDocument`, `hasDocumentType`,
  `hasStatusAssertion`, `assertsStatus`, `issuedBy`, `issuedInRegion`, `residesIn`,
  `sourcedFrom` — lengkap dengan `domain`, `range`, `subPropertyOf`, `inverseOf`, dan
  karakteristik `Functional`.
- **18 data property**: referensi pseudonim (`personReference`, `identityReference`,
  `documentReference`), atribut person/dokumen, status historis, dan metadata provenance.
- **5 individu status**: `ActiveStatus`, `InactiveStatus`, `InvalidStatus`, `RevokedStatus`,
  `UnknownStatus` — status sebagai individu, bukan subclass (SDD 5.6).

### Toolchain validasi
| File | Fungsi |
| --- | --- |
| `tools/reasoner/CheckOntology.java` | Driver HermiT: konsistensi, kelas unsatisfiable, inferensi superclass/tipe |
| `tools/reasoner/pom.xml` | Dependency OWLAPI 3.4.10 + HermiT 1.3.8.4 |
| `tools/reasoner/run.sh` | Konversi ABox Turtle → RDF/XML lalu menjalankan HermiT |
| `tools/validation/pom.xml` | Dependency Apache Jena 5.6.0 (`jena-arq`, `jena-shacl`, `jena-cmds`) |
| `tools/validation/validate.sh` | Pemeriksaan sintaks, kesetaraan OWL/Turtle, SHACL, dan SPARQL |

## Verifikasi

Perintah:

```bash
./tools/validation/validate.sh
./tools/reasoner/run.sh
```

Hasil:

1. **Sintaks Turtle** — seluruh file `.ttl` (ontologi, shapes, individu, fixture) lolos
   `riot --validate`.
2. **Kesetaraan OWL vs Turtle** — keduanya menghasilkan 280 triples dan diff N-Triples
   kosong; file `.owl` benar-benar representasi RDF/XML dari ontologi Turtle.
3. **HermiT (OWL 2 DL)**:
   ```
   Consistent: true
   Unsatisfiable classes: 0
   ```
   Inferensi terbukti: `ElectronicIdentityCard` → `IdentityDocument` → `PopulationDocument`,
   dan individu `document_001` diklasifikasikan sebagai ketiga kelas tersebut.
4. **SHACL**:
   - Data sintetis → `Conforms`.
   - Fixture `document_invalid` → pelanggaran terdeteksi pada `pao:documentReference`
     dan `pao:hasDocumentType` (keduanya wajib tepat satu).
5. **SPARQL** — `document-summary.rq` dan `person-family.rq` berjalan dan mengembalikan
   hasil yang diharapkan (2 dokumen, 3 warga, relasi ibu `SYN-0001` → `SYN-0002`).

## Catatan & Keputusan
- OWLAPI 3.x belum memiliki parser Turtle; ABox dikonversi ke RDF/XML dengan Jena sebelum
  dijalankan pada HermiT. Tidak ada duplikasi ABox yang disimpan di repository.
- `population-administration.owl` adalah serialisasi RDF/XML dari TBox; sumber yang diedit
  adalah `.ttl`. Script validasi menjaga keduanya tetap setara.
- Individu sintetis boleh memuat nama/tanggal lahir fiktif untuk pengujian. Graf produksi
  pada PHASE 7 hanya boleh memuat referensi pseudonim; atribut sensitif tetap di PostgreSQL.
- Fuseki belum dijalankan pada fase ini; validasi memakai toolchain Jena native yang sama
  dengan yang akan dipakai pada PHASE 7.
- Protégé dapat membuka `population-administration.owl` (RDF/XML standar). Pemeriksaan
  otomatis dilakukan dengan HermiT/Jena karena Protégé bersifat GUI.

## Acceptance Criteria
| Kriteria | Status |
| --- | --- |
| Ontologi OWL 2 DL dapat dibuka di Protégé | OK (RDF/XML valid, teruji parser OWLAPI) |
| Reasoner tanpa inconsistency | OK (HermiT: consistent, 0 unsatisfiable) |
| SPARQL berjalan | OK (2 query contoh) |
| SHACL mendeteksi pelanggaran constraint | OK (fixture invalid terdeteksi) |
| OWL dan Turtle konsisten | OK (280 triples, diff kosong) |
