# Hasil Pemeriksaan Struktur OWL/RDF

- Tanggal eksekusi: 2026-12-18 13:16:55 WIB
- Lingkungan: PHP 8.5.12, Java 17.0.12, Apache Jena (classpath tools/validation/target/classpath.txt)
- Metode: pemeriksaan file + riot --validate/--count + query arq atas ontologi aktual

| Kode | Aspek | Status | Detail |
|---|---|---|---|
| OWL-01 | File ontologi tersedia | Berhasil | Semua file ditemukan dan terbaca. Ukuran (byte): {'ontology/population-administration.owl': 27523, 'ontology/population-administration.ttl': 12000, 'ontology/population-shapes.ttl': 3023, 'ontology/synthetic-individuals.ttl': 4818} |
| OWL-02 | Sintaks RDF | Berhasil | Semua file Turtle/fixture lolos validasi sintaks riot. |
| OWL-03 | Deklarasi ontologi | Berhasil | Metadata ontologi terbaca via SPARQL. |
| OWL-04 | Deklarasi kelas | Berhasil | Jumlah kelas terdeteksi: 41. |
| OWL-05 | Object Property | Berhasil | Jumlah object property: 15. |
| OWL-06 | Datatype Property | Berhasil | Jumlah datatype property: 18. |
| OWL-07 | Domain dan Range | Berhasil | Total baris properti: 33. Properti tanpa domain: 0. Properti tanpa range: 0. |
| OWL-08 | Individu | Berhasil | Jumlah baris individu/tipe (synthetic-individuals.ttl, limit 200): 19. |
| OWL-09 | Namespace | Berhasil | Prefix terdeklarasi: 6. Namespace utama: http://example.org/pao# |
| OWL-10 | RDF Graph | Berhasil | Graph TTL dapat dimuat/dihitung oleh riot. |

## Bukti Ringkas

### OWL-02 - Sintaks RDF

```
[main] INFO org.apache.jena.riot - File: ontology/population-administration.ttl
[main] INFO org.apache.jena.riot - File: ontology/population-shapes.ttl
[main] INFO org.apache.jena.riot - File: ontology/synthetic-individuals.ttl
[main] INFO org.apache.jena.riot - File: ontology/fixtures/invalid-document.ttl
```

### OWL-03 - Deklarasi ontologi

```
?ont	?label	?version	?versionIRI	?creator
<http://example.org/pao>	"Population Administration Ontology (PAO)"@en	"1.0.0"	<http://example.org/pao/1.0.0>	"PAO Semantic Project"
```

### OWL-04 - Deklarasi kelas

```
<http://example.org/pao#AdministrativeRegion>
<http://example.org/pao#ArrivalCertificate>
<http://example.org/pao#BirthCertificate>
<http://example.org/pao#ChildIdentityCard>
<http://example.org/pao#ChildLegitimationCertificate>
<http://example.org/pao#ChildRecognitionCertificate>
<http://example.org/pao#Citizen>
<http://example.org/pao#City>
<http://example.org/pao#CivilRegistrationDocument>
<http://example.org/pao#DataProvenance>
<http://example.org/pao#DeathCertificate>
<http://example.org/pao#District>
<http://example.org/pao#DivorceCertificate>
<http://example.org/pao#DocumentStatus>
<http://example.org/pao#DocumentStatusAssertion>
<http://example.org/pao#DocumentType>
<http://example.org/pao#ElectronicIdentityCard>
<http://example.org/pao#Family>
<http://example.org/pao#FamilyCard>
<http://example.org/pao#FamilyDocument>
<http://example.org/pao#FamilyMembership>
<http://example.org/pao#FamilyRelationship>
<http://example.org/pao#FamilyUnit>
<http://example.org/pao#GovernmentInstitution>
<http://example.org/pao#Identity>
<http://example.org/pao#IdentityDocument>
<http://example.org/pao#MarriageCertificate>
<http://example.org/pao#MovingCertificate>
<http://example.org/pao#OfficialDataSource>
<http://example.org/pao#OtherPopulationCertificate>
<http://example.org/pao#ParentChildRelationship>
<http://example.org/pao#Person>
<http://example.org/pao#PersonalIdentity>
<http://example.org/pao#PopulationAdministrationCertificate>
<http://example.org/pao#PopulationDocument>
<http://example.org/pao#Province>
<http://example.org/pao#Regency>
<http://example.org/pao#SpouseRelationship>
<http://example.org/pao#SyntheticDataSource>
<http://example.org/pao#TemporaryResidenceCertificate>
<http://example.org/pao#Village>
```

