# 09 — Environment Variables

Gunakan nilai nyata hanya di dashboard hosting/secret manager. Jangan commit secret.

| Variable | Kegunaan | Contoh/Arahan |
|---|---|---|
| APP_NAME | Nama aplikasi | `PAO Semantic` |
| APP_ENV | Lingkungan | `production` |
| APP_DEBUG | Debug | `false` |
| APP_KEY | Kunci Laravel | `php artisan key:generate --show` (set di hosting) |
| APP_URL | URL publik | `https://<app>.onrender.com` |
| LOG_CHANNEL | Channel log | `stderr` (container) |
| LOG_LEVEL | Level log | `warning` |
| DB_CONNECTION | Driver DB | `pgsql` |
| DB_HOST | Host PostgreSQL | host Neon |
| DB_PORT | Port PostgreSQL | `5432` |
| DB_DATABASE | Nama DB | dari Neon |
| DB_USERNAME | User DB | dari Neon |
| DB_PASSWORD | Password DB | secret hosting |
| DB_SSLMODE | SSL PostgreSQL | `require` |
| SESSION_DRIVER | Session | `database` |
| SESSION_SECURE_COOKIE | Cookie HTTPS | `true` |
| CACHE_STORE | Cache | `database` |
| QUEUE_CONNECTION | Queue | `database` |
| TRUSTED_PROXIES | Proxy hosting | `*` (Render) atau daftar IP |
| PII_HMAC_KEY | HMAC fingerprint PII | secret random panjang (hex/base64) |
| FUSEKI_BASE_URL | URL Fuseki internal | kosongkan jika tidak ada |
| FUSEKI_DATASET | Dataset | `pao` |
| FUSEKI_QUERY_PATH | Query path | `/query` |
| FUSEKI_UPDATE_PATH | Update path | `/update` |
| FUSEKI_USERNAME | Auth Fuseki | secret (opsional) |
| FUSEKI_PASSWORD | Auth Fuseki | secret (opsional) |
| FUSEKI_TIMEOUT | Timeout detik | `5` |
| SANCTUM_TOKEN_EXPIRATION | Expiry token menit | `1440` |
| AUTH_LOGIN_MAX_ATTEMPTS | Limit login | `5` |
| SEARCH_RATE_PER_MINUTE | Limit search | `30` |
| RUN_MIGRATIONS | Migrasi saat start | `true` (awal) / `false` (manual) |
| SEED_REFERENCE | Seed referensi saat start | `false` (default) |
| PAO_ADMIN_NAME | Bootstrap admin (opsional) | set sementara saat bootstrap aman |
| PAO_ADMIN_EMAIL | Bootstrap admin | set sementara |
| PAO_ADMIN_PASSWORD | Bootstrap admin | secret sementara; hapus setelah dipakai |

## Catatan
- `APP_KEY` dan `PII_HMAC_KEY` harus berbeda.
- Jangan set `PAO_DEMO_PASSWORD` di produksi publik.
- Jangan isi variable yang tidak dipakai.
