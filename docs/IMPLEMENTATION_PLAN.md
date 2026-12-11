# IMPLEMENTATION PLAN

**Proyek:** Semantic Web Informasi Layanan Administrasi Kependudukan Berbasis Ontologi
**Dokumen:** Rencana Implementasi (output PHASE 0)
**Versi:** 1.0
**Status:** PHASE 1–11 selesai (implementasi tuntas)
**Tanggal:** 2026-12-08 (diperbarui 2026-12-11)

---

## 1. Ringkasan PHASE 0

PHASE 0 berfokus pada pemeriksaan repository, pembacaan PRD/SDD, audit lingkungan,
identifikasi dependency, penyusunan rencana implementasi, dan identifikasi risiko teknis.
Tidak ada kode aplikasi yang diubah pada fase ini.

Temuan utama:

1. Repository **belum berupa proyek Laravel**. Isinya hanya satu file dokumen
   `PRODUCT REQUIREMENTS DOCUMENT (PRD).md`.
2. File tersebut **memuat PRD dan SDD sekaligus** (PRD baris 1–967, SDD baris 969–3677),
   serta lampiran finalisasi ERD. Dokumen `docs/PRD.md` dan `docs/SDD.md` yang disebut pada
   master prompt **belum ada**.
3. Repository **belum menjadi Git repository**.
4. Lingkungan pengembangan **belum siap** untuk PostgreSQL dari sisi PHP:
   ekstensi `pdo_pgsql`/`pgsql` tidak terpasang.
5. **Docker tidak tersedia** (daemon tidak berjalan, tidak ada `docker compose`/`docker-compose`),
   sehingga strategi Docker Compose pada master prompt tidak dapat dipakai apa adanya.
6. **Apache Jena Fuseki belum terpasang**. Java 17 tersedia sehingga Fuseki dapat dijalankan native.
7. **PostgreSQL server tidak berjalan**, tetapi binary server tersedia dan dapat dijalankan
   sebagai cluster milik user tanpa hak root.

### 1.1 Tindakan yang sudah dilakukan pada PHASE 0

| Aksi | Hasil |
| --- | --- |
| Membaca seluruh PRD & SDD (3677 baris) | Selesai |
| Audit repository | Selesai |
| Audit environment (PHP, Composer, Node, PostgreSQL, Java, Docker, Git) | Selesai |
| Memisahkan PRD dan SDD menjadi `docs/PRD.md` dan `docs/SDD.md` | Selesai |
| Menyusun `docs/IMPLEMENTATION_PLAN.md` | Selesai |
| Menyusun `docs/TECHNICAL_DECISIONS.md` | Selesai |

File asli `PRODUCT REQUIREMENTS DOCUMENT (PRD).md` **tidak diubah** dan tetap menjadi arsip sumber.

---

## 2. Source of Truth

| Dokumen | Lokasi | Keterangan |
| --- | --- | --- |
| PRD | `docs/PRD.md` | Hasil pemisahan baris 1–967 |
| SDD | `docs/SDD.md` | Hasil pemisahan baris 969–3677, termasuk lampiran Finalisasi ERD |
| Arsip asli | `PRODUCT REQUIREMENTS DOCUMENT (PRD).md` | Tidak diubah |

Aturan:

- PRD menentukan kebutuhan produk (functional & non-functional requirements).
- SDD menentukan rancangan teknis (arsitektur, database, ontologi, API, keamanan).
- Untuk bagian database, **Finalisasi ERD (19 tabel)** di dalam SDD menjadi acuan rinci.
- Konflik antar-dokumen diselesaikan di `docs/TECHNICAL_DECISIONS.md` dan tidak diubah
  diam-diam pada implementasi.

---

## 3. Kondisi Repository Saat Ini

```
/home/lian/proyek/simantic-desember/
├── PRODUCT REQUIREMENTS DOCUMENT (PRD).md   # PRD + SDD gabungan (arsip)
└── docs/
    ├── PRD.md
    ├── SDD.md
    ├── IMPLEMENTATION_PLAN.md
    └── TECHNICAL_DECISIONS.md
```

Belum ada: kode Laravel, `composer.json`, `package.json`, migration, ontology, dataset,
konfigurasi environment, maupun Git history.

---

## 4. Audit Lingkungan

