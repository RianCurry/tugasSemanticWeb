# PHASE 07 — Semantic Web Integration

**Status:** DONE
**Tanggal:** 2026-12-10
**Cakupan:** integrasi Apache Jena Fuseki native, pemetaan PostgreSQL↔RDF pseudonim,
enrichment semantik pada pencarian, sinkronisasi idempotent, validasi SHACL, dan pengujian.

---

## 1. Tujuan

Mengaktifkan lapisan semantik di atas mesin pencarian operasional tanpa menjadikannya titik
gagal tunggal. Sesuai PRD/SDD dan FT-09, bila Fuseki tidak tersedia maka pencarian dasar
PostgreSQL tetap berjalan dan informasi semantik ditandai `unavailable`.

Deliverable utama:

1. `FusekiClient` — klien HTTP internal ke Fuseki (ping, SELECT/ASK, update, Graph Store).
2. `OntologyService` — namespace/versi ontologi dan pembentukan IRI pseudonim.
3. `SparqlService` — query dokumen & anggota keluarga dengan escaping literal/IRI.
4. `RdfGraphBuilder` — ABox pseudonim dari PostgreSQL (tanpa PII).
5. `SemanticSyncService` — mapping resource, publikasi graf, verifikasi konsistensi.
6. `SemanticEnrichmentService` — enrichment hasil pencarian, degradasi anggun saat Fuseki mati.
7. Artisan command `pao:semantic-sync` (+`--verify`).
8. Tool native `tools/fuseki` untuk menjalankan dataset `pao`.

---

## 2. Arsitektur Integrasi

```
SearchService ──► EntityResolutionService (PostgreSQL)
      │
      └──► SemanticEnrichmentService ──► SparqlService ──► FusekiClient
                                                               │
                                                    Apache Jena Fuseki (127.0.0.1:3030)
                                                               ▲
RdfGraphBuilder ◄── PostgreSQL          pao:semantic-sync ────┘ (Graph Store PUT)
```

Prinsip yang dijaga:

- PostgreSQL tetap sumber kebenaran operasional; graf RDF dapat dibangun ulang.
- RDF hanya memuat referensi pseudonim dan metadata non-sensitif (ADR-011).
- Reasoning/materialisasi dijalankan sebagai proses build, bukan pada setiap request.
- Fuseki hanya diakses backend dan hanya mendengarkan `localhost`.

---

## 3. Pemetaan PostgreSQL ↔ RDF

`semantic_resource_mappings` menyimpan relasi stabil antara entitas operasional dan IRI:

| Tipe resource | Kunci operasional | IRI |
| --- | --- | --- |
| `PERSON` | `person_id` | `{namespace}person/{person_reference}` |
| `FAMILY` | `family_id` | `{namespace}family/{family_reference}` |
| `DOCUMENT` | `document_id` | `{namespace}document/{document_reference}` |

`SemanticSyncService::ensureMappings()` idempotent (`firstOrCreate` berdasarkan `resource_uri`),
sehingga sinkronisasi berulang tidak menggandakan mapping.

---

## 4. RDF Graph Builder

`RdfGraphBuilder` memancarkan N-Triples untuk:

- data source (`SyntheticDataSource`/`OfficialDataSource`) + provenance;
- wilayah administratif dan instansi pemerintah;
- keluarga (`FamilyUnit`) dan keanggotaan;
- warga (`Citizen`) dengan identitas, `hasMother`/`hasFather`, `belongsToFamily`, `hasDocument`;
- dokumen (kelas spesifik, mis. `ElectronicIdentityCard`) dengan tipe, penerbit, tanggal, dan
  assertion status terbaru beserta sumbernya.

Data sensitif **tidak** pernah ditulis: nama, tanggal lahir, dan nomor identitas hanya tersimpan
di PostgreSQL (dienkripsi/di-HMAC). `RdfGraphBuilderTest` menegaskan tidak adanya PII pada graf.

---

## 5. Enrichment Pencarian

`SearchService` memanggil `SemanticEnrichmentService::enrich()` setelah entity resolution:

- Hanya kandidat yang memiliki mapping `PERSON` yang di-enrich.
- `SparqlService::documentsForPersons()` mengambil kategori, tipe, status, sumber, dan
  `last_updated` dari graf.
- Kategori dokumen dihitung dengan menelusuri hierarki `rdfs:subClassOf*` hingga anak langsung
  `pao:PopulationDocument` (mis. `ElectronicIdentityCard` → `IdentityDocument`).
- Kegagalan/ketiadaan Fuseki tidak menggagalkan pencarian; respons menyertakan
  `semantic.status = unavailable` dan daftar dokumen semantik kosong.