### OWL-05 - Object Property

```
<http://example.org/pao#assertsStatus>
<http://example.org/pao#belongsToFamily>
<http://example.org/pao#hasChild>
<http://example.org/pao#hasDocument>
<http://example.org/pao#hasDocumentType>
<http://example.org/pao#hasFamilyMember>
<http://example.org/pao#hasFather>
<http://example.org/pao#hasIdentity>
<http://example.org/pao#hasMother>
<http://example.org/pao#hasParent>
<http://example.org/pao#hasStatusAssertion>
<http://example.org/pao#issuedBy>
<http://example.org/pao#issuedInRegion>
<http://example.org/pao#residesIn>
<http://example.org/pao#sourcedFrom>
```

### OWL-06 - Datatype Property

```
<http://example.org/pao#birthDate>
<http://example.org/pao#documentDescription>
<http://example.org/pao#documentExpiryDate>
<http://example.org/pao#documentIssueDate>
<http://example.org/pao#documentLastUpdated>
<http://example.org/pao#documentReference>
<http://example.org/pao#fullName>
<http://example.org/pao#genderCode>
<http://example.org/pao#identityReference>
<http://example.org/pao#personReference>
<http://example.org/pao#sourceName>
<http://example.org/pao#sourceType>
<http://example.org/pao#sourceUpdatedAt>
<http://example.org/pao#sourceVersion>
<http://example.org/pao#statusNote>
<http://example.org/pao#statusRecordedAt>
<http://example.org/pao#statusValidFrom>
<http://example.org/pao#statusValidUntil>
```

### OWL-07 - Domain dan Range

```
?p	?domain	?range
<http://example.org/pao#assertsStatus>	<http://example.org/pao#DocumentStatusAssertion>	<http://example.org/pao#DocumentStatus>
<http://example.org/pao#belongsToFamily>	<http://example.org/pao#Citizen>	<http://example.org/pao#FamilyUnit>
<http://example.org/pao#birthDate>	<http://example.org/pao#Person>	<http://www.w3.org/2001/XMLSchema#date>
<http://example.org/pao#documentDescription>	<http://example.org/pao#PopulationDocument>	<http://www.w3.org/2001/XMLSchema#string>
<http://example.org/pao#documentExpiryDate>	<http://example.org/pao#PopulationDocument>	<http://www.w3.org/2001/XMLSchema#date>
<http://example.org/pao#documentIssueDate>	<http://example.org/pao#PopulationDocument>	<http://www.w3.org/2001/XMLSchema#date>
<http://example.org/pao#documentLastUpdated>	<http://example.org/pao#PopulationDocument>	<http://www.w3.org/2001/XMLSchema#dateTime>
<http://example.org/pao#documentReference>	<http://example.org/pao#PopulationDocument>	<http://www.w3.org/2001/XMLSchema#string>
<http://example.org/pao#fullName>	<http://example.org/pao#Person>	<http://www.w3.org/2001/XMLSchema#string>
<http://example.org/pao#genderCode>	<http://example.org/pao#Person>	<http://www.w3.org/2001/XMLSchema#string>
<http://example.org/pao#hasChild>	<http://example.org/pao#Citizen>	<http://example.org/pao#Citizen>
<http://example.org/pao#hasDocument>	<http://example.org/pao#Citizen>	<http://example.org/pao#PopulationDocument>
<http://example.org/pao#hasDocumentType>	<http://example.org/pao#PopulationDocument>	<http://example.org/pao#DocumentType>
<http://example.org/pao#hasFamilyMember>	<http://example.org/pao#FamilyUnit>	<http://example.org/pao#Citizen>
<http://example.org/pao#hasFather>	<http://example.org/pao#Citizen>	<http://example.org/pao#Citizen>
<http://example.org/pao#hasIdentity>	<http://example.org/pao#Citizen>	<http://example.org/pao#PersonalIdentity>
<http://example.org/pao#hasMother>	<http://example.org/pao#Citizen>	<http://example.org/pao#Citizen>
<http://example.org/pao#hasParent>	<http://example.org/pao#Citizen>	<http://example.org/pao#Citizen>
<http://example.org/pao#hasStatusAssertion>	<http://example.org/pao#PopulationDocument>	<http://example.org/pao#DocumentStatusAssertion>
<http://example.org/pao#identityReference>	<http://example.org/pao#PersonalIdentity>	<http://www.w3.org/2001/XMLSchema#string>
<http://example.org/pao#issuedBy>	<http://example.org/pao#PopulationDocument>	<http://example.org/pao#GovernmentInstitution>
<http://example.org/pao#issuedInRegion>	<http://example.org/pao#PopulationDocument>	<http://example.org/pao#AdministrativeRegion>
<http://example.org/pao#personReference>	<http://example.org/pao#Citizen>	<http://www.w3.org/2001/XMLSchema#string>
<http://example.org/pao#residesIn>	<http://example.org/pao#Citizen>	<http://example.org/pao#AdministrativeRegion>
<http://example.org/pao#sourceName>	<http://example.org/pao#DataProvenance>	<http://www.w3.org/2001/XMLSchema#string>
<http://example.org/pao#sourceType>	<http:
```

