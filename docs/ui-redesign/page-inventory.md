# Inventaris Halaman (Aktual)

Sumber: `routes/web.php` + `resources/views` pada branch `feature/ui-redesign-user-admin`.

| ID | Halaman | Role | Route | View | Status |
|---|---|---|---|---|---|
| P01 | Beranda | Publik | `GET /` (`home`) | `resources/views/welcome.blade.php` | Ada |
| P02 | Pencarian Warga | Publik/User/Admin | `GET /search` (`search.index`) | `resources/views/search/index.blade.php` | Ada |
| P03 | Hasil Pencarian | Publik/User/Admin | `POST /search` (`search.perform`) | `resources/views/search/results.blade.php` | Ada |
| P04 | Login | Tamu | `GET /login` (`login`) | `resources/views/auth/login.blade.php` | Ada |
| P05 | Dashboard User | User | `GET /dashboard` (`dashboard`) | `resources/views/dashboard-user.blade.php` | Ada |
| P06 | Dashboard Admin | Admin | `GET /dashboard` (`dashboard`) | `resources/views/dashboard.blade.php` | Ada |
| P07 | Akun Saya | User/Admin | `GET /account` (`account.show`) | `resources/views/account/show.blade.php` | Ada |
| P08 | Manajemen Pengguna | Admin | `GET /admin/users` (`admin.users.index`) | `resources/views/admin/users.blade.php` | Ada |
| P09 | Data Penduduk (Daftar) | Admin | `GET /admin/persons` (`admin.persons.index`) | `resources/views/admin/persons/index.blade.php` | Ada |
| P10 | Data Penduduk (Tambah) | Admin | `GET /admin/persons/create` (`admin.persons.create`) | `resources/views/admin/persons/create.blade.php` | Ada |
| P11 | Data Penduduk (Detail) | Admin | `GET /admin/persons/{person}` (`admin.persons.show`) | `resources/views/admin/persons/show.blade.php` | Ada |
| P12 | Data Penduduk (Ubah) | Admin | `GET /admin/persons/{person}/edit` (`admin.persons.edit`) | `resources/views/admin/persons/edit.blade.php` | Ada |
| P13 | Audit Log | Admin | `GET /admin/audit-logs` (`admin.audit-logs.index`) | `resources/views/admin/audit-logs.blade.php` | Ada |
| P14 | Metadata Ontologi | Admin | `GET /admin/ontology` (`admin.ontology.index`) | `resources/views/admin/ontology.blade.php` | Ada |
| P15 | Sumber Data | Admin | `GET /admin/sources` (`admin.sources.index`) | `resources/views/sources/index.blade.php` | Ada |
| P16 | Status Sistem | Admin | `GET /admin/status` (`admin.status.show`) | `resources/views/status/show.blade.php` | Ada |
| P17 | Detail Warga (Admin) | Admin | `GET /citizens/{reference}` (`citizens.show`) | `resources/views/citizens/show.blade.php` | Ada |
| P18 | Detail Dokumen (Admin) | Admin | `GET /documents/{document}` (`documents.show`) | `resources/views/documents/show.blade.php` | Ada |
| P19 | Riwayat Dokumen (Admin) | Admin | `GET /documents/{document}/history` (`documents.history`) | `resources/views/documents/history.blade.php` | Ada |
| P20 | 403 Akses Ditolak | Umum | Error handler | `resources/views/errors/403.blade.php` | Ada |
| P21 | 404 Tidak Ditemukan | Umum | Error handler | `resources/views/errors/404.blade.php` | Ada |
| P22 | 500 Kesalahan Sistem | Umum | Error handler | `resources/views/errors/500.blade.php` | Ada |

## Dihapus/Non-aktif (sesuai penyederhanaan role)
- `/pendaftaran-petugas*` (guest staff registration) — dihapus.
- `/admin/staff-registrations*` — dihapus.
- Menu/navigasi/izin khusus Operator/Petugas — dihapus.
- Role aktif hanya: `user`, `admin`.

## Catatan
- Dashboard memakai route yang sama (`dashboard`) tetapi merender view berbeda berdasarkan role (User/Admin).
- Halaman detail warga/dokumen tetap ada namun dibatasi Admin (berisi data sensitif/provenance).
