# TECHNICAL DECISIONS (ADR LOG)

**Proyek:** Semantic Web Informasi Layanan Administrasi Kependudukan Berbasis Ontologi
**Dokumen:** Catatan Keputusan Teknis (output PHASE 0)
**Versi:** 1.0
**Tanggal:** 2026-12-08

Dokumen ini mencatat keputusan arsitektur (Architecture Decision Records) beserta konteks,
keputusan, dan konsekuensinya. Perubahan keputusan harus dicatat sebagai revisi baru, bukan
ditimpa diam-diam.

Status: `DITERIMA` (berlaku), `DITUNDA` (butuh keputusan pengguna), `USANG` (digantikan).

---

## ADR-001 — Sumber Kebenaran dan Pemisahan PRD/SDD
**Status:** DITERIMA

**Konteks:** Master prompt merujuk `docs/PRD.md` dan `docs/SDD.md`, tetapi repository hanya
memiliki satu file gabungan `PRODUCT REQUIREMENTS DOCUMENT (PRD).md` (PRD baris 1–967,
SDD baris 969–3677). File terpisah tidak ada.

**Keputusan:**
- Memisahkan isi menjadi `docs/PRD.md` dan `docs/SDD.md` tanpa mengubah isi.
- Mempertahankan file asli sebagai arsip sumber.
- PRD = kebutuhan produk; SDD = rancangan teknis; Finalisasi ERD di SDD = acuan rinci database.

**Konsekuensi:**
- Ada dua salinan konten; bila PRD/SDD direvisi, kedua lokasi harus disinkronkan.
- Verifikasi dilakukan pada PHASE 0; isi dianggap identik dengan arsip.

---

## ADR-002 — Deployment Tanpa Docker (Native Services)
**Status:** DITERIMA (dengan catatan)

**Konteks:** Docker terpasang (29.5.2) tetapi daemon tidak berjalan dan tidak ada
`docker compose`/`docker-compose`. Menjalankan daemon membutuhkan hak root.

**Keputusan:**
- Tidak menggunakan Docker Compose untuk pengembangan saat ini.
- PostgreSQL dijalankan sebagai cluster lokal milik user (`initdb` + `pg_ctl`) pada port terpisah
  bila 5432 dipakai, dengan data dir di luar source tree (mis. `~/.local/share/pao-pg`).
- Apache Jena Fuseki dijalankan native dari tarball (Java 17), binding ke `127.0.0.1` saja.
- Docker Compose tetap didokumentasikan sebagai opsi deployment opsional di PHASE 11.

**Konsekuensi:**
- Lingkungan tidak portabel sepenuhnya; perlu skrip setup/start/stop.
- Tidak ada isolasi container; konfigurasi port dan path harus eksplisit.
- Dokumentasi deployment harus mencakup dua jalur (native dan Docker opsional).

---

## ADR-003 — PostgreSQL sebagai Cluster Milik User
**Status:** DITERIMA

**Konteks:** Service PostgreSQL sistem `inactive`, dan user tidak dapat memulai service tanpa
password sudo. Binary `initdb`, `pg_ctl`, `postgres` tersedia.

**Keputusan:**
- Inisialisasi cluster lokal dengan `initdb` pada data dir milik user.
- Jalankan dengan `pg_ctl` pada port yang disepakati (default 5433 bila 5432 tidak tersedia,
  atau 5432 bila bebas).
- Buat database `pao`, role aplikasi dengan hak minimum (bukan superuser).

**Konsekuensi:**
- Perlu skrip lifecycle dan pencatatan port di `.env`.
- Backup = `pg_dump` terjadwal, bukan snapshot layanan.

---

## ADR-004 — Ekstensi PHP `pdo_pgsql` Wajib Dipasang
**Status:** DITERIMA (menunggu instalasi oleh pengguna)

**Keputusan pengguna (2026-12-08):** pengguna akan menjalankan `sudo pacman -S php-pgsql`.
PHASE 1 dimulai setelah `php -m` menunjukkan `pgsql` dan `pdo_pgsql`.

