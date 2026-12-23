# Audit Awal — PAO Semantic

Tanggal audit: 2026-12-18 (WIB)
Lingkungan: Linux, PHP 8.5.12, Laravel 12.75.0, Java 17.0.12, Maven 3.9.16, Apache Jena Fuseki 5.6.0 (via `jena-fuseki-main`).

Dokumen ini dibuat **sebelum** perubahan kode apa pun dari sesi audit ini. Kondisi working tree sudah memiliki perubahan/berkas belum ter-commit dari sesi sebelumnya; perubahan tersebut tidak dihapus atau ditimpa.

## 1. Ruang lingkup yang diperiksa

- Struktur proyek: `app/` (86 berkas), `routes/` (3), `config/` (12), `database/` (40), `tests/` (26), `ontology/` (8), `docs/` dan `docs-bck/`.
- Konfigurasi: `.env`, `.env.example`, `config/database.php`, `config/auth.php`, `config/sanctum.php`, `config/pao.php`, `phpunit.xml`, `bootstrap/app.php`.
- Identifikasi seluruh route, controller, middleware, model, policy, service, migration, seeder, dan test (inventarisasi lengkap ada pada laporan eksplorasi internal; ringkasan pada `temuan-dan-perbaikan.md`).
- Implementasi aktif: `SearchService`, `EntityResolutionService`, `SearchNormalizer`, `OntologyService`, `RdfGraphBuilder`, `FusekiClient`, `SparqlService`, `SemanticEnrichmentService`, `SemanticSyncService`, `PiiProtector`.
- Toolchain: `tools/fuseki/`, `tools/validation/`, `tools/reasoner/`, `tools/testing/`.

## 2. Kondisi awal runtime (terukur)

| Komponen | Hasil pemeriksaan aktual |
|---|---|
| PostgreSQL | Awalnya tidak merespons di `127.0.0.1:5432` (`pg_isready`: no response). Cluster user ada di `~/.local/share/pao-pg/data` dengan database `pao`, `pao_test`, `postgres`. Cluster **di-start ulang** pada sesi ini; tidak ada migrasi/seed destruktif yang dijalankan terhadap `pao`. |
| Apache Jena Fuseki | Tidak berjalan: `curl http://127.0.0.1:3030/$/ping` → koneksi gagal (000). PID file `storage/fuseki/fuseki.pid` stale (PID 121988 tidak aktif). |
| TDB2 produksi | `storage/fuseki/pao/Data-0001` + `tdb.lock` ada. **Tidak disentuh**, tidak dibaca/ditulis, tidak diinisialisasi ulang. |
| PHPUnit | Baseline `php artisan test`: **162 passed, 1834 assertions, 139.98s**. PHPUnit menggunakan `DB_DATABASE=pao_test` (terverifikasi via `php artisan tinker` pada `APP_ENV=testing`). |
| Toolchain ontologi | Classpath Jena dan HermiT 1.3.8.4/OWLAPI 3.4.10 tersedia di `~/.m2` dan `tools/*/target/classpath.txt`. Belum dijalankan pada sesi ini pada saat laporan dibuat. |
| Git | Working tree dirty (perubahan dari sesi sebelumnya, 30+ berkas modified/untracked). Tidak ada commit yang dibuat. |

## 3. Temuan berdasarkan kode

### 3.1 Hak akses dokumen (bug terbukti secara statis)

- `app/Policies/DocumentPolicy.php:26-29`: `canView()` hanya mengizinkan `RoleName::Administrator` dan `RoleName::Operator`.
- `app/Enums/RoleName.php:7` mendefinisikan `SuperAdmin = 'super_admin'` sebagai role terpisah.
- `app/Models/User.php:117-120`: `isSuperAdmin()` bernilai true untuk `super_admin` **atau** `administrator`. Nama metode ini menyesatkan dan menyembunyikan ketidakkonsistenan: gate menganggap Administrator = Super Admin, tetapi `DocumentPolicy` tidak memasukkan `super_admin`.
- Akun yang hanya memiliki role `super_admin` (yaitu akun yang dibuat `pao:bootstrap-super-admin`, lihat `app/Console/Commands/BootstrapSuperAdmin.php:52-62`) dengan demikian mendapat **403** pada `viewAny` maupun `view`.
- Dokumen bisnis: `docs-bck/USER_GUIDE.md:10` menyatakan `super_admin` = "Semua fitur"; `docs-bck/diagram/laporan-validasi-diagram.md` menyatakan aktor Administrator mencakup Super Admin untuk akses dokumen. Jadi 403 tersebut **adalah bug implementasi**, bukan aturan bisnis yang disengaja.
- `researcher`, `data_manager`, `admin_instansi`, dan user tanpa role tetap harus ditolak (sesuai `docs-bck/PHASE_08_DOCUMENT.md:37-38`).
- Kontrol akses sudah diterapkan di backend (`Web\DocumentController::resolve()` dan `DocumentController::resolve()` memanggil `authorize()`), bukan hanya di frontend.
- Belum ada automated test yang secara eksplisit menguji akun dengan role `super_admin` saja untuk detail dokumen. Test existing hanya menguji Administrator/Operator/Researcher/DataManager.

