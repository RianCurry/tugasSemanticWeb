# 12 — Troubleshooting

## DB connection failed
- Cek `DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD`.
- Pastikan `DB_SSLMODE=require` untuk Neon.
- Cek apakah Neon compute suspended (cold start) dan coba ulang.

## Migrasi gagal
- Cek log deploy.
- Jalankan manual: `php artisan migrate --force`.
- Pastikan ekstensi `pdo_pgsql/pgsql` ada di image.

## 500 / APP_KEY missing
- Set `APP_KEY` (format `base64:...`).
- Pastikan `APP_DEBUG=false` di produksi.

## CSS/JS tidak tampil
- Pastikan build Vite berjalan saat image build (`public/build/manifest.json`).
- Cek `APP_URL` HTTPS.

## Login/session tidak stabil
- Pastikan tabel `sessions` ada (migrasi).
- Set `SESSION_SECURE_COOKIE=true`, `TRUSTED_PROXIES=*`.
- Pastikan APP_URL sesuai domain HTTPS.

## Fuseki unavailable
- Normal jika `FUSEKI_BASE_URL` kosong/tidak dijangkau.
- Cek URL, auth, firewall, dataset path.
- Jangan anggap fitur semantik aktif hanya karena UI tampil.

## Cold start lambat
- Render free sleep setelah idle; request pertama bisa 30-60 detik.
- Neon scale-to-zero juga menambah latency awal.

## Permission storage/cache
- Pastikan `storage/` dan `bootstrap/cache/` writable oleh web user (Dockerfile sudah chown).
