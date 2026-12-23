# Dokumentasi Database PAO Semantic

Dokumentasi ini dihasilkan dari introspeksi metadata PostgreSQL aktual (schema `public`) pada database proyek PAO Semantic. Tidak ada perubahan data/struktur database yang dilakukan selama proses dokumentasi.

## Ringkasan

| Item | Nilai |
|---|---|
| DBMS | PostgreSQL |
| Versi DBMS | PostgreSQL 18.4 on x86_64-pc-linux-gnu, compiled by gcc (GCC) 16.1.1 20260430, 64-bit |
| Database | `pao` |
| Schema | `public` |
| Host/Port | `127.0.0.1:5432` (sesuai konfigurasi proyek) |
| Username koneksi | `pao` (sesuai konfigurasi proyek) |
| Jumlah tabel (base table) | 31 |
| Jumlah kolom (total) | 230 |
| Jumlah relasi Foreign Key | 29 |
| Tanggal pemeriksaan | 2026-12-18 |

## Pengelompokan Tabel

### A. Kependudukan dan Keluarga
- `persons`
- `identities`
- `administrative_regions`
- `families`
- `family_memberships`
- `person_relationships`

### B. Dokumen Administrasi
- `documents`
- `document_types`
- `document_statuses`
- `document_status_history`
- `document_subjects`
- `government_institutions`

### C. Pengguna dan Hak Akses
- `users`
- `roles`
- `permissions`
- `user_roles`
- `role_permissions`
- `staff_registrations`
- `personal_access_tokens`

### D. Integrasi dan Data Semantik
- `semantic_resource_mappings`
- `data_sources`
- `data_sync_logs`
- `search_audit_logs`

### E. Tabel Pendukung Laravel
- `migrations`
- `password_reset_tokens`
- `sessions`
- `cache`
- `cache_locks`
- `jobs`
- `job_batches`
- `failed_jobs`

## Ringkasan Hubungan Antartabel

Terdapat **29 foreign key** yang terdefinisi di schema `public`. Ringkasan:

- A. Kependudukan dan Keluarga -> A. Kependudukan dan Keluarga: 7 FK
- C. Pengguna dan Hak Akses -> C. Pengguna dan Hak Akses: 6 FK
- B. Dokumen Administrasi -> B. Dokumen Administrasi: 5 FK
- B. Dokumen Administrasi -> A. Kependudukan dan Keluarga: 4 FK
- B. Dokumen Administrasi -> D. Integrasi dan Data Semantik: 2 FK
- D. Integrasi dan Data Semantik -> A. Kependudukan dan Keluarga: 2 FK
- D. Integrasi dan Data Semantik -> D. Integrasi dan Data Semantik: 1 FK
- D. Integrasi dan Data Semantik -> C. Pengguna dan Hak Akses: 1 FK
- D. Integrasi dan Data Semantik -> B. Dokumen Administrasi: 1 FK

Catatan: Tabel pendukung Laravel (cache, jobs, sessions, migrations, dll.) pada database ini tidak memiliki foreign key; integritasnya dikelola oleh aplikasi/framework.

## Integrasi PostgreSQL dengan Apache Jena Fuseki

- PostgreSQL menyimpan data operasional/aplikasi (master data, transaksi, relasi, log) yang digunakan oleh aplikasi Laravel PAO Semantic.
- Apache Jena Fuseki menyimpan representasi semantik (RDF/graph) untuk kebutuhan query/penelusuran semantik.
- Tabel `semantic_resource_mappings` berfungsi sebagai penghubung (mapping) antara entitas/record di database relasional dengan resource/URI pada model semantik (ontologi/Fuseki).
- Tabel `data_sources` dan `data_sync_logs` mendukung pelacakan sumber data dan proses sinkronisasi data menuju/terkait komponen semantik.
- Tabel `search_audit_logs` mencatat aktivitas pencarian; dapat digunakan untuk audit penggunaan fitur pencarian (termasuk pencarian semantik) tanpa menyimpan kredensial.
- Konfigurasi koneksi aplikasi ke Fuseki didefinisikan melalui environment (`FUSEKI_*`) dan namespace ontologi (`PAO_ONTOLOGY_*`); dokumentasi ini tidak menyalin nilai secret.

## Lokasi Dokumentasi

- Dokumentasi HTML SchemaSpy: `docs/database/schemaspy/index.html`
- Diagram PNG/SVG (kelompok): `docs/database/diagrams/`
- Daftar tabel: `docs/database/01-daftar-tabel.md`
- Detail kolom: `docs/database/02-detail-kolom.md`
- Relasi tabel (FK): `docs/database/03-relasi-tabel.md`
- Analisis database: `docs/database/04-analisis-database.md`

## Catatan Validasi

- Daftar tabel/kolom/PK/FK/indeks diambil langsung dari `information_schema` dan katalog PostgreSQL (`pg_index`, `pg_class`).
- SchemaSpy dijalankan terhadap database aktual (schema `public`) untuk menghasilkan dokumentasi HTML/diagram ringkasan; terdapat warning kompatibilitas introspeksi komentar/routine pada PostgreSQL 18, namun enumerasi tabel/kolom/relasi berhasil.
- Tidak ada password/token/secret yang disalin ke dokumen ini.
