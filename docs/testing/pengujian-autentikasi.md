# Pengujian Autentikasi

## Fakta implementasi

- Tabel `users` tidak memiliki kolom `username`; identitas login memakai `email`.
- Role tersimpan melalui `roles` dan `user_roles`, bukan kolom tunggal pada `users`.
- Role yang tersedia: `super_admin`, `administrator`, `admin_instansi`, `operator`, `data_manager`, `researcher`.
- Akun uji dibuat oleh `database/seeders/TestingAdminSeeder.php` dengan `name = admin` dan `email = admin@pao.test`. Password diambil dari env `PAO_TEST_ADMIN_PASSWORD` dengan nilai default yang sengaja tidak dicantumkan dalam dokumentasi.
- Seeder hanya berjalan di environment `local`/`testing` (`TestingAdminSeeder.php:20`) dan memakai `Hash::make()` serta `updateOrCreate()`.
- Seeder didaftarkan di `DatabaseSeeder` setelah `DemoUserSeeder`, sehingga akun demo yang sudah ada diperbarui secara idempotent.

## Skenario yang diuji

- Login web berhasil untuk kredensial uji dan gagal untuk password salah.
- Login API menghasilkan token Sanctum non-kosong.
- `GET /api/v1/auth/me` berhasil dengan token.
- Logout API berhasil dan token tidak lagi dapat dipakai (`401`).
- Guest dialihkan dari dashboard dan halaman admin.
- Operator dan Researcher ditolak (`403`) dari halaman admin; Administrator diizinkan (`200`).
- Akun pending tidak dapat login atau mengakses dashboard.
- Rate limit login dan API teruji.

## Hasil

Perintah:

```bash
php artisan test tests/Feature/TestingAdminSeederTest.php tests/Feature/SecurityTest.php --no-progress
```

Hasil pada `authentication.txt`:

```text
Tests: 15 passed (64 assertions)
```

Black box `blackbox-results.tsv` baris 6–18 seluruhnya `Berhasil`, mencakup login web/API, token, logout, revokasi token, dan otorisasi berbasis role.

Catatan: kredensial uji hanya dipakai untuk menjalankan pengujian dan tidak ditulis ke file dokumentasi ini.
