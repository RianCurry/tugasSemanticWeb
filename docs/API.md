# Dokumentasi API

Base URL: `/api/v1` (kanonik). Alias non-versioned tersedia untuk beberapa endpoint (`/api/*`).

## Konvensi

- Format: JSON.
- Autentikasi API: Bearer token Sanctum (`Authorization: Bearer <token>`).
- Endpoint yang butuh auth juga menerima session web (cookie) bila dipakai dari browser.
- Rate limit:
  - Login: `AUTH_LOGIN_MAX_ATTEMPTS` per email+IP per `AUTH_LOGIN_DECAY_SECONDS`.
  - API terautentikasi: `API_RATE_PER_MINUTE` per user/IP.
  - Pencarian: `SEARCH_RATE_PER_MINUTE` per user/IP.
- Error validasi: HTTP 422 dengan `message` dan `errors`.
- Error auth: 401; otorisasi: 403; tidak ditemukan: 404.

## Health

### `GET /api/v1/health` (publik)
Alias: `GET /api/health`, `GET /health`.

Respons 200:

```json
{
  "status": "ok",
  "application": { "name": "PAO Semantic", "environment": "local", "laravel": "12.x", "php": "8.5.x" },
  "checks": {
    "database": { "status": "ok", "latency_ms": 1 },
    "fuseki": { "status": "reachable|unavailable|unconfigured", "latency_ms": 2 }
  },
  "timestamp": "2026-12-11T00:00:00+00:00"
}
```

`fuseki` unavailable tidak menjadikan keseluruhan error (pencarian dasar tetap jalan).

## Auth

### `POST /api/v1/auth/login` (publik, throttled)
Alias: `POST /api/auth/login`.

Body:

```json
{ "email": "operator@pao.test", "password": "password", "device_name": "optional" }
```

Respons 200:

```json
{
  "success": true,
  "message": "Login berhasil.",
  "data": {
    "token": "<plain-text-token>",
    "token_type": "Bearer",
    "expires_in_minutes": 1440,
    "user": { "id": 1, "name": "...", "email": "...", "roles": ["operator"], "created_at": "..." }
  }
}
```

### `GET /api/v1/auth/me` (auth)
Alias: `GET /api/auth/me`.

Respons 200:

```json
{ "success": true, "data": { "id": 1, "name": "...", "email": "...", "roles": ["operator"], "created_at": "..." } }
```

### `POST /api/v1/auth/logout` (auth)
Alias: `POST /api/auth/logout`. Mencabut token Sanctum saat ini.

```json
{ "success": true, "message": "Logout berhasil." }
```

### `GET /api/v1/user` (auth)
Mengembalikan objek user Laravel bawaan (kompatibilitas).

## Pencarian Warga

### `POST /api/v1/search/citizens` (auth, role: administrator/operator)
Alias: `POST /api/search/citizens`. Gate: `search-citizens`. Throttle: `search`.

Body (minimal 2 atribut):

```json
{
  "full_name": "Budi Santoso",
  "birth_date": "1990-05-17",
  "mother_name": "Siti Aminah",
  "identity_number": "3273...",
  "page": 1,
  "per_page": 15
}
```

Aturan:
- `full_name`, `mother_name`, `identity_number`: string opsional.
- `birth_date`: string tanggal valid (`Y-m-d`, `d/m/Y`, `d-m-Y`), dinormalisasi ke `Y-m-d`.
- Minimal 2 atribut terisi (jika kurang: 422 `errors.criteria`).
- `per_page` maksimum `SEARCH_MAX_PER_PAGE` (default 50).

Respons 200:

```json
{
  "success": true,
  "message": "Search completed",
  "data": {
    "match_status": "exact_match|strong_match|ambiguous_match|no_match",
    "semantic": { "status": "available|unavailable" },
    "criteria_count": 2,
    "candidates": [
      {
        "person_reference": "uuid",
        "full_name": "...",
        "birth_date": "1990-05-17",
        "gender_code": "MALE",
        "matched_attributes": ["full_name", "birth_date"],
        "match_score": 1.0,
        "documents": [
          {
            "document_reference": "uuid",
            "document_type": "KTP Elektronik",
            "category": "IDENTITY",
            "status": "Aktif",
            "source": "DUKCAPIL_SIMULASI",
            "last_updated": "2026-12-10T00:00:00+00:00"
          }
        ],
        "semantic": { "documents": [ { "documentReference": "...", "category": "...", "documentType": "...", "status": "...", "source": "...", "lastUpdated": "..." } ] }
      }
    ]
  },
  "meta": { "total": 1, "per_page": 15, "current_page": 1, "last_page": 1 }
}
```

Catatan:
- Nomor identitas mentah tidak pernah dikembalikan.
- Jika hasil ambigu, sistem tidak memilih kandidat otomatis.
- Semua pencarian diaudit (fingerprint HMAC, tanpa PII mentah).

## Dokumen

### `GET /api/v1/documents/{document}` (auth, role: administrator/operator)
Alias: `GET /api/documents/{document}`.

`{document}` dapat berupa `document_reference` (UUID) atau ID numerik.

Respons 200:

```json
{
  "success": true,
  "message": "Document retrieved",
  "data": {
    "document_reference": "uuid",
    "classification": { "code": "KTP_EL", "name": "KTP Elektronik", "category": "IDENTITY" },
    "status": { "code": "VALID", "name": "Aktif", "valid_from": "...", "valid_until": null, "recorded_at": "...", "is_current": true, "note": null },
    "provenance": { "source": { "code": "...", "name": "DUKCAPIL_SIMULASI" }, "institution": { "name": "...", "code": "..." }, "region": { "name": "...", "code": "..." } },
    "issued_at": "...",
    "expired_at": null,
    "last_updated": "...",
    "subjects": [ { "person_reference": "uuid", "subject_role": "OWNER" } ]
  }
}
```

Nomor dokumen sensitif tidak pernah dikembalikan.

### `GET /api/v1/documents/{document}/history` (auth, role: administrator/operator)
Alias: `GET /api/documents/{document}/history`.

Respons 200 berisi `history[]` dengan status, periode berlaku, `recorded_at`, sumber, dan catatan.

## Admin

### `GET /api/v1/admin/users` (auth, role: administrator)

Parameter: `per_page` (1-100).

Respons: Laravel paginated resource berisi `id`, `name`, `email`, `roles[]`, `created_at`.

## Contoh cURL

```bash
# login
TOKEN=$(curl -s http://127.0.0.1:8000/api/v1/auth/login \
  -H 'Accept: application/json' \
  -d email=operator@pao.test -d password=password -d device_name=cli \
  | php -r 'echo json_decode(stream_get_contents(STDIN))->data->token;')

# search
curl -s http://127.0.0.1:8000/api/v1/search/citizens \
  -H 'Accept: application/json' -H "Authorization: Bearer $TOKEN" \
  -d full_name='Budi Santoso' -d birth_date='1990-05-17'

# logout
curl -s -X POST http://127.0.0.1:8000/api/v1/auth/logout \
  -H 'Accept: application/json' -H "Authorization: Bearer $TOKEN"
```
