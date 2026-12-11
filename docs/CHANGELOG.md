# CHANGELOG

Semua perubahan penting pada proyek ini dicatat di sini.
Format mengikuti [Keep a Changelog](https://keepachangelog.com/) dan Semantic Versioning.

## [Unreleased]

### Added
- PHASE 0: Pemisahan `docs/PRD.md` dan `docs/SDD.md` dari dokumen gabungan.
- PHASE 0: `docs/IMPLEMENTATION_PLAN.md` dan `docs/TECHNICAL_DECISIONS.md`.
- PHASE 1: Scaffold Laravel 12.75.0 dengan PHP 8.5.12.
- PHASE 1: Laravel Sanctum + API routing.
- PHASE 1: PostgreSQL 18.4 cluster milik user; database `pao` dan `pao_test`.
- PHASE 1: Konfigurasi `config/pao.php` (ontologi, Fuseki, PII HMAC, search).
- PHASE 1: Health check (`/health`, `/api/v1/health`, `/api/health`) dengan status DB & Fuseki.
- PHASE 1: Struktur modular `app/Services/*`, `Http/Requests`, `Http/Resources`, `Policies`, `Enums`.
- PHASE 1: Dokumentasi setup pada `README.md` dan laporan `docs/PHASE_01_FOUNDATION.md`.
- PHASE 2: 7 migration membentuk 19 tabel Finalisasi ERD (FK, UNIQUE, CHECK, index).
- PHASE 2: Ekstensi `pg_trgm` + GIN index pencarian nama; partial unique index ibu/ayah aktif.
- PHASE 2: 19 Eloquent model beserta relasi dua arah.
- PHASE 2: `app/Services/Security/PiiProtector.php` (enkripsi `Crypt` + fingerprint HMAC-SHA256).
- PHASE 2: Factory seluruh model; `RoleSeeder`, `ReferenceDataSeeder`, `SyntheticDataSeeder`.
- PHASE 2: `tests/Feature/DatabaseSchemaTest.php` (integritas skema & relasi).
- PHASE 2: Laporan `docs/PHASE_02_DATABASE.md`.
- PHASE 3: Ontologi OWL 2 DL `ontology/population-administration.ttl` (41 kelas, 15 object property, 18 data property) + serialisasi RDF/XML.
- PHASE 3: 5 shapes SHACL `ontology/population-shapes.ttl` dan individu sintetis `ontology/synthetic-individuals.ttl`.
- PHASE 3: Fixture invalid + query SPARQL contoh (`ontology/queries/*.rq`).
- PHASE 3: Toolchain validasi HermiT (`tools/reasoner`) dan Apache Jena (`tools/validation`).
- PHASE 3: Laporan `docs/PHASE_03_ONTOLOGY.md` (konsistensi, inferensi, SHACL, SPARQL).
- PHASE 4: Login/logout web (session) dan API (Sanctum token) + endpoint `me`.
- PHASE 4: RBAC via enum `RoleName`, middleware `role`, `UserPolicy`, gate domain, dan `GET /api/v1/admin/users`.
- PHASE 4: Rate limiting login (email+IP) dan API (user/IP); masa berlaku token Sanctum.
- PHASE 4: View login dan dashboard minimal; seeder akun demo lokal/testing.
- PHASE 4: `tests/Feature/AuthTest.php` (FT-01, FT-02, FT-08, token, rate limit).
- PHASE 4: Laporan `docs/PHASE_04_AUTH.md` dan ADR-019 (himpunan role).
- PHASE 5: Enum domain `RelationshipType` dan `MembershipRole` + `DomainRuleException`.
- PHASE 5: `RelationshipService` (relasi historis MOTHER/FATHER/CHILD/SPOUSE, anti-self-relation, anti-duplikasi ibu/ayah aktif).
- PHASE 5: `CitizenService` (warga + identitas terenkripsi/fingerprint, profil dengan nomor ter-mask, nama orang tua).
- PHASE 5: `FamilyService` (keanggotaan keluarga historis, kepala keluarga, perpindahan keluarga).
- PHASE 5: Scope `active`/`ofType` pada `PersonRelationship` dan `FamilyMembership`.
- PHASE 5: Seeder sintetis diperluas dengan relasi pasangan/orang tua-anak dan anggota anak.
- PHASE 5: Feature test `CitizenServiceTest`, `RelationshipServiceTest`, `FamilyServiceTest`.
- PHASE 5: Laporan `docs/PHASE_05_CITIZEN_FAMILY.md`.
- PHASE 6: Enum `MatchStatus` (`EXACT`/`STRONG`/`AMBIGUOUS`/`NO_MATCH`) dan `SearchType`.
- PHASE 6: `SearchNormalizer` (nama, tanggal `Y-m-d`/`d/m/Y`/`d-m-Y`, nomor identitas).
- PHASE 6: `EntityResolutionService` (kandidat PostgreSQL, similarity `pg_trgm`, konsistensi
  antaratribut, klasifikasi exact/strong/ambiguous/no match).
- PHASE 6: `AuditService` + `search_audit_logs` dengan fingerprint HMAC-SHA256 minim PII.
- PHASE 6: `SearchService` (orkestrasi, presentasi dokumen ringkas, pagination).
- PHASE 6: Endpoint `POST /api/v1/search/citizens` (+ alias `/api`) dengan gate
  `search-citizens` dan rate limiter `search`.
- PHASE 6: Feature test `CitizenSearchTest` (FT-03..FT-08, audit, rate limit) dan
  `EntityResolutionServiceTest`; unit test `SearchNormalizerTest`.
- PHASE 6: Laporan `docs/PHASE_06_SEARCH.md`.
- PHASE 7: `FusekiClient` (ping/query/update/Graph Store) dan `OntologyService` (IRI pseudonim).
- PHASE 7: `SparqlService` dengan escaping literal/IRI dan query dokumen berbasis hierarki subkelas.
- PHASE 7: `RdfGraphBuilder` membangun ABox pseudonim (tanpa PII) dari PostgreSQL.
- PHASE 7: `SemanticSyncService` + command `pao:semantic-sync` (mapping idempotent, publish, verify).
- PHASE 7: `SemanticEnrichmentService` memperkaya hasil pencarian dan mendegradasi anggun saat
  Fuseki tidak tersedia (FT-09).
- PHASE 7: Tool native `tools/fuseki` (Apache Jena Fuseki 5.6.0, TDB2, localhost).
- PHASE 7: Test `FusekiClientTest`, `SparqlServiceTest`, `RdfGraphBuilderTest`,
  `SemanticSearchTest`, `SemanticSyncServiceTest`.
- PHASE 7: Laporan `docs/PHASE_07_SEMANTIC.md`.
- PHASE 8: `DocumentService` (resolusi UUID/ID, klasifikasi, status terkini dari riwayat, provenance).
- PHASE 8: `DocumentPolicy` (administrator/operator) + `DocumentController`.
- PHASE 8: Endpoint `GET /api/v1/documents/{id}` dan `/history` (+ alias `/api`).
- PHASE 8: Test `DocumentServiceTest` dan `DocumentApiTest` (otorisasi, status historis, bebas nomor sensitif).
- PHASE 8: Laporan `docs/PHASE_08_DOCUMENT.md`.
- PHASE 9: Layout Blade responsif (`resources/views/layouts/app.blade.php`) + navigasi berbasis peran/policy.
- PHASE 9: 14 halaman web: landing, dashboard, pencarian, hasil, detail penduduk, detail/riwayat
  dokumen, sumber data, status sistem, akun, administrasi pengguna, audit log, dan ontologi.
- PHASE 9: Web controller tipis di `app/Http/Controllers/Web` dan `Web/Admin`.
- PHASE 9: Dashboard agregat (pencarian, hasil ditemukan/ambigu, status PostgreSQL/Fuseki,
  pembaruan sumber data) tanpa PII.
- PHASE 9: Indikator proses pencarian, masking referensi/nomor identitas, empty/error state,
  serta pagination kustom.
- PHASE 9: Feature test `WebFrontendTest` untuk alur end-to-end dan otorisasi halaman.
- PHASE 9: Laporan `docs/PHASE_09_FRONTEND.md`.
- PHASE 10: `tests/Feature/ApiIntegrationTest.php` — konsistensi alias `/api` vs `/api/v1`
  (health, auth, search), pagination, error JSON, dan 405.
- PHASE 10: `tests/Feature/OntologyValidationTest.php` — artefak ontologi dan pipeline
  OWL/SHACL/SPARQL Apache Jena (FT-10) yang dijalankan otomatis.
- PHASE 10: `tests/Feature/SearchPerformanceTest.php` — p95 pencarian ≤ 3 detik pada dataset
  300 warga sintetis.
- PHASE 10: Regresi keamanan tambahan — rate limiter API terautentikasi dan pembuktian SPARQL
  tidak diekspos melalui aplikasi.
- PHASE 10: Laporan `docs/PHASE_10_TESTING.md` (FT-01..FT-10, integrasi, performa, keamanan).
- PHASE 11: `docs/DEPLOYMENT.md` — deployment native (tanpa Docker), konfigurasi produksi,
  logging, backup/restore, dan checklist go-live.
- PHASE 11: `docs/API.md` — kontrak endpoint, auth, request/response, error, contoh cURL.
- PHASE 11: `docs/USER_GUIDE.md` — panduan pengguna per peran.
- PHASE 11: `tools/backup/backup-db.sh` dan `tools/backup/restore-db.sh` (pg_dump/pg_restore).
- PHASE 11: `docs/PHASE_11_DEPLOYMENT.md` — laporan fase deployment & dokumentasi.

### Changed
- `phpunit.xml` memakai PostgreSQL (`pao_test`) alih-alih SQLite in-memory.
- Model `Person` memakai tabel `persons` (bukan pluralisasi `people`).
- `app/Models/User.php` menggunakan trait `HasApiTokens`; ditambah `hasAnyRole()` dan `roleNames()`.
- `.env.example` disesuaikan untuk PostgreSQL, konfigurasi PAO, dan rate limit/token.
- `RoleSeeder` memakai empat role SDD (`administrator`, `operator`, `data_manager`, `researcher`);
  role lama `auditor` dihapus (ADR-019).
- `config/pao.php` menambah `search.rate_per_minute`; `.env.example` menambah `SEARCH_*`.
- `.gitignore` mengabaikan `storage/fuseki` (dataset TDB2 lokal).
- README dan `IMPLEMENTATION_PLAN.md` diperbarui ke status PHASE 11 selesai (implementasi tuntas).
- `.env.example` menambah catatan produksi (APP_DEBUG, SESSION_SECURE_COOKIE, LOG_CHANNEL daily,
  peringatan password demo).
- `.gitignore` mengabaikan `storage/backups`.
- Route `/dashboard` kini memakai `Web\DashboardController` (bukan closure) dan route web
  dilengkapi halaman pencarian, penduduk, dokumen, sumber, status, akun, serta admin.

### Fixed
- PHASE 7: verifikasi semantik menghitung instance subkelas (`a/rdfs:subClassOf*`) sehingga
  dokumen seperti `ElectronicIdentityCard` terhitung sebagai `PopulationDocument`.
- PHASE 7: kategori dokumen ditelusuri melalui hierarki kelas sehingga tidak lagi `null` untuk
  tipe dokumen spesifik.

### Security
- `.env` diabaikan oleh Git; secret tidak di-commit.
- Konfigurasi `PII_HMAC_KEY` terpisah dari `APP_KEY` (akan dipakai pada modul PII/audit).
- Password di-hash, session web dilindungi CSRF, token API dicabut saat logout, dan percobaan
  login dibatasi (429).

## [0.0.0] - 2026-12-08
- Titik awal proyek (repository berisi PRD/SDD).
