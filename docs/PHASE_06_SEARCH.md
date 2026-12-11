# PHASE 06 — Search & Entity Resolution

**Status:** DONE
**Tanggal:** 2026-12-10
**Cakupan:** pencarian multi-atribut warga, normalisasi input, entity resolution
(exact/strong/ambiguous/no match), audit minim PII, pagination, dan pengujian.

---

## 1. Tujuan

Menyediakan mesin pencarian warga berbasis atribut operasional sesuai PRD FR-05..FR-10 dan
SDD BAB VII. Pencarian menegakkan minimal dua atribut, menormalisasi input, mencocokkan
kandidat secara konservatif, dan mencatat audit tanpa menyimpan nilai identitas mentah.

Deliverable utama:

1. Enum `MatchStatus` (`EXACT`, `STRONG`, `AMBIGUOUS`, `NO_MATCH`) dan `SearchType`.
2. `SearchNormalizer` — normalisasi nama, tanggal, dan nomor identitas.
3. `EntityResolutionService` — pengambilan kandidat, skoring, dan klasifikasi kecocokan.
4. `AuditService` — `search_audit_logs` dengan fingerprint HMAC-SHA256.
5. `SearchService` — orkestrasi normalisasi → resolusi → audit → presentasi + pagination.
6. `SearchCitizenRequest` + `CitizenSearchController` + endpoint API + rate limit.
7. Unit & feature test untuk normalizer, entity resolution, dan API pencarian.

---

## 2. Atribut Pencarian

| Atribut | Normalisasi | Pencocokan |
| --- | --- | --- |
| `full_name` | trim, rapikan spasi, huruf kecil | exact / partial (substring) / similarity |
| `birth_date` | `Y-m-d` dari `Y-m-d`, `d/m/Y`, `d-m-Y` | exact |
| `mother_name` | sama seperti `full_name` | relasi `MOTHER` aktif → nama ibu |
| `identity_number` | hanya digit | fingerprint HMAC exact |

Minimal dua atribut (`SEARCH_MIN_ATTRIBUTES`) wajib terisi; permintaan dengan kurang dari dua
atribut ditolak dengan `422` (`criteria`).

---

## 3. Normalisasi

`app/Services/Search/SearchNormalizer.php`

- Nama: `trim`, spasi berlebih dirapikan menjadi satu, `mb_strtolower`.
- Tanggal: hanya format `Y-m-d`, `d/m/Y`, `d-m-Y` yang diterima; validasi tanggal ketat
  (mis. `31/02/1990` ditolak).
- Nomor identitas: karakter non-digit dibuang.
- Nilai kosong tidak dihitung sebagai atribut.

Nilai asli tetap digunakan pada tahap pengambilan kandidat (mis. HMAC nomor identitas),
sedangkan normalisasi hanya untuk pencocokan.

---

## 4. Entity Resolution

`app/Services/Search/EntityResolutionService.php`

Kebijakan:

1. Ambil kandidat dari PostgreSQL jika **salah satu** atribut cocok (LIKE/similarity untuk nama,
   tanggal exact, relasi ibu aktif, atau fingerprint identitas).
2. Setiap kandidat dievaluasi; **semua atribut** yang diberikan harus cocok minimal secara
   "strong" (nama similarity ≥ 0.80, substring ≥ 0.90). Atribut yang bertentangan menggugurkan
   kandidat (konsistensi antaratribut).
3. Klasifikasi:
   - 0 kandidat → `NO_MATCH`
   - 1 kandidat, seluruh atribut exact → `EXACT`
   - 1 kandidat, ada atribut parsial → `STRONG`
   - ≥ 2 kandidat → `AMBIGUOUS` (tidak pernah dipilih otomatis)

`similarity()` berasal dari ekstensi `pg_trgm` (GIN index `persons_lower_full_name_trgm`).

---

## 5. Audit (Minim PII)

