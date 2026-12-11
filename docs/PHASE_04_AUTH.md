# PHASE 04 — Authentication & Authorization

Status: DONE
Tanggal: 2026-12-10

## Tujuan
Menyediakan autentikasi pengguna (session untuk web, token Sanctum untuk API), RBAC
berbasis role di backend, pembatasan percobaan login, serta endpoint admin yang menolak
pengguna tanpa hak akses.

## Deliverables

### Komponen autentikasi
| File | Fungsi |
| --- | --- |
| `app/Http/Requests/LoginRequest.php` | Validasi email/password/remember/device_name |
| `app/Http/Controllers/Auth/AuthController.php` | Login, logout, dan tampilan login web (session) |
| `app/Http/Controllers/Auth/ApiAuthController.php` | Login, logout, dan `me` API (Sanctum token) |
| `resources/views/auth/login.blade.php` | Form login (CSRF, error, remember me) |
| `resources/views/dashboard.blade.php` | Halaman terproteksi sederhana setelah login |
| `config/sanctum.php` | Masa berlaku token dari `SANCTUM_TOKEN_EXPIRATION` (default 1440 menit) |

### Komponen otorisasi (RBAC)
| File | Fungsi |
| --- | --- |
| `app/Enums/RoleName.php` | Enum role: administrator, operator, data_manager, researcher |
| `database/seeders/RoleSeeder.php` | Seeder 4 role sesuai SDD §3.1.2/§4.2 |
| `database/seeders/DemoUserSeeder.php` | Akun demo lokal/testing (bukan produksi) |
| `app/Http/Middleware/CheckRole.php` | Middleware alias `role` (mendukung beberapa role) |
| `app/Policies/UserPolicy.php` | Policy `viewAny/view/create/update/delete` |
| `app/Http/Controllers/Admin/UserController.php` | `GET /api/v1/admin/users` (khusus administrator) |
| `app/Http/Resources/UserResource.php` | Representasi user + roles |
| `app/Providers/AppServiceProvider.php` | Rate limiter + gate domain + registrasi policy |

### Matriks akses
| Role | Fokus | Gate/endpoint Phase 4 |
| --- | --- | --- |
| `administrator` | Pengelolaan akun, audit, konfigurasi | `access-admin`, `view-audit-logs`, `view-ontology`, `manage-sources`, `search-citizens`, `GET /admin/users` |
| `operator` | Pencarian informasi | `search-citizens` (endpoint pencarian pada PHASE 6) |
| `data_manager` | Sumber data & sinkronisasi | `manage-sources` (endpoint sumber pada fase berikutnya) |
| `researcher` | Dataset sintetis & ontologi | `view-ontology` (endpoint ontologi pada fase berikutnya) |

Semua pengguna terautentikasi dapat mengakses `GET /auth/me` dan `POST /auth/logout`.
Otorisasi selalu diperiksa di backend, bukan hanya dengan menyembunyikan menu.

### Endpoint
| Method | Endpoint | Middleware | Keterangan |
| --- | --- | --- | --- |
| GET | `/login` | `guest` | Form login web |
| POST | `/login` | `guest`, `throttle:login` | Login session (regenerasi session) |
| POST | `/logout` | `auth` | Logout + invalidasi session |
| GET | `/dashboard` | `auth` | Halaman terproteksi |
| POST | `/api/v1/auth/login` | `throttle:login` | Login API, membuat token |
| GET | `/api/v1/auth/me` | `auth:sanctum`, `throttle:api` | Informasi pengguna aktif |
| POST | `/api/v1/auth/logout` | `auth:sanctum`, `throttle:api` | Mencabut token aktif |
| GET | `/api/v1/admin/users` | `auth:sanctum`, `throttle:api`, `role:administrator` | Daftar pengguna (admin) |

Alias non-versioned tersedia untuk `/api/auth/login`, `/api/auth/me`, dan `/api/auth/logout`
sesuai ADR-009. `/api/v1/health` tetap tidak memerlukan autentikasi.

### Rate limiting
| Limiter | Cakupan | Default | Konfigurasi |
| --- | --- | --- | --- |
| `login` | per email + IP | 5 percobaan / 60 detik | `AUTH_LOGIN_MAX_ATTEMPTS`, `AUTH_LOGIN_DECAY_SECONDS` |
| `api` | per user (fallback IP) | 60 permintaan / menit | `API_RATE_PER_MINUTE` |

Percobaan login berlebih mengembalikan `429`. Token API kedaluwarsa mengikuti
`sanctum.expiration` (default 1 hari) dan dicabut saat logout.

### Akun demo (hanya local/testing)
| Email | Role | Password |
| --- | --- | --- |
| `admin@pao.test` | administrator | `PAO_DEMO_PASSWORD` (default `password`) |
| `operator@pao.test` | operator | idem |
| `data@pao.test` | data_manager | idem |
| `researcher@pao.test` | researcher | idem |

`DemoUserSeeder` otomatis dilewati bila `APP_ENV` bukan `local`/`testing`.

## Verifikasi
```bash
php artisan migrate --seed
php artisan test --filter=AuthTest   # 14 passed (58 assertions)
php artisan test                     # 26 passed (96 assertions)
vendor/bin/pint --test app database tests
```

Pemetaan acceptance:
- **FT-01 (login valid):** web diarahkan ke dashboard; API mengembalikan token + roles.
- **FT-02 (login tidak valid):** web menampilkan error validasi; API `422`.
- **FT-08 (tanpa izin):** guest `401`; operator/researcher/data_manager `403` pada
  endpoint admin; administrator `200`.

## Catatan
- Seeder role berubah dari tiga role lama (`administrator`, `operator`, `auditor`) menjadi
  empat role sesuai SDD; keputusan dicatat pada ADR-019. Database lokal lama perlu
  menjalankan ulang `RoleSeeder` dan menghapus `auditor` bila masih ada.
- `GET /api/v1/admin/users` masih read-only; CRUD akun penuh dan halaman administrasi
  menyusul pada fase frontend.
- Rate limiter memakai cache aplikasi; pada produksi multi-node gunakan cache bersama
  (database/Redis), bukan `array`.
- Password disimpan sebagai hash; session web dilindungi CSRF; token API tidak di-commit.

## Acceptance Criteria
| Kriteria | Status |
| --- | --- |
| Login/logout web dan API berfungsi | OK |
| Session web + token Sanctum terpisah | OK |
| Role seeder & RBAC backend | OK (4 role, enum, middleware, policy, gate) |
| Endpoint admin menolak non-admin | OK (401/403/200 teruji) |
| Rate limiting dasar | OK (login 429; API limiter aktif) |
| FT-01, FT-02, FT-08 | OK |
