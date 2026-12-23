# Audit Fitur CRUD Data Masyarakat/Penduduk — PAO Semantic

**Tanggal audit:** 2026-12-20  
**Mode:** Audit statis source code (tanpa perubahan kode, tanpa modifikasi DB, tanpa operasi CRUD ke data produksi)

## A. Kesimpulan Umum

**Status:** **Hanya mendukung sebagian CRUD (secara implementasi web admin), dengan cakupan terbatas.**

**Alasan berbasis kode:**
- Fitur **Create, Read, Update, Delete** untuk entitas penduduk (`Person`) **tersedia di modul admin web** melalui `Route::resource('persons', ...)` (`routes/web.php:59`) dan `App\Http\Controllers\Web\Admin\PersonController`.
- Operasi Create/Update menyimpan data ke PostgreSQL lewat `App\Services\Citizen\CitizenService` (Eloquent `Person`/`Identity`, transaksi DB). Setelah simpan/ubah/hapus, sistem mencoba sinkronisasi RDF/Fuseki lewat `SemanticSyncService::publish()` (best-effort; kegagalan sinkronisasi dicatat log dan ditampilkan sebagai peringatan, data operasional tetap tersimpan).
- Operasi Delete adalah **hard delete** (`$person->delete()`), namun **diblokir di aplikasi** bila masih ada relasi (identitas, keanggotaan keluarga, relasi antarpenduduk, subjek dokumen) untuk menjaga integritas; DB juga memiliki FK `restrictOnDelete` pada tabel terkait.
- **Read** juga tersedia untuk konteks pencarian/detail warga (`/search`, `/citizens/{reference}`) dengan data tersamarkan/pseudonim; ini read-only, bukan CRUD pengelolaan.
- **Tidak ada endpoint API CRUD penduduk/masyarakat**. `routes/api.php` hanya menyediakan auth, `POST /search/citizens`, dan endpoint dokumen/read-only.
- Hak akses CRUD admin penduduk dibatasi ketat: `PersonPolicy` hanya mengizinkan `isSuperAdmin()`; route admin berada di grup `auth` + `active`, dan controller memanggil `$this->authorize(...)`.
- Fitur pencarian semantik ada, tetapi **pencarian bukan bukti CRUD**; CRUD pengelolaan hanya terverifikasi pada modul admin `persons`.

## B. Tabel Pemeriksaan CRUD

| No. | Fungsi | Status | Bukti Implementasi | Keterangan |
|---|---|---|---|---|
| 1 | Create | Ada (web admin, terbatas super admin) | `routes/web.php:59` (`Route::resource('persons', ...)`); `app/Http/Controllers/Web/Admin/PersonController.php` (`create`, `store`); `app/Http/Requests/StorePersonRequest.php`; `app/Services/Citizen/CitizenService.php` (`create`, `addIdentity`); `resources/views/admin/persons/create.blade.php`, `_form.blade.php` | Form tambah penduduk + validasi; simpan `persons` dan opsional `identities` (terenkripsi/hash) ke PostgreSQL; trigger publish RDF; audit log dicatat. Tidak ada API create. |
| 2 | Read | Ada | `routes/web.php:47,59`; `app/Http/Controllers/Web/Admin/PersonController.php` (`index`, `show`); `app/Http/Controllers/Web/CitizenController.php` (`show` read-only profil); `app/Http/Controllers/Search/CitizenSearchController.php` + `SearchService` (pencarian); `resources/views/admin/persons/index.blade.php`, `show.blade.php`; `resources/views/citizens/show.blade.php`; `resources/views/search/index.blade.php` | Daftar/detail penduduk di admin; detail warga berbasis referensi pseudonim; pencarian warga tersedia. Data sensitif identitas ditampilkan tersamarkan (`CitizenService::profile/mask`). |
| 3 | Update | Ada (web admin, terbatas super admin) | `routes/web.php:59`; `app/Http/Controllers/Web/Admin/PersonController.php` (`edit`, `update`); `app/Http/Requests/UpdatePersonRequest.php`; `app/Services/Citizen/CitizenService.php` (`update`, `replaceIdentity`); `resources/views/admin/persons/edit.blade.php`, `_form.blade.php` | Form ubah + validasi; update `persons` dan ganti/tambah identitas terbaru (terenkripsi/hash) di PostgreSQL; trigger publish RDF; audit log dicatat. Tidak ada API update. |
| 4 | Delete | Ada (web admin, terbatas super admin, dengan blokir integritas) | `routes/web.php:59`; `app/Http/Controllers/Web/Admin/PersonController.php` (`destroy`); `app/Services/Citizen/CitizenService.php` (`deleteBlockers`); `resources/views/admin/persons/show.blade.php` (konfirmasi + form DELETE); DB FK restrict di migration person/family/document | Ada konfirmasi JS (`onsubmit confirm`) dan tombol hapus. Penghapusan diblokir bila ada relasi terkait; jika lolos, hard delete; trigger publish RDF; audit log dicatat. Tidak ada soft-delete/arsip/riwayat penghapusan khusus. |

