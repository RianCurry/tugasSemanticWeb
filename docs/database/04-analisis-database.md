# Analisis Struktur Database

Analisis ini berdasarkan metadata PostgreSQL aktual (schema `public`) yang diintrospeksi dari database `pao`. Klaim hanya dibuat jika didukung metadata yang terbaca.

## 1. Fungsi Kelompok Tabel

### A. Kependudukan dan Keluarga
- `persons` menyimpan entitas penduduk sebagai data inti.
- `identities` menyimpan identitas kependudukan yang terhubung ke `persons` (FK `person_id`).
- `administrative_regions` menyimpan referensi wilayah administratif dan memiliki relasi hierarkis ke dirinya sendiri (`parent_id` -> `administrative_regions.id`).
- `families` menyimpan data keluarga; memiliki referensi ke `administrative_regions` (`administrative_region_id`).
- `family_memberships` menyimpan keanggotaan person dalam keluarga (menghubungkan `families` dan `persons`).
- `person_relationships` menyimpan relasi antar-person (`person_id` dan `related_person_id` ke `persons`) beserta atribut tipe hubungan.

### B. Dokumen Administrasi
- `document_types` menyimpan master jenis dokumen.
- `document_statuses` menyimpan master status dokumen.
- `government_institutions` menyimpan data instansi pemerintah.
- `documents` menyimpan data dokumen utama dan mereferensikan `document_types`, `document_statuses`, `government_institutions`, serta `users` (pembuat/aktor terkait sesuai kolom FK).
- `document_status_history` menyimpan riwayat perubahan status dokumen (referensi ke `documents`, `document_statuses`, dan `users`).
- `document_subjects` menghubungkan dokumen dengan person subjek (referensi ke `documents` dan `persons`).

### C. Pengguna dan Hak Akses
- `users` menyimpan akun pengguna.
- `roles` dan `permissions` menyimpan master peran dan hak akses.
- `user_roles` adalah tabel pivot user-role (FK ke `users` dan `roles`).
- `role_permissions` adalah tabel pivot role-permission (FK ke `roles` dan `permissions`).
- `staff_registrations` menyimpan pendaftaran/pengajuan staf dan mereferensikan `users` (mis. pemohon/pemeriksa sesuai kolom FK yang ada).
- `personal_access_tokens` menyimpan token akses (Laravel Sanctum) dengan kolom `tokenable_type/tokenable_id` (pola polymorphic), sehingga tidak ada FK database ke tabel pengguna tertentu.

### D. Integrasi dan Data Semantik
- `semantic_resource_mappings` menyimpan pemetaan resource lokal ke resource semantik (memuat kolom URI/tipe resource/mapping) untuk menjembatani data relasional dengan graf semantik.
- `data_sources` menyimpan sumber data.
- `data_sync_logs` menyimpan log sinkronisasi data dan mereferensikan `data_sources`.
- `search_audit_logs` menyimpan log pencarian; memiliki FK ke `users` (nullable sesuai struktur kolom) untuk mencatat aktor pencarian bila ada.

### E. Tabel Pendukung Laravel
- `migrations` mencatat migration yang sudah dijalankan.
- `password_reset_tokens`, `sessions` mendukung autentikasi/sesi.
- `cache`, `cache_locks` mendukung mekanisme cache database.
- `jobs`, `job_batches`, `failed_jobs` mendukung antrian/background job.
- Kelompok ini merupakan tabel infrastruktur framework; pada schema aktual tidak ditemukan foreign key antar-tabel-tabel ini maupun ke tabel domain.

## 2. Relasi Utama (berdasarkan FK aktual)

Total foreign key terdefinisi: **29**.

