# Detail Kolom

Sumber: `information_schema.columns` (PostgreSQL, schema `public`).

| Tabel | Kolom | Tipe Data | Nullable | Default | Keterangan |
|---|---|---|:---:|---|---|
| `administrative_regions` | `id` | `bigint` | NO | `nextval('administrative_regions_id_seq'::regclass)` | Primary Key |
| `administrative_regions` | `parent_region_id` | `bigint` | YES | `` | Foreign Key |
| `administrative_regions` | `region_code` | `varchar(50)` | NO | `` | Unique |
| `administrative_regions` | `region_name` | `varchar(150)` | NO | `` |  |
| `administrative_regions` | `region_type` | `varchar(50)` | NO | `` |  |
| `administrative_regions` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `administrative_regions` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `cache` | `key` | `varchar(255)` | NO | `` | Primary Key |
| `cache` | `value` | `text` | NO | `` |  |
| `cache` | `expiration` | `integer` | NO | `` |  |
| `cache_locks` | `key` | `varchar(255)` | NO | `` | Primary Key |
| `cache_locks` | `owner` | `varchar(255)` | NO | `` |  |
| `cache_locks` | `expiration` | `integer` | NO | `` |  |
| `data_sources` | `id` | `bigint` | NO | `nextval('data_sources_id_seq'::regclass)` | Primary Key |
| `data_sources` | `source_name` | `varchar(255)` | NO | `` |  |
| `data_sources` | `source_type` | `varchar(50)` | NO | `` |  |
| `data_sources` | `source_version` | `varchar(100)` | YES | `` |  |
| `data_sources` | `last_sync_at` | `timestamp without time zone` | YES | `` |  |
| `data_sources` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `data_sources` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `data_sync_logs` | `id` | `bigint` | NO | `nextval('data_sync_logs_id_seq'::regclass)` | Primary Key |
| `data_sync_logs` | `data_source_id` | `bigint` | NO | `` | Foreign Key |
| `data_sync_logs` | `sync_status` | `varchar(50)` | NO | `` |  |
| `data_sync_logs` | `records_processed` | `integer` | NO | `0` |  |
| `data_sync_logs` | `records_failed` | `integer` | NO | `0` |  |
| `data_sync_logs` | `started_at` | `timestamp without time zone` | NO | `` |  |
| `data_sync_logs` | `finished_at` | `timestamp without time zone` | YES | `` |  |
| `data_sync_logs` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `data_sync_logs` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `document_status_history` | `id` | `bigint` | NO | `nextval('document_status_history_id_seq'::regclass)` | Primary Key |
| `document_status_history` | `document_id` | `bigint` | NO | `` | Foreign Key |
| `document_status_history` | `status_id` | `bigint` | NO | `` | Foreign Key |
| `document_status_history` | `data_source_id` | `bigint` | NO | `` | Foreign Key |
| `document_status_history` | `valid_from` | `timestamp without time zone` | YES | `` |  |
| `document_status_history` | `valid_until` | `timestamp without time zone` | YES | `` |  |
| `document_status_history` | `recorded_at` | `timestamp without time zone` | NO | `` |  |
| `document_status_history` | `status_note` | `text` | YES | `` |  |
| `document_status_history` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `document_status_history` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `document_statuses` | `id` | `bigint` | NO | `nextval('document_statuses_id_seq'::regclass)` | Primary Key |
| `document_statuses` | `code` | `varchar(50)` | NO | `` | Unique |
| `document_statuses` | `name` | `varchar(100)` | NO | `` |  |
| `document_statuses` | `description` | `text` | YES | `` |  |
| `document_statuses` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `document_statuses` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `document_subjects` | `id` | `bigint` | NO | `nextval('document_subjects_id_seq'::regclass)` | Primary Key |
| `document_subjects` | `document_id` | `bigint` | NO | `` | Foreign Key, Unique |
| `document_subjects` | `person_id` | `bigint` | NO | `` | Foreign Key, Unique |
| `document_subjects` | `subject_role` | `varchar(50)` | NO | `` | Unique |
| `document_subjects` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `document_subjects` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `document_types` | `id` | `bigint` | NO | `nextval('document_types_id_seq'::regclass)` | Primary Key |
| `document_types` | `code` | `varchar(50)` | NO | `` | Unique |
| `document_types` | `name` | `varchar(150)` | NO | `` |  |
| `document_types` | `category` | `varchar(100)` | NO | `` |  |
| `document_types` | `description` | `text` | YES | `` |  |
| `document_types` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `document_types` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `documents` | `id` | `bigint` | NO | `nextval('documents_id_seq'::regclass)` | Primary Key |
| `documents` | `document_reference` | `uuid` | NO | `gen_random_uuid()` | Unique |
| `documents` | `document_type_id` | `bigint` | NO | `` | Foreign Key |
| `documents` | `family_id` | `bigint` | YES | `` | Foreign Key |
| `documents` | `issued_by_id` | `bigint` | YES | `` | Foreign Key |
| `documents` | `issued_region_id` | `bigint` | YES | `` | Foreign Key |
| `documents` | `data_source_id` | `bigint` | NO | `` | Foreign Key |
| `documents` | `document_number_encrypted` | `text` | YES | `` |  |
| `documents` | `document_number_hash` | `varchar(255)` | YES | `` | Unique |
| `documents` | `issue_date` | `date` | YES | `` |  |
| `documents` | `expiry_date` | `date` | YES | `` |  |
| `documents` | `last_updated` | `timestamp without time zone` | YES | `` |  |
| `documents` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `documents` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `failed_jobs` | `id` | `bigint` | NO | `nextval('failed_jobs_id_seq'::regclass)` | Primary Key |
| `failed_jobs` | `uuid` | `varchar(255)` | NO | `` | Unique |
| `failed_jobs` | `connection` | `text` | NO | `` |  |
| `failed_jobs` | `queue` | `text` | NO | `` |  |
| `failed_jobs` | `payload` | `text` | NO | `` |  |
| `failed_jobs` | `exception` | `text` | NO | `` |  |
| `failed_jobs` | `failed_at` | `timestamp without time zone` | NO | `CURRENT_TIMESTAMP` |  |
| `families` | `id` | `bigint` | NO | `nextval('families_id_seq'::regclass)` | Primary Key |
| `families` | `family_reference` | `uuid` | NO | `gen_random_uuid()` | Unique |
| `families` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `families` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `family_memberships` | `id` | `bigint` | NO | `nextval('family_memberships_id_seq'::regclass)` | Primary Key |
| `family_memberships` | `family_id` | `bigint` | NO | `` | Foreign Key, Unique |
| `family_memberships` | `person_id` | `bigint` | NO | `` | Foreign Key, Unique |
| `family_memberships` | `membership_role` | `varchar(50)` | NO | `` |  |
| `family_memberships` | `valid_from` | `date` | NO | `` | Unique |
| `family_memberships` | `valid_until` | `date` | YES | `` |  |
| `family_memberships` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `family_memberships` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `government_institutions` | `id` | `bigint` | NO | `nextval('government_institutions_id_seq'::regclass)` | Primary Key |
| `government_institutions` | `institution_code` | `varchar(50)` | NO | `` | Unique |
| `government_institutions` | `institution_name` | `varchar(255)` | NO | `` |  |
| `government_institutions` | `region_id` | `bigint` | YES | `` | Foreign Key |
| `government_institutions` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `government_institutions` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `identities` | `id` | `bigint` | NO | `nextval('identities_id_seq'::regclass)` | Primary Key |
| `identities` | `person_id` | `bigint` | NO | `` | Foreign Key |
| `identities` | `identity_type` | `varchar(50)` | NO | `` |  |
| `identities` | `identity_number_encrypted` | `text` | NO | `` |  |
| `identities` | `identity_number_hash` | `varchar(255)` | NO | `` | Unique |
| `identities` | `valid_from` | `date` | YES | `` |  |
| `identities` | `valid_until` | `date` | YES | `` |  |
| `identities` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `identities` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `job_batches` | `id` | `varchar(255)` | NO | `` | Primary Key |
| `job_batches` | `name` | `varchar(255)` | NO | `` |  |
| `job_batches` | `total_jobs` | `integer` | NO | `` |  |
| `job_batches` | `pending_jobs` | `integer` | NO | `` |  |
| `job_batches` | `failed_jobs` | `integer` | NO | `` |  |
| `job_batches` | `failed_job_ids` | `text` | NO | `` |  |
| `job_batches` | `options` | `text` | YES | `` |  |
| `job_batches` | `cancelled_at` | `integer` | YES | `` |  |
| `job_batches` | `created_at` | `integer` | NO | `` |  |
| `job_batches` | `finished_at` | `integer` | YES | `` |  |
| `jobs` | `id` | `bigint` | NO | `nextval('jobs_id_seq'::regclass)` | Primary Key |
| `jobs` | `queue` | `varchar(255)` | NO | `` |  |
| `jobs` | `payload` | `text` | NO | `` |  |
| `jobs` | `attempts` | `smallint` | NO | `` |  |
| `jobs` | `reserved_at` | `integer` | YES | `` |  |
| `jobs` | `available_at` | `integer` | NO | `` |  |
| `jobs` | `created_at` | `integer` | NO | `` |  |
| `migrations` | `id` | `integer` | NO | `nextval('migrations_id_seq'::regclass)` | Primary Key |
| `migrations` | `migration` | `varchar(255)` | NO | `` |  |
| `migrations` | `batch` | `integer` | NO | `` |  |
| `password_reset_tokens` | `email` | `varchar(255)` | NO | `` | Primary Key |
| `password_reset_tokens` | `token` | `varchar(255)` | NO | `` |  |
| `password_reset_tokens` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `permissions` | `id` | `bigint` | NO | `nextval('permissions_id_seq'::regclass)` | Primary Key |
| `permissions` | `name` | `varchar(255)` | NO | `` | Unique |
| `permissions` | `description` | `varchar(255)` | YES | `` |  |
| `permissions` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `permissions` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `person_relationships` | `id` | `bigint` | NO | `nextval('person_relationships_id_seq'::regclass)` | Primary Key |
| `person_relationships` | `person_id` | `bigint` | NO | `` | Foreign Key |
| `person_relationships` | `related_person_id` | `bigint` | NO | `` | Foreign Key |
| `person_relationships` | `relationship_type` | `varchar(50)` | NO | `` |  |
| `person_relationships` | `valid_from` | `date` | YES | `` |  |
| `person_relationships` | `valid_until` | `date` | YES | `` |  |
| `person_relationships` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `person_relationships` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `personal_access_tokens` | `id` | `bigint` | NO | `nextval('personal_access_tokens_id_seq'::regclass)` | Primary Key |
| `personal_access_tokens` | `tokenable_type` | `varchar(255)` | NO | `` |  |
| `personal_access_tokens` | `tokenable_id` | `bigint` | NO | `` |  |
| `personal_access_tokens` | `name` | `text` | NO | `` |  |
| `personal_access_tokens` | `token` | `varchar(64)` | NO | `` | Unique |
| `personal_access_tokens` | `abilities` | `text` | YES | `` |  |
| `personal_access_tokens` | `last_used_at` | `timestamp without time zone` | YES | `` |  |
| `personal_access_tokens` | `expires_at` | `timestamp without time zone` | YES | `` |  |
| `personal_access_tokens` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `personal_access_tokens` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `persons` | `id` | `bigint` | NO | `nextval('persons_id_seq'::regclass)` | Primary Key |
| `persons` | `person_reference` | `uuid` | NO | `gen_random_uuid()` | Unique |
| `persons` | `full_name` | `varchar(255)` | NO | `` |  |
| `persons` | `birth_date` | `date` | YES | `` |  |
| `persons` | `gender_code` | `varchar(20)` | YES | `` |  |
| `persons` | `birth_region_id` | `bigint` | YES | `` | Foreign Key |
| `persons` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `persons` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `role_permissions` | `id` | `bigint` | NO | `nextval('role_permissions_id_seq'::regclass)` | Primary Key |
| `role_permissions` | `role_id` | `bigint` | NO | `` | Foreign Key, Unique |
| `role_permissions` | `permission_id` | `bigint` | NO | `` | Foreign Key, Unique |
| `role_permissions` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `role_permissions` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `roles` | `id` | `bigint` | NO | `nextval('roles_id_seq'::regclass)` | Primary Key |
| `roles` | `name` | `varchar(50)` | NO | `` | Unique |
| `roles` | `description` | `text` | YES | `` |  |
| `roles` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `roles` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `search_audit_logs` | `id` | `bigint` | NO | `nextval('search_audit_logs_id_seq'::regclass)` | Primary Key |
| `search_audit_logs` | `user_id` | `bigint` | YES | `` | Foreign Key |
| `search_audit_logs` | `search_type` | `varchar(50)` | NO | `` |  |
| `search_audit_logs` | `search_result` | `varchar(50)` | NO | `` |  |
| `search_audit_logs` | `criteria_count` | `integer` | NO | `` |  |
| `search_audit_logs` | `criteria_fingerprint` | `varchar(255)` | YES | `` |  |
| `search_audit_logs` | `searched_at` | `timestamp without time zone` | NO | `` |  |
| `search_audit_logs` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `search_audit_logs` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `semantic_resource_mappings` | `id` | `bigint` | NO | `nextval('semantic_resource_mappings_id_seq'::regclass)` | Primary Key |
| `semantic_resource_mappings` | `person_id` | `bigint` | YES | `` | Foreign Key |
| `semantic_resource_mappings` | `document_id` | `bigint` | YES | `` | Foreign Key |
| `semantic_resource_mappings` | `family_id` | `bigint` | YES | `` | Foreign Key |
| `semantic_resource_mappings` | `resource_uri` | `varchar(500)` | NO | `` | Unique |
| `semantic_resource_mappings` | `resource_type` | `varchar(50)` | NO | `` |  |
| `semantic_resource_mappings` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `semantic_resource_mappings` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `sessions` | `id` | `varchar(255)` | NO | `` | Primary Key |
| `sessions` | `user_id` | `bigint` | YES | `` |  |
| `sessions` | `ip_address` | `varchar(45)` | YES | `` |  |
| `sessions` | `user_agent` | `text` | YES | `` |  |
| `sessions` | `payload` | `text` | NO | `` |  |
| `sessions` | `last_activity` | `integer` | NO | `` |  |
| `staff_registrations` | `id` | `bigint` | NO | `nextval('staff_registrations_id_seq'::regclass)` | Primary Key |
| `staff_registrations` | `user_id` | `bigint` | NO | `` | Foreign Key, Unique |
| `staff_registrations` | `full_name` | `varchar(255)` | NO | `` |  |
| `staff_registrations` | `email` | `varchar(255)` | NO | `` |  |
| `staff_registrations` | `phone` | `varchar(30)` | NO | `` |  |
| `staff_registrations` | `institution` | `varchar(255)` | NO | `` |  |
| `staff_registrations` | `organizational_unit` | `varchar(255)` | NO | `` |  |
| `staff_registrations` | `position` | `varchar(255)` | NO | `` |  |
| `staff_registrations` | `jurisdiction` | `varchar(255)` | YES | `` |  |
| `staff_registrations` | `access_reason` | `text` | NO | `` |  |
| `staff_registrations` | `supporting_document_path` | `varchar(255)` | YES | `` |  |
| `staff_registrations` | `status` | `varchar(20)` | NO | `'pending'::character varying` |  |
| `staff_registrations` | `reviewed_by` | `bigint` | YES | `` | Foreign Key |
| `staff_registrations` | `reviewed_at` | `timestamp without time zone` | YES | `` |  |
| `staff_registrations` | `rejection_reason` | `text` | YES | `` |  |
| `staff_registrations` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `staff_registrations` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `user_roles` | `id` | `bigint` | NO | `nextval('user_roles_id_seq'::regclass)` | Primary Key |
| `user_roles` | `user_id` | `bigint` | NO | `` | Foreign Key, Unique |
| `user_roles` | `role_id` | `bigint` | NO | `` | Foreign Key, Unique |
| `user_roles` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `user_roles` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `users` | `id` | `bigint` | NO | `nextval('users_id_seq'::regclass)` | Primary Key |
| `users` | `name` | `varchar(255)` | NO | `` |  |
| `users` | `email` | `varchar(255)` | NO | `` | Unique |
| `users` | `email_verified_at` | `timestamp without time zone` | YES | `` |  |
| `users` | `password` | `varchar(255)` | NO | `` |  |
| `users` | `remember_token` | `varchar(100)` | YES | `` |  |
| `users` | `created_at` | `timestamp without time zone` | YES | `` |  |
| `users` | `updated_at` | `timestamp without time zone` | YES | `` |  |
| `users` | `account_status` | `varchar(20)` | NO | `'active'::character varying` |  |
| `users` | `phone` | `varchar(30)` | YES | `` |  |
| `users` | `institution` | `varchar(255)` | YES | `` |  |
| `users` | `organizational_unit` | `varchar(255)` | YES | `` |  |
| `users` | `position` | `varchar(255)` | YES | `` |  |
| `users` | `jurisdiction` | `varchar(255)` | YES | `` |  |
| `users` | `suspended_at` | `timestamp without time zone` | YES | `` |  |
