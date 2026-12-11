# PHASE 05 — Citizen & Family Modules

**Status:** DONE
**Tanggal:** 2026-12-10
**Cakupan:** service domain warga, identitas terlindungi, keanggotaan keluarga historis,
relasi kekerabatan historis, seeder sintetis, dan pengujian.

---

## 1. Tujuan

Menyediakan lapisan domain untuk mengelola data warga dan keluarga tanpa mengekspos PII,
serta menegakkan aturan relasi kekerabatan yang konsisten dengan skema database dan ontologi.

Deliverable utama:

1. Enum domain `RelationshipType` dan `MembershipRole`.
2. `RelationshipService` — relasi historis MOTHER/FATHER/CHILD/SPOUSE, anti-self-relation,
   anti-duplikasi ibu/ayah aktif.
3. `CitizenService` — pembuatan warga + identitas terenkripsi, profil dengan identitas ter-mask.
4. `FamilyService` — keanggotaan keluarga historis dengan `valid_from`/`valid_until`.
5. Factory + `SyntheticDataSeeder` yang membentuk keluarga dan relasi orang tua/anak.
6. Feature test untuk warga, keluarga, dan relasi.

---

## 2. Enum Domain

`app/Enums/RelationshipType.php`

| Case | Nilai | Keterangan |
| --- | --- | --- |
| `Mother` | `MOTHER` | Relasi ibu |
| `Father` | `FATHER` | Relasi ayah |
| `Child` | `CHILD` | Relasi anak |
| `Spouse` | `SPOUSE` | Relasi pasangan |

Helper: `isParent()` dan `parents()` (MOTHER + FATHER).

`app/Enums/MembershipRole.php`

| Case | Nilai |
| --- | --- |
| `Head` | `HEAD` |
| `Spouse` | `SPOUSE` |
| `Child` | `CHILD` |
| `Dependent` | `DEPENDENT` |

Pelanggaran aturan domain dilempar sebagai `App\Exceptions\DomainRuleException`
(pesan berbahasa Indonesia, aman ditampilkan ke pengguna).

---

## 3. RelationshipService

`app/Services/Citizen/RelationshipService.php`

| Method | Perilaku |
| --- | --- |
| `relate($person, $related, $type, $from, $until)` | Membuat relasi; menolak self-relation, rentang tanggal tidak valid, dan duplikasi ibu/ayah aktif. |
| `assignParent($child, $parent, $type, $from)` | Menetapkan ibu/ayah; bila sudah ada relasi aktif yang berbeda, relasi lama ditutup (`valid_until = tanggal baru − 1 hari`) lalu relasi baru dibuat dalam transaksi. Bila relasi aktif sudah menunjuk orang yang sama, dikembalikan tanpa duplikasi. |
| `end($relationship, $until)` | Menutup relasi secara historis; tanggal akhir tidak boleh sebelum tanggal mulai. |
| `activeRelationship($person, $type, $asOf)` | Mengambil relasi aktif pada tanggal tertentu (null = hari ini). |
| `parents($person, $asOf)` | Mengambil relasi ibu/ayah aktif beserta data orang tuanya. |

Aturan ganda juga dijaga di level database:

- `person_relationships_no_self_check` — `person_id <> related_person_id`.
- `person_relationships_one_open_mother` / `..._one_open_father` — partial unique index
  untuk relasi MOTHER/FATHER dengan `valid_until IS NULL`.
- `person_relationships_valid_range_check` — `valid_until >= valid_from`.

Scope Eloquent `PersonRelationship::active($asOf)` dan `ofType($type)` dipakai ulang oleh
service dan pengujian.

---

## 4. CitizenService

`app/Services/Citizen/CitizenService.php`

- `create($attributes, $identity)` — membuat warga (UUID `person_reference` dibuat bila tidak
  diberikan) beserta identitas dalam satu transaksi. Nama lengkap wajib.
- `addIdentity(...)` — mengenkripsi nomor identitas dengan `PiiProtector` (`Crypt`), menyimpan
  fingerprint HMAC-SHA256 unik, dan menolak nomor duplikat (`23505` ditangani sebagai
  `DomainRuleException`).
- `profile($person)` — mengembalikan data profil dengan nomor identitas **ter-mask**
  (empat digit terakhir saja) serta nama ibu/ayah dari relasi aktif.
- `findByReference($reference)` — pencarian berdasarkan `person_reference`.
- `mask($encrypted)` — dekripsi lalu mask; kegagalan dekripsi menghasilkan `********`.

Plaintext nomor identitas tidak pernah disimpan dan tidak pernah muncul pada output profil.

---

## 5. FamilyService

`app/Services/Citizen/FamilyService.php`

| Method | Perilaku |
| --- | --- |
| `create($attributes)` | Membuat keluarga dengan `family_reference` unik. |
| `addMember($family, $person, $role, $from, $closePrevious)` | Menambah anggota; menolak duplikasi `family_id + person_id + valid_from`; secara default menutup keanggotaan aktif lain milik orang tersebut agar satu orang hanya punya satu keluarga aktif. |
| `end($membership, $until)` | Menutup keanggotaan secara historis. |
| `membershipsAsOf($family, $asOf)` | Anggota keluarga pada tanggal tertentu. |
| `currentMembers($family)` | Anggota aktif saat ini. |
| `headOfFamily($family, $asOf)` | Kepala keluarga aktif. |
| `activeMembershipOf($person, $asOf)` | Keluarga aktif seorang warga pada tanggal tertentu. |

Scope `FamilyMembership::active($asOf)` menangani inklusi `valid_from`/`valid_until` secara inklusif.

---

## 6. Seeder Sintetis

`database/seeders/SyntheticDataSeeder.php` sekarang membentuk:

- 8 warga dengan identitas terenkripsi (tetap sintetis).
- 3 keluarga (HEAD + SPOUSE) beserta dokumen KTP dan riwayat status.
- Relasi `SPOUSE` untuk setiap pasangan kepala keluarga.
- 2 anak pada keluarga pertama dengan keanggotaan `CHILD` dan relasi `MOTHER`/`FATHER`.
- Mapping RDF untuk seluruh warga.

Seeder bersifat idempotent: bila sudah ada `persons`, proses dilewati.

---

## 7. Pengujian

| Berkas | Fokus |
| --- | --- |
| `tests/Feature/CitizenServiceTest.php` | Enkripsi/fingerprint identitas, mask profil, duplikasi identitas, nama wajib, pencarian referensi, nama orang tua pada profil. |
| `tests/Feature/RelationshipServiceTest.php` | Anti self-relation, pencatatan ibu/ayah, penolakan duplikasi ibu aktif, penutupan relasi lama saat penggantian, histori `as-of`, validasi rentang tanggal, constraint DB. |
| `tests/Feature/FamilyServiceTest.php` | Pembuatan keluarga, peran anggota, keanggotaan historis saat pindah keluarga, duplikasi tanggal, penutupan keanggotaan, filter tanggal. |

Acceptance PHASE 5 terpenuhi:

- **Pencarian nama ibu via relasi** — `RelationshipService::parents()` dan
  `CitizenService::profile()` mengembalikan nama ibu dari relasi aktif
  (diuji pada `CitizenServiceTest`).
- **Anti-self-relation & anti-duplikasi ibu/ayah aktif** — ditegakkan di service dan
  database (diuji pada `RelationshipServiceTest` dan `DatabaseSchemaTest`).

---

## 8. Verifikasi

```bash
php artisan test
vendor/bin/pint --test app database tests routes bootstrap/app.php
```

Hasil: seluruh feature test PHASE 5 lulus dan Pint tidak menemukan pelanggaran gaya.
