# Dokumentasi Screenshot Proses CRUD oleh Admin

## Audit Fitur Pengelolaan Data

Audit dilakukan terhadap `routes/web.php`, `routes/api.php`, seluruh controller di `app/Http/Controllers`, policy/gate, dan Blade view di `resources/views`.

| Modul | Operasi yang benar-benar tersedia | Route | Aktor | Keterangan |
|---|---|---|---|---|
| Pendaftaran petugas | Create (publik), Read (admin), Update status/role (admin) | `GET/POST /pendaftaran-petugas`, `GET /pendaftaran-petugas/berhasil`, `GET /admin/staff-registrations`, `GET /admin/staff-registrations/{id}`, `PATCH /admin/staff-registrations/{id}/approve`, `PATCH /admin/staff-registrations/{id}/reject` | Tamu membuat pengajuan; Admin menyetujui/menolak | Tidak ada edit data pemohon; update berupa keputusan verifikasi. Tidak ada delete. |
| Pengguna | Read saja | `GET /admin/users`, `GET /api/v1/admin/users` | Admin | Tidak ada route/form tambah, ubah, atau hapus akun. |
| Penduduk | Read/detail saja | `GET /citizens/{reference}` | Petugas berwenang | Tidak ada CRUD admin. |
| Keluarga | Read/detail saja (bagian detail penduduk) | `GET /citizens/{reference}` | Petugas berwenang | Tidak ada modul CRUD terpisah. |
| Identitas | Read tersamarkan (bagian detail penduduk) | `GET /citizens/{reference}` | Petugas berwenang | Tidak ada CRUD admin. |
| Dokumen | Read/detail/riwayat saja | `GET /documents/{document}`, `GET /documents/{document}/history` | `DocumentPolicy` | Tidak ada CRUD admin. |
| Jenis dokumen | Tidak ada antarmuka pengelolaan | — | — | Hanya tampil sebagai label pada dokumen. |
| Status dokumen | Tidak ada antarmuka pengelolaan | — | — | Riwayat bersifat append-only dan hanya dibaca. |
| Instansi pemerintahan | Tidak ada antarmuka pengelolaan | — | — | Hanya tampil sebagai provenance/detail. |
| Peran dan hak akses | Tidak ada antarmuka pengelolaan | — | — | Role ditampilkan pada daftar pengguna/akun; tidak ada form CRUD. |
| Sumber data | Read saja | `GET /sources` | Auth | Halaman bersifat baca-saja. |
| Pemetaan semantik/ontologi | Read saja | `GET /admin/ontology` | Admin | Metadata dan artefak bersifat baca-saja. |

## Hasil Pengujian CRUD

Pengujian melalui browser dengan Playwright/Chromium pada aplikasi Laravel berjalan (`php artisan serve`, `http://127.0.0.1:8765`), viewport 1440x900. Akun admin pengujian: `admin@pao.test`. Data dummy dibuat melalui formulir publik pendaftaran petugas, lalu diverifikasi oleh Admin. Tidak ada data penduduk asli yang diubah atau dihapus.

| No. | Modul | Create | Read | Update | Delete | Status |
|---:|---|---|---|---|---|---|
| 1 | Pendaftaran petugas | Tersedia sebagai formulir publik; Admin tidak memiliki form create sendiri | Tersedia: daftar + detail admin | Tersedia: setujui/tolak (status akun + peran) | Tidak tersedia | Parsial |
| 2 | Pengguna | Tidak tersedia | Tersedia: daftar admin | Tidak tersedia | Tidak tersedia | Read-only |

## Keterangan Screenshot

### Modul: Pendaftaran Petugas

| Proses | File | Keterangan |
|---|---|---|
| Create | `staff-registration/01-create-form.png` | Formulir pendaftaran petugas yang digunakan untuk membuat data dummy. Form ini berada di sisi publik karena Admin tidak memiliki route create sendiri. |
| Create berhasil | `staff-registration/02-create-success.png` | Halaman sukses setelah data dummy disimpan; menampilkan status "Menunggu verifikasi". |
| Read | `staff-registration/03-read-list.png` | Daftar permohonan pada halaman Admin sebelum verifikasi data dummy. |
| Read detail | `staff-registration/04-read-detail.png` | Detail data dummy pada halaman Admin, termasuk data pemohon dan area keputusan. |
| Update | `staff-registration/05-update-form.png` | Formulir keputusan Admin: pilihan role, tombol "Setujui dan aktifkan", dan formulir "Tolak permohonan". |
| Update berhasil | `staff-registration/06-update-success.png` | Data setelah disetujui: status berubah menjadi "Disetujui", notifikasi sukses tampil, dan tombol aksi hilang. |
| Delete | `staff-registration/07-delete-unavailable.png` | Tampilan setelah proses: tidak ada tombol atau dialog konfirmasi penghapusan. Screenshot ini dokumentasi ketiadaan fitur, bukan simulasi dialog hapus. |
| Delete berhasil | — | Tidak dibuat karena fitur hapus tidak tersedia. |

Verifikasi data setelah pengujian: akun dummy `crud.demo.1797687976861@pao.test` berstatus `active`, permohonan berstatus `approved`, dan role `operator` melekat pada akun tersebut.

### Modul: Pengguna

| Proses | File | Keterangan |
|---|---|---|
| Read | `pengguna/03-read-list.png` | Halaman daftar pengguna yang dapat diakses Admin. |
| Create/Update/Delete | `pengguna/07-unavailable-operations.png` | Screenshot daftar pengguna yang sama digunakan sebagai bukti tidak tersedianya tombol/form operasi tersebut. Tidak ada screenshot tiruan. |

## Ringkasan Jumlah

| Keterangan | Jumlah |
|---|---:|
| Modul dengan operasi CRUD/verifikasi terpakai | 2 |
| Modul dengan CRUD lengkap | 0 |
| Screenshot proses pendaftaran petugas | 7 |
| Screenshot proses pengguna | 2 |
| Total screenshot proses CRUD/Admin | 9 |
| Screenshot delete berhasil | 0 |
| Fitur delete yang tersedia | 0 |

## Catatan

- "Create" pada modul pendaftaran petugas adalah alur publik, bukan aksi dari akun Admin, karena implementasi tidak menyediakan form tambah petugas di halaman admin.
- "Update" pada modul pendaftaran petugas adalah perubahan status/keputusan verifikasi, bukan edit seluruh field data.
- Modul penduduk, keluarga, identitas, dokumen, jenis/status dokumen, instansi, peran, sumber, dan ontologi tidak memiliki CRUD Admin; oleh karena itu tidak dibuat folder screenshot operasional untuk modul tersebut.
- Data dummy yang digunakan dibuat khusus untuk dokumentasi ini dan tidak dihapus karena aplikasi tidak menyediakan fitur hapus.
