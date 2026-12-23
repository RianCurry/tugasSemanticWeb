# Hasil Pengujian SPARQL

- Tanggal eksekusi: 2026-12-18 13:16:55 WIB
- Endpoint uji: Fuseki sementara in-memory pada `http://127.0.0.1:3130/pao` (Apache Jena Fuseki `jena-fuseki-main`, dijalankan lokal, dataset `/pao` hanya untuk pengujian).
- Data yang dimuat: `ontology/population-administration.ttl` + `ontology/synthetic-individuals.ttl` (data sintetis/pseudonim).
- Catatan: Fuseki utama proyek (`http://127.0.0.1:3030`) tidak sedang berjalan saat pengujian; pengujian endpoint dilakukan pada instance Fuseki pengujian terpisah agar tidak mengubah dataset utama.

| Kode | Pengujian | Status | Detail |
|---|---|---|---|
| SPARQL-01 | Koneksi endpoint | Berhasil | Endpoint query merespons HTTP 200. |
| SPARQL-02 | SELECT | Berhasil | SELECT mengembalikan 5 baris (LIMIT 5). |
| SPARQL-03 | ASK | Berhasil | ASK mengembalikan boolean=True. |
| SPARQL-04 | Document Summary | Berhasil | Query document-summary.rq mengembalikan 2 baris. |
| SPARQL-05 | Person Family | Berhasil | Query person-family.rq mengembalikan 3 baris. |
| SPARQL-06 | Format respons | Berhasil | Respons JSON SPARQL memiliki kunci head/results/bindings: True. Content-Type: application/sparql-results+json; charset=utf-8 |
| SPARQL-07 | Validasi IRI | Berhasil | Mekanisme validasi IRI ditemukan di App\Services\Semantic\SparqlService::assertIri (regex http/https, menolak spasi/kurung sudut/javascript). Terverifikasi oleh tes unit SparqlServiceTest (4 skenario lulus). |
| SPARQL-08 | Keamanan literal | Berhasil | Mekanisme escaping literal ditemukan di App\Services\Semantic\SparqlService::escapeLiteral (escape backslash, kutip, newline, tab, formfeed, backspace). Terverifikasi oleh tes unit SparqlServiceTest::test_literals_are_escaped_for_sparql. |

## Bukti Respons (ringkas)

### SPARQL-01

```json
{ 
  "head" : { } ,
  "boolean" : true
}

```

### SPARQL-02

```json
[{"s": {"type": "uri", "value": "http://example.org/pao#Person"}, "p": {"type": "uri", "value": "http://www.w3.org/1999/02/22-rdf-syntax-ns#type"}, "o": {"type": "uri", "value": "http://www.w3.org/2002/07/owl#Class"}}, {"s": {"type": "uri", "value": "http://example.org/pao#Person"}, "p": {"type": "uri", "value": "http://www.w3.org/2000/01/rdf-schema#label"}, "o": {"type": "literal", "xml:lang": "en", "value": "Person"}}]
```

### SPARQL-03

```json
{"head": {}, "boolean": true}
```

### SPARQL-04

```json
[{"document": {"type": "uri", "value": "http://example.org/pao#document_001"}, "documentReference": {"type": "literal", "value": "SYN-DOC-0001"}, "category": {"type": "uri", "value": "http://example.org/pao#ElectronicIdentityCard"}, "status": {"type": "uri", "value": "http://example.org/pao#ActiveStatus"}, "source": {"type": "uri", "value": "http://example.org/pao#syntheticSource"}}, {"document": {"type": "uri", "value": "http://example.org/pao#document_002"}, "documentReference": {"type": "literal", "value": "SYN-DOC-0002"}, "category": {"type": "uri", "value": "http://example.org/pao#BirthCertificate"}, "status": {"type": "uri", "value": "http://example.org/pao#ActiveStatus"}, "source": {"type": "uri", "value": "http://example.org/pao#syntheticSource"}}]
```

### SPARQL-05

```json
[{"person": {"type": "uri", "value": "http://example.org/pao#person_001"}, "personReference": {"type": "literal", "value": "SYN-0001"}, "motherReference": {"type": "literal", "value": "SYN-0002"}}, {"person": {"type": "uri", "value": "http://example.org/pao#person_002"}, "personReference": {"type": "literal", "value": "SYN-0002"}}, {"person": {"type": "uri", "value": "http://example.org/pao#person_003"}, "personReference": {"type": "literal", "value": "SYN-0003"}}]
```

### SPARQL-06

```json
{ "head": {
    "vars": [ "s" ]
  } ,
  "results": {
    "bindings": [
      { 
        "s": { "type": "uri" , "value": "http://example.org/pao#Person" }
      }
    ]
  }
}

```

### SPARQL-07

```json
SparqlService::assertIri + tests/Unit/SparqlServiceTest.php
```

### SPARQL-08

```json
SparqlService::escapeLiteral + tests/Unit/SparqlServiceTest.php
```

