# Pengujian Document Policy

## Reproduksi bug

Sebelum perbaikan, `DocumentPolicy::canView()` hanya mengizinkan `Administrator` dan `Operator`. Akun dengan role `super_admin` saja ditolak.

Bukti `document-policy-before-fix.txt`:

```text
Tests: 2 failed, 3 passed (11 assertions)
Expected response status code [200] but received 403.
```

Dua skenario yang gagal:

- akses API detail/riwayat dokumen oleh Super Admin;
- akses web detail/riwayat dokumen oleh Super Admin.

## Perbaikan

`app/Policies/DocumentPolicy.php:29` sekarang memasukkan `RoleName::SuperAdmin` dalam daftar role yang diizinkan. `Administrator` dan `Operator` tetap diizinkan. `Researcher`, `DataManager`, `AdminInstansi`, dan user tanpa role tetap ditolak.

## Verifikasi

Perintah:

```bash
php artisan test tests/Feature/DocumentPolicyTest.php --no-progress
```

Hasil pada `document-policy-after-fix.txt`:

```text
Tests: 5 passed (24 assertions)
```

Skenario yang diuji:

1. Super Admin, Administrator, dan Operator dapat membuka detail dan riwayat dokumen melalui API.
2. Role terbatas tetap menerima 403.
3. Guest menerima 401 pada API.
4. Super Admin dapat membuka detail dan riwayat dokumen melalui web.
5. Role terbatas tetap menerima 403 pada web.

Black box akhir juga mengonfirmasi skenario `Super Admin membuka detail` dan `Researcher ditolak` dengan status `Berhasil`.
