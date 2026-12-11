# PHASE 10 — Integration & Testing

**Status:** DONE
**Tanggal:** 2026-12-11
**Cakupan:** pengujian unit, feature, integrasi API/database, integrasi semantik
(Fuseki/RDF/SHACL/reasoner), performa pencarian, dan keamanan.

---

## 1. Tujuan

Memvalidasi seluruh lapisan aplikasi secara terintegrasi sebelum fase deployment,
sesuai SDD BAB XIII:

1. Unit testing service inti.
2. Integration testing Laravel ↔ PostgreSQL dan Laravel ↔ Fuseki.
3. Functional testing FT-01 s.d. FT-10.
4. Semantic testing (class hierarchy, object property, cardinality, SPARQL, SHACL, reasoner,
   konsistensi pemetaan PostgreSQL ↔ RDF).
5. Performance testing (p95 pencarian ≤ 3 detik).
6. Security testing (SQLi, XSS, broken access control, brute force, session, rate limit,
   kebocoran PII, akses SPARQL tanpa otorisasi, penyalahgunaan pencarian massal).

Tidak ada perubahan skema database maupun kontrak API pada fase ini; pekerjaan berfokus pada
penambahan cakupan pengujian, verifikasi, dan laporan.

---

## 2. Strategi Pengujian

| Lapisan | Alat | Fokus |
| --- | --- | --- |
| Unit | PHPUnit, `tests/Unit` | normalisasi pencarian, escaping/validasi SPARQL |
| Feature / API | PHPUnit + Laravel HTTP test | auth, RBAC, pencarian, dokumen, health, web |
| Integrasi DB | `RefreshDatabase` pada PostgreSQL `pao_test` | skema 19 tabel, relasi, constraint, enkripsi PII |
| Integrasi semantik | Apache Jena `riot`/`shacl`/`arq` + HermiT | SHACL valid/invalid, query SPARQL, konsistensi OWL |
| Performa | pengukuran waktu request | p95 pencarian pada dataset sintetis |
| Keamanan | feature test + unit test | injeksi, XSS, akses, rate limit, kebocoran PII |

phpunit memakai PostgreSQL (`pao_test`) sesuai `phpunit.xml`; Fuseki tidak diwajibkan pada
test suite (klien di-fake) sehingga pengujian deterministik dan tidak bergantung pada service
eksternal.

---

## 3. Functional Testing (FT-01..FT-10)

| ID | Skenario | Bukti pengujian | Status |
| --- | --- | --- | --- |
| FT-01 | Login valid | `AuthTest::test_valid_web_credentials_authenticate_the_user`, `test_api_login_returns_token_and_roles` | LULUS |
| FT-02 | Login tidak valid | `AuthTest::test_invalid_web_credentials_are_rejected`, `test_api_login_rejects_invalid_credentials` | LULUS |
| FT-03 | Pencarian satu atribut | `CitizenSearchTest::test_single_attribute_search_is_rejected` (422) | LULUS |
| FT-04 | Pencarian dua atribut | `CitizenSearchTest::test_two_attribute_search_returns_exact_match` | LULUS |
| FT-05 | Data ditemukan | `CitizenSearchTest` (exact/strong), `ApiIntegrationTest` (alias) | LULUS |
| FT-06 | Data tidak ditemukan | `CitizenSearchTest::test_unknown_citizen_returns_no_match` | LULUS |
| FT-07 | Banyak kandidat | `CitizenSearchTest::test_multiple_candidates_return_ambiguous_match` | LULUS |
| FT-08 | Pengguna tanpa izin | `AuthTest::test_non_admin_is_forbidden_from_admin_endpoint`, `CitizenSearchTest::test_user_without_search_permission_is_forbidden`, `DocumentApiTest::test_roles_without_document_access_are_forbidden` | LULUS |
| FT-09 | Fuseki tidak tersedia | `SemanticSearchTest`, `HealthCheckTest::test_health_degrades_gracefully_when_fuseki_is_down` | LULUS |
| FT-10 | RDF tidak valid | `OntologyValidationTest::test_ontology_owl_shacl_and_sparql_pipeline_passes` (fixture invalid ditolak SHACL) | LULUS |

