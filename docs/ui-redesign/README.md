# PAO Semantic — Redesign UI & Penyederhanaan Role

Dokumen ini merangkum artefak dan status pekerjaan pada branch `feature/ui-redesign-user-admin`.

## Ruang lingkup
- Role aktif disederhanakan menjadi dua: `user` dan `admin`.
- Area administrasi, CRUD penduduk, audit, ontologi, sumber data, status sistem, dan detail dokumen dibatasi untuk `admin`.
- Pencarian publik tetap tersedia dengan hasil yang disamarkan; `identity_number` hanya tersedia untuk `admin`.
- Tidak ada data kependudukan nyata yang dipakai dalam artefak dokumentasi ini. Semua contoh bersifat sintetik.

## Artefak
- `page-inventory.md`: inventaris halaman aktif beserta role dan view.
- `design-system.md`: token, komponen, pola aksesibilitas dan responsivitas.
- `manifest.json`: daftar mockup dan screenshot implementasi.
- `mockups/`: wireframe low-fidelity grayscale (bukan tangkapan aplikasi).
- `implementation-screenshots/`: tangkapan dari render Blade dengan data contoh, bukan data warga nyata. File `.html` disimpan sebagai sumber render.

## Status implementasi
- Layout/app shell, login, beranda, pencarian, hasil pencarian, dashboard user/admin, akun, administrasi pengguna, CRUD persons, audit, ontologi, sumber, status, detail warga, detail dokumen, dan riwayat dokumen sudah memakai pola UI baru.
- State error `403`, `404`, dan `500` sudah ditambahkan di `resources/views/errors/`.
- Migrasi `2026_12_20_132826_simplify_roles_to_user_admin.php` sudah dijalankan pada database lokal. Migrasi ini:
  - memastikan role `admin` dan `user` ada;
  - memetakan peran administratif legacy (`super_admin`, `administrator`, `admin_instansi`) ke `admin`;
  - **tidak** memetakan otomatis `operator`, `data_manager`, atau `researcher`;
  - `down()` bersifat non-destruktif.

## Verifikasi
- `php -l` lulus untuk 79 file PHP yang berubah/baru.
- `php artisan test` PASS: 174 passed, 6 skipped, 1881 assertions. Enam tes Fuseki integration diskip karena Fuseki pengujian tidak tersedia di port 3031.
- 26 gambar dalam manifest diverifikasi sebagai PNG valid; 16 file HTML sumber render juga hadir.

## Keputusan yang masih diperlukan
- Perlakuan akun legacy non-admin (`operator`, `data_manager`, `researcher`) saat migrasi role. Jangan mengubah akun tersebut otomatis tanpa tinjauan administrator.
- Mode deployment akhir masih perlu diputuskan (Docker vs native Render/PHP), termasuk penyelarasan `Procfile`/`scripts/deploy-build.sh`, `.env.example` (`DB_SSLMODE`), dan kebijakan akses Fuseki internal-only.