Contoh baris semantik (data sintetis):

```json
{
  "documentReference": "25fc64e5-…",
  "category": "http://example.org/pao#IdentityDocument",
  "documentType": "KTP Elektronik",
  "status": "Aktif",
  "source": "DUKCAPIL_SIMULASI",
  "lastUpdated": "2026-12-08T11:53:39+00:00"
}
```

---

## 6. Sinkronisasi & Verifikasi

`php artisan pao:semantic-sync`:

1. Membuat mapping resource yang belum ada.
2. Menggabungkan TBox (`population-administration.ttl`) dengan ABox pseudonim.
3. Mengganti default graph Fuseki melalui Graph Store Protocol (`PUT /pao/data?default`).

`--verify` membandingkan jumlah entitas PostgreSQL dan Fuseki:

```
+--------------------+-------+----------+---------+
| Sumber             | Warga | Keluarga | Dokumen |
+--------------------+-------+----------+---------+
| PostgreSQL         | 8     | 3        | 6       |
| Fuseki (available) | 8     | 3        | 6       |
+--------------------+-------+----------+---------+
```

Penghitungan instance memakai jalur `a/rdfs:subClassOf*` agar subkelas (mis. dokumen bertipe
`ElectronicIdentityCard`) ikut terhitung sebagai `PopulationDocument`.

---

## 7. Menjalankan Fuseki Native

Tool `tools/fuseki` menjalankan Apache Jena Fuseki 5.6.0 (melalui Maven, tanpa Docker):

```bash
./tools/fuseki/run.sh start     # dataset pao, TDB2 di storage/fuseki/pao, port 3030
./tools/fuseki/run.sh status
./tools/fuseki/run.sh stop
```

Server hanya mendengarkan `127.0.0.1`, mengaktifkan update SPARQL, dan menyediakan `/$/ping`.
Variabel opsional: `FUSEKI_PORT`, `FUSEKI_DATA`, `FUSEKI_LOG`.

Alur integrasi lengkap:

```bash
./tools/fuseki/run.sh start
php artisan pao:semantic-sync --verify
```

---

## 8. Validasi SHACL & Privasi

ABox hasil PostgreSQL divalidasi terhadap `ontology/population-shapes.ttl` menggunakan Apache
Jena SHACL:

```bash
php artisan tinker --execute='file_put_contents("/tmp/pao-live.ttl", app(\App\Services\Semantic\SemanticSyncService::class)->payload());'
java -cp "$(cat tools/validation/target/classpath.txt)" shacl.shacl validate \
    --shapes /tmp/shapes.ttl --data /tmp/pao-live.ttl --text
# => Conforms
```

Pemeriksaan privasi pada payload langsung (`/tmp/pao-live.ttl`) mengonfirmasi nama, tanggal lahir,
dan nomor identitas tidak muncul di graf.

---

## 9. Pengujian

| Berkas | Fokus |
| --- | --- |
| `tests/Feature/FusekiClientTest.php` | SELECT binding, endpoint query, kegagalan → `SemanticUnavailableException`, ping. |
| `tests/Unit/SparqlServiceTest.php` | escaping literal, validasi IRI (anti-injection), query hierarki kategori. |
| `tests/Feature/RdfGraphBuilderTest.php` | relasi semantik terbentuk dan bebas PII. |
| `tests/Feature/SemanticSearchTest.php` | FT-09 (Fuseki mati/tidak dikonfigurasi), enrichment saat Fuseki merespons. |
| `tests/Feature/SemanticSyncServiceTest.php` | mapping semua tipe resource, publikasi graf, verifikasi subkelas, idempotensi. |

Verifikasi:

```bash
php artisan test
vendor/bin/pint --test app database tests routes bootstrap/app.php config
```

Hasil: 89 test lulus (263 assertion); Pint tanpa pelanggaran. Integrasi Fuseki native diuji
langsung (sync, verifikasi 8/3/6, SPARQL enrichment, SHACL `Conforms`).

---

## 10. Known Issues / Lanjutan

- Materialisasi inferensi HermiT belum dijalankan otomatis saat sync; validasi reasoner tetap
  offline (`tools/reasoner/run.sh`). Fuseki belum mengaktifkan reasoning runtime.
- Fuseki berjalan dengan TDB2 lokal; untuk produksi perlu strategi backup/restore dataset.
- Query enrichment memakai `VALUES` untuk kandidat yang dipaginasi; jumlah kandidat besar perlu
  evaluasi performa pada PHASE 10 (target p95 ≤ 3 dtk).
- Deteksi pencarian massal masih mengandalkan rate limit + audit; aturan analitik lanjutan
  direncanakan pada PHASE 10.
