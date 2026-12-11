# PHASE 09 — Frontend Development

**Status:** DONE
**Tanggal:** 2026-12-10
**Cakupan:** 14 halaman Blade yang terhubung ke backend (login → pencarian → hasil → detail →
dokumen/riwayat), dashboard agregat, informasi sumber data, status sistem, akun, administrasi
pengguna, audit log, dan ontologi.

---

## 1. Tujuan

Menyediakan antarmuka pengguna yang sederhana dan berorientasi pencarian administratif sesuai
SDD BAB IX dan PRD §9, tanpa mengorbankan pembatasan akses maupun masking data sensitif.

Deliverable utama:

1. Layout Blade bersama (navigasi berbasis peran, flash message, error validasi, tabel responsif).
2. 14 halaman fungsional yang memakai controller/service backend yang sudah ada.
3. Web controller tipis di `app/Http/Controllers/Web`.
4. Feature test `WebFrontendTest` untuk alur end-to-end dan otorisasi halaman.
5. Halaman error standar Laravel tetap berlaku (403/404) tanpa view kustom.

---

## 2. Daftar 14 Halaman

| # | Halaman | Route | Akses |
| --- | --- | --- | --- |
| 1 | Landing | `GET /` | Publik |
| 2 | Login | `GET/POST /login` | Tamu |
| 3 | Dashboard | `GET /dashboard` | Terautentikasi |
| 4 | Pencarian penduduk | `GET /search` | `search-citizens` |
| 5 | Hasil pencarian | `POST /search` | `search-citizens` |
| 6 | Detail penduduk | `GET /citizens/{reference}` | `search-citizens` |
| 7 | Detail dokumen | `GET /documents/{document}` | `DocumentPolicy` (admin/operator) |
| 8 | Riwayat status | `GET /documents/{document}/history` | `DocumentPolicy` (admin/operator) |
| 9 | Informasi sumber data | `GET /sources` | Terautentikasi |
| 10 | Status sistem | `GET /status` | Terautentikasi |
| 11 | Akun saya | `GET /account` | Terautentikasi |
| 12 | Administrasi pengguna | `GET /admin/users` | `access-admin` |
| 13 | Audit log | `GET /admin/audit-logs` | `view-audit-logs` |
| 14 | Ontologi | `GET /admin/ontology` | `view-ontology` |

Landing dan login tetap tersedia untuk pengguna publik. Halaman lain dilindungi middleware
`auth` dan gate/policy masing-masing.

---

## 3. Dashboard

Dashboard menampilkan statistik **agregat** (tanpa identitas individu):

- Total pencarian, hasil ditemukan (`EXACT`/`STRONG`), hasil ambigu, dan tidak ditemukan.
- Status PostgreSQL (ok/error + latensi) dan Fuseki (reachable/unavailable/unconfigured).
- Lima sumber data terbaru beserta jumlah dokumen dan waktu sinkronisasi terakhir.
- Untuk administrator: lima aktivitas pencarian terbaru (pengguna, tipe, jumlah atribut, hasil).
  Nilai identitas mentah tidak pernah ditampilkan karena audit hanya menyimpan fingerprint.

Data berasal dari `SearchAuditLog`, `DataSource`, dan `HealthCheckService`.

---

## 4. Alur Pencarian

1. Pengguna membuka `/search`, mengisi nama lengkap, tanggal lahir, nama ibu kandung, dan/atau
   nomor identitas (opsional).
2. `SearchCitizenRequest` menegakkan minimal dua atribut dan format tanggal.
3. Form menampilkan indikator proses (tombol dinonaktifkan, teks “Mencari…”) saat dikirim.
4. `SearchService` menjalankan resolusi entitas, audit fingerprint, dan enrichment semantik.
5. `POST /search` merender halaman hasil dengan:
   - status keseluruhan (cocok penuh/kuat/ambigu/tidak ditemukan),
   - status semantic (tersedia/tidak tersedia),
   - referensi penduduk yang dimasking (contoh `a1b2c3d4…ef90`),
   - skor dan atribut yang cocok,
   - tabel dokumen: referensi, jenis, kategori, status, sumber, waktu pembaruan,
   - tautan ke detail penduduk dan detail/riwayat dokumen.
6. Hasil ambigu menampilkan peringatan verifikasi manual; sistem tidak memilih kandidat otomatis.
7. Bila kandidat melebihi satu halaman, halaman memberi tahu untuk mempersempit kriteria.

Detail penduduk menampilkan identitas tersamarkan (hanya empat digit terakhir), wilayah lahir,
hubungan keluarga, dan dokumen terkait. Nomor identitas mentah tidak pernah dirender.

---

## 5. Halaman Dokumen

- **Detail dokumen** menampilkan klasifikasi, status terkini (dari riwayat), provenance sumber,
  instansi/wilayah penerbit, tanggal terbit/kedaluwarsa, dan subjek pseudonim.
- **Riwayat status** menampilkan seluruh assertion status (append-only), termasuk masa berlaku,
  waktu pencatatan, sumber, dan catatan.
- Nomor dokumen terenkripsi tidak dibaca/ditampilkan.
- Otorisasi memakai `DocumentPolicy`; role `researcher`/`data_manager` mendapat `403`.

---

## 6. Sumber Data, Status, Akun, dan Admin

- **Sumber data** (`/sources`) menampilkan provenance read-only: nama, tipe/versi, jumlah dokumen,
  jumlah riwayat status, waktu sinkronisasi terakhir, dan status log sinkronisasi terbaru.
