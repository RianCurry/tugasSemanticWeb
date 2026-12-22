# 08 — Deployment Apache Jena Fuseki

## Posisi Arsitektur
Fuseki adalah komponen semantik PAO Semantic (RDF/OWL/SPARQL). Laravel mengakses Fuseki secara internal melalui `FUSEKI_*` config; endpoint Fuseki **tidak boleh dipublikasikan terbuka**.

## Kendala Hosting Gratis
- Fuseki (Java) butuh RAM dan penyimpanan dataset (TDB2).
- Render free: filesystem ephemeral, no persistent disk, sleep/restart => data TDB2 dapat hilang.
- Akibatnya: **Fuseki persisten gratis tidak realistis** pada free tier umum.

## Opsi yang Disiapkan
### Opsi A — Tanpa Fuseki publik (direkomendasikan)
- Jangan set `FUSEKI_BASE_URL` (atau set ke kosong/tidak dapat dijangkau).
- Laravel tetap online; `/status` menampilkan Fuseki belum dikonfigurasi/tidak tersedia.
- Fitur berbasis PostgreSQL tetap berjalan.
- Validasi ontologi/reasoner tetap bisa dijalankan lokal via `tools/validation` dan `tools/reasoner`.

### Opsi B — Fuseki demo container (non-persisten)
Artefak: `docker/fuseki.Dockerfile` (image demo, in-memory/update).
Langkah uji lokal:
```bash
docker build -f docker/fuseki.Dockerfile -t pao-fuseki:demo .
docker run --rm -p 3030:3030 pao-fuseki:demo
curl http://127.0.0.1:3030/$/ping
```
Jika di-host publik sementara:
- wajib auth/proxy, jangan expose tanpa kontrol;
- anggap data tidak persisten;
- set `FUSEKI_BASE_URL` Laravel ke URL internal/private yang aman.

## Konfigurasi Laravel
```dotenv
FUSEKI_BASE_URL=https://<fuseki-internal-or-private>
FUSEKI_DATASET=pao
FUSEKI_QUERY_PATH=/query
FUSEKI_UPDATE_PATH=/update
FUSEKI_USERNAME=<jika ada>
FUSEKI_PASSWORD=<jika ada>
FUSEKI_TIMEOUT=5
```

## Load Data RDF
Untuk mode lokal/self-host:
```bash
./tools/fuseki/run.sh start
php artisan pao:rdf:publish
php artisan pao:rdf:verify
```
Untuk demo container in-memory, data harus dimuat ulang setelah restart.

## Keamanan
- Jangan buka endpoint update SPARQL ke publik.
- Gunakan network private / basic auth / reverse proxy allowlist.
- Jangan menyimpan data kependudukan asli di graph demo publik.
