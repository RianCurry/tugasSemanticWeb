# 07 — Setup PostgreSQL (Neon Free)

## Mengapa Neon
- Free tier persisten (batas 1GB/project, 100 CU-hours/project/bulan, scale-to-zero 5 menit).
- Cocok untuk demo akademik; bukan SLA produksi pemerintahan.

## Langkah
1. Buat akun Neon (manual oleh pengguna).
2. Buat project + database + role.
3. Ambil connection string/parameter dari dashboard Neon.
4. Set env vars di Render:
   - `DB_CONNECTION=pgsql`
   - `DB_HOST=<neon-host>`
   - `DB_PORT=5432`
   - `DB_DATABASE=<db>`
   - `DB_USERNAME=<user>`
   - `DB_PASSWORD=<password>`
   - `DB_SSLMODE=require`
5. Deploy Laravel; migrasi berjalan otomatis (`RUN_MIGRATIONS=true`).

## Verifikasi
```bash
php artisan migrate:status
php artisan tinker --execute='DB::select("select 1");'
```
Atau cek `/health` dan `/status`.

## Data Demo (Sintetis)
Jalankan hanya data sintetis/referensi:
```bash
php artisan db:seed --class=Database\\Seeders\\RoleSeeder --force
php artisan db:seed --class=Database\\Seeders\\ReferenceDataSeeder --force
# opsional demo lokal/testing: SyntheticDataSeeder (pastikan tidak ada data nyata)
```
Jangan impor dump produksi/data pribadi.

## Backup / Restore
Neon free memiliki keterbatasan backup/restore point (lihat plan). Untuk cadangan manual:
```bash
pg_dump --no-owner --no-privileges --format=custom "$DATABASE_URL" > backup.dump
pg_restore --no-owner --no-privileges --dbname="$DATABASE_URL" backup.dump
```
Simpan backup di lokasi aman, terenkripsi, tanpa commit ke Git.

## Batasan
- Scale-to-zero: koneksi pertama bisa lambat.
- 1GB storage/project.
- Jika compute/egress habis, compute bisa suspend sampai periode berikutnya.
