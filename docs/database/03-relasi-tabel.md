# Relasi Tabel (Foreign Key)

Sumber: `information_schema.table_constraints` / `referential_constraints` (PostgreSQL, schema `public`).

Jumlah foreign key: **29**.

| No | Tabel Asal | Kolom FK | Tabel Tujuan | Kolom Referensi | Jenis Relasi | ON DELETE | ON UPDATE | Nama Constraint |
|---:|---|---|---|---|---|---|---|---|
| 1 | `administrative_regions` | `parent_region_id` | `administrative_regions` | `id` | Many-to-One | RESTRICT | NO ACTION | `administrative_regions_parent_region_id_foreign` |
| 2 | `data_sync_logs` | `data_source_id` | `data_sources` | `id` | Many-to-One | RESTRICT | NO ACTION | `data_sync_logs_data_source_id_foreign` |
| 3 | `document_status_history` | `status_id` | `document_statuses` | `id` | Many-to-One | RESTRICT | NO ACTION | `document_status_history_status_id_foreign` |
| 4 | `document_status_history` | `document_id` | `documents` | `id` | Many-to-One | RESTRICT | NO ACTION | `document_status_history_document_id_foreign` |
| 5 | `document_status_history` | `data_source_id` | `data_sources` | `id` | Many-to-One | RESTRICT | NO ACTION | `document_status_history_data_source_id_foreign` |
| 6 | `document_subjects` | `person_id` | `persons` | `id` | One-to-One | RESTRICT | NO ACTION | `document_subjects_person_id_foreign` |
| 7 | `document_subjects` | `document_id` | `documents` | `id` | One-to-One | RESTRICT | NO ACTION | `document_subjects_document_id_foreign` |
| 8 | `documents` | `family_id` | `families` | `id` | Many-to-One | RESTRICT | NO ACTION | `documents_family_id_foreign` |
| 9 | `documents` | `issued_by_id` | `government_institutions` | `id` | Many-to-One | RESTRICT | NO ACTION | `documents_issued_by_id_foreign` |
| 10 | `documents` | `issued_region_id` | `administrative_regions` | `id` | Many-to-One | RESTRICT | NO ACTION | `documents_issued_region_id_foreign` |
| 11 | `documents` | `data_source_id` | `data_sources` | `id` | Many-to-One | RESTRICT | NO ACTION | `documents_data_source_id_foreign` |
| 12 | `documents` | `document_type_id` | `document_types` | `id` | Many-to-One | RESTRICT | NO ACTION | `documents_document_type_id_foreign` |
| 13 | `family_memberships` | `person_id` | `persons` | `id` | One-to-One | RESTRICT | NO ACTION | `family_memberships_person_id_foreign` |
| 14 | `family_memberships` | `family_id` | `families` | `id` | One-to-One | RESTRICT | NO ACTION | `family_memberships_family_id_foreign` |
| 15 | `government_institutions` | `region_id` | `administrative_regions` | `id` | Many-to-One | RESTRICT | NO ACTION | `government_institutions_region_id_foreign` |
| 16 | `identities` | `person_id` | `persons` | `id` | Many-to-One | RESTRICT | NO ACTION | `identities_person_id_foreign` |
| 17 | `person_relationships` | `related_person_id` | `persons` | `id` | Many-to-One | RESTRICT | NO ACTION | `person_relationships_related_person_id_foreign` |
| 18 | `person_relationships` | `person_id` | `persons` | `id` | Many-to-One | RESTRICT | NO ACTION | `person_relationships_person_id_foreign` |
| 19 | `persons` | `birth_region_id` | `administrative_regions` | `id` | Many-to-One | RESTRICT | NO ACTION | `persons_birth_region_id_foreign` |
| 20 | `role_permissions` | `role_id` | `roles` | `id` | One-to-One | CASCADE | NO ACTION | `role_permissions_role_id_foreign` |
| 21 | `role_permissions` | `permission_id` | `permissions` | `id` | One-to-One | CASCADE | NO ACTION | `role_permissions_permission_id_foreign` |
| 22 | `search_audit_logs` | `user_id` | `users` | `id` | Many-to-One | SET NULL | NO ACTION | `search_audit_logs_user_id_foreign` |
| 23 | `semantic_resource_mappings` | `family_id` | `families` | `id` | Many-to-One | CASCADE | NO ACTION | `semantic_resource_mappings_family_id_foreign` |
| 24 | `semantic_resource_mappings` | `person_id` | `persons` | `id` | Many-to-One | CASCADE | NO ACTION | `semantic_resource_mappings_person_id_foreign` |
| 25 | `semantic_resource_mappings` | `document_id` | `documents` | `id` | Many-to-One | CASCADE | NO ACTION | `semantic_resource_mappings_document_id_foreign` |
| 26 | `staff_registrations` | `reviewed_by` | `users` | `id` | Many-to-One | SET NULL | NO ACTION | `staff_registrations_reviewed_by_foreign` |
| 27 | `staff_registrations` | `user_id` | `users` | `id` | One-to-One | CASCADE | NO ACTION | `staff_registrations_user_id_foreign` |
| 28 | `user_roles` | `role_id` | `roles` | `id` | One-to-One | CASCADE | NO ACTION | `user_roles_role_id_foreign` |
| 29 | `user_roles` | `user_id` | `users` | `id` | One-to-One | CASCADE | NO ACTION | `user_roles_user_id_foreign` |
