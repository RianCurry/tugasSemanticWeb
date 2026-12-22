# 03 — Pengujian Deployment Online

## Status
**Belum dieksekusi terhadap URL publik** pada audit ini karena deployment publik belum dilakukan (tidak ada akun/URL Render+Neon yang dikonfigurasi dari environment ini).

## Pengujian Lokal yang Sudah Dijalankan
| Pengujian | Hasil | Bukti |
|---|---|---|
| `php artisan test --testsuite=Unit` | PASS (12 tests, 16 assertions) | Output terminal lokal 2026-12-20 |
| `php -l` file deployment-critical yang diubah | PASS | `bootstrap/app.php` lulus syntax check |

## Pengujian yang Harus Dijalankan Setelah URL Publik Ada
| No. | Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|
| 1 | GET `/` | 200, landing tampil | Pending |
| 2 | GET `/login` | 200, form login tampil | Pending |
| 3 | Login user valid | Redirect dashboard | Pending |
| 4 | Dashboard sesuai role | Konten sesuai role | Pending |
| 5 | Pencarian warga | Hasil sesuai data sintetis | Pending |
| 6 | Detail warga | Data tampil | Pending |
| 7 | Detail dokumen | Data tampil | Pending |
| 8 | Riwayat dokumen | Riwayat tampil | Pending |
| 9 | Sumber data | Tampil | Pending |
| 10 | Status sistem | DB/Fuseki status sesuai kondisi nyata | Pending |
| 11 | Administrasi pengguna | Hanya role berizin | Pending |
| 12 | Audit log | Tercatat | Pending |
| 13 | Metadata ontologi | Tampil | Pending |
| 14 | Endpoint Fuseki | Hanya sesuai kebijakan (tidak publik terbuka) | Pending |
| 15 | Query SPARQL | Berhasil jika Fuseki aktif | Pending |
| 16 | Validasi SHACL | Berhasil sesuai tool/config | Pending |
| 17 | Authorization | User tanpa izin ditolak (403/redirect) | Pending |
| 18 | Responsivitas | Layak di mobile | Pending |

## Bukti yang Harus Diisi Setelah Deploy
- URL publik.
- Screenshot halaman utama/login/dashboard/status.
- Output `/health`.
- Hasil test deployment.
- Catatan cold start Render/Neon.
