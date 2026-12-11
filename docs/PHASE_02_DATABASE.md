# PHASE 02 — Database Development

Status: DONE
Tanggal: 2026-12-08

## Tujuan
Membangun skema database PostgreSQL lengkap sesuai Finalisasi ERD (19 tabel) beserta
Eloquent model, relasi, factory, dan seeder sintetis, lalu memvalidasi integritas
constraint/index melalui test otomatis.

## Deliverables

### Migrations (`database/migrations/`)
| Migration | Tabel / Objek |
| --- | --- |
| `2026_12_08_120000_enable_pg_trgm_extension` | ekstensi `pg_trgm` |
| `2026_12_08_120010_create_access_control_tables` | `roles`, `user_roles` |
| `2026_12_08_120020_create_administrative_region_tables` | `administrative_regions`, `government_institutions` |
| `2026_12_08_120030_create_data_source_tables` | `data_sources`, `data_sync_logs` |
| `2026_12_08_120040_create_person_and_family_tables` | `persons`, `identities`, `families`, `family_memberships`, `person_relationships` |
| `2026_12_08_120050_create_document_tables` | `document_types`, `document_statuses`, `documents`, `document_subjects`, `document_status_history` |
| `2026_12_08_120060_create_audit_and_semantic_mapping_tables` | `search_audit_logs`, `semantic_resource_mappings` |

Constraint & index penting:
- `persons_lower_full_name_trgm` — GIN index pada `lower(full_name)` (`gin_trgm_ops`).
- `identities.identity_number_hash` dan `documents.document_number_hash` UNIQUE (blind index).
- `family_memberships` UNIQUE `(family_id, person_id, valid_from)`.
- Partial unique index `person_relationships_one_open_mother` / `_father`.
- CHECK: anti self-relation, rentang tanggal valid, `documents.expiry_date >= issue_date`,
  `search_audit_logs.criteria_count >= 2`, `data_sources.source_type IN ('SYNTHETIC','OFFICIAL')`,
  `semantic_resource_mappings` tepat satu owner (`num_nonnulls(...) = 1`).

### Models (`app/Models/`)
19 model Eloquent: `User`, `Role`, `Person`, `Identity`, `Family`, `FamilyMembership`,
`PersonRelationship`, `DocumentType`, `Document`, `DocumentSubject`, `DocumentStatus`,
`DocumentStatusHistory`, `AdministrativeRegion`, `GovernmentInstitution`, `DataSource`,
`DataSyncLog`, `SearchAuditLog`, `SemanticResourceMapping` (+ relasi dua arah).
`Person` menetapkan `$table = 'persons'` karena pluralisasi default menghasilkan `people`.

### PII Cloaking
`app/Services/Security/PiiProtector.php`:
- `encrypt()` / `decrypt()` memakai Laravel `Crypt` (AES-256-CBC, `APP_KEY`).
- `fingerprint()` memakai HMAC-SHA256 dengan `PII_HMAC_KEY` (blind index deterministik).

### Factories & Seeders
- Factory untuk seluruh model inti.
- `RoleSeeder` (administrator, operator, auditor).
- `ReferenceDataSeeder` (wilayah 4 level, institusi, tipe dokumen, status, data source).
- `SyntheticDataSeeder` (8 person + identitas, 3 keluarga, 6 dokumen + subject + status,
  mapping RDF; hanya memakai data sintetis).

### Tests
`tests/Feature/DatabaseSchemaTest.php` (10 test): keberadaan 19 tabel, ekstensi & index
`pg_trgm`, anti self-relation, satu ibu kandung aktif, aturan owner semantic mapping,
minimum kriteria audit, validasi `source_type`, round-trip + determinisme PII, dan
resolusi relasi Eloquent.

Konfigurasi `phpunit.xml` dipindahkan ke PostgreSQL (`pao_test`) agar fitur khas
PostgreSQL (pg_trgm, partial index, CHECK) benar-benar teruji.

## Verifikasi
```
php artisan migrate                  # 7 migration DONE
php artisan db:seed                  # Role + Reference + Synthetic DONE
php artisan test                     # 12 passed (38 assertions)
vendor/bin/pint --test app/Models app/Services database tests   # passed
```

Jumlah data setelah seeding (DB `pao`):
`persons=8`, `identities=8`, `families=3`, `family_memberships=6`, `documents=6`,
`document_subjects=6`, `document_status_history=6`, `semantic_resource_mappings=8`,
`data_sources=1`, `roles=3`, `administrative_regions=4`.

## Catatan
- Nilai identitas/nomor dokumen disimpan terenkripsi; hash HMAC dipakai untuk pencarian.
- `RoleSeeder` diperbarui pada PHASE 4 menjadi empat role sesuai SDD
  (`administrator`, `operator`, `data_manager`, `researcher`); role `auditor` dihapus.
- Belum ada commit (sesuai protokol; commit hanya atas permintaan eksplisit).