| Komponen | Versi / Status | Kesiapan |
| --- | --- | --- |
| OS | Arch Linux (kernel 7.0), x86_64 | OK |
| PHP | 8.5.11 CLI | Perlu validasi kompatibilitas Laravel |
| Ekstensi PHP wajib | `pdo_pgsql`, `pgsql` | **BELUM ADA — blocker** |
| Ekstensi PHP tersedia | pdo_mysql, pdo_sqlite, mbstring, openssl, curl, zip, xml, tokenizer, fileinfo | Sebagian |
| Ekstensi PHP `intl`/`bcmath` | Tidak ada | Tidak wajib, opsional |
| Composer | 2.10.3 | OK |
| Node / npm | 24.21.0 / 11.19.0 | OK |
| PostgreSQL client & server | 18.4 | Server belum berjalan |
| Java | 17.0.12 (`/usr/lib/jvm/java-17-custom`) | OK untuk Fuseki 5.x |
| Apache Jena Fuseki | Tidak terpasang | Perlu diunduh |
| Docker / Compose | Docker 29.5.2 (daemon mati), compose tidak ada | **Tidak dipakai** |
| Git | 2.56.0, repo belum diinisialisasi | Perlu `git init` di PHASE 1 |
| Python | 3.14.5, `pyshacl` belum ada | Opsional untuk SHACL |
| Disk | 15 GB tersisa (94% terpakai) | Cukup, perlu pemantauan |
| RAM | 19 GB total, ±9.9 GB tersedia | OK |

Rincian keputusan environment ada di `docs/TECHNICAL_DECISIONS.md`.

---

## 5. Arsitektur Implementasi Target

Hybrid Semantic Web Architecture:

```
Browser (Blade + HTML/CSS/JS)
        │
        ▼
Laravel (Web + REST API /api/v1)
  ├─ Auth & RBAC (Sanctum + session)
  ├─ Form Request validation
  ├─ Search orchestrator (SearchService)
  ├─ EntityResolutionService + SearchNormalizer
  ├─ Semantic services (FusekiClient, SparqlService, OntologyService)
  ├─ AuditService
  └─ Integration adapters (Synthetic / Official-inactive)
        │                    │
        ▼                    ▼
 PostgreSQL 18        Apache Jena Fuseki (internal only)
 (data operasional,   (RDF knowledge graph,
  PII terenkripsi)     SPARQL, reasoning materialized)
        │                    ▲
        └── semantic_resource_mappings ──┘
                     │
              Ontology PAO (OWL 2 DL) + SHACL shapes
              (divalidasi dengan Protégé/HermiT/Jena SHACL)
```

Prinsip:

- PostgreSQL adalah sumber kebenaran operasional.
- Fuseki adalah representasi semantik yang dapat dibangun ulang (rebuildable).
- RDF hanya memuat referensi pseudonim dan metadata non-sensitif.
- Reasoning dijalankan sebagai proses build/materialization, bukan pada setiap request.

---

## 6. Peta Modul terhadap Kode

| Modul | Lokasi target |
| --- | --- |
| Authentication & Authorization | `app/Http/Controllers/Auth`, `app/Http/Middleware`, `app/Policies`, `app/Models/User.php`, `Role` |
| Citizen | `app/Models/Person.php`, `Identity.php`, `app/Services/Citizen` |
| Search | `app/Http/Requests/SearchCitizenRequest.php`, `app/Services/Search/*` |
| Semantic | `app/Services/Semantic/*` (`FusekiClient`, `SparqlService`, `OntologyService`) |
| Family | `app/Models/Family.php`, `FamilyMembership.php`, `PersonRelationship.php` |
| Document | `app/Http/Controllers/DocumentController.php`, `app/Services/Document` |
| Integration | `app/Services/Integration/*` (`SyntheticDataAdapter`, `OfficialDataAdapter`) |
| Audit | `app/Services/Audit/AuditService.php`, `app/Models/SearchAuditLog.php` |
| Ontology Administration | `app/Http/Controllers/Admin/OntologyController.php`, `ontology/` |
| API | `routes/api.php` (prefix `api/v1`), `app/Http/Resources` |
| Web UI | `resources/views`, `routes/web.php`, `resources/css`, `resources/js` |

Struktur mengikuti pola Laravel standar + `Services/` sesuai SDD, dengan pemisahan
Controller → Form Request → Service → Model/Repository → Resource.

---

## 7. Rencana Fase (PHASE 1–11)

Setiap fase hanya dimulai setelah fase sebelumnya memenuhi acceptance criteria.

### PHASE 1 — Project Foundation
- **Aktivitas:** `git init`, buat proyek Laravel, konfigurasi `.env`, PostgreSQL lokal,
  health check (`/health`), konfigurasi Fuseki placeholder, struktur modular, dokumentasi setup.
- **Prasyarat:** `php-pgsql` terpasang; cluster PostgreSQL lokal dibuat.
- **Output:** aplikasi berjalan (`php artisan serve`), koneksi DB OK, health check OK.
- **Acceptance:** `php artisan about` sukses, migrasi dasar users berjalan, `/health` mengembalikan
  status DB dan Fuseki (Fuseki boleh "unavailable" terkontrol).
- **Status:** DONE — lihat `docs/PHASE_01_FOUNDATION.md`.