## C. Pemetaan Implementasi

### 1) Create (Tambah Data Penduduk)
- **File/class/method:**
  - `routes/web.php` — `Route::resource('persons', AdminPersonController::class)` (dalam grup `auth`,`active`, prefix `admin`).
  - `app/Http/Controllers/Web/Admin/PersonController.php` — `create()`, `store(StorePersonRequest, CitizenService, SemanticSyncService, AuditService)`.
  - `app/Http/Requests/StorePersonRequest.php` — `authorize()`, `rules()`.
  - `app/Services/Citizen/CitizenService.php` — `create()`, `addIdentity()`.
  - `app/Services/Semantic/SemanticSyncService.php` — `publish()` (dipanggil setelah simpan).
  - `app/Services/Audit/AuditService.php` — `recordPersonManagement()`.
  - `resources/views/admin/persons/create.blade.php`, `resources/views/admin/persons/_form.blade.php`.
- **Route/endpoint:** `GET /admin/persons/create` (`admin.persons.create`), `POST /admin/persons` (`admin.persons.store`).
- **Tabel DB:** `persons`, `identities` (opsional); baca `administrative_regions` untuk pilihan wilayah. Mapping RDF: `semantic_resource_mappings` (saat publish/ensureMappings).
- **Ontologi/RDF:** setelah create, controller memanggil `SemanticSyncService::publish()` → `ensureMappings()` + bangun payload (`OntologyService` + `RdfGraphBuilder`) + `FusekiClient::replaceDefaultGraph()`. URI person berbasis `person_reference` (pseudonim) melalui `OntologyService::personUri()`.
- **Hak akses:** `PersonPolicy::create()` hanya `isSuperAdmin()`; request juga authorize; middleware `auth`,`active`.

### 2) Read (Lihat/Cari/Detail)
- **File/class/method:**
  - Admin: `PersonController@index/show/edit` + view `index/show/_form`.
  - Warga (read-only): `app/Http/Controllers/Web/CitizenController.php@show` + `CitizenService::findByReference/profile/mask`.
  - Pencarian: `app/Http/Controllers/Web/SearchController.php`/`app/Http/Controllers/Search/CitizenSearchController.php` + `app/Services/Search/SearchService` + `resources/views/search/index.blade.php`.
  - Dokumen terkait warga ditampilkan di profil citizen (`documents`).
- **Route/endpoint:** `GET /admin/persons`, `GET /admin/persons/{person}`, `GET /citizens/{reference}` (`auth`,`active`), `GET/POST /search`, `POST /api/search/citizens`, `POST /api/v1/search/citizens`.
- **Tabel DB:** `persons`, `identities`, `administrative_regions`, `document_subjects`, `documents` (+ type/status/data source) untuk tampilan citizen; tabel lain lewat `SearchService` (tidak diaudit penuh di sini).
- **Ontologi/RDF:** read profil/cari terutama dari PostgreSQL; pencarian dapat diperkaya semantik via service semantik (`SearchService`/komponen semantic) — ada jalur semantik, tetapi bukan CRUD. Detail admin menampilkan data operasional DB.
- **Hak akses:** admin persons = super admin (policy). `citizens.show` dan search butuh `search-citizens` (super admin atau role Operator). Search web publik route ada `/search` GET/POST, namun data sensitif tetap harus sesuai desain masker/pseudonim (perlu uji runtime terpisah; tidak dieksekusi).