---

## 4. Integration Testing

### 4.1 Laravel ↔ PostgreSQL

- `DatabaseSchemaTest` memverifikasi 19 tabel Finalisasi ERD, foreign key, unique/partial
  index, CHECK constraint, dan relasi dua arah Eloquent.
- `CitizenServiceTest`, `RelationshipServiceTest`, `FamilyServiceTest` menguji aturan domain
  (anti-self-relation, anti-duplikasi ibu/ayah aktif, keanggotaan keluarga historis).
- `SecurityTest` menegaskan PII tersimpan terenkripsi dan audit hanya menyimpan fingerprint.

### 4.2 Laravel ↔ Fuseki / RDF

- `FusekiClientTest` — SELECT binding, endpoint query, penanganan kegagalan, ping.
- `SparqlServiceTest` — escaping literal, validasi IRI (anti-injection), query hierarki
  subkelas.
- `RdfGraphBuilderTest` — relasi semantik terbentuk dan graf bebas PII.
- `SemanticSyncServiceTest` — mapping semua tipe resource, publikasi graf, verifikasi subkelas,
  idempotensi.
- `SemanticSearchTest` — enrichment saat Fuseki merespons dan degradasi anggun saat mati.

### 4.3 Ontologi, SHACL, dan Reasoner

`OntologyValidationTest` menjalankan toolchain Apache Jena secara otomatis:

1. Sintaks Turtle/OWL valid.
2. Serialisasi RDF/XML setara dengan Turtle (N-Triples).
3. SHACL: data sintetis **Conforms**; fixture `invalid-document.ttl` menghasilkan **violation**
   (FT-10).
4. Query SPARQL contoh (`document-summary.rq`, `person-family.rq`) berjalan.

Verifikasi reasoner HermiT (dijalankan manual, `tools/reasoner/run.sh`):

```
Consistent: true
Unsatisfiable classes: 0
Superclasses of <...#ElectronicIdentityCard>:
  - owl:Thing, #IdentityDocument, #PopulationDocument
Types of <...#document_001>:
  - owl:Thing, #ElectronicIdentityCard, #IdentityDocument, #PopulationDocument
```

Hasil konsisten dengan laporan PHASE 3: ontologi OWL 2 DL konsisten dan inferensi hierarki
bekerja.

---

## 5. Performance Testing

Target (SDD 13.5 / PRD): **p95 pencarian ≤ 3 detik** pada dataset sintetis.

Pengujian otomatis: `SearchPerformanceTest` membuat 300 warga sintetis + 1 target, melakukan
1 pemanasan dan 20 sampel pencarian dua atribut (nama + tanggal lahir) melalui endpoint
kanonik `/api/v1/search/citizens`, lalu menghitung p95.

Hasil pengukuran lingkungan pengujian:

| Metrik | Nilai |
| --- | --- |
| Dataset | 300 warga sintetis |
| Sampel | 20 pencarian |
| p50 | ± 31 ms |
| **p95** | **± 34 ms** |
| Maksimum | ± 35 ms |
| Anggaran p95 | 3000 ms (lolos dengan margin besar) |

Catatan:

- Pencarian memakai indeks trigram (`pg_trgm` GIN) untuk nama dan fingerprint HMAC untuk nomor
  identitas; hasil dibatasi `SEARCH_MAX_PER_PAGE`.
- Query enrichment semantik memakai `VALUES` untuk kandidat terpaginasi, sehingga jumlah IRI per
  query tetap kecil.
- Reasoning tidak dijalankan pada jalur request (materialization offline).

---

## 6. Security Testing

