# PHASE 08 — Document & Provenance

**Status:** DONE
**Tanggal:** 2026-12-10
**Cakupan:** modul dokumen read-only, klasifikasi, status terkini dari riwayat, provenance,
otorisasi dokumen, dan endpoint API.

---

## 1. Tujuan

Menyediakan informasi dokumen administrasi kependudukan beserta klasifikasi, status tercatat,
riwayat status, dan sumber datanya sesuai PRD FR-16..FR-20 dan SDD §3.1.6. Modul ini hanya
menampilkan informasi (bukan penerbitan/pengubahan dokumen) dan membatasi akses sesuai role.

Deliverable utama:

1. `DocumentService` — resolusi dokumen, klasifikasi, status terkini, provenance, riwayat.
2. `DocumentPolicy` — otorisasi `viewAny`/`view`/`viewHistory`.
3. `DocumentController` — `show` dan `history`.
4. Endpoint kanonik `/api/v1/documents/{id}` dan `/api/v1/documents/{id}/history` (+ alias `/api`).
5. Feature test service dan API (otorisasi, klasifikasi, status historis, provenance, bebas nomor sensitif).

---

## 2. Endpoint

| Method | Endpoint | Middleware | Akses |
| --- | --- | --- | --- |
| GET | `/api/v1/documents/{id}` | `auth:sanctum`, `throttle:api` | `administrator`, `operator` |
| GET | `/api/v1/documents/{id}/history` | `auth:sanctum`, `throttle:api` | `administrator`, `operator` |
| GET | `/api/documents/{id}` | alias non-versioned | idem |
| GET | `/api/documents/{id}/history` | alias non-versioned | idem |

`{id}` menerima `document_reference` (UUID, dipakai hasil pencarian) maupun primary key numerik.

Otorisasi diperiksa di backend melalui `DocumentPolicy`; role lain (`researcher`, `data_manager`)
mendapat `403`, tamu `401`, dan dokumen tidak dikenal `404`.

---

## 3. Informasi Dokumen

`GET /documents/{id}` mengembalikan:

- `document_reference` — referensi pseudonim.
- `classification` — `code`, `name`, `category`, `description` dari `document_types`.
- `status` — status terkini dari riwayat: `code`, `name`, `valid_from`, `valid_until`,
  `recorded_at`, dan `source`.
- `provenance` — sumber data (`name`, `type`, `version`, `last_sync_at`), `last_updated`,
  instansi penerbit, dan wilayah penerbit.
- `subjects` — referensi pseudonim warga + `subject_role` (tanpa PII).
- `issue_date`, `expiry_date`, `status_history_count`.

Nomor dokumen terenkripsi/hash tidak pernah dibaca maupun dikembalikan.

---

## 4. Status Terkini dari Riwayat

`DocumentService::latestStatus()` menghitung status tanpa menyimpan kolom status denormalisasi:

1. Ambil riwayat yang **berlaku** pada waktu acuan (`valid_from <= now`, `valid_until` null atau
   `>= now`).
2. Bila ada, pilih yang paling akhir `recorded_at` (lalu `valid_from`, lalu `id`).
3. Bila tidak ada yang berlaku, pakai catatan terbaru agar status historis tetap dapat ditampilkan.

Riwayat bersifat append-oriented: tidak ada endpoint yang mengubah/menghapus catatan lama.

---

## 5. Riwayat Status

`GET /documents/{id}/history` mengembalikan seluruh assertion status, terbaru lebih dulu:

```json
{
  "success": true,
  "message": "Document history retrieved",
  "data": {
    "document_reference": "…",
    "classification": { "code": "KTP_EL", "name": "KTP Elektronik", "category": "IDENTITY" },
    "history": [
      {
        "status": { "code": "PENDING", "name": "Menunggu Verifikasi" },
        "source": "DUKCAPIL_SIMULASI",
        "valid_from": "2026-12-10T…",
        "valid_until": null,
        "recorded_at": "2026-12-10T…",
        "status_note": "Verifikasi lanjutan"
      }
    ],
    "total": 1
  }
}
```

Setiap entri menyertakan provenance sumbernya masing-masing (FR-20).

---

## 6. Berkas

| Berkas | Fungsi |
| --- | --- |
| `app/Services/Document/DocumentService.php` | Resolusi, klasifikasi, status terkini, provenance, riwayat |
| `app/Http/Controllers/DocumentController.php` | Endpoint `show` dan `history` |
| `app/Policies/DocumentPolicy.php` | Otorisasi baca dokumen |
| `app/Providers/AppServiceProvider.php` | Registrasi `DocumentPolicy` |
| `routes/api.php` | Route kanonik `/api/v1/documents/*` + alias `/api` |
| `tests/Feature/DocumentServiceTest.php` | Resolusi, klasifikasi, status efektif/fallback, urutan riwayat |
| `tests/Feature/DocumentApiTest.php` | `401`/`403`/`404`/`200`, provenance, bebas nomor sensitif |

---

## 7. Pengujian

```bash
php artisan test --filter='DocumentServiceTest|DocumentApiTest'
php artisan test
vendor/bin/pint --test app database tests routes bootstrap/app.php config
```

Hasil: 101 test lulus (309 assertion); Pint tanpa pelanggaran.

Acceptance PHASE 8 terpenuhi:

- `GET /documents/{id}` dan `/history` berfungsi dan terfilter otorisasi.
- Status terkini dihitung dari riwayat (masa berlaku + waktu pencatatan).
- Klasifikasi dan provenance ditampilkan.
- Nomor dokumen sensitif tidak diekspos.

---

## 8. Known Issues / Lanjutan

- Modul dokumen bersifat read-only; tidak ada endpoint perubahan status (sesuai batasan PRD).
- Riwayat belum dipaginasi; untuk dokumen dengan riwayat sangat panjang perlu pagination pada
  PHASE 10 bila diperlukan.
- Akses dokumen diambil dari PostgreSQL; enrichment semantik dokumen tetap tersedia melalui
  hasil pencarian (PHASE 7), bukan endpoint dokumen.
- Matriks akses dapat diperluas (mis. `researcher` untuk dataset sintetis) melalui revisi
  keputusan teknis.