### PHASE 2 — Database Development
- **Aktivitas:** 19 migration sesuai Finalisasi ERD, Eloquent model + relasi, factory,
  synthetic seeder, index & constraint (FK, UNIQUE, CHECK), uji integritas.
- **Output:** skema DB lengkap, dataset sintetis.
- **Acceptance:** `migrate:fresh --seed` sukses; test relasi lulus; PII tersimpan terenkripsi.
- **Status:** DONE — lihat `docs/PHASE_02_DATABASE.md`.

### PHASE 3 — Ontology Development
- **Aktivitas:** `ontology/population-administration.owl` (RDF/XML), `.ttl`,
  `population-shapes.ttl`, individu sintetis, uji reasoner (HermiT) dan SHACL.
- **Output:** ontologi OWL 2 DL konsisten + laporan validasi.
- **Acceptance:** dapat dibuka di Protégé; reasoner tanpa inconsistency; SPARQL berjalan;
  SHACL mendeteksi pelanggaran constraint.
- **Status:** DONE — lihat `docs/PHASE_03_ONTOLOGY.md`.

### PHASE 4 — Authentication & Authorization
- **Aktivitas:** login/logout (web + API), session/token, role seeder, policies/gates,
  middleware `CheckRole`, rate limiting dasar.
- **Acceptance:** FT-01/FT-02/FT-08 lulus; endpoint admin menolak non-admin (403).
- **Status:** DONE — lihat `docs/PHASE_04_AUTH.md`.

### PHASE 5 — Citizen & Family Modules
- **Aktivitas:** repository/service warga, referensi identitas terlindungi, keanggotaan keluarga,
  `person_relationships` (MOTHER/FATHER/CHILD/SPOUSE) historis, seeder sintetis.
- **Acceptance:** pencarian nama ibu via relasi; constraint anti-self-relation dan anti-duplikasi
  ibu/ayah aktif berfungsi.
- **Status:** DONE — lihat `docs/PHASE_05_CITIZEN_FAMILY.md`.

### PHASE 6 — Search & Entity Resolution
- **Aktivitas:** multi-attribute search, normalisasi, exact/strong(partial)/ambiguous/no-match,
  audit log (fingerprint), pagination.
- **Acceptance:** FT-03..FT-07 lulus; minimal dua atribut ditegakkan (422); audit tercatat.
- **Status:** DONE — lihat `docs/PHASE_06_SEARCH.md`.

### PHASE 7 — Semantic Web Integration
- **Aktivitas:** jalankan Fuseki native, dataset `pao`, load ontology + RDF sintetis,
  `FusekiClient`/`SparqlService`, semantic enrichment saat Fuseki tersedia, SHACL validation,
  pipeline reasoning HermiT (materialisasi).
- **Acceptance:** FT-09 lulus (Fuseki down → semantic ditandai unavailable, search dasar tetap jalan);
  SPARQL mengembalikan kategori/status/provenance; mapping PostgreSQL↔RDF konsisten.
- **Status:** DONE — lihat `docs/PHASE_07_SEMANTIC.md`.

### PHASE 8 — Document & Provenance
- **Aktivitas:** document module, klasifikasi, status historis (append-only), provenance,
  otorisasi document.
- **Acceptance:** `GET /documents/{id}` dan `/history` berfungsi & terfilter otorisasi;
  status terkini dihitung dari history.
- **Status:** DONE — lihat `docs/PHASE_08_DOCUMENT.md`.

### PHASE 9 — Frontend Development
- **Aktivitas:** 14 halaman sesuai §12 master prompt, Blade + CSS/JS responsif, empty/loading/error
  state, terhubung ke backend.
- **Acceptance:** alur login → search → hasil → detail → dokumen/history berfungsi end-to-end.
- **Status:** DONE — lihat `docs/PHASE_09_FRONTEND.md`.

### PHASE 10 — Integration & Testing
- **Aktivitas:** unit, feature, API, DB integration, Fuseki integration, ontology/SHACL,
  security, performance (p95 ≤ 3s pada dataset sintetis uji).
- **Acceptance:** seluruh test lulus; laporan performa & keamanan tersedia.
- **Status:** DONE — lihat `docs/PHASE_10_TESTING.md` (136 test / 559 assertion, p95 ± 34 ms,
  validasi Jena & HermiT konsisten).

### PHASE 11 — Deployment & Documentation
- **Aktivitas:** panduan deployment native (tanpa Docker), konfigurasi produksi, backup,
  logging, dokumentasi API/user/teknis, CHANGELOG.
- **Acceptance:** aplikasi dapat dijalankan ulang dari dokumentasi di lingkungan bersih.
- **Status:** DONE — lihat `docs/PHASE_11_DEPLOYMENT.md`, `docs/DEPLOYMENT.md`, `docs/API.md`,
  `docs/USER_GUIDE.md`.

---

## 8. Resolusi Konflik PRD vs SDD