### 3) Update (Ubah Data Penduduk)
- **File/class/method:**
  - `PersonController@edit/update`; `UpdatePersonRequest`; `CitizenService@update/replaceIdentity`; view `edit.blade.php`.
- **Route/endpoint:** `GET /admin/persons/{person}/edit`, `PUT/PATCH /admin/persons/{person}`.
- **Tabel DB:** `persons` (update), `identities` (update existing/latest atau create baru), `administrative_regions` (read).
- **Ontologi/RDF:** controller memanggil `SemanticSyncService::publish()` setelah update; sinkronisasi gagal ditangani sebagai warning (data operasional tetap tersimpan). Tidak ada sinkronisasi parsial per-person; yang ada adalah publish/replace graph penuh.
- **Hak akses:** `PersonPolicy::update()` hanya super admin; request authorize; `auth`,`active`.

### 4) Delete (Hapus Data Penduduk)
- **File/class/method:**
  - `PersonController@destroy`; `CitizenService@deleteBlockers()`; view `admin/persons/show.blade.php`.
- **Route/endpoint:** `DELETE /admin/persons/{person}`.
- **Tabel DB:** target `persons`; pemeriksaan blocker pada `identities`, `family_memberships`, `person_relationships` (dua arah), `document_subjects`. FK terkait di migration memakai `restrictOnDelete`.
- **Ontologi/RDF:** setelah delete DB berhasil, controller memanggil `SemanticSyncService::publish()` dengan referensi person yang dihapus untuk rebuild graph; mapping RDF lama di `semantic_resource_mappings` tidak terlihat dihapus eksplisit oleh kode delete person (potensi residu mapping; perlu verifikasi lanjutan).
- **Hak akses:** `PersonPolicy::delete()` hanya super admin; `auth`,`active`; konfirmasi UI via `confirm()`.

## D. Kekurangan Sistem

1. **Cakupan CRUD hanya untuk entitas `Person` (penduduk) di web admin; bukan CRUD data masyarakat menyeluruh.** Tidak ditemukan CRUD web/API untuk entitas terkait: `Family`, `FamilyMembership`, `PersonRelationship`, `Identity` (sebagai resource mandiri), `AdministrativeRegion`, `Document`/subjek dokumen, dll.
2. **Tidak ada API CRUD penduduk.** `routes/api.php` tidak memiliki endpoint create/update/delete/read-detail penduduk.
3. **Hak akses sangat sempit (super admin saja)** untuk CRUD person (`PersonPolicy` semua method `isSuperAdmin()`). Tidak ada kemampuan petugas/operator mengelola data sesuai izin granular (hanya search/view tertentu).
4. **Delete bersifat hard delete tanpa soft-delete/arsip.** Tidak ada `SoftDeletes`, tidak ada status "nonaktif/terarsip", tidak ada tabel riwayat penghapusan domain.
5. **Delete diblokir oleh relasi, tetapi tidak ada mekanisme pengelolaan relasi dari UI person.** User bisa menemui blocker (keluarga/relasi/dokumen) tanpa alur penyelesaian di modul yang sama.
6. **Sinkronisasi RDF bukan atomik dengan transaksi DB.** Create/update/delete DB bisa sukses lalu publish RDF gagal; sistem hanya memberi peringatan dan log. Bisa terjadi drift PostgreSQL vs Fuseki sampai publish ulang berhasil.
7. **Publish RDF adalah rebuild/replace graph penuh** (`SemanticSyncService::publish()`), bukan delta per entitas; berisiko beban/performa dan kegagalan sinkron total saat perubahan kecil.
8. **Potensi residu mapping RDF saat delete.** `SemanticSyncService` membuat mapping (`ensureMappings/firstOrCreate`) tapi tidak ada pembersihan `semantic_resource_mappings` saat person dihapus.
9. **Audit log pengelolaan person terbatas.** Menggunakan tabel `search_audit_logs` (`search_type=PERSON_MANAGEMENT`) dengan fingerprint referensi+aksi+admin; tidak menyimpan before/after field-level, alasan perubahan, atau metadata objek kaya.
10. **Tidak ada fitur restore/undo, versioning, atau approval workflow** untuk perubahan data masyarakat.
11. **Read detail citizen publik/internal perlu perhatian kebijakan akses.** Route `/search` terdaftar di luar auth (GET/POST) meskipun ada throttle; endpoint `/citizens/{reference}` butuh `search-citizens`. Ini bukan CRUD, tetapi relevan untuk batas akses data masyarakat (perlu verifikasi kebijakan produk/keamanan).
12. **Validasi domain terbatas pada field dasar.** Belum terlihat validasi relasional/domain lanjutan (mis. konsistensi NIK/KK, aturan wilayah, duplikasi identitas lintas tipe/konteks bisnis) selain keunikan hash nomor identitas.