`app/Services/Audit/AuditService.php`

- Menyimpan `user_id`, `search_type` (`ATTRIBUTE`), `search_result`, `criteria_count`,
  `criteria_fingerprint`, `searched_at`.
- `criteria_fingerprint` = HMAC-SHA256 (`PII_HMAC_KEY`) atas JSON kriteria ternormalisasi
  (key diurutkan) — tidak reversible dan tidak menyimpan nama/tanggal/nomor mentah (ADR-012).
- Audit dicatat untuk setiap pencarian valid, termasuk `NO_MATCH`.

---

## 6. API

| Method | Endpoint | Akses |
| --- | --- | --- |
| POST | `/api/v1/search/citizens` | `administrator`, `operator` |
| POST | `/api/search/citizens` | alias non-versioned |

- Middleware: `auth:sanctum`, `throttle:search` (default 30/menit per user/IP). Rate limit
  berlebih → `429`.
- Gate `search-citizens` menolak role lain (`403`, FT-08).
- Pagination: `page`, `per_page` (dibatasi `SEARCH_MAX_PER_PAGE`).

Contoh request:

```json
{
  "full_name": "Andi Pratama",
  "birth_date": "15/04/2002",
  "mother_name": "Siti Aminah"
}
```

Contoh respons:

```json
{
  "success": true,
  "message": "Search completed",
  "data": {
    "match_status": "exact_match",
    "criteria_count": 3,
    "candidates": [
      {
        "person_reference": "…",
        "full_name": "Andi Pratama",
        "birth_date": "2002-04-15",
        "gender_code": "MALE",
        "matched_attributes": ["full_name", "birth_date", "mother_name"],
        "match_score": 1,
        "documents": [
          {
            "document_reference": "…",
            "document_type": "KTP Elektronik",
            "category": "IDENTITY",
            "status": "Valid",
            "source": "DUKCAPIL_SIMULASI",
            "last_updated": "2026-11-20T00:00:00+00:00"
          }
        ]
      }
    ]
  },
  "meta": { "total": 1, "per_page": 15, "current_page": 1, "last_page": 1 }
}
```

Nomor identitas tidak pernah dikembalikan; hanya status kecocokan dan data non-sensitif.

---

## 7. Pengujian

| Berkas | Fokus |
| --- | --- |
| `tests/Unit/SearchNormalizerTest.php` | trim/kapitalisasi, format tanggal, tanggal invalid, digit identitas, nilai kosong. |
| `tests/Feature/EntityResolutionServiceTest.php` | exact, strong (parsial), konflik atribut, ambiguous, nama ibu via relasi, fingerprint identitas. |
| `tests/Feature/CitizenSearchTest.php` | FT-03 (satu atribut ditolak), FT-04 (dua atribut jalan), FT-05 (ditemukan), FT-06 (no match), FT-07 (ambiguous), FT-08 (role ditolak), audit minim PII, rate limit, auth. |

Acceptance PHASE 6 terpenuhi:

- FT-03..FT-07 lulus.
- Minimal dua atribut ditegakkan (422).
- Audit tercatat tanpa PII mentah.
- Hasil dipaginasi dengan batas maksimum.

---

## 8. Verifikasi

```bash
php artisan test
vendor/bin/pint --test app database tests routes bootstrap/app.php config
```

Hasil: 69 test lulus (204 assertion), Pint tanpa pelanggaran.

---

## 9. Known Issues / Lanjutan

- Semantic enrichment (Fuseki/SPARQL) belum aktif; ditandai sebagai pekerjaan PHASE 7.
- Skoring similarity memakai `similar_text` PHP; dataset besar perlu evaluasi ambang dan
  performa (target p95 ≤ 3 dtk tetap dipantau pada PHASE 10).
- Deteksi pencarian massal masih mengandalkan rate limit + audit; aturan analitik lanjutan
  dapat ditambahkan pada PHASE 10.