### OWL-08 - Individu

```
?s	?type
<http://example.org/pao#birthCertificateType>	<http://example.org/pao#DocumentType>
<http://example.org/pao#city_bandung>	<http://example.org/pao#City>
<http://example.org/pao#disdukcapil_bandung>	<http://example.org/pao#GovernmentInstitution>
<http://example.org/pao#district_sukajadi>	<http://example.org/pao#District>
<http://example.org/pao#document_001>	<http://example.org/pao#ElectronicIdentityCard>
<http://example.org/pao#document_002>	<http://example.org/pao#BirthCertificate>
<http://example.org/pao#family_001>	<http://example.org/pao#FamilyUnit>
<http://example.org/pao#identity_001>	<http://example.org/pao#PersonalIdentity>
<http://example.org/pao#identity_002>	<http://example.org/pao#PersonalIdentity>
<http://example.org/pao#identity_003>	<http://example.org/pao#PersonalIdentity>
<http://example.org/pao#ktpType>	<http://example.org/pao#DocumentType>
<http://example.org/pao#person_001>	<http://example.org/pao#Citizen>
<http://example.org/pao#person_002>	<http://example.org/pao#Citizen>
<http://example.org/pao#person_003>	<http://example.org/pao#Citizen>
<http://example.org/pao#province_java_barat>	<http://example.org/pao#Province>
<http://example.org/pao#statusAssertion_001>	<http://example.org/pao#DocumentStatusAssertion>
<http://example.org/pao#statusAssertion_002>	<http://example.org/pao#DocumentStatusAssertion>
<http://example.org/pao#syntheticSource>	<http://example.org/pao#SyntheticDataSource>
<http://example.org/pao#village_sukawarna>	<http://example.org/pao#Village>
```

### OWL-09 - Namespace

```
pao: http://example.org/pao#
owl: http://www.w3.org/2002/07/owl#
rdf: http://www.w3.org/1999/02/22-rdf-syntax-ns#
rdfs: http://www.w3.org/2000/01/rdf-schema#
xsd: http://www.w3.org/2001/XMLSchema#
dct: http://purl.org/dc/terms/
```

### OWL-10 - RDF Graph

```
[main] INFO org.apache.jena.riot - File: ontology/population-administration.ttl
ontology/population-administration.ttl : Triples = 280
[main] INFO org.apache.jena.riot - File: ontology/synthetic-individuals.ttl
ontology/synthetic-individuals.ttl : Triples = 87
[main] INFO org.apache.jena.riot - File: ontology/population-shapes.ttl
ontology/population-shapes.ttl : Triples = 74
Total           : 0.56 sec : 441 Triples : 786.10 per second
```

