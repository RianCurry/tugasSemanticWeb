# Ringkasan Pengujian BlackBox

| Metrik | Jumlah |
|---|---:|
| Jumlah skenario terdaftar | 20 kode (BB-01 s.d. BB-20) |
| Baris eksekusi aktual | 23 (BB-19 dijalankan pada 4 endpoint) |
| Berhasil | 23 |
| Gagal | 0 |
| Tidak Dapat Diuji | 0 |
| Fitur Tidak Tersedia | 0 |
| Skenario benar-benar dijalankan (penyebut) | 23 |

Persentase keberhasilan = (23 / 23) × 100% = **100%**.

## Catatan Perhitungan

- BB-19 dihitung sebagai empat eksekusi nyata karena menguji empat endpoint administrasi yang berbeda.
- Semua skenario dijalankan; tidak ada skenario yang dimasukkan ke kategori Tidak Dapat Diuji atau Tidak Tersedia pada siklus akhir pengujian.
- Persentase hanya menghitung skenario yang benar-benar dijalankan.

## Temuan

- Tidak ada kegagalan fungsional pada skenario yang diuji.
- BB-09 dan BB-10 memvalidasi bahwa format tanggal dan atribut identitas dilarang ditangani oleh aplikasi.
- BB-17 menunjukkan aplikasi tetap merespons HTTP 200 saat Fuseki tidak tersedia dan menampilkan status "Tidak tersedia".
- BB-14/BB-15 perlu dijalankan dengan akun ber-role `operator` atau `administrator`; akun `super_admin` saja tidak memenuhi `DocumentPolicy` (bukan bug pada alur pengujian, tetapi catatan hak akses).
