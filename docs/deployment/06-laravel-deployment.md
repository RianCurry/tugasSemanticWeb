# 06 — Deployment Laravel Tanpa Docker (Mudah)

## Opsi Mudah: Render Native Runtime
### Build Command
```bash
./scripts/deploy-build.sh
```

### Start Command
```bash
php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT
```

> Catatan: `php artisan serve` bukan server produksi ideal, tapi paling mudah untuk demo gratis. Untuk produksi serius gunakan Nginx+PHP-FPM (Docker).

## Env Vars Minimal
Lihat `09-environment-variables.md`. Wajib:
- `APP_KEY`, `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`
- `DB_*` (Neon) + `DB_SSLMODE=require`
- `PII_HMAC_KEY`
- `SESSION_SECURE_COOKIE=true`, `TRUSTED_PROXIES=*`

## Setelah Deploy
```bash
php artisan migrate:status
php artisan pao:bootstrap-admin --name=... --email=... --password=...
```
(Jalankan via shell hosting yang aman; jangan simpan password admin di repo.)

## Jika Ingin Tetap Docker
Artefak Docker tetap tersedia (`Dockerfile`, `docker/*`, `render.yaml`) sebagai opsi alternatif.