| Area | Pengujian | Status |
| --- | --- | --- |
| SQL Injection | `SecurityTest::test_search_input_cannot_inject_sql` (`' OR 1=1 --` → no match) | LULUS |
| Cross-Site Scripting | `SecurityTest::test_person_names_are_escaped_to_prevent_xss` | LULUS |
| Broken Access Control | `AuthTest`, `DocumentApiTest`, `SecurityTest::test_guest_cannot_access_sensitive_web_pages`, `WebFrontendTest::test_admin_pages_enforce_role_restrictions` | LULUS |
| Brute Force | `AuthTest::test_login_is_rate_limited`, `SecurityTest::test_web_login_is_rate_limited` (429) | LULUS |
| Session Management | login/logout web + API, token dicabut saat logout (`AuthTest`) | LULUS |
| API Rate Limiting | `CitizenSearchTest::test_search_is_rate_limited_per_user`, `SecurityTest::test_authenticated_api_rate_limiter_blocks_excessive_requests` | LULUS |
| Kebocoran PII | `SecurityTest::test_search_and_document_api_do_not_expose_sensitive_numbers`, `test_web_citizen_and_document_pages_do_not_expose_sensitive_numbers`, `test_search_audit_does_not_store_raw_identity_values`, `RdfGraphBuilderTest` (graf bebas PII) | LULUS |
| Akses SPARQL tanpa otorisasi | `SecurityTest::test_sparql_is_not_exposed_through_the_application` (404 pada `/sparql`, `/api/v1/sparql`) | LULUS |
| Penyalahgunaan pencarian massal | rate limit `search` + audit fingerprint tanpa PII | LULUS |

---

## 7. Berkas Pengujian Baru

| Berkas | Fokus |
| --- | --- |
| `tests/Feature/ApiIntegrationTest.php` | konsistensi alias `/api` vs `/api/v1` (health, auth, search), pagination, error JSON, 405 |
| `tests/Feature/OntologyValidationTest.php` | artefak ontologi, pipeline OWL/SHACL/SPARQL Apache Jena (FT-10) |
| `tests/Feature/SearchPerformanceTest.php` | p95 pencarian ≤ 3 detik pada dataset 300 warga |
| `tests/Feature/SecurityTest.php` (ditambah) | API rate limiter terautentikasi, SPARQL tidak terekspos |

Test lama tidak dihapus atau dinonaktifkan assertion-nya.

---

## 8. Hasil Eksekusi

```bash
php artisan test
vendor/bin/pint --test app database tests routes bootstrap/app.php config
./tools/validation/validate.sh
```

| Pemeriksaan | Hasil |
| --- | --- |
| PHPUnit | **136 test lulus (559 assertion)** |
| Pint | Tanpa pelanggaran |
| Validasi ontologi (Jena) | `SEMUA VALIDASI LULUS.` |
| Reasoner HermiT | `Consistent: true`, 0 kelas unsatisfiable |

---

## 9. Known Issues / Lanjutan

- Pengujian integrasi Fuseki memakai HTTP fake agar deterministik; uji end-to-end dengan
  Fuseki hidup dilakukan manual (`tools/fuseki/run.sh start` + `pao:semantic-sync --verify`,
  lihat PHASE 7).
- Reasoner HermiT dijalankan manual (bukan bagian test suite) karena memerlukan Maven/OWLAPI;
  hasilnya dicatat di laporan ini.
- Dataset performa 300 warga adalah dataset uji; target p95 perlu dievaluasi ulang ketika
  ukuran data dan konkurensi produksi meningkat.
- Pengujian beban konkuren (mis. k6/Locust) dan security scanning otomatis (SAST/DAST) belum
  termasuk; dapat ditambahkan pada PHASE 11/operasional.
- Administrasi pengguna/sumber data masih read-only (lihat PHASE 9).

---

## 10. Acceptance

| Kriteria PHASE 10 | Status |
| --- | --- |
| Unit, feature, API, DB integration test tersedia dan lulus | TERPENUHI |
| Integrasi Fuseki/RDF/SHACL/ontology teruji | TERPENUHI |
| FT-01..FT-10 terverifikasi | TERPENUHI |
| p95 pencarian ≤ 3 detik | TERPENUHI (± 34 ms) |
| Laporan performa & keamanan | TERPENUHI (dokumen ini) |
| Lint bersih | TERPENUHI |

**PHASE 10 selesai.** Berikutnya PHASE 11 — Deployment & Documentation.