## E. Rekomendasi Pengembangan (Tanpa Merusak Arsitektur PAO Semantic)

1. **Tetapkan cakupan "CRUD data masyarakat" secara domain.** Pisahkan CRUD master penduduk (`Person`) dari pengelolaan relasi keluarga, identitas, dokumen, dan wilayah; buat backlog eksplisit per entitas.
2. **Pertahankan PostgreSQL sebagai source of truth, RDF sebagai proyeksi.** Gunakan pola outbox/job sinkronisasi (retry idempotent) setelah commit DB agar drift PostgreSQL-Fuseki dapat dipulihkan otomatis.
3. **Gunakan sinkronisasi delta per resource.** Tambah method sinkron/delete resource tertentu di `SemanticSyncService` (berbasis `person_reference`/URI pseudonim) untuk menghindari rebuild penuh dan memudahkan penghapusan triple person.
4. **Bersihkan/mark mapping RDF saat delete.** Saat person dihapus, hapus atau tandai `semantic_resource_mappings` terkait URI person agar tidak ada orphan mapping.
5. **Pertimbangkan soft-delete/arsip untuk data kependudukan.** Untuk data sensitif/bersejarah, gunakan `deleted_at` atau status arsip + audit trail; hard delete hanya untuk kasus tertentu dengan kontrol ketat.
6. **Perkuat audit log domain.** Tambahkan log aktivitas pengelolaan data (actor, aksi, objek, timestamp, alasan, diff non-PII) terpisah dari `search_audit_logs` atau dengan skema yang lebih tepat.
7. **Perkuat otorisasi granular.** Pisahkan permission `persons.view/create/update/delete` (bukan hanya super admin) dan terapkan di policy/route middleware sesuai peran petugas.
8. **Tambah API CRUD yang aman bila dibutuhkan integrasi.** Gunakan endpoint versioned `/api/v1/persons` dengan auth Sanctum, policy, request validation, throttling, dan respons tanpa PII mentah.
9. **Jaga proteksi PII.** Pertahankan enkripsi/hash identitas (`PiiProtector`), masking di UI/API, jangan log nilai identitas mentah, dan gunakan URI pseudonim (`person_reference`) pada RDF.
10. **Tambah pengujian fitur.** Feature tests untuk create/read/update/delete person (sukses/gagal validasi/unauthorized/blocker relasi/sinkronisasi RDF gagal) tanpa menyentuh data produksi.

## F. Batasan Audit

- Tidak ada perubahan source code.
- Tidak ada pembuatan fitur baru.
- Tidak ada modifikasi database.
- Tidak ada eksekusi operasi CRUD terhadap data produksi.
- Tidak ada informasi pribadi masyarakat yang ditampilkan dalam laporan.
- Pencarian tidak dianggap sebagai CRUD lengkap.
- Keberadaan route/tombol diverifikasi sampai ke controller/service/view/policy/migration yang relevan; status "bekerja runtime" penuh tidak dibuktikan dengan eksekusi end-to-end.
