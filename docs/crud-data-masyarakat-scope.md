# Cakupan CRUD Data Masyarakat (PAO Semantic)

Dokumen ini menetapkan cakupan pengelolaan data masyarakat agar pengembangan CRUD tidak melebar tanpa kontrol domain.

## 1. Entitas Master (Prioritas CRUD)
- **Person (Penduduk)**: data inti penduduk (nama, tanggal lahir, jenis kelamin, wilayah lahir, referensi pseudonim). **CRUD aktif** (admin web).
- **Identity (Identitas kependudukan)**: NIK/KK/passport sebagai atribut sensitif milik Person. Dikelola melalui form Person (buat/ganti), bukan resource publik mandiri.
- **AdministrativeRegion**: data referensi wilayah; dikelola sebagai master referensi (bukan CRUD masyarakat harian).

## 2. Entitas Relasional (CRUD Terpisah/Fase Lanjut)
- **Family / FamilyMembership**: relasi keluarga/anggota keluarga.
- **PersonRelationship**: relasi ayah/ibu/relasi antarpenduduk.
- **Document / DocumentSubject / DocumentStatusHistory**: dokumen kependudukan dan riwayat status.
- **DataSource / GovernmentInstitution**: sumber data dan instansi penerbit.

## 3. Batasan Keamanan & Semantik
- PostgreSQL adalah source of truth; RDF/Fuseki adalah proyeksi semantik.
- Jangan simpan/ekspos PII mentah di RDF, log, atau respons publik; gunakan `person_reference` (pseudonim) dan masker/hash/enkripsi.
- Perubahan Person memicu sinkronisasi RDF delta per resource (idempotent); kegagalan sinkron tidak membatalkan simpan operasional tetapi harus tercatat untuk retry.
- Delete Person diblokir bila masih ada relasi domain (integritas referensial).

## 4. Hak Akses Minimum
- `persons.view`: melihat daftar/detail penduduk.
- `persons.create`: menambah penduduk.
- `persons.update`: mengubah penduduk.
- `persons.delete`: menghapus penduduk (dengan kontrol integritas).
- Super admin tetap memiliki akses penuh.