**Konteks:** Laravel driver PostgreSQL membutuhkan ekstensi `pdo_pgsql`/`pgsql`. Saat ini hanya
`pdo_mysql` dan `pdo_sqlite` tersedia. Paket `extra/php-pgsql 8.5.12-1` tersedia di repo Arch,
namun instalasi membutuhkan hak root.

**Keputusan:**
- Pengguna menjalankan `sudo pacman -S php-pgsql`, lalu konfirmasi `php -m | grep pgsql`.
- Tidak menggunakan SQLite sebagai pengganti PostgreSQL untuk fitur inti (melanggar requirement).

**Konsekuensi bila ditunda:**
- PHASE 1 (koneksi database) dan fase berikutnya tidak dapat memenuhi acceptance criteria.
- Pekerjaan non-DB (ontology design) secara teknis dapat dimulai, tetapi urutan fase tetap
  mengutamakan fondasi.

---

## ADR-005 — Laravel dan Kompatibilitas PHP 8.5
**Status:** DITERIMA (dengan validasi di PHASE 1)

**Konteks:** PHP aktif 8.5.11. Laravel stabil terbaru mendukung PHP 8.2+; dukungan resmi untuk
8.5 perlu divalidasi pada saat `composer create-project`.

**Keputusan:**
- Gunakan rilis Laravel stabil terbaru yang lolos `composer create-project` pada PHP 8.5.
- Jika terjadi incompatibility/deprecation berat, gunakan `php-legacy` (8.3) yang tersedia
  (`extra/php-legacy-pgsql 8.3.36-1`) untuk menjalankan aplikasi.

**Konsekuensi:**
- Versi Laravel dicatat final setelah PHASE 1 berhasil.
- Bila fallback dipakai, dokumentasikan perintah PHP yang benar untuk artisan/composer.

---

## ADR-006 — Skema Database Mengikuti Finalisasi ERD (19 Tabel)
**Status:** DITERIMA

**Konteks:** PRD §10 menyebut `family_relationships`; SDD awal menyebut `family_relationships`;
namun Finalisasi ERD mendefinisikan 19 tabel dengan `family_memberships` + `person_relationships`
dan menambah `document_subjects`, `government_institutions`, `semantic_resource_mappings`.

**Keputusan:**
- Mengikuti Finalisasi ERD sebagai skema kanonik:
  `users, roles, user_roles, persons, identities, families, family_memberships,
  person_relationships, document_types, documents, document_subjects, document_statuses,
  document_status_history, administrative_regions, government_institutions, data_sources,
  data_sync_logs, search_audit_logs, semantic_resource_mappings`.
- `family_relationships` tidak dibuat; perannya dipenuhi `family_memberships` (keanggotaan) dan
  `person_relationships` (ibu/ayah/anak/pasangan).

**Konsekuensi:**
- Seluruh requirement PRD tetap terpenuhi melalui pemetaan ini.
- Model/repository mengikuti nama tabel Finalisasi ERD.

---

## ADR-007 — Strategi Integrasi Reasoning (HermiT)
**Status:** DITERIMA

**Konteks:** HermiT adalah reasoner berbasis OWL API (Protégé), **bukan** reasoner native
Apache Jena Fuseki. Fuseki menyediakan reasoner Jena (RDFS/OWL micro), bukan OWL 2 DL penuh.
Mengasumsikan HermiT berjalan di Fuseki adalah keliru.

**Keputusan:**
- Reasoning OWL 2 DL dijalankan **offline** sebagai langkah build/materialization:
  ontologi + data divalidasi konsistensinya dengan HermiT (via Protégé atau OWL API/CLI),
  lalu inferensi yang diperlukan dimaterialisasi menjadi triple eksplisit.
- Triple hasil materialisasi dimuat ke Fuseki.
- Runtime Laravel hanya melakukan SPARQL query terhadap graf yang sudah diperkaya (tidak
  menjalankan DL reasoning penuh per request), sesuai SDD §13.5.
- Opsional: inference ringan runtime (RDFS/subclass) menggunakan Jena reasoner bila diperlukan.

**Konsekuensi:**
- Perlu toolchain Java (OWL API + HermiT) atau langkah Protégé manual yang didokumentasikan.
- Hasil reasoning bersifat snapshot; harus di-regenerate saat ontologi/data berubah.
- Tidak boleh mengklaim "runtime DL reasoning" pada dokumentasi.

