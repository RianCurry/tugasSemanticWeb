# **PRODUCT REQUIREMENTS DOCUMENT (PRD)**

# **PERANCANGAN SEMANTIC WEB INFORMASI LAYANAN ADMINISTRASI KEPENDUDUKAN BERBASIS ONTOLOGI**

**Versi:** 1.0  
**Status:** Draft – Product Specification  
**Framework Backend:** Laravel  
**Database:** PostgreSQL  
**Ontology:** OWL 2 DL  
**Semantic Technology:** RDF, SPARQL, SHACL

---

# **1\. EXECUTIVE SUMMARY**

## **1.1 Latar Belakang**

Informasi administrasi kependudukan merupakan salah satu informasi penting yang berkaitan dengan identitas, hubungan keluarga, wilayah administratif, dan dokumen kependudukan seseorang.

Pada umumnya, sistem informasi konvensional melakukan pencarian berdasarkan atribut tertentu yang telah ditentukan. Pendekatan tersebut memiliki keterbatasan dalam merepresentasikan hubungan antarentitas dan memahami keterkaitan informasi yang berasal dari berbagai sumber data.

Semantic Web menawarkan pendekatan untuk mengatasi keterbatasan tersebut melalui representasi pengetahuan menggunakan ontologi. Dengan ontologi, informasi tidak hanya disimpan sebagai kumpulan atribut, tetapi juga direpresentasikan melalui hubungan semantik antarentitas.

Berdasarkan kebutuhan tersebut, dikembangkan sebuah sistem informasi administrasi kependudukan berbasis Semantic Web yang memungkinkan pencarian informasi warga menggunakan minimal dua atribut identitas yang diketahui.

Sistem berorientasi pada pencarian informasi administrasi kependudukan, bukan pada pelayanan pendaftaran, pengajuan, perubahan, maupun penerbitan dokumen.

## **1.2 Deskripsi Produk**

Produk merupakan aplikasi web pencarian informasi administrasi kependudukan yang menggunakan pendekatan Ontology-Based Information Retrieval.

Pengguna dapat melakukan pencarian dengan memasukkan beberapa atribut identitas, seperti:

* Nama lengkap.  
* Tanggal lahir.  
* Nama ibu kandung.  
* Informasi identitas lain yang diizinkan.

Sistem kemudian melakukan normalisasi, pencocokan data, dan pemanfaatan relasi ontologi untuk mengidentifikasi informasi yang relevan.

Hasil pencarian dapat berupa informasi keberadaan dokumen, jenis dokumen, status yang tercatat, waktu pembaruan, serta sumber informasi sesuai dengan hak akses pengguna.

## **1.3 Tujuan Produk**

1. Mengembangkan sistem pencarian informasi administrasi kependudukan berbasis Semantic Web.  
2. Menerapkan ontologi untuk merepresentasikan entitas dan hubungan administrasi kependudukan.  
3. Mengimplementasikan pencarian berdasarkan minimal dua atribut identitas.  
4. Mengintegrasikan sumber data sintetis dan sumber resmi yang memiliki izin akses.  
5. Menggunakan reasoning untuk membantu klasifikasi dan pemahaman hubungan data.  
6. Mengembangkan sistem yang modular, aman, dan dapat diperluas.

---

# **2\. PRODUCT VISION**

## **2.1 Product Vision Statement**

Membangun sistem informasi pencarian administrasi kependudukan yang memanfaatkan teknologi Semantic Web untuk menghubungkan informasi identitas, keluarga, dokumen, dan wilayah administratif melalui representasi ontologi.

## **2.2 Target Pengguna**

### **A. Administrator Sistem**

Bertanggung jawab atas pengelolaan aplikasi, akun, peran, konfigurasi, dan pemantauan sistem.

### **B. Operator atau Petugas Berwenang**

Melakukan pencarian informasi administrasi kependudukan sesuai kewenangan dan tujuan yang telah ditetapkan.

### **C. Pengelola Data**

Bertanggung jawab atas pengelolaan dataset sintetis, pemetaan sumber data, sinkronisasi, dan validasi data.

### **D. Pengembang atau Peneliti**

Bertanggung jawab atas pengembangan ontologi, pemeliharaan knowledge graph, dan evaluasi sistem.

---

# **3\. SCOPE OF PRODUCT**

## **3.1 In Scope**

Fitur yang termasuk dalam ruang lingkup produk:

1. Autentikasi pengguna.  
2. Pengelolaan hak akses berbasis peran.  
3. Pencarian warga menggunakan minimal dua atribut.  
4. Normalisasi atribut pencarian.  
5. Pencocokan identitas.  
6. Semantic search berbasis ontologi.  
7. Pencarian hubungan keluarga.  
8. Pencarian informasi dokumen kependudukan.  
9. Informasi status dokumen.  
10. Integrasi dataset sintetis.  
11. Persiapan integrasi sumber resmi.  
12. Pengelolaan provenance sumber data.  
13. Riwayat pencarian dan audit aktivitas.  
14. Pengelolaan ontologi dan validasi knowledge graph.

## **3.2 Out of Scope**

Fitur yang tidak termasuk dalam pengembangan:

1. Pendaftaran penduduk.  
2. Pengajuan KTP-el.  
3. Pengajuan Kartu Keluarga.  
4. Pengajuan akta pencatatan sipil.  
5. Perubahan data kependudukan.  
6. Penerbitan dokumen kependudukan.  
7. Pengunggahan dokumen untuk proses pelayanan.  
8. Penggantian atau penghapusan data induk Dukcapil.  
9. Sistem pembayaran administrasi.  
10. Pelayanan administrasi secara langsung.

---

# **4\. FUNCTIONAL REQUIREMENTS**

## **4.1 Authentication and Authorization**

**FR-01 – User Authentication**

Sistem menyediakan autentikasi pengguna sebelum pengguna dapat mengakses fitur pencarian.

**FR-02 – Role-Based Access Control**

Sistem menyediakan pembagian hak akses berdasarkan peran pengguna.

**FR-03 – Session Management**

Sistem menyediakan pengelolaan sesi pengguna dan mekanisme logout.

**FR-04 – Access Restriction**

Sistem membatasi informasi yang dapat ditampilkan berdasarkan hak akses pengguna.

## **4.2 Citizen Search**

**FR-05 – Search Interface**

Sistem menyediakan antarmuka pencarian informasi warga.

**FR-06 – Multi-Attribute Search**

Sistem mengharuskan pengguna memasukkan minimal dua atribut pencarian.

**FR-07 – Search Validation**

Sistem memvalidasi kelengkapan dan format atribut sebelum pencarian dilakukan.

**FR-08 – Data Normalization**

Sistem melakukan normalisasi input untuk mengurangi perbedaan format data.

**FR-09 – Identity Matching**

Sistem melakukan pencocokan atribut untuk menemukan kandidat entitas warga.

**FR-10 – Search Result Classification**

Sistem membedakan hasil pencarian menjadi:

* Exact match.  
* Partial match.  
* No match.  
* Ambiguous result.

Hasil pencocokan bukan bukti autentikasi identitas atau bukti bahwa pengguna berhak mengakses data.

## **4.3 Semantic Search**

**FR-11 – Ontology Integration**

Sistem mengintegrasikan ontologi OWL sebagai representasi pengetahuan administrasi kependudukan.

**FR-12 – Semantic Relationship**

Sistem mampu memahami hubungan antara warga, keluarga, identitas, dokumen, dan wilayah administratif.

**FR-13 – SPARQL Query**

Sistem menggunakan SPARQL untuk melakukan pencarian pada RDF knowledge graph.

**FR-14 – Ontology Reasoning**

Sistem memanfaatkan reasoning untuk inferensi hierarki kelas dan hubungan semantik.

**FR-15 – Knowledge Graph Validation**

Sistem menyediakan validasi struktur RDF menggunakan SHACL.

## **4.4 Administrative Document Information**

**FR-16 – Document Information**

Sistem dapat menampilkan informasi dokumen administrasi yang diizinkan.

**FR-17 – Document Classification**

Sistem mengelompokkan dokumen berdasarkan kategori.

**FR-18 – Document Status**

Sistem dapat menampilkan status dokumen berdasarkan informasi sumber.

**FR-19 – Document History**

Sistem dapat merepresentasikan riwayat perubahan status dokumen apabila data historis tersedia.

**FR-20 – Data Provenance**

Sistem menampilkan sumber informasi dan waktu pembaruan data.

## **4.5 Data Integration**

**FR-21 – Synthetic Dataset**

Sistem mendukung penggunaan dataset sintetis untuk pengembangan dan pengujian.

**FR-22 – Official Data Integration**

Sistem menyediakan arsitektur integrasi sumber resmi melalui konektor yang memiliki dasar akses dan kewenangan yang sah.

**FR-23 – Data Mapping**

Sistem melakukan pemetaan struktur data dari berbagai sumber ke dalam model ontologi.

**FR-24 – Data Synchronization**

Sistem menyediakan mekanisme sinkronisasi dan pencatatan hasil sinkronisasi.

## **4.6 Audit and Administration**

**FR-25 – Search Audit Log**

Sistem mencatat aktivitas pencarian untuk kepentingan audit.

**FR-26 – User Management**

Administrator dapat mengelola akun dan peran pengguna.

**FR-27 – System Monitoring**

Administrator dapat memantau aktivitas dan kondisi komponen sistem.

**FR-28 – Ontology Versioning**

Sistem mencatat versi ontologi yang digunakan.

---

# **5\. NON-FUNCTIONAL REQUIREMENTS**

## **5.1 Security**

* Menggunakan autentikasi dan otorisasi.  
* Menggunakan enkripsi untuk informasi pribadi.  
* Menerapkan HTTPS.  
* Melindungi endpoint SPARQL agar tidak dapat diakses publik.  
* Mencegah SQL Injection dan SPARQL Injection.  
* Membatasi percobaan pencarian.  
* Menerapkan audit log.  
* Meminimalkan informasi pribadi yang ditampilkan.

## **5.2 Performance**

Target awal pengujian:

* Respons pencarian dataset sintetis: target p95 maksimal 3 detik.  
* Pemuatan halaman utama: target maksimal 3 detik pada lingkungan pengujian.  
* Mendukung pencarian beberapa atribut secara bersamaan.  
* Mendukung pemrosesan data melalui pagination.

Target tersebut merupakan sasaran pengembangan yang harus divalidasi melalui pengujian, bukan jaminan performa produksi.

## **5.3 Reliability**

* Sistem menangani kegagalan koneksi database.  
* Sistem menangani kegagalan koneksi RDF store.  
* Sistem tidak menampilkan data yang tidak berhasil diverifikasi.  
* Sistem membedakan data kosong, tidak ditemukan, dan sumber tidak tersedia.

## **5.4 Maintainability**

* Menggunakan arsitektur modular.  
* Memisahkan business logic dari presentation layer.  
* Menggunakan version control.  
* Mendokumentasikan API.  
* Menyimpan ontologi secara terpisah dari kode aplikasi.

## **5.5 Privacy and Compliance**

Pengelolaan data harus memperhatikan UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi dan ketentuan akses pemanfaatan data kependudukan.

Dataset sintetis digunakan selama pengembangan dan demonstrasi.

Integrasi data resmi hanya dapat dilakukan setelah persyaratan legal, teknis, dan keamanan terpenuhi.

---

# **6\. ONTOLOGY REQUIREMENTS**

## **6.1 Ontology Specification**

Nama ontologi:

Population Administration Ontology (PAO)

Namespace:

