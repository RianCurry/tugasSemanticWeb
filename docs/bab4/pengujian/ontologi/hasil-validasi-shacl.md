# Hasil Validasi SHACL

- Tanggal eksekusi: 2026-12-18 13:16:55 WIB
- Validator: Apache Jena SHACL (`shacl.shacl validate`)
- Shape: `ontology/population-shapes.ttl`
- Jumlah NodeShape: 5 (<http://example.org/pao#CitizenShape>, <http://example.org/pao#DocumentShape>, <http://example.org/pao#PersonShape>, <http://example.org/pao#ProvenanceShape>, <http://example.org/pao#StatusAssertionShape>)

## Data Uji

- Data valid: `ontology/population-administration.ttl` + `ontology/synthetic-individuals.ttl` (digabung, tanpa PII nyata; menggunakan referensi pseudonim SYN-*).
- Data tidak valid: `ontology/population-administration.ttl` + `ontology/fixtures/invalid-document.ttl` (fixture sengaja melanggar aturan SHACL yang ada: dokumen tanpa `pao:hasDocumentType` dan tanpa `pao:documentReference`).
- Kedua file data uji disalin ke folder hasil: `data-uji-valid.ttl`, `data-uji-invalid.ttl`.

## Hasil

| Dataset | Conforms | Jumlah Pelanggaran | Keterangan |
|---|---:|---:|---|
| Data valid | True | 0 | exit_code=0 |
| Data tidak valid | False | 2 | exit_code=0 |

## Detail Pelanggaran Data Tidak Valid

| Fokus Node | Path | Severity | Pesan | Shape | Constraint |
|---|---|---|---|---|---|
| <http://example.org/pao#document_invalid> | <http://example.org/pao#documentReference> | <http://www.w3.org/ns/shacl#Violation> | "Dokumen wajib memiliki tepat satu referensi pseudonim."@id | _:B870f574b2c015dd58fc184dc3ad6b690 | <http://www.w3.org/ns/shacl#MinCountConstraintComponent> |
| <http://example.org/pao#document_invalid> | <http://example.org/pao#hasDocumentType> | <http://www.w3.org/ns/shacl#Violation> | "Dokumen wajib memiliki tepat satu tipe dokumen."@id | _:B584155a43a943c881b6885a56adeafaa | <http://www.w3.org/ns/shacl#MinCountConstraintComponent> |

## Bukti Laporan Validator (ringkas)

### Data Valid

```
Conforms
```

### Data Tidak Valid

```
Node=<http://example.org/pao#document_invalid>
  Path=<http://example.org/pao#documentReference>
  Message: Dokumen wajib memiliki tepat satu referensi pseudonim.
Node=<http://example.org/pao#document_invalid>
  Path=<http://example.org/pao#hasDocumentType>
  Message: Dokumen wajib memiliki tepat satu tipe dokumen.
```