---

## ADR-008 — Strategi Validasi SHACL
**Status:** DITERIMA (dengan opsi)

**Konteks:** Fuseki tidak menyediakan validasi SHACL native secara default. Java 17 tersedia;
Python tersedia tetapi `pyshacl` belum terpasang.

**Keputusan:**
- Validasi SHACL dilakukan **sebelum** data dimuat ke Fuseki, menggunakan Apache Jena
  `shacl validate` CLI (satu toolchain dengan Fuseki/Jena).
- Alternatif `pyshacl` (pip `--user`) didokumentasikan bila CLI Jena tidak memadai.
- Hasil validasi (conform/violations) dicatat pada laporan validasi ontology.

**Konsekuensi:**
- Pipeline sinkronisasi: RDF → SHACL validate → (reasoning materialization) → load Fuseki.
- Data yang tidak conform tidak dimuat; kegagalan dicatat pada `data_sync_logs`.

---

## ADR-009 — Versioning API dan Routing
**Status:** DITERIMA

**Konteks:** PRD §12 memakai `/api/...`, master prompt §13 memakai `/api/...`, SDD §8.1 memakai
`/api/v1/...`. Terdapat perbedaan prefix.

**Keputusan:**
- Endpoint kanonik: `/api/v1/...` sesuai SDD (contoh: `POST /api/v1/auth/login`,
  `POST /api/v1/search/citizens`, `GET /api/v1/admin/ontology`).
- Menyediakan alias non-versioned `/api/...` yang memetakan ke controller yang sama untuk
  kompatibilitas dengan PRD/master prompt.
- Format respons konsisten: `{ success, message, data, meta?, errors? }`.

**Konsekuensi:**
- Dua set route; alias harus dipelihara.
- Dokumentasi API menandai `/api/v1` sebagai versi utama.

---

## ADR-010 — Taksonomi Hasil Pencarian
**Status:** DITERIMA

**Konteks:** PRD FR-10: Exact/Partial/No Match/Ambiguous. SDD §3.1.4: Exact/Strong/Ambiguous/No Match.
Master prompt §9: Exact/Partial/No Match/Ambiguous.

**Keputusan:**
- Enum internal: `EXACT`, `STRONG`, `AMBIGUOUS`, `NO_MATCH`.
- `PARTIAL` dipetakan ke `STRONG` (partial = kecocokan kuat namun tidak seluruh atribut exact).
- `UNAVAILABLE_SOURCE` ditangani sebagai status layanan (bukan kategori match) agar sistem dapat
  membedakan "data tidak ditemukan" vs "sumber tidak tersedia" (SDD §12, FR reliability).

**Konsekuensi:**
- API mendokumentasikan pemetaan ini.
- Ambiguous tidak pernah otomatis dipilih menjadi satu identitas.

---

## ADR-011 — Perlindungan PII: Enkripsi + HMAC
**Status:** DITERIMA

**Konteks:** SDD §4.5/§4.10 mensyaratkan `identity_number_encrypted`/`document_number_encrypted`
dan `*_hash` untuk exact match, serta melarang PII di RDF.

**Keputusan:**
- Nomor identitas/dokumen disimpan terenkripsi at-rest (Laravel `Crypt`, AES-256) dengan key dari
  `.env` (`APP_KEY`).
- Kolom `*_hash` = **keyed HMAC-SHA256** dengan secret terpisah (`PII_HMAC_KEY`), bukan hash biasa,
  untuk mencegah penebakan (sesuai SDD §4.5).
- RDF hanya memuat referensi pseudonim (`person_reference`, `document_reference`) dan metadata
  non-sensitif.
- Tidak ada kredensial hardcoded; semua rahasia via `.env`.

**Konsekuensi:**
- Rotasi key memerlukan strategi re-enkripsi/re-hash.
- Test harus memverifikasi tidak ada PII mentah pada tabel audit maupun graf RDF.

---

## ADR-012 — Audit Log Minim PII
**Status:** DITERIMA

**Konteks:** SDD §4.18: `criteria_fingerprint` untuk analisis pola tanpa menyimpan nilai identitas;
hindari hash sederhana yang mudah ditebak.