### 3.2 Autentikasi dan akun pengujian

- `users` tidak memiliki kolom `username` (`0001_01_01_000000_create_users_table.php:14-22`). Login memakai `email` (`LoginRequest.php:20`, `AuthController.php:22`, `ApiAuthController.php:19`).
- Role tersimpan di `roles` + `user_roles` (`2026_12_08_120010_create_access_control_tables.php`), bukan kolom tunggal di `users`.
- RoleSeeder idempotent (`updateOrCreate`) dan membuat permission. DemoUserSeeder sudah diamankan dengan `app()->environment(['local','testing'])`.
- Belum ada seeder khusus akun `admin` dengan password uji yang diminta; `admin@pao.test` sudah dipakai DemoUserSeeder dengan password demo default.
- Seeder baru harus: memakai `name = admin` (karena tidak ada username), email unik yang valid, `Hash::make()`, role `administrator`, idempotent, dan menolak environment `production`.

### 3.3 Fuseki & fallback

- `config/pao.php:32-40`: endpoint default `http://127.0.0.1:3030`, dataset `pao`.
- `FusekiClient` mengimplementasikan `ping`, `select`, `ask`, `update`, `replaceDefaultGraph`, basic auth, timeout, dan melempar `SemanticUnavailableException` bila gagal. Log hanya mencatat status/exception message (tidak ada PII).
- `SemanticEnrichmentService::enrich()` menangkap `SemanticUnavailableException` dan mengembalikan `status = unavailable` tanpa menggagalkan pencarian. `SearchService` juga memaksa `publicMode → semantic.status = unavailable`. Fallback PostgreSQL sudah ada di `EntityResolutionService`.
- `phpunit.xml` belum mengatur `FUSEKI_BASE_URL`/`FUSEKI_DATASET` khusus testing, sehingga test integrasi berisiko mengarah ke instance produksi bila Fuseki produksi hidup. Ini perlu diperbaiki.
- `tools/fuseki/run.sh` memakai PID file bersama `storage/fuseki/fuseki.pid` dan TDB2 produksi sebagai default. Diperlukan launcher terpisah untuk pengujian.

### 3.4 Ontologi, SHACL, reasoner

- Artefak ada: `population-administration.owl`, `.ttl`, `population-shapes.ttl`, `synthetic-individuals.ttl`, `fixtures/invalid-document.ttl`, `queries/*.rq`.
- `tools/validation/validate.sh` melakukan: riot syntax, kesetaraan OWL/Turtle, SHACL data valid & invalid, dan eksekusi SPARQL contoh.
- `tools/reasoner/` sudah memiliki `CheckOntology.java` + HermiT 1.3.8.4 + OWLAPI 3.4.10; `run.sh` mengonversi ABox Turtle ke RDF/XML via Jena sebelum menjalankan HermiT. **Konsistensi formal belum dibuktikan pada sesi ini** sampai perintah benar-benar dijalankan.
- `OntologyValidationTest` melewati validasi bila classpath belum ada (markTestSkipped) — perlu dicatat sebagai kondisi awal, bukan klaim keberhasilan.

### 3.5 PII & keamanan

- `RdfGraphBuilder` hanya menghasilkan referensi pseudonim (`person_reference`, `document_reference`) dan metadata; tidak ada nama, tanggal lahir, atau nomor identitas/dokumen mentah.
- `PiiProtector::fingerprint()` memakai HMAC dengan `PII_HMAC_KEY`; pengujian memerlukan key yang tersedia (di `.env` lokal ada, tetapi tidak boleh didokumentasikan).
- `SparqlService::assertIri()` membatasi IRI ke `http(s)://...` tanpa karakter berbahaya; `escapeLiteral()` tersedia. Nilai IRI disuntikkan dari `SemanticResourceMapping` (bukan input user langsung).
- Test keamanan existing mencakup: tidak ada nomor sensitif di respons, XSS, SQL injection, rate limit, token dicabut saat logout, SPARQL tidak terekspos.

## 4. Keputusan awal sebelum perubahan

1. Tidak akan menjalankan `migrate:fresh`, `db:wipe`, `db:reset`, atau perintah destruktif lain terhadap `pao`.
2. Tidak akan menyentuh `storage/fuseki/pao/**`.
3. Akan membuat instance Fuseki pengujian di port terpisah dengan TDB2 baru dan PID file terpisah.
4. Akan memperbaiki `DocumentPolicy` setelahtest reprodusi gagal dicatat.
5. Akan menambahkan test dan seeder dengan environment guard.
6. Semua hasil akan dicatat berdasarkan eksekusi nyata; tidak ada hasil yang diisi dari asumsi.