- `administrative_regions`.`parent_region_id` -> `administrative_regions`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `data_sync_logs`.`data_source_id` -> `data_sources`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `document_status_history`.`status_id` -> `document_statuses`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `document_status_history`.`document_id` -> `documents`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `document_status_history`.`data_source_id` -> `data_sources`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `document_subjects`.`person_id` -> `persons`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `document_subjects`.`document_id` -> `documents`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `documents`.`family_id` -> `families`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `documents`.`issued_by_id` -> `government_institutions`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `documents`.`issued_region_id` -> `administrative_regions`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `documents`.`data_source_id` -> `data_sources`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `documents`.`document_type_id` -> `document_types`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `family_memberships`.`person_id` -> `persons`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `family_memberships`.`family_id` -> `families`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `government_institutions`.`region_id` -> `administrative_regions`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `identities`.`person_id` -> `persons`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `person_relationships`.`related_person_id` -> `persons`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `person_relationships`.`person_id` -> `persons`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `persons`.`birth_region_id` -> `administrative_regions`.`id` (ON DELETE RESTRICT, ON UPDATE NO ACTION)
- `role_permissions`.`role_id` -> `roles`.`id` (ON DELETE CASCADE, ON UPDATE NO ACTION)
- `role_permissions`.`permission_id` -> `permissions`.`id` (ON DELETE CASCADE, ON UPDATE NO ACTION)
- `search_audit_logs`.`user_id` -> `users`.`id` (ON DELETE SET NULL, ON UPDATE NO ACTION)
- `semantic_resource_mappings`.`family_id` -> `families`.`id` (ON DELETE CASCADE, ON UPDATE NO ACTION)
- `semantic_resource_mappings`.`person_id` -> `persons`.`id` (ON DELETE CASCADE, ON UPDATE NO ACTION)
- `semantic_resource_mappings`.`document_id` -> `documents`.`id` (ON DELETE CASCADE, ON UPDATE NO ACTION)
- `staff_registrations`.`reviewed_by` -> `users`.`id` (ON DELETE SET NULL, ON UPDATE NO ACTION)
- `staff_registrations`.`user_id` -> `users`.`id` (ON DELETE CASCADE, ON UPDATE NO ACTION)
- `user_roles`.`role_id` -> `roles`.`id` (ON DELETE CASCADE, ON UPDATE NO ACTION)
- `user_roles`.`user_id` -> `users`.`id` (ON DELETE CASCADE, ON UPDATE NO ACTION)

## 3. Catatan Normalisasi (berdasarkan bukti struktur)

- Tabel domain dipisahkan berdasarkan entitas/konsep (person, keluarga, dokumen, status/jenis dokumen, instansi, user/role/permission, sumber data/log), yang menunjukkan pemisahan concern dan pengurangan duplikasi data referensi melalui tabel master.
- Relasi many-to-many direpresentasikan dengan tabel penghubung/pivot (`user_roles`, `role_permissions`) yang memiliki FK ke kedua tabel induk.
- `family_memberships` dan `document_subjects` berfungsi sebagai tabel relasi antara entitas utama dengan atribut tambahan (mis. peran/status/tanggal), bukan sekadar duplikasi kolom di tabel induk.
- Penggunaan FK pada tabel domain mendukung integritas referensial. Namun, normalisasi hingga bentuk normal tertentu (mis. 1NF/2NF/3NF/BCNF) tidak dinyatakan sebagai klaim penuh tanpa analisis dependensi fungsional dari seluruh atribut bisnis.
- Beberapa tabel menyimpan kolom JSON/teks fleksibel (terlihat pada detail kolom), yang merupakan pilihan desain untuk data semi-terstruktur; implikasinya terhadap normalisasi bergantung pada penggunaan atribut di dalamnya.

## 4. Penggunaan Foreign Key dan Index

