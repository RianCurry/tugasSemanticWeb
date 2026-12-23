# Daftar Tabel

Sumber: metadata PostgreSQL schema `public` (aktual).

| No | Nama Tabel | Fungsi | Jumlah Kolom |
|---:|---|---|---:|
| 1 | `administrative_regions` | Menyimpan data wilayah administratif (provinsi/kabupaten/kecamatan/kelurahan) sebagai referensi lokasi. | 7 |
| 2 | `cache` | Tabel internal Laravel untuk penyimpanan cache berbasis database. | 3 |
| 3 | `cache_locks` | Tabel internal Laravel untuk lock mekanisme cache. | 3 |
| 4 | `data_sources` | Menyimpan metadata sumber data yang digunakan untuk sinkronisasi/asal data. | 7 |
| 5 | `data_sync_logs` | Mencatat riwayat/log proses sinkronisasi data dari sumber eksternal/semantik. | 9 |
| 6 | `document_status_history` | Mencatat riwayat perubahan status dokumen administrasi. | 10 |
| 7 | `document_statuses` | Menyimpan master status dokumen (mis. draft/terbit/dibatalkan) sebagai referensi. | 6 |
| 8 | `document_subjects` | Menghubungkan dokumen dengan subjek/person yang terkait (pihak dalam dokumen). | 6 |
| 9 | `document_types` | Menyimpan master jenis dokumen administrasi. | 7 |
| 10 | `documents` | Menyimpan data utama dokumen administrasi kependudukan. | 14 |
| 11 | `failed_jobs` | Tabel internal Laravel untuk menyimpan job antrian yang gagal diproses. | 7 |
| 12 | `families` | Menyimpan data kartu keluarga/keluarga. | 4 |
| 13 | `family_memberships` | Menyimpan relasi keanggotaan person dalam keluarga beserta perannya. | 8 |
| 14 | `government_institutions` | Menyimpan data instansi pemerintah penerbit/terkait dokumen. | 6 |
| 15 | `identities` | Menyimpan data identitas kependudukan (mis. NIK/KK terkait) milik person. | 9 |
| 16 | `job_batches` | Tabel internal Laravel untuk metadata batch antrian. | 10 |
| 17 | `jobs` | Tabel internal Laravel untuk antrian pekerjaan (queue). | 7 |
| 18 | `migrations` | Tabel internal Laravel untuk mencatat migration yang telah dijalankan. | 3 |
| 19 | `password_reset_tokens` | Tabel internal Laravel untuk token reset password. | 3 |
| 20 | `permissions` | Menyimpan daftar permission/hak aksi. | 5 |
| 21 | `person_relationships` | Menyimpan relasi antar-person (mis. ayah/ibu/anak) dengan tipe hubungan. | 8 |
| 22 | `personal_access_tokens` | Tabel Laravel Sanctum untuk token akses personal API. | 10 |
| 23 | `persons` | Menyimpan data utama penduduk (person) sebagai entitas inti. | 8 |
| 24 | `role_permissions` | Tabel pivot relasi many-to-many antara role dan permission. | 5 |
| 25 | `roles` | Menyimpan daftar peran (role) pengguna. | 5 |
| 26 | `search_audit_logs` | Mencatat log/audit aktivitas pencarian untuk kebutuhan pelacakan. | 9 |
| 27 | `semantic_resource_mappings` | Menyimpan pemetaan resource/entitas lokal ke resource semantik (URI/kelas/properti) untuk integrasi Semantic Web. | 8 |
| 28 | `sessions` | Tabel internal Laravel untuk penyimpanan sesi pengguna. | 6 |
| 29 | `staff_registrations` | Menyimpan data pendaftaran/pengajuan akun staf beserta status persetujuannya. | 17 |
| 30 | `user_roles` | Tabel pivot relasi many-to-many antara user dan role. | 5 |
| 31 | `users` | Menyimpan akun pengguna sistem. | 15 |