| # | Topik | PRD | SDD | Keputusan |
| --- | --- | --- | --- | --- |
| K1 | Kategori hasil pencarian | Exact, Partial, No Match, Ambiguous | Exact, Strong, Ambiguous, No Match | Gunakan `EXACT`, `STRONG` (partial), `AMBIGUOUS`, `NO_MATCH`; `PARTIAL` dipetakan ke `STRONG`. |
| K2 | Tabel keluarga | `family_relationships` | `family_memberships` + `person_relationships` (19 tabel) | Ikuti Finalisasi ERD. `family_relationships` tidak dibuat terpisah. |
| K3 | Tabel tambahan | Tidak menyebut | `document_subjects`, `government_institutions`, `semantic_resource_mappings` | Dibuat sesuai ERD (wajib untuk integrasi RDF). |
| K4 | Prefix API | `/api/...` | `/api/v1/...` (`/auth/login`) | Kanonik `/api/v1`. Alias `/api/*` dapat ditambahkan sebagai kompatibilitas. |
| K5 | Reasoner | HermiT | HermiT / reasoner kompatibel | HermiT dijalankan offline (materialization), bukan native Fuseki. |
| K6 | Jumlah atribut | Minimal 2 | Minimal 2 | Konsisten; ditegakkan pada Form Request. |

Detail keputusan: `docs/TECHNICAL_DECISIONS.md`.

---

## 9. Keputusan Pengguna (disetujui 2026-12-08)

1. **`php-pgsql`** — pengguna akan menjalankan `sudo pacman -S php-pgsql`. PHASE 1 dimulai setelah
   `php -m` menampilkan `pgsql`/`pdo_pgsql`.
2. **Deployment** — **native services**: PostgreSQL cluster milik user + Fuseki native (Java 17),
   binding lokal. Docker opsional hanya didokumentasikan.
3. **Prefix API** — kanonik `/api/v1` dengan alias `/api`.
4. **Versi Laravel** — rilis stabil terbaru yang kompatibel dengan PHP 8.5; fallback `php-legacy` 8.3.
5. **SHACL validator** — Apache Jena `shacl` CLI (satu toolchain dengan Fuseki).

---

## 10. Risiko Teknis

| Risiko | Tingkat | Mitigasi |
| --- | --- | --- |
| `php-pgsql` tidak ada | Tinggi (blocker) | Pasang paket `php-pgsql`; validasi `php -m` sebelum PHASE 1 |
| PHP 8.5 vs kompatibilitas Laravel | Sedang | Uji `composer create-project`; fallback `php-legacy`/PHP 8.3 |
| Docker tidak tersedia | Sedang | Deployment native; dokumentasikan |
| Fuseki tidak ada | Sedang | Unduh tarball Apache Jena Fuseki; batasi binding ke `127.0.0.1` |
| HermiT bukan reasoner Fuseki | Sedang | Materialization offline; jangan klaim runtime DL reasoning |
| SHACL tidak native Fuseki | Sedang | Validasi via Jena SHACL CLI / pyshacl sebelum load |
| PII bocor ke RDF | Tinggi (privasi) | Referensi pseudonim; validasi test bahwa tidak ada PII di graf |
| SPARQL injection | Tinggi | Query template + escaping literal/IRI; tanpa interpolasi mentah |
| Disk 94% terpakai | Rendah–Sedang | Pantau; bersihkan artefak; hindari data besar |
| Dataset ambigu | Sedang | Entity resolution + klasifikasi ambiguous eksplisit |
| Konsistensi mapping PostgreSQL↔RDF | Sedang | `semantic_resource_mappings` + sinkronisasi idempotent |

---

## 11. Definition of Done (per fase)

Sebuah fase dinyatakan selesai hanya jika:

- Kode dapat dijalankan.
- Migration/seed berhasil.
- Test relevan lulus (tidak menonaktifkan assertion).
- API/endpoint berfungsi (bila relevan).
- Integrasi teruji (bila relevan).
- Validasi ontologi/SHACL dilakukan (bila relevan).
- Dokumentasi diperbarui.
- Daftar file, keputusan teknis, hasil uji, known issues, dan acceptance criteria dicatat.

---

## 12. Status PHASE 0

| Item | Status |
| --- | --- |
| Inspeksi repository | Selesai |
| Pembacaan PRD & SDD | Selesai |
| Audit environment | Selesai |
| Implementation plan | Selesai |
| Technical decisions | Selesai |
| Keputusan environment | Disetujui (native services, `/api/v1` + alias) |
| Menunggu instalasi `php-pgsql` sebelum PHASE 1 | **Pending** |

**PHASE 0 selesai.** PHASE 1 dimulai setelah pengguna memasang `php-pgsql` dan
`php -m | grep -Ei 'pgsql'` mengonfirmasi ekstensi aktif.
