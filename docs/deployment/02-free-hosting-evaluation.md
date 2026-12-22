# 02 — Evaluasi Hosting Gratis (Riset 2026-12-20)

## Metodologi
Evaluasi berbasis dokumentasi resmi penyedia (diambil via web search/fetch pada 2026-12-20). Harga/batas free tier dapat berubah; verifikasi ulang di dashboard saat deploy.

## Tabel Perbandingan

| Komponen | Penyedia | Paket | Batasan Gratis (ringkas, sumber resmi) | Kesesuaian untuk PAO Semantic |
|---|---|---|---|---|
| Laravel (web) | Render (Web Service Docker) | Free | 512 MB RAM/0.1 CPU (pricing page), sleep setelah 15 menit idle, spin-up ~1 menit; filesystem ephemeral; 750 instance-hours/bulan/workspace; no persistent disk/shell/one-off jobs pada free; free service bisa restart sewaktu-waktu. (Render Free docs/pricing) | **Cocok untuk demo** Laravel+Blade. Perlu Dockerfile production; cold start dan RAM 512MB jadi risiko. |
| PostgreSQL | Neon | Free | $0; 100 projects, 1 GB storage/project (20 GB total), 10 branches/project; 100 CU-hours/project/bulan; autoscale sampai 2 CU; scale-to-zero setelah 5 menit (tidak bisa dimatikan); 5 GB egress/project/bulan; restore history 6 jam. (Neon plans docs, 2026-12-19) | **Paling cocok** untuk PostgreSQL gratis persisten jangka pendek/akademik. Perlu SSL dan batas storage/compute diperhatikan. |
| PostgreSQL | Render Postgres | Free | 1 DB free/workspace, 1 GB, **expire 30 hari** setelah dibuat (+14 hari grace lalu dihapus), no backup, no connection pooling, bisa restart/maintenance. (Render Free docs) | Kurang cocok untuk demo >30 hari; risiko kehilangan DB. |
| PostgreSQL | Supabase | Free (tidak di-fetch langsung; perlu verifikasi dashboard) | Umumnya free Postgres dengan batas ukuran/pausing project (berubah). | Alternatif, tapi harus diverifikasi saat deploy. |
| Fuseki (SPARQL) | Render Web Service Docker | Free | Bisa run container, tapi **tanpa persistent disk** dan filesystem ephemeral; sleep/restart => data TDB2 hilang. No shell. | **Tidak cocok untuk Fuseki persisten**. Hanya mungkin demo stateless dengan reload dataset tiap start (berisiko/rumit). |
| Fuseki (SPARQL) | Self-hosted/VPS berbayar | N/A | Butuh biaya | Paling stabil, tapi bukan Rp0. |
| Fuseki (SPARQL) | Layanan container free lain (Fly.io/railway/koyeb/dll) | Berubah | Batas free/credit sering berubah; banyak butuh kartu kredit/persistent volume berbayar. | Harus diverifikasi real-time; tidak diasumsikan gratis. |

## Sumber Resmi
- Render Free: https://render.com/docs/free (diakses 2026-12-20)
- Render Pricing: https://render.com/pricing
- Render Docker hosting: https://render.com/hosting/docker
- Render Persistent Disks: https://render.com/docs/disks
- Neon plans: https://neon.com/docs/introduction/plans (Last updated Dec 19, 2026)
- Neon Free limits FAQ: https://neon.com/faqs/free-plan-limits-and-quotas
- Apache Jena Fuseki: https://jena.apache.org/documentation/fuseki2/fuseki-main.html / fuseki-docker

## Rekomendasi Kombinasi Rp0 (Realistis)
### Opsi A (direkomendasikan untuk demo akademik)
- Laravel: Render Web Service (Docker, Free)
- PostgreSQL: Neon Free
- Fuseki: **tidak di-host persisten gratis**; jalankan mode degradasi jujur (Laravel+Postgres online, status Fuseki "tidak tersedia/belum dikonfigurasi" bila endpoint tidak diset). Fitur semantik tetap ada di kode dan dapat diuji lokal/self-host.

Alasan: memenuhi "bisa diakses online" untuk aplikasi utama tanpa biaya. Fuseki butuh storage persisten/JVM; free web containers umumnya ephemeral.

### Opsi B (semantik aktif, tetapi tidak persisten)
- Laravel: Render Free
- PostgreSQL: Neon Free
- Fuseki: Render Free Docker terpisah, dataset di-load saat start dari file di image/repo (read-only demo)

Risiko: data graph tidak persisten, sleep/cold start ganda, RAM 512MB mungkin sempit untuk JVM+Fuseki, endpoint harus diamankan (jangan publik terbuka). Hanya untuk demo terbatas.

### Opsi C (bukan hosting publik penuh)
- Laravel+Postgres+Fuseki via docker-compose di mesin lokal/demo; expose via tunnel sementara.

Risiko: tidak stabil/permanen, bukan deployment hosting publik standar.

## Keputusan
- Pilih **Opsi A** sebagai target deployment gratis yang jujur dan aman.
- Siapkan juga artefak Docker untuk **Opsi B** (Fuseki container demo read-only) agar bisa dicoba jika resource cukup, tetapi jangan klaim persisten.
- Semua status komponen harus ditampilkan sesuai kondisi aktual (`/status`, `/health`).