**Keputusan:**
- Audit menyimpan `user_id`, `search_type`, `search_result`, `criteria_count`, dan
  `criteria_fingerprint` = HMAC-SHA256 (keyed) atas kriteria ternormalisasi.
- Tidak menyimpan nama/tanggal lahir/nama ibu dalam bentuk teks biasa.
- `searched_at` diindeks bersama `user_id`.

**Konsekuensi:**
- Fingerprint tidak reversible; analisis pola tetap memungkinkan.
- Perlu secret HMAC yang dikelola aman.

---

## ADR-013 — Pencegahan SPARQL Injection
**Status:** DITERIMA

**Konteks:** SPARQL dibangun dan dikirim ke Fuseki; input pengguna berpotensi injeksi.

**Keputusan:**
- Tidak melakukan interpolasi string mentah dari input pengguna ke query SPARQL.
- Gunakan query template tetap + escaping literal (`"`, `\`, newline) dan validasi IRI/identifier
  (whitelist pola `pao:*`), atau parameter binding yang didukung.
- Hanya query `SELECT`/`ASK` yang diizinkan dari aplikasi; tidak ada `UPDATE`/`DROP`/`LOAD`
  dari jalur pengguna.
- Endpoint Fuseki dibatasi ke localhost/jaringan internal; tidak diekspos publik.

**Konsekuensi:**
- Pembatasan bentuk query; fitur SPARQL bebas tidak tersedia untuk pengguna.
- Perlu unit test injeksi.

---

## ADR-014 — Autentikasi: Session (Web) + Sanctum (API)
**Status:** DITERIMA

**Konteks:** PRD memakai Laravel Authentication; SDD §8.1 menyebut token/sesi aman, Sanctum untuk
token.

**Keputusan:**
- Web (Blade) menggunakan session guard standar Laravel.
- REST API menggunakan Laravel Sanctum (token) untuk `/api/v1`.
- Logout mencabut token (API) dan mengakhiri sesi (web).
- RBAC melalui relasi `user_roles` + `roles`, diterapkan via middleware/policy di backend.

**Konsekuensi:**
- Dua mekanisme auth harus diuji terpisah.
- CSRF untuk web; token bearer untuk API.

---

## ADR-015 — Rate Limiting dan Anti-Enumerasi
**Status:** DITERIMA

**Konteks:** SDD §10.4 mensyaratkan rate limiting, pembatasan hasil, deteksi pencarian massal,
perlindungan enumerasi identitas.

**Keputusan:**
- Rate limiter Laravel pada login dan endpoint pencarian (per user/IP).
- Pencarian selalu dipaginasi dengan batas maksimum hasil.
- Respons "No Match" tidak membocorkan ada/tidaknya entitas secara berlebihan.
- Percobaan berlebih mengembalikan `429`.
- Audit mencatat aktivitas untuk deteksi pola.

**Konsekuensi:**
- Nilai ambang rate limit dikonfigurasi via `.env` dan didokumentasikan.

---

## ADR-016 — Stack Pengujian
**Status:** DITERIMA

**Konteks:** Master prompt mengizinkan PHPUnit atau Pest.

**Keputusan:**
- Menggunakan **PHPUnit** (default Laravel) agar kompatibel dengan tooling standar dan
  meminimalkan dependency tambahan.
- Feature test untuk API/auth/search; unit test untuk normalizer/entity resolution/service.
- Test integrasi DB menggunakan database test terpisah (bukan data seed produksi).
- Uji semantic/SHACL dijalankan terhadap instance Fuseki uji; bila Fuseki tidak tersedia,
  test ditandai `skipped` secara eksplisit (bukan dihapus) dan dilaporkan.

**Konsekuensi:**
- Perlu `.env.testing` dan database uji.
- CI lokal menjalankan `php artisan test`.

---

## ADR-017 — Struktur Direktori & Pola Arsitektur
**Status:** DITERIMA

**Konteks:** Master prompt mensyaratkan SoC, SRP, DI, Service Layer, Repository (bila perlu),
Adapter.

**Keputusan:**
- Struktur Laravel standar + folder `app/Services/{Search,Semantic,Integration,Audit}` sesuai SDD.
- Controller tipis; validasi di Form Request; logika di Service; model Eloquent.
- Repository hanya dibuat bila query kompleks/berulang (hindari lapisan tak perlu).
- Adapter pattern untuk sumber data (`SyntheticDataAdapter`, `OfficialDataAdapter` nonaktif).
- Dependency injection via constructor; binding di Service Provider.
- Transaksi DB untuk operasi multi-tabel (sinkronisasi, pencatatan status).

**Konsekuensi:**
- Tidak semua akses data dibungkus repository; konsistensi dijaga via Service.

---

## ADR-018 — Data Sintetis & Adapter Resmi Nonaktif
**Status:** DITERIMA

**Konteks:** PRD/SDD melarang data nyata tanpa dasar akses; adapter resmi disiapkan tetapi belum
aktif.

**Keputusan:**
- Seluruh dataset pengembangan adalah sintetis (factory/seeder) dengan referensi pseudonim.
- `OfficialDataAdapter` diimplementasikan sebagai kontrak/interface + stub yang mengembalikan
  status "not configured" dan tidak melakukan panggilan eksternal.
- Sinkronisasi dicatat pada `data_sync_logs` dan bersifat idempotent.

**Konsekuensi:**
- Tidak ada integrasi data nyata pada fase ini.
- Aktifasi adapter resmi memerlukan konfigurasi legal/teknis terpisah.

---

## ADR-019 — Himpunan Role RBAC
**Status:** DITERIMA

**Konteks:** SDD §3.1.2 dan §4.2 menetapkan empat peran awal: Administrator, Operator,
Data Manager, dan Researcher. Seeder PHASE 2 sempat memakai `auditor` yang tidak ada pada
SDD/PRD.

**Keputusan:**
- Role yang dipakai: `administrator`, `operator`, `data_manager`, `researcher`
  (nama lowercase, ditampilkan dengan label masing-masing).
- `auditor` dihapus dari seeder; akses audit diberikan kepada `administrator`.
- Nama role dipusatkan pada enum `App\Enums\RoleName` dan dicek melalui middleware
  `role` serta policy/gate di backend.

**Konsekuensi:**
- Database pengembangan lama perlu menjalankan ulang `RoleSeeder` dan menghapus role
  `auditor` secara manual bila ada.
- Penambahan role baru harus diperbarui pada enum, seeder, dan matriks otorisasi.

---

## Ringkasan Status Keputusan

| ADR | Topik | Status |
| --- | --- | --- |
| 001 | Pemisahan PRD/SDD | DITERIMA |
| 002 | Tanpa Docker (native) | DITERIMA |
| 003 | PostgreSQL cluster milik user | DITERIMA |
| 004 | Pasang `php-pgsql` | DITERIMA (menunggu install) |
| 005 | Laravel & PHP 8.5 | DITERIMA (validasi PHASE 1) |
| 006 | Skema 19 tabel Finalisasi ERD | DITERIMA |
| 007 | Reasoning HermiT offline | DITERIMA |
| 008 | SHACL via Jena CLI | DITERIMA |
| 009 | API `/api/v1` + alias | DITERIMA |
| 010 | Taksonomi match | DITERIMA |
| 011 | Enkripsi + HMAC PII | DITERIMA |
| 012 | Audit minim PII | DITERIMA |
| 013 | Anti SPARQL injection | DITERIMA |
| 014 | Session + Sanctum | DITERIMA |
| 015 | Rate limiting | DITERIMA |
| 016 | PHPUnit | DITERIMA |
| 017 | Struktur & pola arsitektur | DITERIMA |
| 018 | Data sintetis & adapter resmi | DITERIMA |
| 019 | Himpunan role RBAC | DITERIMA |

**Keputusan pengguna (2026-12-08):**
- ADR-004: pengguna memasang `php-pgsql` (`sudo pacman -S php-pgsql`).
- ADR-002/003: deployment **native services** (PostgreSQL cluster milik user + Fuseki native).
- ADR-009: API kanonik **`/api/v1` + alias `/api`**.
- ADR-005: gunakan Laravel stabil pada PHP 8.5; fallback `php-legacy` 8.3 bila perlu.
- ADR-008: validator SHACL via Apache Jena `shacl` CLI.
