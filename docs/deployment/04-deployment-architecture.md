# 04 — Arsitektur Deployment (Mudah / Tanpa Docker)

## Opsi Mudah (Direkomendasikan)
```mermaid
flowchart LR
    U[User/Browser] -->|HTTPS| R[Render Web Service\nLaravel PHP Native\nBuild: scripts/deploy-build.sh]
    R -->|SSL pgsql| N[(Neon PostgreSQL\nFree)]
    R -. optional .-> F[(Fuseki opsional/self-host)]
    GH[GitHub Repo] -->|deploy| R
```

### Alur
1. User akses URL Render (HTTPS).
2. Laravel melayani web/API.
3. Laravel pakai Neon PostgreSQL sebagai source of truth.
4. Fuseki opsional; jika tidak dikonfigurasi, status ditampilkan jujur di `/status`.

## Kenapa Tanpa Docker
- Setup lebih sedikit (tanpa Dockerfile build image).
- Cukup set Build Command + Start Command di Render.

## Tradeoff
- `php artisan serve` sederhana tapi bukan setup produksi penuh.
- Untuk hardening produksi nanti bisa pindah ke Docker/Nginx+PHP-FPM.
