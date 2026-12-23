# Konfigurasi Fuseki Testing

Instance Fuseki pengujian sengaja dipisahkan dari produksi.

## Lokasi dan env

| Item | Produksi | Pengujian |
|---|---|---|
| Port | 3030 | 3031 |
| Dataset | `pao` | `pao_test` |
| TDB2 | `storage/fuseki/pao` | `storage/fuseki-testing/pao_test` |
| PID | `storage/fuseki/fuseki.pid` | `storage/fuseki-testing/fuseki.pid` |
| Log | `storage/logs/fuseki.log` | `storage/logs/fuseki-testing.log` |

Launcher: `./tools/fuseki/run-testing.sh start|stop|status`.

`tools/fuseki/run-testing.sh:22` menetapkan TDB2 pengujian sebagai default. `tools/fuseki/run-testing.sh:31` secara eksplisit menolak bila `FUSEKI_DATA` diarahkan ke `storage/fuseki/pao`.

Env yang dipakai PHPUnit (`phpunit.xml:32-37`):

- `FUSEKI_BASE_URL=http://127.0.0.1:3031`
- `FUSEKI_DATASET=pao_test`
- `FUSEKI_QUERY_PATH=/query`
- `FUSEKI_UPDATE_PATH=/update`
- `FUSEKI_TIMEOUT=3`
- `PII_HMAC_KEY=phpunit-testing-only-key`

## Bukti operasional

- `curl http://127.0.0.1:3031/$/ping` → `HTTP 200`.
- `curl http://127.0.0.1:3030/$/ping` → koneksi gagal/000; produksi tidak dinyalakan.
- `fuseki-smoke.txt`: PUT 87 triple, SELECT count 87, `person-family.rq` menghasilkan 3 baris.
- `document-summary.rq` pada smoke awal menghasilkan 0 baris karena graph saat itu hanya berisi `synthetic-individuals.ttl`, bukan TBox lengkap. Setelah `pao:semantic-sync --verify`, enrichment memakai graf yang sudah berisi TBox + ABox dari database uji.

## Sync data uji

Perintah yang dijalankan:

```bash
DB_DATABASE=pao_test APP_ENV=testing \
FUSEKI_BASE_URL=http://127.0.0.1:3031 FUSEKI_DATASET=pao_test \
php artisan pao:semantic-sync --verify
```

Hasil pada `semantic-sync-testing.txt`:

- Graf semantik diperbarui: 38383 byte, 9 mapping baru.
- PostgreSQL: 8 warga, 3 keluarga, 6 dokumen.
- Fuseki available: 8 warga, 3 keluarga, 6 dokumen.

## Catatan urutan pengujian

`RefreshDatabase` pada suite PHPUnit mengosongkan `pao_test`. Oleh karena itu, sebelum black box dijalankan, ulangi:

```bash
DB_DATABASE=pao_test APP_ENV=testing php artisan db:seed --force --no-interaction
DB_DATABASE=pao_test APP_ENV=testing php artisan cache:clear
DB_DATABASE=pao_test APP_ENV=testing \
FUSEKI_BASE_URL=http://127.0.0.1:3031 FUSEKI_DATASET=pao_test \
php artisan pao:semantic-sync --verify
bash tools/testing/blackbox-audit.sh
```

Cache dibersihkan karena rate limiter Laravel memakai cache store database dan dapat menyisakan hit dari percobaan login sebelumnya.
