# 11 — Maintenance & Backup

## Backup PostgreSQL
```bash
pg_dump --no-owner --no-privileges --format=custom "$DATABASE_URL" > pao-$(date +%F).dump
```
Restore:
```bash
pg_restore --clean --if-exists --no-owner --no-privileges --dbname="$DATABASE_URL" pao-YYYY-MM-DD.dump
```

## Backup Fuseki (jika self-hosted persisten)
- Backup folder TDB2 dataset saat service berhenti.
- Ekspor graph via SPARQL Graph Store Protocol / endpoint admin internal.
- Simpan file RDF/Turtle hasil publish (`php artisan pao:rdf:publish` menghasilkan payload build; untuk ekspor gunakan prosedur Fuseki).

## Update Aplikasi
1. Ubah kode di branch kerja.
2. Jalankan test lokal.
3. Push ke GitHub.
4. Render redeploy otomatis/manual.
5. Verifikasi `/health`, `/status`, login, pencarian.

## Migrasi
- Default entrypoint menjalankan `php artisan migrate --force`.
- Untuk rilis sensitif: set `RUN_MIGRATIONS=false`, backup DB, jalankan migrasi manual, lalu verifikasi.

## Monitoring
- Cek `/health` (JSON) dan `/status` (UI).
- Pantau log Render.
- Pantau penggunaan Neon (CU-hours/storage/egress).

## Batasan Free Tier
- Render free: sleep 15 menit idle, cold start, 512MB RAM, no persistent disk, bisa restart.
- Neon free: 1GB/project, 100 CU-hours/project/bulan, 5GB egress/project/bulan, scale-to-zero.
- Render Postgres free: expire 30 hari (+ grace 14 hari) jika dipakai.
- Fuseki free container: data tidak persisten.