[http\://example.org/pao\#](http://example.org/pao#)

Format:

* OWL 2 DL  
* RDF/XML  
* Turtle

Tools:

* Protégé  
* Apache Jena Fuseki  
* HermiT Reasoner  
* SHACL

## **6.2 Class Hierarchy**

Kelas utama:

1. Person  
   * Citizen  
2. Identity  
   * PersonalIdentity  
3. Family  
   * FamilyUnit  
4. FamilyRelationship  
   * ParentChildRelationship  
   * SpouseRelationship  
   * FamilyMembership  
5. PopulationDocument  
   * IdentityDocument  
     * ElectronicIdentityCard  
     * ChildIdentityCard  
   * FamilyDocument  
     * FamilyCard  
   * CivilRegistrationDocument  
     * BirthCertificate  
     * DeathCertificate  
     * MarriageCertificate  
     * DivorceCertificate  
     * ChildRecognitionCertificate  
     * ChildLegitimationCertificate  
   * PopulationAdministrationCertificate  
     * MovingCertificate  
     * ArrivalCertificate  
     * TemporaryResidenceCertificate  
     * OtherPopulationCertificate  
6. DocumentStatus  
   * ActiveStatus  
   * InactiveStatus  
   * InvalidStatus  
   * RevokedStatus  
   * UnknownStatus  
7. AdministrativeRegion  
   * Province  
   * Regency  
   * City  
   * District  
   * Village  
8. DataProvenance  
   * SyntheticDataSource  
   * OfficialDataSource

Catatan: nilai status seperti ActiveStatus dan InactiveStatus direpresentasikan sebagai individu dari kelas DocumentStatus.

## **6.3 Object Properties**

* hasIdentity  
* hasMother  
* hasFather  
* hasParent  
* hasChild  
* belongsToFamily  
* hasFamilyMember  
* hasDocument  
* hasDocumentType  
* hasStatusAssertion  
* assertsStatus  
* issuedBy  
* issuedInRegion  
* residesIn  
* sourcedFrom

## **6.4 Data Properties**

* personReference  
* fullName  
* birthDate  
* genderCode  
* identityReference  
* documentReference  
* documentIssueDate  
* documentExpiryDate  
* documentLastUpdated  
* statusValidFrom  
* statusValidUntil  
* statusRecordedAt  
* sourceName  
* sourceType  
* sourceUpdatedAt

Atribut identitas sensitif disimpan pada lapisan PostgreSQL yang terlindungi. RDF menggunakan referensi pseudonim dan metadata non-sensitif.

## **6.5 Cardinality**

| Class | Property | Cardinality |
| ----- | ----- | ----- |
| Citizen | hasIdentity | Exactly 1 identitas utama |
| Citizen | hasMother | Maximum 1 |
| Citizen | hasFather | Maximum 1 |
| Citizen | belongsToFamily | 0..n |
| Citizen | hasDocument | 0..n |
| PopulationDocument | hasDocumentType | Exactly 1 |
| PopulationDocument | hasStatusAssertion | Minimum 1 |
| DocumentStatusAssertion | assertsStatus | Exactly 1 |

Kendala operasional akan dilengkapi menggunakan SHACL dan constraint database.

---

# **7\. SYSTEM ARCHITECTURE**

## **7.1 Architectural Pattern**

Sistem menggunakan Hybrid Semantic Web Architecture dengan Laravel sebagai backend utama.

Komponen:

1. Presentation Layer  
2. Application Layer  
3. Semantic Processing Layer  
4. Data Storage Layer  
5. Data Integration Layer

## **7.2 Technology Stack**

| Komponen | Teknologi |
| ----- | ----- |
| Frontend | HTML, CSS, JavaScript |
| Backend | Laravel / PHP |
| Database | PostgreSQL |
| Ontology | OWL 2 DL |
| Semantic Query | SPARQL |
| RDF Store | Apache Jena Fuseki |
| Ontology Editor | Protégé |
| Reasoner | HermiT |
| Validation | SHACL |
| Authentication | Laravel Authentication |
| Authorization | Laravel Policies / Gates |
| API | Laravel REST API |
| Version Control | Git |

## **7.3 Architecture Flow**

Pengguna → Laravel Web Interface → Laravel REST API → Semantic Search Service → PostgreSQL / Apache Jena Fuseki → Search Result.

Laravel bertanggung jawab atas:

* Authentication.  
* Authorization.  
* Input validation.  
* Business logic.  
* Query orchestration.  
* Data integration.  
* Audit logging.  
* Result formatting.

Apache Jena Fuseki bertanggung jawab atas penyimpanan dan pencarian RDF.

PostgreSQL bertanggung jawab atas penyimpanan data operasional dan informasi pribadi yang dilindungi.

---

# **8\. LARAVEL APPLICATION ARCHITECTURE**

## **8.1 Laravel Modules**

Pengembangan Laravel menggunakan pendekatan modular.

### **Authentication Module**

Mengelola:

* Login.  
* Logout.  
* Session.  
* User roles.  
* Authorization.

### **Citizen Module**

Mengelola:

* Referensi warga.  
* Identitas terlindungi.  
* Pemetaan identitas.

### **Search Module**

Mengelola:

* Form pencarian.  
* Input validation.  
* Normalisasi.  
* Pencocokan atribut.  
* Hasil pencarian.

### **Semantic Module**

Mengelola:

* SPARQL client.  
* RDF query.  
* Ontology integration.  
* Reasoning result.  
* Knowledge graph interaction.

### **Document Module**

Mengelola:

* Klasifikasi dokumen.  
* Status dokumen.  
* Riwayat status.  
* Informasi sumber.

### **Integration Module**

Mengelola:

* Synthetic dataset.  
* Official data adapter.  
* Data mapping.  
* Synchronization.

### **Audit Module**

Mengelola:

* Search logs.  
* User activity.  
* Access history.  
* System events.

## **8.2 Suggested Directory Structure**

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── SearchController.php
│   │   ├── DocumentController.php
│   │   └── AdminController.php
│   │
│   ├── Requests/
│   │   └── SearchRequest.php
│   │
│   └── Middleware/
│
├── Models/
│   ├── User.php
│   ├── Person.php
│   ├── Identity.php
│   ├── Document.php
│   ├── DataSource.php
│   └── SearchAudit.php
│
├── Services/
│   ├── Search/
│   │   ├── SearchService.php
│   │   └── EntityResolutionService.php
│   │
│   ├── Semantic/
│   │   ├── SparqlService.php
│   │   ├── OntologyService.php
│   │   └── FusekiClient.php
│   │
│   └── Integration/
│       ├── SyntheticDataAdapter.php
│       └── OfficialDataAdapter.php
│
└── Policies/

database/
├── migrations/
├── seeders/
└── factories/

resources/
├── views/
├── css/
└── js/

routes/
├── web.php
└── api.php

ontology/
├── population-administration.owl
├── population-administration.ttl
└── population-shapes.ttl
```

---

# **9\. USER INTERFACE REQUIREMENTS**

## **9.1 Dashboard**

Menampilkan:

* Ringkasan aktivitas pencarian.  
* Jumlah pencarian.  
* Status koneksi layanan.  
* Informasi sumber data.  
* Aktivitas pengguna sesuai kewenangan.

## **9.2 Search Page**

Halaman utama menyediakan:

* Input nama lengkap.  
* Input tanggal lahir.  
* Input nama ibu kandung.  
* Validasi minimal dua atribut.  
* Tombol pencarian.  
* Informasi tujuan dan otorisasi pencarian.

## **9.3 Search Result Page**

Menampilkan:

* Referensi warga yang disamarkan.  
* Status pencocokan.  
* Jenis dokumen yang dapat diakses.  
* Status dokumen.  
* Waktu pembaruan.  
* Sumber informasi.

Informasi sensitif hanya dapat ditampilkan jika benar-benar diperlukan dan diizinkan.

## **9.4 Document Information Page**

Menampilkan:

* Jenis dokumen.  
* Status tercatat.  
* Riwayat status apabila tersedia.  
* Sumber informasi.  
* Waktu pembaruan.

## **9.5 Administration Page**

Menampilkan:

* Manajemen pengguna.  
* Pengaturan role.  
* Pengelolaan dataset sintetis.  
* Pengelolaan sumber data.  
* Versi ontologi.  
* Audit log.

---

# **10\. DATA MODEL REQUIREMENTS**

## **10.1 Database Entities**

Tabel PostgreSQL yang direncanakan:

* users  
* roles  
* persons  
* identities  
* families  
* family\_relationships  
* documents  
* document\_types  
* document\_statuses  
* document\_status\_history  
* administrative\_regions  
* data\_sources  
* data\_sync\_logs  
* search\_audit\_logs

## **10.2 Data Relationship**

* Person memiliki Identity.  
* Person dapat memiliki Document.  
* Person dapat memiliki hubungan Family.  
* Family dapat memiliki beberapa anggota.  
* Document memiliki Document Type.  
* Document memiliki riwayat Status.  
* Document memiliki Data Source.  
* Document dapat berkaitan dengan Administrative Region.

## **10.3 Data Source Strategy**

Sistem menggunakan dua sumber:

**Synthetic Data**

* Digunakan untuk development.  
* Digunakan untuk testing.  
* Digunakan untuk demonstrasi.  
* Tidak merepresentasikan identitas nyata.

**Official Data**

* Digunakan setelah memperoleh akses yang sah.  
* Menggunakan mekanisme adapter.  
* Memiliki provenance.  
* Memiliki mekanisme sinkronisasi.  
* Mengikuti pembatasan tujuan dan hak akses.

---

# **11\. SEARCH PROCESS REQUIREMENTS**

## **11.1 Search Workflow**

1. Pengguna melakukan autentikasi.  
2. Sistem memeriksa kewenangan.  
3. Pengguna memasukkan minimal dua atribut.  
4. Laravel melakukan validasi.  
5. Search Service melakukan normalisasi.  
6. Entity Resolution melakukan pencocokan.  
7. Semantic Service memeriksa relasi pada knowledge graph apabila diperlukan.  
8. Sistem memeriksa hak akses hasil.  
9. Sistem menyusun informasi administrasi.  
10. Hasil ditampilkan sesuai kewenangan.  
11. Sistem mencatat audit log.

## **11.2 Search Matching**

Sistem mendukung:

* Exact Match.  
* Partial Match.  
* No Match.  
* Ambiguous Match.

Pencocokan atribut tidak boleh dianggap sebagai autentikasi pengguna atau dasar tunggal untuk membuka informasi pribadi.

## **11.3 Search Rules**

* Minimal dua atribut wajib diberikan.  
* Input harus lolos validasi.  
* Hasil harus memenuhi aturan pencocokan.  
* Hasil harus melalui pemeriksaan otorisasi.  
* Informasi sumber harus tersedia.  
* Sistem tidak boleh mengarang informasi ketika data sumber tidak tersedia.

---

# **12\. API REQUIREMENTS**

Endpoint awal yang direncanakan:

| Method | Endpoint | Fungsi |
| ----- | ----- | ----- |
| POST | /api/login | Autentikasi |
| POST | /api/logout | Logout |
| POST | /api/search/citizens | Pencarian warga |
| GET | /api/documents/{id} | Informasi dokumen |
| GET | /api/documents/{id}/history | Riwayat status |
| GET | /api/sources | Informasi sumber |
| GET | /api/admin/users | Pengelolaan pengguna |
| GET | /api/admin/audit-logs | Audit aktivitas |
| GET | /api/admin/ontology | Informasi versi ontologi |

Endpoint sensitif wajib menggunakan autentikasi dan otorisasi. Pencarian tidak menyediakan endpoint publik untuk mengakses data warga secara bebas.

---

# **13\. TESTING AND VALIDATION**

## **13.1 Functional Testing**

Menguji:

* Login.  
* Logout.  
* Validasi pencarian.  
* Pencarian dua atribut.  
* Pencarian tiga atribut.  
* Hasil tidak ditemukan.  
* Hasil ambigu.  
* Tampilan dokumen.  
* Pembatasan hak akses.

## **13.2 Ontology Testing**

Menguji:

* Class hierarchy.  
* Object properties.  
* Data properties.  
* Domain dan Range.  
* Cardinality.  
* Reasoner consistency.  
* SPARQL query.  
* SHACL validation.

## **13.3 Integration Testing**

Menguji:

* Laravel dengan PostgreSQL.  
* Laravel dengan Apache Jena Fuseki.  
* Integrasi RDF.  
* Sinkronisasi dataset.  
* Kegagalan koneksi.  
* Konsistensi referensi pseudonim.

## **13.4 Performance Testing**

Menguji:

* Waktu respons pencarian.  
* Jumlah data.  
* Kompleksitas query.  
* Penggunaan memori.  
* Performa semantic query.

## **13.5 Security Testing**

Menguji:

* Authentication.  
* Authorization.  
* SQL Injection.  
* SPARQL Injection.  
* Akses tidak sah.  
* Pembatasan percobaan pencarian.  
* Perlindungan audit log.

---

# **14\. DEVELOPMENT ROADMAP**

## **Phase 1 – Requirement and System Design**

* Finalisasi kebutuhan sistem.  
* Use Case Diagram.  
* Activity Diagram.  
* System Architecture.  
* ERD.  
* Ontology Specification.

## **Phase 2 – Ontology Development**

* Membuat class hierarchy.  
* Membuat Object Properties.  
* Membuat Data Properties.  
* Menentukan Domain dan Range.  
* Menentukan Cardinality.  
* Membuat individu sintetis.  
* Pengujian HermiT.  
* Validasi SHACL.

## **Phase 3 – Database Development**

* Membuat migration Laravel.  
* Membuat model Eloquent.  
* Membuat relasi database.  
* Membuat synthetic dataset.

## **Phase 4 – Backend Development**

* Authentication.  
* Authorization.  
* Search API.  
* Document API.  
* Audit API.  
* Integration Service.

## **Phase 5 – Semantic Integration**

* Konfigurasi Apache Jena Fuseki.  
* Integrasi SPARQL.  
* Implementasi Semantic Search Service.  
* Integrasi reasoning.  
* Integrasi SHACL.

## **Phase 6 – Frontend Development**

* Dashboard.  
* Search Interface.  
* Search Result.  
* Document Information.  
* Administration Page.

## **Phase 7 – Testing and Evaluation**

* Functional Testing.  
* Ontology Testing.  
* Integration Testing.  
* Performance Testing.  
* Security Testing.  
* Evaluasi Semantic Search.

---

# **15\. SUCCESS METRICS**

Keberhasilan produk dinilai melalui:

1. Sistem berhasil menerima pencarian dengan minimal dua atribut.  
2. Sistem dapat menemukan data sintetis sesuai aturan pencocokan.  
3. Sistem dapat merepresentasikan hubungan warga, keluarga, dan dokumen.  
4. Reasoner dapat melakukan inferensi hierarki kelas.  
5. SPARQL dapat mengambil informasi dari knowledge graph.  
6. SHACL dapat mendeteksi pelanggaran struktur data.  
7. Sistem dapat membedakan sumber data.  
8. Sistem dapat mencatat aktivitas pencarian.  
9. Sistem membatasi hasil berdasarkan kewenangan.  
10. Sistem dapat diintegrasikan dengan Laravel dan PostgreSQL.

Evaluasi kuantitatif menggunakan Precision, Recall, F1-score, dan Query Execution Time.

---

# **16\. RISKS AND CONSTRAINTS**

| Risiko | Mitigasi |
| ----- | ----- |
| Tidak tersedia akses data resmi | Menggunakan dataset sintetis |
| Data tidak konsisten | Normalisasi dan validasi |
| Ontologi terlalu kompleks | Modular ontology |
| RDF store tidak tersedia | Error handling dan fallback terkontrol |
| Pencarian ambigu | Entity resolution |
| Penyalahgunaan pencarian | RBAC, rate limiting, audit |
| Kebocoran data pribadi | Enkripsi dan minimisasi data |
| Perubahan struktur sumber data | Adapter pattern |
| Status dokumen tidak sinkron | Provenance dan timestamp |

---

# **17\. FINAL PRODUCT DEFINITION**

Produk akhir merupakan aplikasi web pencarian informasi administrasi kependudukan berbasis Semantic Web yang menggunakan ontologi untuk merepresentasikan hubungan antara warga, identitas, keluarga, dokumen, status administrasi, dan wilayah.

Laravel berfungsi sebagai framework utama untuk membangun backend, REST API, autentikasi, otorisasi, dan integrasi komponen sistem.

PostgreSQL digunakan untuk mengelola data operasional, sedangkan Apache Jena Fuseki digunakan untuk mengelola RDF knowledge graph dan menjalankan SPARQL query.

Protégé digunakan untuk mengembangkan ontologi OWL, sementara SHACL digunakan untuk memvalidasi struktur knowledge graph.

Sistem menggunakan dataset sintetis selama tahap pengembangan dan menyediakan arsitektur integrasi sumber resmi yang hanya dapat digunakan melalui mekanisme akses yang sah.

**Prinsip utama produk:**

Sistem berfungsi sebagai mesin pencarian informasi administrasi kependudukan, bukan sebagai sistem pelayanan pendaftaran, pengajuan, perubahan, atau penerbitan dokumen.


SDD SYSTEM DESIGN DOCUMENT

SYSTEM DESIGN DOCUMENT (SDD)
PERANCANGAN SEMANTIC WEB INFORMASI LAYANAN ADMINISTRASI KEPENDUDUKAN BERBASIS ONTOLOGI
Versi: 1.0
Status: Rancangan Sistem
Backend: Laravel
Database: PostgreSQL
Semantic Repository: Apache Jena Fuseki
Ontology Language: OWL 2 DL
Ontology Editor: Protégé
Graph Validation: SHACL

BAB I. PENDAHULUAN
1.1 Tujuan Dokumen
System Design Document (SDD) ini menjelaskan rancangan teknis sistem Semantic Web Informasi Layanan Administrasi Kependudukan Berbasis Ontologi berdasarkan Product Requirements Document (PRD) yang telah disusun.
Dokumen ini menjadi pedoman dalam proses pengembangan sistem, meliputi:
Perancangan arsitektur perangkat lunak.
Perancangan komponen dan modul aplikasi.
Perancangan basis data relasional.
Perancangan ontologi administrasi kependudukan.
Perancangan integrasi Semantic Web.
Perancangan proses pencarian informasi.
Perancangan API.
Perancangan keamanan dan hak akses.
Perancangan pengujian sistem.
Perancangan deployment.
1.2 Ruang Lingkup Sistem
Sistem merupakan aplikasi pencarian informasi administrasi kependudukan dengan pendekatan Semantic Web dan ontologi.
Pengguna dapat mencari informasi menggunakan minimal dua atribut identitas, misalnya:
Nama lengkap.
Tanggal lahir.
Nama ibu kandung.
Sistem kemudian melakukan pencocokan data, mengidentifikasi hubungan semantik, dan menampilkan informasi administrasi yang diizinkan berdasarkan hak akses pengguna.
Fitur yang termasuk dalam ruang lingkup
Autentikasi dan otorisasi pengguna.
Pencarian informasi penduduk.
Pencocokan atribut identitas.
Pencarian berdasarkan kategori dokumen.
Penelusuran hubungan semantik.
Penampilan status informasi dokumen.
Informasi sumber dan waktu pembaruan data.
Pencatatan aktivitas pencarian.
Validasi graf RDF.
Fitur yang tidak termasuk dalam ruang lingkup
Pendaftaran penduduk.
Pengajuan pembuatan dokumen.
Perubahan data induk kependudukan.
Penerbitan dokumen administrasi.
Penggantian dokumen.
Pengelolaan layanan administrasi secara langsung.
1.3 Asumsi dan Batasan
Data pengembangan menggunakan dataset sintetis.
Integrasi sumber resmi hanya dilakukan apabila tersedia izin dan akses yang sah.
Sistem tidak menjadi sumber otoritatif penerbitan dokumen.
Hasil pencarian merupakan informasi berdasarkan data yang tersedia, bukan bukti hukum identitas seseorang.
Data pribadi sensitif disimpan pada PostgreSQL dan tidak disalin secara terbuka ke RDF triplestore.
RDF menggunakan identitas referensi pseudonim.
Apache Jena Fuseki hanya dapat diakses melalui backend yang berwenang.

BAB II. GAMBARAN UMUM ARSITEKTUR
2.1 Arsitektur Sistem
Sistem menggunakan pendekatan Hybrid Semantic Web Architecture, yaitu menggabungkan basis data relasional dan basis data graf semantik.
PostgreSQL digunakan untuk menyimpan data operasional dan informasi pribadi. Apache Jena Fuseki digunakan untuk menyimpan pengetahuan semantik dalam bentuk RDF.
Laravel menjadi pusat komunikasi antara frontend, PostgreSQL, dan Fuseki.
2.2 Diagram Arsitektur Utama
flowchart TB
    U["Pengguna Berwenang"]
    FE["Frontend Web<br/>HTML, CSS, JavaScript"]
    API["Laravel Application<br/>REST API"]
    AUTH["Authentication & Authorization"]
    SEARCH["Search Service"]
    MATCH["Entity Resolution Service"]
    SEM["Semantic Service"]
    AUDIT["Audit Service"]
    PG[("PostgreSQL<br/>Operational Database")]
    FUSEKI[("Apache Jena Fuseki<br/>RDF Triplestore")]
    ONT["OWL 2 DL Ontology"]
    SHACL["SHACL Validation"]
    REASONER["OWL Reasoner"]
    SOURCE["External Data Sources<br/>Synthetic / Official"]

    U --> FE
    FE --> API
    API --> AUTH
    API --> SEARCH
    SEARCH --> MATCH
    SEARCH --> PG
    SEARCH --> SEM
    SEM --> FUSEKI
    FUSEKI --> ONT
    FUSEKI --> REASONER
    SHACL --> FUSEKI
    API --> AUDIT
    SOURCE --> PG
    SOURCE --> FUSEKI
2.3 Penjelasan Lapisan Arsitektur
Lapisan
Teknologi
Tanggung jawab
Presentation Layer
HTML, CSS, JavaScript
Antarmuka pengguna
Application Layer
Laravel
API, autentikasi, validasi, orkestrasi
Semantic Layer
Jena Fuseki, OWL, SPARQL
Representasi dan pencarian pengetahuan
Reasoning Layer
HermiT / reasoner yang kompatibel
Inferensi kelas dan relasi
Data Layer
PostgreSQL
Penyimpanan data operasional
Validation Layer
SHACL
Validasi struktur dan konsistensi graf
Integration Layer
Laravel HTTP Client / adapter
Integrasi sumber data

2.4 Alur Komunikasi
Pengguna membuka aplikasi melalui browser.
Frontend mengirimkan permintaan kepada Laravel.
Laravel memeriksa autentikasi dan hak akses.
Laravel memvalidasi atribut pencarian.
Search Service melakukan pencarian awal pada PostgreSQL.
Entity Resolution Service melakukan pencocokan identitas.
Semantic Service meminta informasi hubungan dan kategori melalui SPARQL.
Laravel menggabungkan hasil dari PostgreSQL dan Fuseki.
Authorization Layer menyaring informasi yang boleh ditampilkan.
Audit Service mencatat aktivitas pencarian.
Hasil dikirimkan ke frontend.

BAB III. PERANCANGAN KOMPONEN SISTEM
3.1 Komponen Utama
Sistem dibagi menjadi beberapa komponen yang memiliki tanggung jawab berbeda.
3.1.1 Authentication Module
Bertanggung jawab terhadap:
Login pengguna.
Logout pengguna.
Validasi sesi atau token.
Pengelolaan identitas pengguna.
Pengaturan hak akses.
3.1.2 Authorization Module
Mengatur akses berdasarkan peran pengguna.
Peran yang dirancang:
Role
Hak akses
Administrator
Pengelolaan akun, peran, konfigurasi, dan audit
Operator
Melakukan pencarian informasi yang diizinkan
Data Manager
Memantau sumber data dan proses sinkronisasi
Researcher
Mengakses dataset sintetis dan informasi ontologi yang diizinkan

Hak akses harus diterapkan pada backend, bukan hanya menyembunyikan menu pada frontend.
3.1.3 Search Module
Bertanggung jawab terhadap:
Menerima parameter pencarian.
Memvalidasi jumlah atribut.
Melakukan normalisasi masukan.
Menjalankan pencarian PostgreSQL.
Memanggil Semantic Service jika diperlukan.
Menggabungkan hasil pencarian.
Mengembalikan hasil kepada pengguna.
3.1.4 Entity Resolution Module
Digunakan untuk mencocokkan identitas berdasarkan beberapa atribut.
Contoh:
Atribut
Nilai pencarian
Nama lengkap
Andi Pratama
Tanggal lahir
2002-04-15
Nama ibu
Siti Aminah

Proses pencocokan mempertimbangkan:
Kecocokan nama.
Kecocokan tanggal lahir.
Kecocokan nama ibu.
Kelengkapan atribut.
Konsistensi data sumber.
Hasil pencocokan dibagi menjadi:
Exact Match.
Strong Match.
Ambiguous Match.
No Match.
Nilai kecocokan digunakan untuk membantu pengelompokan hasil, bukan sebagai keputusan otomatis bahwa identitas telah terverifikasi secara hukum.
3.1.5 Semantic Module
Semantic Module bertanggung jawab terhadap komunikasi antara Laravel dan Apache Jena Fuseki.
Fungsinya:
Mengirimkan query SPARQL.
Mengambil hubungan antarentitas.
Mengidentifikasi kategori dokumen.
Mengambil informasi klasifikasi ontologi.
Mengakses informasi provenance.
Mengelola pemetaan referensi PostgreSQL dengan resource RDF.
3.1.6 Document Module
Mengelola informasi dokumen administrasi kependudukan, seperti:
Kartu Tanda Penduduk Elektronik.
Kartu Identitas Anak.
Kartu Keluarga.
Akta Kelahiran.
Akta Kematian.
Akta Perkawinan.
Akta Perceraian.
Akta Pengakuan Anak.
Akta Pengesahan Anak.
Surat Keterangan Pindah.
Surat Keterangan Datang.
Surat Keterangan Tempat Tinggal Sementara.
Dokumen administrasi kependudukan lainnya.
Modul ini hanya menampilkan informasi dokumen sesuai kewenangan pengguna.
3.1.7 Integration Module
Bertanggung jawab terhadap integrasi sumber data.
Jenis sumber data:
Dataset sintetis.
Sumber data resmi yang memiliki izin akses.
Setiap sumber memiliki adapter tersendiri sehingga perubahan format sumber tidak langsung memengaruhi Search Module.
3.1.8 Audit Module
Mencatat:
Pengguna yang melakukan pencarian.
Waktu pencarian.
Jenis pencarian.
Status hasil pencarian.
Sumber data yang digunakan.
Aktivitas administratif yang relevan.
Audit tidak boleh menyimpan nilai atribut identitas sensitif secara berlebihan. Parameter pencarian sebaiknya diminimalkan atau disimpan dalam bentuk yang terlindungi.
3.2 Struktur Modul Laravel
Struktur direktori yang direkomendasikan:
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── SearchController.php
│   │   ├── DocumentController.php
│   │   ├── SourceController.php
│   │   └── AdminController.php
│   │
│   ├── Middleware/
│   │   ├── Authenticate.php
│   │   └── CheckRole.php
│   │
│   └── Requests/
│       ├── LoginRequest.php
│       └── SearchCitizenRequest.php
│
├── Models/
│   ├── User.php
│   ├── Role.php
│   ├── Person.php
│   ├── Identity.php
│   ├── Family.php
│   ├── FamilyRelationship.php
│   ├── Document.php
│   ├── DocumentType.php
│   ├── DocumentStatus.php
│   ├── DataSource.php
│   └── SearchAudit.php
│
├── Services/
│   ├── Search/
│   │   ├── SearchService.php
│   │   ├── EntityResolutionService.php
│   │   └── SearchNormalizer.php
│   │
│   ├── Semantic/
│   │   ├── FusekiClient.php
│   │   ├── SparqlService.php
│   │   └── OntologyService.php
│   │
│   ├── Integration/
│   │   ├── SyntheticDataAdapter.php
│   │   └── OfficialDataAdapter.php
│   │
│   └── Audit/
│       └── AuditService.php
│
└── Policies/
    ├── PersonPolicy.php
    └── DocumentPolicy.php
Struktur ini memisahkan controller, logika bisnis, komunikasi semantik, dan akses data agar aplikasi lebih mudah diuji serta dikembangkan.

BAB IV. PERANCANGAN DATABASE POSTGRESQL
4.1 Konsep Penyimpanan
PostgreSQL berfungsi sebagai basis data utama untuk informasi operasional.
Informasi yang disimpan mencakup:
Identitas penduduk.
Informasi keluarga.
Hubungan keluarga.
Informasi dokumen.
Riwayat status dokumen.
Sumber data.
Pengguna dan hak akses.
Log pencarian.
Informasi pribadi yang bersifat sensitif tidak disimpan secara terbuka di RDF.
4.2 Daftar Tabel
No.
Tabel
Fungsi
1
users
Menyimpan akun pengguna
2
roles
Menyimpan peran pengguna
3
user_roles
Relasi pengguna dan peran
4
persons
Informasi dasar penduduk
5
identities
Referensi identitas
6
families
Informasi keluarga
7
family_relationships
Hubungan anggota keluarga
8
document_types
Kategori dokumen
9
documents
Informasi dokumen
10
document_statuses
Jenis status dokumen
11
document_status_history
Riwayat status dokumen
12
administrative_regions
Wilayah administratif
13
data_sources
Sumber data
14
data_sync_logs
Riwayat integrasi sumber
15
search_audit_logs
Riwayat pencarian

4.3 Rancangan Relasi Database
erDiagram
    USERS ||--o{ USER_ROLES : has
    ROLES ||--o{ USER_ROLES : assigned

    PERSONS ||--o{ IDENTITIES : owns
    PERSONS ||--o{ DOCUMENTS : associated
    PERSONS ||--o{ FAMILY_RELATIONSHIPS : participates

    FAMILIES ||--o{ FAMILY_RELATIONSHIPS : contains

    DOCUMENT_TYPES ||--o{ DOCUMENTS : classifies
    DOCUMENTS ||--o{ DOCUMENT_STATUS_HISTORY : has
    DOCUMENT_STATUSES ||--o{ DOCUMENT_STATUS_HISTORY : defines

    DATA_SOURCES ||--o{ DOCUMENTS : provides
    DATA_SOURCES ||--o{ DATA_SYNC_LOGS : records

    USERS ||--o{ SEARCH_AUDIT_LOGS : performs
4.4 Desain Tabel Utama
4.4.1 Tabel persons
Field
Tipe
Keterangan
id
BIGINT
Primary key
person_reference
UUID
Referensi pseudonim
full_name
VARCHAR(255)
Nama lengkap
birth_date
DATE
Tanggal lahir
gender_code
VARCHAR(20)
Kode jenis kelamin
created_at
TIMESTAMP
Waktu pembuatan
updated_at
TIMESTAMP
Waktu pembaruan

4.4.2 Tabel identities
Field
Tipe
Keterangan
id
BIGINT
Primary key
person_id
BIGINT
Foreign key persons
identity_reference
VARCHAR(255)
Referensi identitas terlindungi
identity_type
VARCHAR(50)
Jenis identitas
created_at
TIMESTAMP
Waktu pembuatan

Referensi identitas yang sensitif harus dilindungi dengan enkripsi atau tokenisasi sesuai kebutuhan implementasi.
4.4.3 Tabel families
Field
Tipe
Keterangan
id
BIGINT
Primary key
family_reference
UUID
Referensi keluarga
created_at
TIMESTAMP
Waktu pembuatan
updated_at
TIMESTAMP
Waktu pembaruan

4.4.4 Tabel family_relationships
Field
Tipe
Keterangan
id
BIGINT
Primary key
family_id
BIGINT
Foreign key families
person_id
BIGINT
Foreign key persons
related_person_id
BIGINT
Referensi anggota terkait
relationship_type
VARCHAR(50)
Jenis hubungan
valid_from
DATE
Awal masa berlaku
valid_until
DATE
Akhir masa berlaku

Relasi keluarga dirancang agar hubungan historis dapat direpresentasikan.
4.4.5 Tabel documents
Field
Tipe
Keterangan
id
BIGINT
Primary key
document_reference
UUID
Referensi dokumen
person_id
BIGINT
Foreign key persons
document_type_id
BIGINT
Foreign key document_types
document_number_encrypted
TEXT
Nomor dokumen terlindungi
issue_date
DATE
Tanggal penerbitan
expiry_date
DATE
Tanggal kedaluwarsa
data_source_id
BIGINT
Sumber data
last_updated
TIMESTAMP
Pembaruan terakhir

4.4.6 Tabel document_status_history
Field
Tipe
Keterangan
id
BIGINT
Primary key
document_id
BIGINT
Foreign key documents
status_id
BIGINT
Foreign key document_statuses
valid_from
TIMESTAMP
Awal status
valid_until
TIMESTAMP
Akhir status
recorded_at
TIMESTAMP
Waktu pencatatan
source_id
BIGINT
Sumber informasi

4.4.7 Tabel data_sources
Field
Tipe
Keterangan
id
BIGINT
Primary key
source_name
VARCHAR(255)
Nama sumber
source_type
VARCHAR(50)
Synthetic / Official
source_version
VARCHAR(100)
Versi data
last_sync_at
TIMESTAMP
Sinkronisasi terakhir

4.4.8 Tabel search_audit_logs
Field
Tipe
Keterangan
id
BIGINT
Primary key
user_id
BIGINT
Pengguna
search_type
VARCHAR(50)
Jenis pencarian
search_result
VARCHAR(50)
Status hasil
source_id
BIGINT
Sumber yang digunakan
searched_at
TIMESTAMP
Waktu pencarian

Log tidak perlu menyimpan nama lengkap, tanggal lahir, atau nama ibu dalam bentuk teks biasa.
4.5 Aturan Integritas Database
Setiap tabel utama memiliki primary key.
Relasi antarentitas menggunakan foreign key.
Kolom wajib menggunakan NOT NULL.
Referensi dokumen harus memiliki keunikan sesuai ruang lingkup sumber datanya.
Riwayat status tidak dihapus ketika status berubah.
Data sumber harus dapat ditelusuri.
Penghapusan data harus mengikuti kebijakan retensi dan ketentuan hukum.
Indeks dibuat pada atribut pencarian yang diperlukan.
Indeks yang direkomendasikan:
persons.full_name
persons.birth_date
identities.identity_reference
documents.document_reference
documents.document_type_id
document_status_history.document_id
Untuk pencarian nama parsial, PostgreSQL dapat menggunakan ekstensi pg_trgm apabila diperlukan.

BAB V. PERANCANGAN ONTOLOGI
5.1 Identitas Ontologi
Nama ontologi:
Population Administration Ontology (PAO)
Namespace:
http://example.org/pao#
Prefix:
@prefix pao: <http://example.org/pao#> .
@prefix owl: <http://www.w3.org/2002/07/owl#> .
@prefix rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#> .
@prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#> .
@prefix xsd: <http://www.w3.org/2001/XMLSchema#> .
5.2 Class Hierarchy
Thing
│
├── Person
│   └── Citizen
│
├── Identity
│   └── PersonalIdentity
│
├── Family
│   └── FamilyUnit
│
├── FamilyRelationship
│   ├── ParentChildRelationship
│   ├── SpouseRelationship
│   └── FamilyMembership
│
├── PopulationDocument
│   ├── IdentityDocument
│   │   ├── ElectronicIdentityCard
│   │   └── ChildIdentityCard
│   │
│   ├── FamilyDocument
│   │   └── FamilyCard
│   │
│   ├── CivilRegistrationDocument
│   │   ├── BirthCertificate
│   │   ├── DeathCertificate
│   │   ├── MarriageCertificate
│   │   ├── DivorceCertificate
│   │   ├── ChildRecognitionCertificate
│   │   └── ChildLegitimationCertificate
│   │
│   └── PopulationAdministrationCertificate
│       ├── MovingCertificate
│       ├── ArrivalCertificate
│       ├── TemporaryResidenceCertificate
│       └── OtherPopulationCertificate
│
├── DocumentType
│
├── DocumentStatus
│
├── DocumentStatusAssertion
│
├── AdministrativeRegion
│   ├── Province
│   ├── Regency
│   ├── City
│   ├── District
│   └── Village
│
├── GovernmentInstitution
│
└── DataProvenance
    ├── SyntheticDataSource
    └── OfficialDataSource
5.3 Object Properties
Property
Domain
Range
Karakteristik
hasIdentity
Citizen
PersonalIdentity
Functional jika identitas utama
hasMother
Citizen
Citizen
Functional
hasFather
Citizen
Citizen
Functional
hasParent
Citizen
Citizen
Relasi umum
hasChild
Citizen
Citizen
Relasi umum
belongsToFamily
Citizen
FamilyUnit
Dapat bersifat historis
hasFamilyMember
FamilyUnit
Citizen
Inverse dari belongsToFamily
hasDocument
Citizen
PopulationDocument
Satu ke banyak
hasDocumentType
PopulationDocument
DocumentType
Functional
hasStatusAssertion
PopulationDocument
DocumentStatusAssertion
Satu ke banyak
assertsStatus
DocumentStatusAssertion
DocumentStatus
Functional
issuedBy
PopulationDocument
GovernmentInstitution
Penerbit
issuedInRegion
PopulationDocument
AdministrativeRegion
Wilayah terkait
residesIn
Citizen
AdministrativeRegion
Domisili
sourcedFrom
DocumentStatusAssertion
DataProvenance
Asal informasi

5.4 Data Properties
Property
Domain
Range
personReference
Citizen
xsd:string
fullName
Person
xsd:string
birthDate
Person
xsd:date
genderCode
Person
xsd:string
identityReference
PersonalIdentity
xsd:string
documentReference
PopulationDocument
xsd:string
documentIssueDate
PopulationDocument
xsd:date
documentExpiryDate
PopulationDocument
xsd:date
documentLastUpdated
PopulationDocument
xsd:dateTime
documentDescription
PopulationDocument
xsd:string
statusValidFrom
DocumentStatusAssertion
xsd:dateTime
statusValidUntil
DocumentStatusAssertion
xsd:dateTime
statusRecordedAt
DocumentStatusAssertion
xsd:dateTime
statusNote
DocumentStatusAssertion
xsd:string
sourceName
DataProvenance
xsd:string
sourceType
DataProvenance
xsd:string
sourceVersion
DataProvenance
xsd:string
sourceUpdatedAt
DataProvenance
xsd:dateTime

Catatan implementasi: fullName, birthDate, hasMother, dan informasi identitas sensitif lainnya tidak perlu disalin ke graf RDF produksi. Tabel ini menjelaskan vocabulary konseptual ontologi. Implementasi graf dapat menggunakan referensi pseudonim dan menyimpan atribut sensitif di PostgreSQL.
5.5 Cardinality
Entitas
Properti
Cardinality
Citizen
hasIdentity
0..1 untuk identitas utama
Citizen
hasMother
0..1
Citizen
hasFather
0..1
Citizen
belongsToFamily
0..N sepanjang riwayat
Citizen
hasDocument
0..N
PopulationDocument
hasDocumentType
1..1
PopulationDocument
hasStatusAssertion
0..N
DocumentStatusAssertion
assertsStatus
1..1
DocumentStatusAssertion
sourcedFrom
1..1

Cardinality di atas merupakan aturan konseptual. Untuk validasi data aktual, SHACL dan constraint PostgreSQL tetap diperlukan.
5.6 Individu DocumentStatus
Status dokumen direpresentasikan sebagai individu, bukan subclass.
pao:ActiveStatus
    a pao:DocumentStatus .

pao:InactiveStatus
    a pao:DocumentStatus .

pao:InvalidStatus
    a pao:DocumentStatus .

pao:RevokedStatus
    a pao:DocumentStatus .

pao:UnknownStatus
    a pao:DocumentStatus .
Dengan demikian, status merupakan nilai yang dapat diberikan kepada suatu pernyataan status dokumen.
5.7 Reasoning
Reasoning digunakan sebagai pelengkap untuk:
Mengidentifikasi subclass dokumen.
Menyimpulkan kategori dokumen berdasarkan hierarchy.
Menelusuri relasi semantik.
Memastikan konsistensi struktur ontologi.
Menghasilkan klasifikasi yang tidak ditulis secara eksplisit tetapi dapat disimpulkan dari aksioma ontologi.
Contoh:
Jika:
pao:BirthCertificate
    rdfs:subClassOf pao:CivilRegistrationDocument .
Dan:
pao:document_001
    a pao:BirthCertificate .
Maka reasoner dapat menyimpulkan bahwa:
pao:document_001
    a pao:CivilRegistrationDocument .
Reasoning tidak digunakan untuk membuktikan bahwa seseorang adalah pemilik sah suatu identitas atau dokumen.
5.8 SHACL Validation
SHACL digunakan untuk memvalidasi data RDF sebelum atau selama proses integrasi.
Contoh aturan validasi:
@prefix sh: <http://www.w3.org/ns/shacl#> .
@prefix pao: <http://example.org/pao#> .
@prefix xsd: <http://www.w3.org/2001/XMLSchema#> .

pao:DocumentShape
    a sh:NodeShape ;
    sh:targetClass pao:PopulationDocument ;

    sh:property [
        sh:path pao:hasDocumentType ;
        sh:minCount 1 ;
        sh:maxCount 1 ;
        sh:class pao:DocumentType ;
    ] ;

    sh:property [
        sh:path pao:documentReference ;
        sh:minCount 1 ;
        sh:datatype xsd:string ;
    ] .
Validasi status:
pao:StatusAssertionShape
    a sh:NodeShape ;
    sh:targetClass pao:DocumentStatusAssertion ;

    sh:property [
        sh:path pao:assertsStatus ;
        sh:minCount 1 ;
        sh:maxCount 1 ;
        sh:class pao:DocumentStatus ;
    ] ;

    sh:property [
        sh:path pao:sourcedFrom ;
        sh:minCount 1 ;
        sh:maxCount 1 ;
        sh:class pao:DataProvenance ;
    ] .

BAB VI. PERANCANGAN RDF DAN APACHE JENA FUSEKI
6.1 Fungsi Fuseki
Apache Jena Fuseki digunakan sebagai RDF triplestore untuk menyimpan knowledge graph.
Fuseki menyediakan endpoint SPARQL yang digunakan Laravel untuk mengambil informasi semantik.
Contoh endpoint internal:
http://fuseki:3030/pao/query
Endpoint tersebut hanya dapat diakses oleh backend atau jaringan internal yang telah diotorisasi.
6.2 Contoh RDF
@prefix pao: <http://example.org/pao#> .

pao:person_001
    a pao:Citizen ;
    pao:hasDocument pao:document_001 .

pao:document_001
    a pao:ElectronicIdentityCard ;
    pao:hasDocumentType pao:KTPType ;
    pao:hasStatusAssertion pao:status_001 .

pao:KTPType
    a pao:DocumentType .

pao:status_001
    a pao:DocumentStatusAssertion ;
    pao:assertsStatus pao:ActiveStatus ;
    pao:sourcedFrom pao:syntheticSource .

pao:ActiveStatus
    a pao:DocumentStatus .

pao:syntheticSource
    a pao:SyntheticDataSource .
Contoh tersebut menggunakan identitas sintetis dan pseudonim. Data produksi harus menggunakan identifier yang tidak mengungkapkan identitas asli.
6.3 Contoh SPARQL Query
Mengambil kategori dan status dokumen dari suatu referensi penduduk:
PREFIX pao: <http://example.org/pao#>

SELECT ?document ?documentType ?status
WHERE {
    pao:person_001
        pao:hasDocument ?document .

    ?document
        pao:hasDocumentType ?documentType ;
        pao:hasStatusAssertion ?assertion .

    ?assertion
        pao:assertsStatus ?status .
}
Hasil query digunakan Laravel untuk melengkapi informasi yang telah diperoleh dari PostgreSQL.
6.4 Pemetaan PostgreSQL ke RDF
Dibutuhkan mekanisme pemetaan antara identitas operasional dan identitas semantik.
Contoh:
PostgreSQL
RDF
persons.id
person resource
persons.person_reference
pao:personReference
documents.id
document resource
documents.document_reference
pao:documentReference
document_types
pao:DocumentType
document_statuses
pao:DocumentStatus
data_sources
pao:DataProvenance

Pemetaan ini harus konsisten dan menggunakan referensi yang tidak mengungkapkan data pribadi.
6.5 Sinkronisasi Data
Alur sinkronisasi:
Adapter mengambil data dari sumber yang diizinkan.
Data divalidasi dan dinormalisasi.
Data operasional disimpan atau diperbarui di PostgreSQL.
Sistem menghasilkan representasi RDF menggunakan identifier pseudonim.
RDF divalidasi menggunakan SHACL.
Graf yang valid dimuat ke Fuseki.
Hasil sinkronisasi dicatat pada data_sync_logs.
Sinkronisasi harus memiliki mekanisme penanganan kegagalan dan idempotensi agar pengulangan proses tidak menghasilkan duplikasi entitas.

BAB VII. PERANCANGAN PROSES PENCARIAN
7.1 Ketentuan Pencarian
Pencarian wajib menggunakan minimal dua atribut identitas.
Contoh kombinasi:
Kombinasi
Keterangan
Nama + tanggal lahir
Pencarian dasar
Nama + nama ibu
Pencarian alternatif
Nama + tanggal lahir + nama ibu
Pencarian lebih spesifik

Sistem menolak permintaan yang hanya menggunakan satu atribut.
7.2 Alur Pencarian
flowchart TD
    A["Pengguna Login"] --> B["Membuka Halaman Pencarian"]
    B --> C["Memasukkan Atribut Identitas"]
    C --> D{"Minimal 2 Atribut?"}
    D -- Tidak --> E["Tampilkan Validasi"]
    E --> C
    D -- Ya --> F["Laravel Memvalidasi Input"]
    F --> G["Normalisasi Data"]
    G --> H["Pencarian PostgreSQL"]
    H --> I["Entity Resolution"]
    I --> J{"Hasil Ditemukan?"}
    J -- Tidak --> K["No Match"]
    J -- Ya --> L["Ambil Referensi Pseudonim"]
    L --> M["Semantic Query ke Fuseki"]
    M --> N["Gabungkan Hasil"]
    N --> O["Periksa Hak Akses"]
    O --> P["Catat Audit"]
    P --> Q["Tampilkan Hasil"]
    K --> P
7.3 Normalisasi Input
Normalisasi bertujuan mengurangi variasi format masukan.
Contoh:
Menghapus spasi berlebih.
Menyeragamkan format tanggal.
Menyeragamkan kapitalisasi untuk proses pencocokan.
Menangani karakter khusus.
Menghindari pencocokan yang tidak sesuai format.
Normalisasi tidak boleh mengubah nilai asli yang diperlukan untuk penelusuran sumber data.
7.4 Entity Resolution
Entity Resolution merupakan proses mengidentifikasi apakah beberapa atribut pencarian mengarah kepada entitas yang sama.
Tahapannya:
Mengambil kandidat berdasarkan atribut yang tersedia.
Menghitung kesesuaian setiap atribut.
Memeriksa konsistensi antaratribut.
Mengelompokkan kandidat berdasarkan tingkat kecocokan.
Menghasilkan daftar kandidat yang memenuhi kebijakan pencarian.
Sistem harus mempertahankan kemungkinan hasil ambigu. Dua orang dengan nama sama tidak boleh otomatis dianggap sebagai orang yang sama.
7.5 Integrasi Semantic Search
Semantic Search digunakan setelah pencarian awal menemukan kandidat yang sesuai.
Contoh penggunaan:
Mengetahui bahwa Kartu Tanda Penduduk Elektronik termasuk kategori IdentityDocument.
Mengetahui bahwa Akta Kelahiran termasuk CivilRegistrationDocument.
Menelusuri hubungan antara penduduk, dokumen, status, dan sumber informasi.
Dengan demikian, PostgreSQL menangani pencarian atribut operasional, sedangkan Fuseki menangani hubungan semantik.
7.6 Format Hasil Pencarian
Hasil pencarian ditampilkan secara terbatas.
Informasi
Contoh
Referensi penduduk
PERSON-XXXX
Status kecocokan
Strong Match
Kategori dokumen
Identity Document
Jenis dokumen
Electronic Identity Card
Status informasi
Active
Sumber informasi
Synthetic Dataset
Pembaruan terakhir
2026-11-20

Informasi pribadi dan nomor dokumen tidak ditampilkan secara penuh apabila tidak diperlukan atau tidak diizinkan.

BAB VIII. PERANCANGAN API
8.1 Standar API
API menggunakan REST dengan format JSON.
Base URL:
/api/v1
Autentikasi menggunakan token atau sesi yang aman. Untuk implementasi berbasis token, Laravel Sanctum dapat digunakan.
8.2 Daftar Endpoint
Method
Endpoint
Fungsi
POST
/auth/login
Login
POST
/auth/logout
Logout
GET
/auth/me
Informasi pengguna aktif
POST
/search/citizens
Pencarian penduduk
GET
/documents/{id}
Informasi dokumen
GET
/documents/{id}/history
Riwayat status
GET
/sources
Daftar sumber yang boleh dilihat
GET
/admin/users
Pengelolaan akun
GET
/admin/audit-logs
Audit aktivitas
GET
/admin/ontology
Informasi ontologi

Endpoint administrasi harus dibatasi berdasarkan role.
8.3 Contoh Request Pencarian
{
  "full_name": "Andi Pratama",
  "birth_date": "2002-04-15",
  "mother_name": "Siti Aminah"
}
Minimal dua atribut harus diberikan.
8.4 Contoh Response
{
  "success": true,
  "message": "Search completed",
  "data": {
    "match_status": "strong_match",
    "person_reference": "PERSON-001",
    "documents": [
      {
        "document_type": "ElectronicIdentityCard",
        "category": "IdentityDocument",
        "status": "Active",
        "source": "Synthetic Dataset",
        "last_updated": "2026-11-20"
      }
    ]
  }
}
Response produksi harus mengikuti kebijakan masking dan otorisasi.
8.5 Standar HTTP Status Code
Kode
Keterangan
200
Permintaan berhasil
201
Data berhasil dibuat jika relevan untuk operasi administratif internal
400
Format permintaan tidak valid
401
Belum terautentikasi
403
Tidak memiliki hak akses
404
Informasi tidak ditemukan
422
Validasi gagal
429
Terlalu banyak permintaan
500
Kesalahan internal
503
Layanan dependensi tidak tersedia


BAB IX. PERANCANGAN ANTARMUKA PENGGUNA
9.1 Konsep UI
Antarmuka dibuat sederhana dan berorientasi pada pencarian administratif.
Halaman utama:
Login.
Dashboard.
Pencarian penduduk.
Hasil pencarian.
Detail informasi dokumen.
Riwayat status.
Informasi sumber data.
Administrasi pengguna.
Audit log.
9.2 Dashboard
Dashboard menampilkan:
Jumlah pencarian.
Jumlah hasil ditemukan.
Jumlah hasil ambigu.
Status layanan PostgreSQL.
Status layanan Fuseki.
Informasi pembaruan sumber data.
Statistik harus disajikan secara agregat agar tidak mengungkapkan identitas individu.
9.3 Halaman Pencarian
Komponen halaman:
Input nama lengkap.
Input tanggal lahir.
Input nama ibu.
Tombol pencarian.
Validasi jumlah atribut.
Indikator proses pencarian.
9.4 Halaman Hasil
Informasi yang ditampilkan:
Referensi penduduk yang dimasking.
Status kecocokan.
Kategori dokumen.
Status dokumen.
Sumber informasi.
Waktu pembaruan.
Keterangan jika hasil ambigu.

BAB X. KEAMANAN SISTEM
10.1 Autentikasi
Pengguna wajib login.
Password disimpan menggunakan hashing yang aman.
Token atau sesi harus memiliki masa berlaku.
Logout harus mengakhiri sesi atau mencabut token sesuai mekanisme autentikasi.
10.2 Otorisasi
Menggunakan Role-Based Access Control (RBAC).
Setiap endpoint harus memeriksa role dan permission pengguna.
10.3 Perlindungan Data
Enkripsi komunikasi menggunakan HTTPS.
Enkripsi data sensitif yang disimpan.
Masking informasi pribadi.
Pembatasan akses database.
Pembatasan akses endpoint Fuseki.
Penggunaan akun database dengan hak minimum.
Pengamanan backup.
Kebijakan retensi dan penghapusan data.
10.4 Perlindungan Pencarian
Karena pencarian menggunakan atribut identitas, sistem harus menerapkan:
Minimal dua atribut pencarian.
Rate limiting.
Pembatasan jumlah hasil.
Deteksi pola pencarian massal.
Audit aktivitas.
Pembatasan akses berdasarkan tujuan administratif.
Perlindungan dari enumerasi identitas.
10.5 Keamanan Semantic Repository
Fuseki tidak boleh menjadi endpoint publik yang dapat digunakan untuk mengambil seluruh graf.
Akses SPARQL harus dilakukan melalui Laravel dengan autentikasi dan otorisasi yang sesuai.

BAB XI. PERANCANGAN DEPLOYMENT
11.1 Komponen Deployment
Komponen yang dibutuhkan:
Komponen
Fungsi
Web Server
Menyediakan aplikasi
Laravel
Backend REST API
PostgreSQL
Database operasional
Apache Jena Fuseki
RDF triplestore
Frontend
Antarmuka pengguna
Protégé
Pengembangan ontologi
SHACL Validator
Validasi graf
Reasoner
Inferensi ontologi

Protégé dan reasoner untuk pengembangan ontologi tidak harus berjalan pada server produksi. Ontologi yang telah divalidasi dapat dipublikasikan ke lingkungan Fuseki.
11.2 Diagram Deployment
flowchart TB
    CLIENT["Browser Pengguna"]
    WEB["Web Server / Reverse Proxy"]
    APP["Laravel Application"]
    DB[("PostgreSQL")]
    FUSEKI["Apache Jena Fuseki"]
    RDF[("RDF Dataset")]
    ADMIN["Environment Pengembangan Ontologi"]
    PROTEGE["Protégé"]
    REASONER["HermiT"]
    VALIDATOR["SHACL Validator"]

    CLIENT --> WEB
    WEB --> APP
    APP --> DB
    APP --> FUSEKI
    FUSEKI --> RDF

    PROTEGE --> ADMIN
    REASONER --> ADMIN
    VALIDATOR --> ADMIN
    ADMIN --> RDF
11.3 Lingkungan Pengembangan
Lingkungan pengembangan disarankan terdiri dari:
Laravel development environment.
PostgreSQL development database.
Apache Jena Fuseki.
Protégé.
SHACL validation tools.
Dataset sintetis.
Setiap layanan sebaiknya dapat dijalankan dan diuji secara terpisah.

BAB XII. PENANGANAN KESALAHAN DAN KETERSEDIAAN
12.1 PostgreSQL Tidak Tersedia
Jika PostgreSQL tidak tersedia:
Pencarian utama dihentikan.
Sistem menampilkan pesan gangguan layanan.
Detail error internal tidak ditampilkan kepada pengguna.
Kejadian dicatat dalam log aplikasi.
12.2 Fuseki Tidak Tersedia
Jika Fuseki mengalami gangguan:
Pencarian atribut dasar dapat tetap dilakukan jika PostgreSQL tersedia.
Informasi semantik ditandai tidak tersedia.
Sistem tidak boleh mengarang hasil reasoning.
Gangguan dicatat dalam log.
Proses semantik dapat dicoba kembali sesuai kebijakan retry.
12.3 Data Tidak Ditemukan
Sistem menampilkan pesan bahwa tidak ada hasil yang sesuai dengan parameter pencarian.
Sistem tidak boleh menganggap bahwa tidak ditemukannya data berarti seseorang tidak terdaftar atau tidak memiliki dokumen.
12.4 Hasil Ambigu
Jika terdapat beberapa kandidat:
Sistem menandai hasil sebagai ambiguous.
Sistem tidak memilih identitas secara otomatis.
Informasi kandidat dibatasi sesuai hak akses.
Pengguna dapat melakukan pencarian ulang dengan atribut tambahan.

BAB XIII. PENGUJIAN SISTEM
13.1 Unit Testing
Menguji komponen secara individual:
SearchNormalizer.
EntityResolutionService.
SearchService.
SparqlService.
FusekiClient.
Authorization Service.
AuditService.
13.2 Integration Testing
Menguji integrasi:
Laravel dengan PostgreSQL.
Laravel dengan Fuseki.
PostgreSQL dengan proses pemetaan RDF.
RDF dengan SHACL.
Ontologi dengan reasoner.
13.3 Functional Testing
ID
Skenario
Hasil yang diharapkan
FT-01
Login valid
Pengguna masuk
FT-02
Login tidak valid
Akses ditolak
FT-03
Pencarian satu atribut
Validasi gagal
FT-04
Pencarian dua atribut
Proses pencarian berjalan
FT-05
Data ditemukan
Hasil ditampilkan
FT-06
Data tidak ditemukan
No Match
FT-07
Banyak kandidat
Ambiguous Match
FT-08
Pengguna tanpa izin
Akses ditolak
FT-09
Fuseki tidak tersedia
Informasi semantik ditandai tidak tersedia
FT-10
RDF tidak valid
Validasi SHACL gagal

13.4 Semantic Testing
Pengujian semantik mencakup:
Validasi class hierarchy.
Validasi object properties.
Validasi domain dan range.
Validasi cardinality.
Pengujian SPARQL query.
Pengujian inferensi reasoner.
Pengujian SHACL.
Pengujian konsistensi pemetaan PostgreSQL dan RDF.
13.5 Performance Testing
Target awal berdasarkan PRD:
Waktu respons pencarian p95 maksimal 3 detik pada dataset sintetis dan lingkungan pengujian yang ditentukan.
Query SPARQL tidak melakukan pemindaian graf yang tidak diperlukan.
Indeks PostgreSQL digunakan pada atribut pencarian.
Jumlah hasil dibatasi sesuai kebutuhan.
Proses reasoning tidak dijalankan ulang secara penuh pada setiap permintaan pencarian.
Target performa harus dievaluasi kembali ketika ukuran dataset dan jumlah pengguna meningkat.
13.6 Security Testing
Pengujian mencakup:
SQL Injection.
Cross-Site Scripting.
Broken Access Control.
Brute Force.
Session Management.
API Rate Limiting.
Kebocoran data pribadi.
Akses SPARQL tanpa otorisasi.
Penyalahgunaan pencarian massal.

BAB XIV. ROADMAP IMPLEMENTASI
Pengembangan dilakukan secara bertahap agar setiap lapisan dapat divalidasi sebelum integrasi penuh.
Tahap
Fokus
Output
1
Analisis kebutuhan
PRD dan SDD
2
Desain database
ERD dan skema PostgreSQL
3
Desain ontologi
OWL 2 DL
4
Validasi ontologi
SHACL dan reasoning
5
Backend dasar
Laravel REST API
6
Database integration
Laravel–PostgreSQL
7
Semantic integration
Laravel–Fuseki
8
Search implementation
Search dan Entity Resolution
9
Frontend
Antarmuka pencarian
10
Security implementation
RBAC, masking, audit
11
Integration testing
Sistem terintegrasi
12
Deployment
Aplikasi siap diuji

14.1 Prioritas Pengembangan
Prioritas 1 — Fondasi Sistem
Database PostgreSQL.
Struktur Laravel.
Autentikasi.
RBAC.
Dataset sintetis.
Prioritas 2 — Semantic Web
Class hierarchy.
Object properties.
Data properties.
RDF representation.
Fuseki.
SPARQL.
SHACL.
Prioritas 3 — Fitur Pencarian
Validasi dua atribut.
Normalisasi.
Entity resolution.
Semantic lookup.
Penggabungan hasil.
Prioritas 4 — Antarmuka dan Keamanan
Dashboard.
Halaman pencarian.
Hasil pencarian.
Masking.
Audit.
Rate limiting.
Prioritas 5 — Pengujian dan Deployment
Unit testing.
Integration testing.
Functional testing.
Semantic testing.
Security testing.
Deployment.

BAB XV. KESIMPULAN DESAIN
Berdasarkan rancangan di atas, sistem menggunakan arsitektur Hybrid Semantic Web yang menggabungkan teknologi relasional dan semantik.
Laravel menjadi pusat pemrosesan aplikasi dan API. PostgreSQL menangani data operasional dan informasi pribadi. Apache Jena Fuseki menyediakan penyimpanan graf RDF serta layanan SPARQL. Ontologi OWL 2 DL digunakan untuk merepresentasikan konsep dan hubungan administrasi kependudukan. SHACL digunakan untuk memastikan struktur graf memenuhi aturan validasi, sedangkan reasoning digunakan untuk melengkapi klasifikasi dan inferensi hubungan.
Pemisahan PostgreSQL dan RDF memungkinkan sistem memanfaatkan kemampuan pencarian relasional sekaligus kemampuan representasi pengetahuan semantik tanpa menjadikan graf sebagai tempat penyimpanan terbuka untuk seluruh informasi pribadi.
Sistem akhirnya berfungsi sebagai aplikasi pencarian informasi administrasi kependudukan yang terstruktur, dapat ditelusuri sumbernya, dan dibatasi berdasarkan kewenangan pengguna.

LAMPIRAN A. KEPUTUSAN DESAIN UTAMA
Aspek
Keputusan
Jenis sistem
Information Retrieval System
Pendekatan
Semantic Web
Backend
Laravel
Database operasional
PostgreSQL
Semantic repository
Apache Jena Fuseki
Ontology language
OWL 2 DL
Ontology editor
Protégé
Query language
SPARQL
Graph validation
SHACL
Reasoning
HermiT / reasoner kompatibel
Penyimpanan
Hybrid
Sumber data
Sintetis dan resmi dengan izin
Search input
Minimal dua atribut
Frontend
HTML, CSS, JavaScript
API
REST API
Security
Authentication, RBAC, masking, audit

LAMPIRAN B. ARTEFAK TEKNIS YANG HARUS DIHASILKAN
Dokumen SDD ini menjadi dasar untuk membuat artefak implementasi berikut:
database-erd.png — Entity Relationship Diagram PostgreSQL.
ontology-class-hierarchy.png — Diagram hierarki kelas ontologi.
ontology-properties.xlsx — Daftar object properties, data properties, domain, range, dan cardinality.
pao-ontology.owl — File ontologi OWL 2 DL.
pao-shapes.ttl — File aturan validasi SHACL.
system-architecture.png — Diagram arsitektur sistem.
sequence-search.png — Diagram sequence pencarian.
api-specification.yaml — Spesifikasi API.
database-schema.sql — Struktur tabel PostgreSQL.
synthetic-dataset — Dataset sintetis untuk pengujian.
Catatan: Seluruh artefak di atas merupakan target keluaran implementasi. Dokumen SDD ini belum berarti bahwa file-file tersebut telah dibuat atau sistem telah berjalan.

FINALISASI ENTITY RELATIONSHIP DIAGRAM (ERD)
Sistem Informasi Administrasi Kependudukan Berbasis Semantic Web
Versi: 1.0 — Finalisasi Desain
DBMS: PostgreSQL
Backend: Laravel
Semantic Repository: Apache Jena Fuseki
Model: Relational Database dengan integrasi RDF

BAB I. KEPUTUSAN DESAIN DATABASE
1.1 Prinsip Perancangan
Database dirancang menggunakan prinsip normalisasi relasional dengan tujuan:
Mengurangi redundansi data.
Menjaga integritas hubungan antarentitas.
Mendukung pencarian berdasarkan beberapa atribut identitas.
Menyimpan riwayat hubungan keluarga.
Menyimpan berbagai jenis dokumen administrasi kependudukan.
Menyimpan riwayat perubahan status dokumen.
Menelusuri asal dan waktu pembaruan data.
Mendukung pemetaan entitas PostgreSQL ke RDF.
PostgreSQL menjadi sumber data operasional utama. Apache Jena Fuseki hanya menyimpan representasi pengetahuan semantik dan referensi pseudonim.
1.2 Keputusan Struktur
No.
Keputusan
Alasan
1
Data penduduk disimpan di persons
Menjadi entitas utama
2
Identitas dipisahkan ke identities
Mendukung berbagai jenis identitas
3
Hubungan keluarga menggunakan person_relationships
Tidak menggandakan informasi orang tua
4
Keanggotaan keluarga menggunakan family_memberships
Mendukung riwayat perpindahan keluarga
5
Dokumen dipisahkan dari jenis dokumen
Mendukung banyak kategori dokumen
6
Subjek dokumen menggunakan document_subjects
Satu dokumen dapat berkaitan dengan beberapa orang
7
Status dokumen menggunakan tabel referensi dan histori
Mempertahankan riwayat status
8
Sumber data dipisahkan
Mendukung data sintetis dan sumber resmi
9
Wilayah menggunakan relasi hierarkis
Mendukung struktur wilayah administratif
10
Pemetaan RDF menggunakan semantic_resource_mappings
Menghubungkan PostgreSQL dengan Fuseki
11
Audit pencarian dipisahkan
Mendukung keamanan dan penelusuran aktivitas

1.3 Batasan Model
Database ini dirancang untuk menyimpan informasi dan referensi dokumen, bukan untuk memproses penerbitan dokumen.
Nomor identitas dan nomor dokumen yang bersifat sensitif harus dilindungi menggunakan enkripsi atau mekanisme tokenisasi. Data sintetis digunakan untuk pengembangan dan pengujian.

BAB II. DAFTAR ENTITAS
ERD final terdiri atas 19 tabel.
No.
Nama tabel
Fungsi
1
users
Akun pengguna aplikasi
2
roles
Peran pengguna
3
user_roles
Relasi pengguna dengan peran
4
persons
Data dasar penduduk
5
identities
Identitas penduduk
6
families
Data keluarga
7
family_memberships
Keanggotaan keluarga
8
person_relationships
Hubungan antarpenduduk
9
document_types
Kategori dokumen
10
documents
Informasi dokumen
11
document_subjects
Penduduk yang berkaitan dengan dokumen
12
document_statuses
Referensi status dokumen
13
document_status_history
Riwayat status dokumen
14
administrative_regions
Wilayah administratif
15
government_institutions
Instansi pemerintah
16
data_sources
Sumber informasi
17
data_sync_logs
Riwayat sinkronisasi
18
search_audit_logs
Riwayat aktivitas pencarian
19
semantic_resource_mappings
Pemetaan entitas ke RDF


BAB III. ENTITY RELATIONSHIP DIAGRAM
3.1 ERD Keseluruhan
erDiagram

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        timestamp created_at
        timestamp updated_at
    }

    ROLES {
        bigint id PK
        varchar name UK
        varchar description
    }

    USER_ROLES {
        bigint id PK
        bigint user_id FK
        bigint role_id FK
    }

    PERSONS {
        bigint id PK
        uuid person_reference UK
        varchar full_name
        date birth_date
        varchar gender_code
        bigint birth_region_id FK
        timestamp created_at
        timestamp updated_at
    }

    IDENTITIES {
        bigint id PK
        bigint person_id FK
        varchar identity_type
        text identity_number_encrypted
        varchar identity_number_hash
        date valid_from
        date valid_until
        timestamp created_at
    }

    FAMILIES {
        bigint id PK
        uuid family_reference UK
        timestamp created_at
        timestamp updated_at
    }

    FAMILY_MEMBERSHIPS {
        bigint id PK
        bigint family_id FK
        bigint person_id FK
        varchar membership_role
        date valid_from
        date valid_until
    }

    PERSON_RELATIONSHIPS {
        bigint id PK
        bigint person_id FK
        bigint related_person_id FK
        varchar relationship_type
        date valid_from
        date valid_until
    }

    DOCUMENT_TYPES {
        bigint id PK
        varchar code UK
        varchar name
        varchar category
        text description
    }

    DOCUMENTS {
        bigint id PK
        uuid document_reference UK
        bigint document_type_id FK
        bigint family_id FK
        bigint issued_by_id FK
        bigint issued_region_id FK
        bigint data_source_id FK
        text document_number_encrypted
        varchar document_number_hash
        date issue_date
        date expiry_date
        timestamp last_updated
    }

    DOCUMENT_SUBJECTS {
        bigint id PK
        bigint document_id FK
        bigint person_id FK
        varchar subject_role
    }

    DOCUMENT_STATUSES {
        bigint id PK
        varchar code UK
        varchar name
        text description
    }

    DOCUMENT_STATUS_HISTORY {
        bigint id PK
        bigint document_id FK
        bigint status_id FK
        bigint data_source_id FK
        timestamp valid_from
        timestamp valid_until
        timestamp recorded_at
        text status_note
    }

    ADMINISTRATIVE_REGIONS {
        bigint id PK
        bigint parent_region_id FK
        varchar region_code UK
        varchar region_name
        varchar region_type
    }

    GOVERNMENT_INSTITUTIONS {
        bigint id PK
        varchar institution_code UK
        varchar institution_name
        bigint region_id FK
    }

    DATA_SOURCES {
        bigint id PK
        varchar source_name
        varchar source_type
        varchar source_version
        timestamp last_sync_at
    }

    DATA_SYNC_LOGS {
        bigint id PK
        bigint data_source_id FK
        varchar sync_status
        integer records_processed
        integer records_failed
        timestamp started_at
        timestamp finished_at
    }

    SEARCH_AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        varchar search_type
        varchar search_result
        integer criteria_count
        varchar criteria_fingerprint
        timestamp searched_at
    }

    SEMANTIC_RESOURCE_MAPPINGS {
        bigint id PK
        bigint person_id FK
        bigint document_id FK
        bigint family_id FK
        varchar resource_uri UK
        varchar resource_type
        timestamp created_at
    }

    USERS ||--o{ USER_ROLES : has
    ROLES ||--o{ USER_ROLES : assigned

    PERSONS ||--o{ IDENTITIES : owns

    PERSONS ||--o{ FAMILY_MEMBERSHIPS : joins
    FAMILIES ||--o{ FAMILY_MEMBERSHIPS : contains

    PERSONS ||--o{ PERSON_RELATIONSHIPS : subject
    PERSONS ||--o{ PERSON_RELATIONSHIPS : related_person

    DOCUMENT_TYPES ||--o{ DOCUMENTS : classifies
    FAMILIES o|--o{ DOCUMENTS : associated_with
    GOVERNMENT_INSTITUTIONS o|--o{ DOCUMENTS : issues
    ADMINISTRATIVE_REGIONS o|--o{ DOCUMENTS : issued_in
    DATA_SOURCES ||--o{ DOCUMENTS : provides

    DOCUMENTS ||--o{ DOCUMENT_SUBJECTS : concerns
    PERSONS ||--o{ DOCUMENT_SUBJECTS : participates

    DOCUMENTS ||--o{ DOCUMENT_STATUS_HISTORY : has
    DOCUMENT_STATUSES ||--o{ DOCUMENT_STATUS_HISTORY : defines
    DATA_SOURCES ||--o{ DOCUMENT_STATUS_HISTORY : reports

    ADMINISTRATIVE_REGIONS o|--o{ ADMINISTRATIVE_REGIONS : hierarchy
    ADMINISTRATIVE_REGIONS o|--o{ PERSONS : birth_region
    ADMINISTRATIVE_REGIONS o|--o{ GOVERNMENT_INSTITUTIONS : located_in

    DATA_SOURCES ||--o{ DATA_SYNC_LOGS : records

    USERS ||--o{ SEARCH_AUDIT_LOGS : performs

    PERSONS o|--o{ SEMANTIC_RESOURCE_MAPPINGS : maps
    DOCUMENTS o|--o{ SEMANTIC_RESOURCE_MAPPINGS : maps
    FAMILIES o|--o{ SEMANTIC_RESOURCE_MAPPINGS : maps
3.2 Penjelasan Relasi Utama
A. Pengguna dan Role
users memiliki hubungan many-to-many dengan roles melalui user_roles.
Satu pengguna dapat memiliki beberapa peran. Satu peran juga dapat diberikan kepada banyak pengguna.
B. Penduduk dan Identitas
persons berelasi one-to-many dengan identities.
Satu penduduk dapat memiliki lebih dari satu catatan identitas, misalnya identitas lama dan identitas yang berlaku saat ini.
C. Penduduk dan Keluarga
Relasi penduduk dengan keluarga menggunakan family_memberships.
Pendekatan ini memungkinkan satu penduduk memiliki beberapa riwayat keanggotaan keluarga tanpa menghapus catatan sebelumnya.
D. Hubungan Antarpenduduk
person_relationships menyimpan hubungan seperti:
Mother.
Father.
Child.
Spouse.
Tabel ini memungkinkan sistem mencari nama ibu melalui relasi penduduk.
Contoh:
person_id
related_person_id
relationship_type
1
2
MOTHER
1
3
FATHER

Artinya penduduk dengan ID 1 memiliki hubungan ibu dengan penduduk ID 2 dan hubungan ayah dengan penduduk ID 3.
Relasi harus memiliki batasan agar satu orang tidak memiliki lebih dari satu relasi ibu atau ayah yang berlaku pada waktu yang sama.
E. Penduduk dan Dokumen
Relasi penduduk dengan dokumen menggunakan document_subjects.
Pendekatan ini diperlukan karena dokumen tertentu dapat melibatkan lebih dari satu orang.
Contohnya:
Akta kelahiran menghubungkan anak dan orang tua.
Akta perkawinan menghubungkan pasangan.
Dokumen keluarga dapat melibatkan beberapa anggota keluarga.
F. Dokumen dan Status
documents berelasi one-to-many dengan document_status_history.
Status terkini ditentukan dari riwayat status yang berlaku pada waktu tertentu, bukan dengan menghapus status lama.
G. Dokumen dan Sumber Data
data_sources menjadi referensi asal informasi.
Satu sumber dapat menyediakan banyak dokumen dan catatan status.
H. Entitas dan RDF
semantic_resource_mappings menghubungkan entitas PostgreSQL dengan URI resource RDF.
Dengan demikian, Laravel dapat memperoleh URI semantik berdasarkan referensi internal tanpa mengungkapkan identitas asli penduduk.

BAB IV. STRUKTUR TABEL DAN ATRIBUT
4.1 users
Menyimpan akun pengguna aplikasi.
Field
Tipe
Constraint
id
BIGINT
PK
name
VARCHAR(150)
NOT NULL
email
VARCHAR(255)
UNIQUE, NOT NULL
password
VARCHAR(255)
NOT NULL
created_at
TIMESTAMP


updated_at
TIMESTAMP



Password disimpan menggunakan hashing, bukan enkripsi yang dapat dibalik.
4.2 roles
Menyimpan daftar peran.
Field
Tipe
Constraint
id
BIGINT
PK
name
VARCHAR(50)
UNIQUE
description
TEXT
NULL

Nilai awal:
ADMINISTRATOR
OPERATOR
DATA_MANAGER
RESEARCHER
4.3 user_roles
Tabel penghubung pengguna dan peran.
Field
Tipe
Constraint
id
BIGINT
PK
user_id
BIGINT
FK users
role_id
BIGINT
FK roles

Constraint tambahan: UNIQUE (user_id, role_id).
4.4 persons
Menyimpan informasi dasar penduduk.
Field
Tipe
Constraint
id
BIGINT
PK
person_reference
UUID
UNIQUE, NOT NULL
full_name
VARCHAR(255)
NOT NULL
birth_date
DATE
NULL
gender_code
VARCHAR(20)
NULL
birth_region_id
BIGINT
FK, NULL
created_at
TIMESTAMP


updated_at
TIMESTAMP



person_reference merupakan identifier internal pseudonim dan bukan nomor identitas kependudukan.
4.5 identities
Menyimpan referensi identitas.
Field
Tipe
Constraint
id
BIGINT
PK
person_id
BIGINT
FK persons
identity_type
VARCHAR(50)
NOT NULL
identity_number_encrypted
TEXT
NOT NULL
identity_number_hash
VARCHAR(255)
UNIQUE sesuai ruang lingkup identitas
valid_from
DATE
NULL
valid_until
DATE
NULL
created_at
TIMESTAMP



Hash digunakan untuk pencarian exact match terhadap nomor identitas tanpa melakukan pencarian terhadap nilai enkripsi secara langsung. Gunakan keyed HMAC dengan secret yang dikelola secara aman, bukan hash biasa.
4.6 families
Menyimpan entitas keluarga.
Field
Tipe
Constraint
id
BIGINT
PK
family_reference
UUID
UNIQUE, NOT NULL
created_at
TIMESTAMP


updated_at
TIMESTAMP



Nomor Kartu Keluarga tidak ditempatkan sebagai identifier utama keluarga. Jika diperlukan, simpan pada tabel identitas dokumen dengan perlindungan yang sama seperti nomor dokumen lainnya.
4.7 family_memberships
Menyimpan keanggotaan keluarga beserta masa berlakunya.
Field
Tipe
Constraint
id
BIGINT
PK
family_id
BIGINT
FK families
person_id
BIGINT
FK persons
membership_role
VARCHAR(50)
NOT NULL
valid_from
DATE
NOT NULL
valid_until
DATE
NULL

Contoh membership_role:
HEAD_OF_FAMILY
SPOUSE
CHILD
OTHER
4.8 person_relationships
Menyimpan hubungan antarpenduduk.
Field
Tipe
Constraint
id
BIGINT
PK
person_id
BIGINT
FK persons
related_person_id
BIGINT
FK persons
relationship_type
VARCHAR(50)
NOT NULL
valid_from
DATE
NULL
valid_until
DATE
NULL

Contoh relationship type:
MOTHER
FATHER
CHILD
SPOUSE
person_id adalah pihak pertama dan related_person_id adalah pihak yang memiliki hubungan dengannya.
4.9 document_types
Menyimpan kategori dan jenis dokumen.
Field
Tipe
Constraint
id
BIGINT
PK
code
VARCHAR(50)
UNIQUE
name
VARCHAR(150)
NOT NULL
category
VARCHAR(100)
NOT NULL
description
TEXT
NULL

Contoh kategori:
IDENTITY_DOCUMENT
FAMILY_DOCUMENT
CIVIL_REGISTRATION_DOCUMENT
POPULATION_ADMINISTRATION_CERTIFICATE
4.10 documents
Menyimpan informasi dokumen.
Field
Tipe
Constraint
id
BIGINT
PK
document_reference
UUID
UNIQUE
document_type_id
BIGINT
FK document_types
family_id
BIGINT
FK families, NULL
issued_by_id
BIGINT
FK government_institutions, NULL
issued_region_id
BIGINT
FK administrative_regions, NULL
data_source_id
BIGINT
FK data_sources
document_number_encrypted
TEXT
NULL
document_number_hash
VARCHAR(255)
NULL
issue_date
DATE
NULL
expiry_date
DATE
NULL
last_updated
TIMESTAMP
NULL

Dokumen yang tidak memiliki nomor atau tanggal kedaluwarsa tetap dapat direpresentasikan.
4.11 document_subjects
Menghubungkan dokumen dengan penduduk yang terkait.
Field
Tipe
Constraint
id
BIGINT
PK
document_id
BIGINT
FK documents
person_id
BIGINT
FK persons
subject_role
VARCHAR(50)
NOT NULL

Contoh subject_role:
HOLDER
CHILD
MOTHER
FATHER
SPOUSE
FAMILY_MEMBER
Constraint: UNIQUE (document_id, person_id, subject_role).
4.12 document_statuses
Menyimpan daftar status dokumen.
Field
Tipe
Constraint
id
BIGINT
PK
code
VARCHAR(50)
UNIQUE
name
VARCHAR(100)
NOT NULL
description
TEXT
NULL

Nilai awal:
ACTIVE
INACTIVE
INVALID
REVOKED
UNKNOWN
Status ini merupakan klasifikasi sistem, bukan klaim bahwa sistem memiliki kewenangan untuk menetapkan keabsahan hukum suatu dokumen.
4.13 document_status_history
Menyimpan seluruh riwayat status dokumen.
Field
Tipe
Constraint
id
BIGINT
PK
document_id
BIGINT
FK documents
status_id
BIGINT
FK document_statuses
data_source_id
BIGINT
FK data_sources
valid_from
TIMESTAMP
NULL
valid_until
TIMESTAMP
NULL
recorded_at
TIMESTAMP
NOT NULL
status_note
TEXT
NULL

Status sebelumnya tidak dihapus ketika terdapat pembaruan.
4.14 administrative_regions
Menyimpan hierarki wilayah administratif.
Field
Tipe
Constraint
id
BIGINT
PK
parent_region_id
BIGINT
FK self-reference, NULL
region_code
VARCHAR(50)
UNIQUE
region_name
VARCHAR(150)
NOT NULL
region_type
VARCHAR(50)
NOT NULL

Contoh hierarki:
Province → Regency/City → District → Village.
parent_region_id memungkinkan struktur wilayah direpresentasikan secara hierarkis.
4.15 government_institutions
Menyimpan informasi instansi penerbit atau sumber administrasi.
Field
Tipe
Constraint
id
BIGINT
PK
institution_code
VARCHAR(50)
UNIQUE
institution_name
VARCHAR(255)
NOT NULL
region_id
BIGINT
FK administrative_regions, NULL

4.16 data_sources
Menyimpan informasi sumber data.
Field
Tipe
Constraint
id
BIGINT
PK
source_name
VARCHAR(255)
NOT NULL
source_type
VARCHAR(50)
NOT NULL
source_version
VARCHAR(100)
NULL
last_sync_at
TIMESTAMP
NULL

Jenis sumber:
SYNTHETIC
OFFICIAL
Sumber resmi hanya digunakan jika akses dan pemrosesannya memiliki dasar kewenangan yang sah.
4.17 data_sync_logs
Menyimpan riwayat sinkronisasi data.
Field
Tipe
Constraint
id
BIGINT
PK
data_source_id
BIGINT
FK data_sources
sync_status
VARCHAR(50)
NOT NULL
records_processed
INTEGER
DEFAULT 0
records_failed
INTEGER
DEFAULT 0
started_at
TIMESTAMP
NOT NULL
finished_at
TIMESTAMP
NULL

4.18 search_audit_logs
Menyimpan aktivitas pencarian pengguna.
Field
Tipe
Constraint
id
BIGINT
PK
user_id
BIGINT
FK users
search_type
VARCHAR(50)
NOT NULL
search_result
VARCHAR(50)
NOT NULL
criteria_count
INTEGER
NOT NULL
criteria_fingerprint
VARCHAR(255)
NULL
searched_at
TIMESTAMP
NOT NULL

criteria_fingerprint dapat digunakan untuk analisis pola pencarian tanpa menyimpan nilai identitas mentah. Hindari menyimpan hash sederhana dari nama atau tanggal lahir karena mudah ditebak.
4.19 semantic_resource_mappings
Menghubungkan entitas PostgreSQL dengan resource RDF.
Field
Tipe
Constraint
id
BIGINT
PK
person_id
BIGINT
FK persons, NULL
document_id
BIGINT
FK documents, NULL
family_id
BIGINT
FK families, NULL
resource_uri
VARCHAR(500)
UNIQUE, NOT NULL
resource_type
VARCHAR(50)
NOT NULL
created_at
TIMESTAMP
NOT NULL

Constraint penting:
Tepat satu dari person_id, document_id, atau family_id harus terisi.
URI resource harus unik.
Mapping tidak boleh berisi atribut identitas pribadi yang sensitif.

BAB V. ATURAN INTEGRITAS DAN CONSTRAINT
5.1 Primary Key
Setiap tabel memiliki primary key berupa BIGINT.
Identifier internal database tidak digunakan sebagai identifier publik.
5.2 Foreign Key
Seluruh hubungan antarentitas harus menggunakan foreign key.
Rekomendasi:
ON DELETE RESTRICT untuk dokumen, status, sumber, dan data historis.
ON DELETE CASCADE hanya untuk tabel penghubung yang aman, seperti user_roles, jika penghapusan akun memang diizinkan.
Hindari penghapusan otomatis pada data penduduk dan dokumen.
5.3 Constraint Hubungan Keluarga
Untuk relasi MOTHER dan FATHER:
Penduduk tidak boleh menjadi ibu bagi dirinya sendiri.
Penduduk tidak boleh menjadi ayah bagi dirinya sendiri.
Satu penduduk tidak boleh mempunyai lebih dari satu relasi MOTHER yang berlaku bersamaan.
Satu penduduk tidak boleh mempunyai lebih dari satu relasi FATHER yang berlaku bersamaan.
Relasi historis tetap disimpan.
Relasi terbalik seperti CHILD dapat diturunkan dari relasi orang tua jika desain aplikasi memilih satu arah sebagai sumber utama.
Untuk menjaga konsistensi, rekomendasinya adalah menyimpan relasi orang tua satu arah sebagai data kanonis dan memperoleh relasi anak melalui query atau view.
5.4 Constraint Keanggotaan Keluarga
valid_from wajib terisi.
valid_until harus lebih besar daripada valid_from jika tidak NULL.
Satu orang tidak boleh memiliki dua keanggotaan keluarga aktif yang saling bertentangan jika aturan bisnis tidak mengizinkannya.
Riwayat keluarga tidak boleh dihapus ketika terjadi perpindahan.
5.5 Constraint Dokumen
Setiap dokumen harus memiliki satu jenis dokumen.
Setiap dokumen harus memiliki sumber informasi.
Setiap dokumen yang mempunyai subjek harus memiliki minimal satu baris document_subjects.
Dokumen keluarga dapat memiliki family_id.
Dokumen tidak boleh dihapus hanya karena statusnya berubah.
5.6 Constraint Status
Setiap catatan status harus mengacu pada satu dokumen.
Setiap catatan status harus memiliki satu jenis status.
Setiap catatan status harus memiliki sumber informasi.
Riwayat status bersifat append-oriented.
Status terkini ditentukan berdasarkan masa berlaku dan waktu pencatatan.
5.7 Constraint Semantic Mapping
Untuk semantic_resource_mappings, tepat satu foreign key harus terisi.
Secara konseptual:
CHECK (
    num_nonnulls(person_id, document_id, family_id) = 1
)

BAB VI. INDEKS DATABASE
Indeks digunakan untuk meningkatkan performa pencarian.
Tabel
Kolom
Jenis
persons
person_reference
UNIQUE
persons
full_name
B-tree atau trigram
persons
birth_date
B-tree
identities
identity_number_hash
UNIQUE
person_relationships
person_id, relationship_type
B-tree
person_relationships
related_person_id
B-tree
family_memberships
family_id, person_id
B-tree
documents
document_reference
UNIQUE
documents
document_type_id
B-tree
documents
document_number_hash
UNIQUE sesuai ruang lingkup
document_subjects
document_id, person_id
B-tree
document_status_history
document_id, recorded_at
B-tree
administrative_regions
parent_region_id
B-tree
search_audit_logs
user_id, searched_at
B-tree
semantic_resource_mappings
resource_uri
UNIQUE

Untuk pencarian nama parsial, gunakan ekstensi PostgreSQL pg_trgm jika hasil pengujian menunjukkan bahwa pencarian B-tree tidak mencukupi.
Indeks harus ditentukan berdasarkan query aktual dan diuji menggunakan EXPLAIN ANALYZE.

BAB VII. STRATEGI PENCARIAN
7.1 Pencarian Berdasarkan Nama dan Tanggal Lahir
Pencarian dilakukan terhadap tabel persons.
SELECT
    p.id,
    p.person_reference,
    p.full_name,
    p.birth_date
FROM persons p
WHERE
    p.full_name = :full_name
    AND p.birth_date = :birth_date;
7.2 Pencarian Berdasarkan Nama dan Nama Ibu
Nama ibu diperoleh melalui person_relationships.
SELECT
    child.id,
    child.person_reference,
    child.full_name,
    mother.full_name AS mother_name
FROM persons child
JOIN person_relationships rel
    ON rel.person_id = child.id
JOIN persons mother
    ON mother.id = rel.related_person_id
WHERE
    child.full_name = :full_name
    AND rel.relationship_type = 'MOTHER'
    AND mother.full_name = :mother_name;
7.3 Pencarian Berdasarkan Tiga Atribut
SELECT
    child.id,
    child.person_reference,
    child.full_name,
    child.birth_date,
    mother.full_name AS mother_name
FROM persons child
JOIN person_relationships rel
    ON rel.person_id = child.id
JOIN persons mother
    ON mother.id = rel.related_person_id
WHERE
    child.full_name = :full_name
    AND child.birth_date = :birth_date
    AND rel.relationship_type = 'MOTHER'
    AND mother.full_name = :mother_name;
Query di atas merupakan contoh konseptual. Implementasi harus menambahkan pemeriksaan masa berlaku relasi, pembatasan akses, normalisasi, dan penanganan hasil ambigu.

BAB VIII. INTEGRASI DENGAN SEMANTIC WEB
8.1 Hubungan PostgreSQL dan RDF
PostgreSQL menyimpan informasi operasional. Fuseki menyimpan representasi semantik.
PostgreSQL
RDF
persons
pao:Citizen
families
pao:FamilyUnit
person_relationships
pao:ParentChildRelationship
documents
pao:PopulationDocument
document_types
pao:DocumentType
document_statuses
pao:DocumentStatus
document_status_history
pao:DocumentStatusAssertion
data_sources
pao:DataProvenance

8.2 Contoh Pemetaan
PostgreSQL:
persons.id = 1
persons.person_reference = 8d0... (UUID)
RDF:
@prefix pao: <http://example.org/pao#> .

pao:person_8d0
    a pao:Citizen .
URI di atas hanya ilustrasi. Dalam implementasi, URI dibuat dari identifier pseudonim yang stabil dan tidak berasal dari nomor identitas asli.
8.3 Alur Pemetaan
Laravel membaca data yang diizinkan dari PostgreSQL.
Semantic Service mengambil referensi entitas.
Sistem membentuk resource RDF.
Relasi antarentitas diterjemahkan menjadi object properties.
RDF divalidasi dengan SHACL.
Data yang lolos validasi dimuat ke Fuseki.
Laravel menyimpan atau memperbarui pemetaan URI.
8.4 Prinsip Sinkronisasi
PostgreSQL menjadi sumber kebenaran operasional.
Fuseki merupakan representasi semantik yang dapat dibangun ulang.
Sinkronisasi harus idempotent.
Setiap perubahan harus dapat ditelusuri ke sumbernya.
Data sensitif tidak boleh masuk ke graf publik.
Kegagalan sinkronisasi tidak boleh merusak data utama.

BAB IX. REKOMENDASI IMPLEMENTASI
9.1 Urutan Pembuatan Tabel
roles
users
user_roles
administrative_regions
persons
identities
families
family_memberships
person_relationships
government_institutions
data_sources
document_types
document_statuses
documents
document_subjects
document_status_history
data_sync_logs
search_audit_logs
semantic_resource_mappings
Urutan tersebut mempertimbangkan ketergantungan foreign key. Migration Laravel dapat dibuat berdasarkan urutan ini.
9.2 Rekomendasi Laravel Model
Model
Tabel
Relasi utama
User
users
belongsToMany Role
Role
roles
belongsToMany User
Person
persons
hasMany Identity
Identity
identities
belongsTo Person
Family
families
hasMany FamilyMembership
FamilyMembership
family_memberships
belongsTo Family dan Person
PersonRelationship
person_relationships
belongsTo dua Person
Document
documents
belongsTo DocumentType
DocumentSubject
document_subjects
belongsTo Document dan Person
DocumentType
document_types
hasMany Document
DocumentStatus
document_statuses
hasMany DocumentStatusHistory
DocumentStatusHistory
document_status_history
belongsTo Document
AdministrativeRegion
administrative_regions
parent-child
GovernmentInstitution
government_institutions
belongsTo AdministrativeRegion
DataSource
data_sources
hasMany Document dan DataSyncLog
DataSyncLog
data_sync_logs
belongsTo DataSource
SearchAuditLog
search_audit_logs
belongsTo User
SemanticResourceMapping
semantic_resource_mappings
belongsTo entitas yang dipetakan

9.3 Pengujian Database
Pengujian harus memastikan:
Primary key dan foreign key berjalan.
Tidak ada relasi penduduk yang mengarah ke dirinya sendiri.
Riwayat keluarga dapat disimpan.
Riwayat status dokumen tidak hilang.
Satu dokumen dapat memiliki beberapa subjek.
Pencarian nama ibu berjalan melalui relasi.
Nomor identitas tidak tersimpan sebagai teks biasa.
URI RDF dapat dipetakan secara konsisten.
Query pencarian memiliki performa yang memadai.

BAB X. HASIL FINALISASI
ERD PostgreSQL telah ditetapkan dengan 19 entitas utama yang mencakup:
Manajemen pengguna dan role.
Data penduduk dan identitas.
Hubungan keluarga dan keanggotaan keluarga.
Klasifikasi dan informasi dokumen.
Subjek dokumen.
Riwayat status dokumen.
Wilayah administratif dan instansi pemerintah.
Sumber data dan sinkronisasi.
Audit pencarian.
Pemetaan PostgreSQL ke RDF.
Desain ini mendukung kebutuhan pencarian administratif dengan minimal dua atribut identitas, penelusuran hubungan keluarga, pengelompokan dokumen, pengelolaan status historis, serta integrasi dengan ontologi PAO.
ERD ini menjadi baseline desain database untuk tahap implementasi Laravel. Perubahan berikutnya sebaiknya dilakukan melalui revisi versi desain, bukan dengan mengubah struktur tabel secara tidak terdokumentasi.