- Semua tabel memiliki primary key (31 dari 31 tabel).
- Foreign key didefinisikan pada 15 tabel sumber (total 29 FK).
- Tabel tanpa FK keluar: `cache`, `cache_locks`, `data_sources`, `document_statuses`, `document_types`, `failed_jobs`, `families`, `job_batches`, `jobs`, `migrations`, `password_reset_tokens`, `permissions`, `personal_access_tokens`, `roles`, `sessions`, `users`.
- Indeks ditemukan (termasuk indeks PK/unique dan indeks pendukung query) pada tabel-tabel berikut:
  - `administrative_regions`: administrative_regions_parent_region_id_index (IDX: parent_region_id); administrative_regions_pkey (PK: id); administrative_regions_region_code_unique (UNIQUE: region_code)
  - `cache`: cache_expiration_index (IDX: expiration); cache_pkey (PK: key)
  - `cache_locks`: cache_locks_expiration_index (IDX: expiration); cache_locks_pkey (PK: key)
  - `data_sources`: data_sources_pkey (PK: id)
  - `data_sync_logs`: data_sync_logs_data_source_id_started_at_index (IDX: data_source_id, started_at); data_sync_logs_pkey (PK: id)
  - `document_status_history`: document_status_history_document_id_recorded_at_index (IDX: document_id, recorded_at); document_status_history_pkey (PK: id)
  - `document_statuses`: document_statuses_code_unique (UNIQUE: code); document_statuses_pkey (PK: id)
  - `document_subjects`: document_subjects_document_id_person_id_index (IDX: document_id, person_id); document_subjects_document_id_person_id_subject_role_unique (UNIQUE: document_id, person_id, subject_role); document_subjects_pkey (PK: id)
  - `document_types`: document_types_code_unique (UNIQUE: code); document_types_pkey (PK: id)
  - `documents`: documents_document_number_hash_unique (UNIQUE: document_number_hash); documents_document_reference_unique (UNIQUE: document_reference); documents_document_type_id_index (IDX: document_type_id); documents_pkey (PK: id)
  - `failed_jobs`: failed_jobs_pkey (PK: id); failed_jobs_uuid_unique (UNIQUE: uuid)
  - `families`: families_family_reference_unique (UNIQUE: family_reference); families_pkey (PK: id)
  - `family_memberships`: family_memberships_family_id_person_id_index (IDX: family_id, person_id); family_memberships_family_id_person_id_valid_from_unique (UNIQUE: family_id, person_id, valid_from); family_memberships_pkey (PK: id)
  - `government_institutions`: government_institutions_institution_code_unique (UNIQUE: institution_code); government_institutions_pkey (PK: id)
  - `identities`: identities_identity_number_hash_unique (UNIQUE: identity_number_hash); identities_person_id_index (IDX: person_id); identities_pkey (PK: id)
  - `job_batches`: job_batches_pkey (PK: id)
  - `jobs`: jobs_pkey (PK: id); jobs_queue_index (IDX: queue)
  - `migrations`: migrations_pkey (PK: id)
  - `password_reset_tokens`: password_reset_tokens_pkey (PK: email)
  - `permissions`: permissions_name_unique (UNIQUE: name); permissions_pkey (PK: id)
  - `person_relationships`: person_relationships_one_open_father (UNIQUE: person_id); person_relationships_one_open_mother (UNIQUE: person_id); person_relationships_person_id_relationship_type_index (IDX: person_id, relationship_type); person_relationships_pkey (PK: id); person_relationships_related_person_id_index (IDX: related_person_id)
  - `personal_access_tokens`: personal_access_tokens_expires_at_index (IDX: expires_at); personal_access_tokens_pkey (PK: id); personal_access_tokens_token_unique (UNIQUE: token); personal_access_tokens_tokenable_type_tokenable_id_index (IDX: tokenable_type, tokenable_id)
  - `persons`: persons_birth_date_index (IDX: birth_date); persons_full_name_index (IDX: full_name); persons_person_reference_unique (UNIQUE: person_reference); persons_pkey (PK: id)
  - `role_permissions`: role_permissions_pkey (PK: id); role_permissions_role_id_permission_id_unique (UNIQUE: role_id, permission_id)
  - `roles`: roles_name_unique (UNIQUE: name); roles_pkey (PK: id)
  - `search_audit_logs`: search_audit_logs_pkey (PK: id); search_audit_logs_user_id_searched_at_index (IDX: user_id, searched_at)
  - `semantic_resource_mappings`: semantic_resource_mappings_pkey (PK: id); semantic_resource_mappings_resource_uri_unique (UNIQUE: resource_uri)
  - `sessions`: sessions_last_activity_index (IDX: last_activity); sessions_pkey (PK: id); sessions_user_id_index (IDX: user_id)
  - `staff_registrations`: staff_registrations_email_index (IDX: email); staff_registrations_pkey (PK: id); staff_registrations_status_index (IDX: status); staff_registrations_user_id_unique (UNIQUE: user_id)
  - `user_roles`: user_roles_pkey (PK: id); user_roles_user_id_role_id_unique (UNIQUE: user_id, role_id)
  - `users`: users_account_status_index (IDX: account_status); users_email_unique (UNIQUE: email); users_pkey (PK: id)

## 5. Tabel Pendukung Laravel

Tabel pendukung Laravel yang teridentifikasi di database aktual: `migrations`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `personal_access_tokens`.
Tabel-tabel ini mendukung fungsi framework (migrasi, sesi, autentikasi/token, cache, antrian). Kecuali `personal_access_tokens` (yang memiliki struktur tokenable polymorphic), tabel lainnya tidak memiliki relasi FK ke tabel domain.

## 6. Keterkaitan Database Relasional dengan Komponen Semantic Web

- Data operasional disimpan di PostgreSQL (tabel domain seperti persons/families/documents/users).
- Komponen Semantic Web (Apache Jena Fuseki) menyimpan graf RDF/ontologi untuk query semantik; aplikasi mengaksesnya melalui konfigurasi `FUSEKI_*` dan namespace `PAO_ONTOLOGY_*`.
- `semantic_resource_mappings` menjadi titik kait eksplisit antara record relasional dan resource semantik (URI/kelas/property mapping), sehingga entitas aplikasi dapat dipetakan ke entitas ontologi.
- `data_sources` dan `data_sync_logs` menyediakan jejak sumber/proses sinkronisasi data yang relevan dengan integrasi data semantik.
- `search_audit_logs` mendukung audit pencarian; ini relevan bila pencarian melibatkan lapisan semantik, tanpa mengekspos kredensial.

## 7. Batasan Analisis

- Analisis tidak melakukan inspeksi isi data (hanya metadata struktur).
- Tidak ada perubahan skema/data, tidak ada migration/seeder/reset.
- SchemaSpy menghasilkan warning kompatibilitas pada PostgreSQL 18 untuk query metadata komentar/routine internal SchemaSpy; hal ini tidak mengubah hasil enumerasi tabel/kolom/PK/FK yang digunakan dalam dokumen ini.