- **Status sistem** (`/status`) memeriksa PostgreSQL dan Fuseki secara langsung, plus metadata
  aplikasi dan tautan JSON `/health`.
- **Akun** (`/account`) menampilkan profil, peran, dan ringkasan hak akses (gate yang berlaku).
- **Administrasi pengguna** (`/admin/users`) menampilkan akun dan peran (read-only pada fase ini).
- **Audit log** (`/admin/audit-logs`) menampilkan ringkasan agregat dan daftar pencarian
  (waktu, pengguna, tipe, jumlah atribut, hasil) tanpa nilai identitas mentah.
- **Ontologi** (`/admin/ontology`) menampilkan namespace, versi, direktori, dan artefak ontology
  beserta ukuran/waktu ubah.

---

## 7. Keputusan Teknis

- **Tanpa ketergantungan build untuk render halaman.** Layout memakai CSS inline agar halaman
  langsung berfungsi tanpa `npm run build`; Vite/Tailwind tetap tersedia untuk pengembangan
  berikutnya. Ini menjaga test feature dan deployment minimal tetap sederhana.
- **Layout bersama** di `resources/views/layouts/app.blade.php`; pagination kustom kecil di
  `resources/views/partials/pagination.blade.php` (tidak bergantung pada stylesheet Tailwind).
- **Controller web tipis** di namespace `Web` agar tidak mencampur respons JSON API dengan view.
- **Masking referensi** dilakukan di view (delapan karakter awal + empat akhir) tanpa mengubah
  nilai pseudonim yang dipakai untuk navigasi.
- **CSRF** aktif pada form pencarian, login, dan logout; rate limiter `search`/`login` tetap
  berlaku pada route web.
- **Hasil pencarian dirender langsung dari `POST /search`.** Pendekatan ini menghindari
  penyimpanan kriteria identitas di URL/query string; konsekuensinya refresh meminta konfirmasi
  pengiriman ulang.

---

## 8. Berkas

| Berkas | Fungsi |
| --- | --- |
| `resources/views/layouts/app.blade.php` | Layout, navigasi berbasis gate, CSS responsif |
| `resources/views/partials/pagination.blade.php` | Pagination kustom |
| `resources/views/welcome.blade.php` | Landing publik |
| `resources/views/auth/login.blade.php` | Login (tidak berubah) |
| `resources/views/dashboard.blade.php` | Statistik agregat, status layanan, sumber data |
| `resources/views/search/index.blade.php` | Form pencarian + indikator proses |
| `resources/views/search/results.blade.php` | Hasil, masking referensi, tabel dokumen |
| `resources/views/citizens/show.blade.php` | Profil penduduk, identitas tersamarkan, dokumen |
| `resources/views/documents/show.blade.php` | Klasifikasi, status, provenance, subjek |
| `resources/views/documents/history.blade.php` | Riwayat status append-only |
| `resources/views/sources/index.blade.php` | Provenance sumber data |
| `resources/views/status/show.blade.php` | Status PostgreSQL/Fuseki |
| `resources/views/account/show.blade.php` | Profil, peran, hak akses |
| `resources/views/admin/users.blade.php` | Daftar akun & peran |
| `resources/views/admin/audit-logs.blade.php` | Audit pencarian agregat |
| `resources/views/admin/ontology.blade.php` | Metadata & artefak ontology |
| `app/Http/Controllers/Web/*` | Controller dashboard, search, citizen, document, source, status, account |
| `app/Http/Controllers/Web/Admin/*` | Controller users, audit logs, ontology |
| `routes/web.php` | Seluruh route halaman |
| `tests/Feature/WebFrontendTest.php` | End-to-end, masking, otorisasi halaman |

---

## 9. Pengujian

```bash
php artisan test --filter=WebFrontendTest
php artisan test
vendor/bin/pint --test app database tests routes bootstrap/app.php config
```

Hasil: **114 test lulus (375 assertion)**; Pint tanpa pelanggaran. `WebFrontendTest` mencakup:

- redirect tamu dari halaman terlindungi;
- dashboard dan form pencarian;
- validasi minimal dua atribut;
- hasil exact + dokumen, dan penyembunyian nomor identitas mentah;
- notifikasi hasil ambigu;
- masking nomor identitas pada detail penduduk;
- detail & riwayat dokumen serta `403` untuk `researcher`;
- sumber data dan status sistem;
- akun & peran;
- pembatasan halaman admin (operator `403`, administrator/researcher sesuai gate);
- pencarian tercatat pada audit log administrator.

Acceptance PHASE 9 terpenuhi: alur **login → pencarian → hasil → detail → dokumen/riwayat**
berfungsi end-to-end dan terfilter otorisasi.

---

## 10. Known Issues / Lanjutan

- Administrasi pengguna dan sumber data masih **read-only**; CRUD peran/sumber data dapat
  ditambahkan pada fase lanjutan bila dibutuhkan.
- Halaman hasil hanya menampilkan halaman pertama (hingga `SEARCH_MAX_PER_PAGE`); kriteria yang
  sangat umum diminta dipersempit. API tetap mendukung pagination.
- Belum ada komponen JavaScript framework; interaksi terbatas pada indikator proses dan
  navigasi server-side.
- Tailwind/Vite belum dipakai untuk halaman saat ini; migrasi styling dapat dilakukan pada
  PHASE 11 tanpa mengubah struktur route/controller.
- Feedback aksesibilitas lanjutan (fokus terkelola, aria-live untuk hasil) dapat ditambahkan
  pada PHASE 10.
