# Dokumentasi Antarmuka PAO Semantic

Dokumentasi ini berisi wireframe low-fidelity rancangan antarmuka dan screenshot implementasi aktual aplikasi PAO Semantic. Keduanya dipasangkan 1:1 berdasarkan ID halaman hasil audit.

## Ringkasan Jumlah

| Keterangan | Jumlah |
|---|---:|
| Halaman yang ditemukan dari audit | 17 |
| Wireframe low-fidelity dibuat | 17 |
| Screenshot implementasi dibuat | 17 |
| Modul CRUD Admin terdokumentasi | 2 modul |
| Item dokumentasi CRUD Admin (wireframe + implementasi) | 9 pasang |
| Halaman tidak dapat didokumentasikan | 0 |

## Pasangan Wireframe dan Implementasi

| ID | Halaman | Route | Wireframe | Implementasi |
|---|---|---|---|---|
| UI-01 | Pencarian Publik | `GET /` | `wireframes/UI-01-Wireframe.png` | `implementation/UI-01-Implementation.png` |
| UI-02 | Login | `GET /login` | `wireframes/UI-02-Wireframe.png` | `implementation/UI-02-Implementation.png` |
| UI-03 | Pendaftaran Petugas | `GET /pendaftaran-petugas` | `wireframes/UI-03-Wireframe.png` | `implementation/UI-03-Implementation.png` |
| UI-04 | Pendaftaran Berhasil | `GET /pendaftaran-petugas/berhasil` | `wireframes/UI-04-Wireframe.png` | `implementation/UI-04-Implementation.png` |
| UI-05 | Dashboard | `GET /dashboard` | `wireframes/UI-05-Wireframe.png` | `implementation/UI-05-Implementation.png` |
| UI-06 | Hasil Pencarian | `POST /search` (view hasil) | `wireframes/UI-06-Wireframe.png` | `implementation/UI-06-Implementation.png` |
| UI-07 | Detail Penduduk | `GET /citizens/{reference}` | `wireframes/UI-07-Wireframe.png` | `implementation/UI-07-Implementation.png` |
| UI-08 | Detail Dokumen | `GET /documents/{document}` | `wireframes/UI-08-Wireframe.png` | `implementation/UI-08-Implementation.png` |
| UI-09 | Riwayat Status Dokumen | `GET /documents/{document}/history` | `wireframes/UI-09-Wireframe.png` | `implementation/UI-09-Implementation.png` |
| UI-10 | Sumber Data | `GET /sources` | `wireframes/UI-10-Wireframe.png` | `implementation/UI-10-Implementation.png` |
| UI-11 | Status Sistem | `GET /status` | `wireframes/UI-11-Wireframe.png` | `implementation/UI-11-Implementation.png` |
| UI-12 | Akun Saya | `GET /account` | `wireframes/UI-12-Wireframe.png` | `implementation/UI-12-Implementation.png` |
| UI-13 | Administrasi Pengguna | `GET /admin/users` | `wireframes/UI-13-Wireframe.png` | `implementation/UI-13-Implementation.png` |
| UI-14 | Pendaftaran Petugas (Admin) | `GET /admin/staff-registrations` | `wireframes/UI-14-Wireframe.png` | `implementation/UI-14-Implementation.png` |
| UI-15 | Detail Pendaftaran Petugas (Admin) | `GET /admin/staff-registrations/{id}` | `wireframes/UI-15-Wireframe.png` | `implementation/UI-15-Implementation.png` |
| UI-16 | Audit Log | `GET /admin/audit-logs` | `wireframes/UI-16-Wireframe.png` | `implementation/UI-16-Implementation.png` |
| UI-17 | Ontologi | `GET /admin/ontology` | `wireframes/UI-17-Wireframe.png` | `implementation/UI-17-Implementation.png` |

## Audit dan Acuan

- Route: `routes/web.php`, `routes/api.php`.
- Controller: `app/Http/Controllers/**`.
- View: `resources/views/**/*.blade.php`.
- Middleware/gate/policy: auth, active, role, `DocumentPolicy`, gate pada account/admin.
- Bab IV: tidak ditemukan dokumen laporan asli berisi 4.2.3/4.4.4 di repo; file `academic-4.2.3-*` dan `academic-4.4.4-*` pada folder ini dibuat sebelumnya sebagai dokumentasi turunan, bukan sumber audit utama. Inventarisasi final memakai route dan view aktual.

## Screenshot Implementasi

- Sumber: aplikasi Laravel yang berjalan melalui `php artisan serve --host=127.0.0.1 --port=8765`.
- Browser: Playwright + Chromium/Chrome headless, viewport 1440x900.
- Akun pengujian: `admin@pao.test` dengan kata sandi pengujian lokal.
- Data pengujian: person `5265274b-fd11-4746-8bf0-5d6fc2e3bfcd`, document `25fc64e5-3d7c-433d-bdae-95029de46f73`, staff registration `2`.
- Tidak ada screenshot yang direkayasa manual.

## CRUD Admin

Laporan proses CRUD Admin tersedia di dua lokasi:

- Ringkasan audit/dokumentasi visual: `crud-admin/crud-report.md`.
- Screenshot proses operasional: `implementation/crud-admin/crud-report.md` (folder `staff-registration/` dan `pengguna/`). Modul yang terdokumentasi:

1. `staff-registration`: Read, Create (publik), Update (approve/reject), Delete tidak tersedia, kondisi sukses/redirect.
2. `users`: Read saja; Create/Update/Delete tidak tersedia pada implementasi.

Folder `penduduk/` dan `dokumen/` tidak dibuat karena hasil audit menunjukkan modul tersebut **tidak memiliki CRUD admin** (hanya detail/riwayat baca-saja).

## Catatan

- Wireframe berupa diagram low-fidelity: hitam/putih, kotak, garis, dan label. Bukan mockup high-fidelity.
- Mockup high-fidelity dari pekerjaan sebelumnya masih tersedia di `mockups/` tetapi bukan acuan wireframe pada dokumentasi ini.
- Tidak ada perubahan fungsi aplikasi utama.
- Untuk dokumentasi detail pendaftaran petugas, satu record dummy lokal digunakan agar halaman dapat dirender.
