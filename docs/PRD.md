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

