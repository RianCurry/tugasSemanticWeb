<?php

namespace Database\Seeders;

use App\Enums\MembershipRole;
use App\Enums\RelationshipType;
use App\Models\AdministrativeRegion;
use App\Models\DataSource;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentStatusHistory;
use App\Models\DocumentSubject;
use App\Models\DocumentType;
use App\Models\Family;
use App\Models\FamilyMembership;
use App\Models\GovernmentInstitution;
use App\Models\Identity;
use App\Models\Person;
use App\Models\PersonRelationship;
use App\Services\Security\PiiProtector;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds exactly 100 synthetic dummy residents for testing.
 *
 * Every record uses deterministic references and synthetic identifiers that
 * are clearly marked as test data. The seeder is idempotent and never deletes
 * existing residents. Sensitive values are encrypted/fingerprinted through
 * PiiProtector just like the rest of the application.
 */
class DummyPopulationSeeder extends Seeder
{
    public const PERSON_REFERENCE_PREFIX = 'd0000000-0000-4000-8000-';

    public const FAMILY_REFERENCE_PREFIX = 'd0000001-0000-4000-8000-';

    public const DOCUMENT_REFERENCE_PREFIX = 'd0000002-0000-4000-8000-';

    public const IDENTITY_TYPE = 'NIK_DUMMY';

    public const IDENTITY_NUMBER_PREFIX = '9999';

    public const DOCUMENT_NUMBER_PREFIX = 'DUMMY-PAO-DOC-';

    public const KTP_ELIGIBILITY_REFERENCE_DATE = '2026-12-17';

    private DataSource $source;

    private PiiProtector $protector;

    /** @var array<string, DocumentType> */
    private array $documentTypes = [];

    /** @var array<string, DocumentStatus> */
    private array $documentStatuses = [];

    public function run(): void
    {
        $this->ensureReferenceData();

        $geography = $this->ensureGeography();

        $this->source = DataSource::query()
            ->where('source_name', 'DUKCAPIL_SIMULASI')
            ->firstOrFail();
        $this->protector = app(PiiProtector::class);
        $this->documentTypes = DocumentType::query()
            ->whereIn('code', ['AKTA_KELAHIRAN', 'KARTU_KELUARGA', 'KTP_EL', 'AKTA_PERKAWINAN'])
            ->get()
            ->keyBy('code')
            ->all();
        $this->documentStatuses = DocumentStatus::query()
            ->whereIn('code', ['VALID', 'EXPIRED', 'PENDING', 'REVOKED'])
            ->get()
            ->keyBy('code')
            ->all();

        $families = $this->familyDefinitions();
        $documentlessSequences = [19, 47, 73, 91];
        $missingKtpSequences = [11, 33, 58, 82];
        $missingAktaSequences = [20, 48, 68, 88, 100];
        $familiesWithoutMarriageCertificate = [5, 11, 18, 23];
        $familiesWithoutFamilyCard = [15, 22];

        DB::transaction(function () use (
            $families,
            $geography,
            $documentlessSequences,
            $missingKtpSequences,
            $missingAktaSequences,
            $familiesWithoutMarriageCertificate,
            $familiesWithoutFamilyCard,
        ): void {
            $documentSequence = 0;

            foreach ($families as $familyIndex => $definition) {
                $familyNumber = $familyIndex + 1;
                $family = Family::updateOrCreate(
                    ['family_reference' => self::FAMILY_REFERENCE_PREFIX.sprintf('%012d', $familyNumber)],
                    [],
                );

                $geo = $geography[$definition['region_code']];
                $fatherSequence = $familyIndex * 4 + 1;
                $motherSequence = $fatherSequence + 1;
                $firstChildSequence = $fatherSequence + 2;
                $secondChildSequence = $fatherSequence + 3;

                $father = $this->createPerson($definition['father'], $fatherSequence, $geo, $this->protector);
                $mother = $this->createPerson($definition['mother'], $motherSequence, $geo, $this->protector);
                $firstChild = $this->createPerson($definition['children'][0], $firstChildSequence, $geo, $this->protector);
                $secondChild = $this->createPerson($definition['children'][1], $secondChildSequence, $geo, $this->protector);

                $marriageDate = CarbonImmutable::parse($definition['children'][0]['birth_date'])
                    ->subYear()
                    ->toDateString();

                $this->createMembership($family, $father, MembershipRole::Head->value, $marriageDate);
                $this->createMembership($family, $mother, MembershipRole::Spouse->value, $marriageDate);
                $this->createMembership($family, $firstChild, MembershipRole::Child->value, $definition['children'][0]['birth_date']);
                $this->createMembership($family, $secondChild, MembershipRole::Child->value, $definition['children'][1]['birth_date']);

                $this->createSpouseRelationship($father, $mother, $marriageDate);
                $this->createParentRelationships($firstChild, $mother, $father, $definition['children'][0]['birth_date']);
                $this->createParentRelationships($secondChild, $mother, $father, $definition['children'][1]['birth_date']);

                $members = [
                    ['person' => $father, 'sequence' => $fatherSequence],
                    ['person' => $mother, 'sequence' => $motherSequence],
                    ['person' => $firstChild, 'sequence' => $firstChildSequence],
                    ['person' => $secondChild, 'sequence' => $secondChildSequence],
                ];

                $documentMembers = array_values(array_filter(
                    $members,
                    static fn (array $member): bool => ! in_array($member['sequence'], $documentlessSequences, true),
                ));

                if (! in_array($familyNumber, $familiesWithoutFamilyCard, true) && $documentMembers !== []) {
                    $familyCardSubjects = [];

                    foreach ($documentMembers as $position => $member) {
                        $familyCardSubjects[$member['person']->id] = $position === 0 ? 'OWNER' : 'SUBJECT';
                    }

                    $this->createDocument(
                        $documentSequence,
                        'KARTU_KELUARGA',
                        $family,
                        $geo,
                        $familyCardSubjects,
                        $marriageDate,
                        null,
                    );
                }

                $parentMembers = array_values(array_filter(
                    $documentMembers,
                    static fn (array $member): bool => in_array($member['sequence'], [$fatherSequence, $motherSequence], true),
                ));

                if (! in_array($familyNumber, $familiesWithoutMarriageCertificate, true) && $parentMembers !== []) {
                    $marriageSubjects = [];

                    foreach ($parentMembers as $position => $member) {
                        $marriageSubjects[$member['person']->id] = $position === 0 ? 'OWNER' : 'SUBJECT';
                    }

                    $this->createDocument(
                        $documentSequence,
                        'AKTA_PERKAWINAN',
                        $family,
                        $geo,
                        $marriageSubjects,
                        $marriageDate,
                        null,
                    );
                }

                foreach ($members as $member) {
                    $sequence = $member['sequence'];
                    $person = $member['person'];
                    $birthDate = $person->birth_date?->toDateString();

                    if (
                        $birthDate === null
                        || in_array($sequence, $documentlessSequences, true)
                        || in_array($sequence, $missingKtpSequences, true)
                        || ! $this->isKtpEligible($birthDate)
                    ) {
                        continue;
                    }

                    $issueDate = CarbonImmutable::parse($birthDate)->addYears(17)->toDateString();
                    $expiryDate = CarbonImmutable::parse($issueDate)->addYears(5)->toDateString();

                    $this->createDocument(
                        $documentSequence,
                        'KTP_EL',
                        $family,
                        $geo,
                        [$person->id => 'OWNER'],
                        $issueDate,
                        $expiryDate,
                    );
                }

                foreach ([
                    ['person' => $firstChild, 'sequence' => $firstChildSequence, 'birth_date' => $definition['children'][0]['birth_date']],
                    ['person' => $secondChild, 'sequence' => $secondChildSequence, 'birth_date' => $definition['children'][1]['birth_date']],
                ] as $child) {
                    if (
                        in_array($child['sequence'], $documentlessSequences, true)
                        || in_array($child['sequence'], $missingAktaSequences, true)
                    ) {
                        continue;
                    }

                    $issueDate = CarbonImmutable::parse($child['birth_date'])->addDays(30)->toDateString();

                    $this->createDocument(
                        $documentSequence,
                        'AKTA_KELAHIRAN',
                        $family,
                        $geo,
                        [$child['person']->id => 'OWNER'],
                        $issueDate,
                        null,
                    );
                }
            }
        });

        $this->command?->info(sprintf(
            'Data dummy PAO siap: %d penduduk berpenanda, %d keluarga.',
            Person::query()->whereRaw('person_reference::text LIKE ?', [self::PERSON_REFERENCE_PREFIX.'%'])->count(),
            Family::query()->whereRaw('family_reference::text LIKE ?', [self::FAMILY_REFERENCE_PREFIX.'%'])->count(),
        ));
    }

    private function ensureReferenceData(): void
    {
        $required = DataSource::query()->where('source_name', 'DUKCAPIL_SIMULASI')->exists()
            && DocumentType::query()->where('code', 'KTP_EL')->exists()
            && DocumentType::query()->where('code', 'KARTU_KELUARGA')->exists()
            && DocumentType::query()->where('code', 'AKTA_KELAHIRAN')->exists()
            && DocumentType::query()->where('code', 'AKTA_PERKAWINAN')->exists()
            && DocumentStatus::query()->where('code', 'VALID')->exists()
            && DocumentStatus::query()->where('code', 'EXPIRED')->exists()
            && DocumentStatus::query()->where('code', 'PENDING')->exists()
            && DocumentStatus::query()->where('code', 'REVOKED')->exists()
            && AdministrativeRegion::query()->where('region_code', '3273010001')->exists();

        if (! $required) {
            $this->call(ReferenceDataSeeder::class);
        }
    }

    /**
     * @return array<string, array{village_id: int, city_id: int, institution_id: int}>
     */
    private function ensureGeography(): array
    {
        $provinces = [
            '32' => [
                'name' => 'Jawa Barat',
                'cities' => [
                    '3273' => [
                        'name' => 'Kota Bandung',
                        'districts' => [
                            '3273010' => [
                                'name' => 'Kecamatan Sukajadi',
                                'villages' => ['3273010001' => 'Kelurahan Sukawarna'],
                            ],
                        ],
                    ],
                    '3271' => [
                        'name' => 'Kota Bogor',
                        'districts' => [
                            '3271010' => [
                                'name' => 'Kecamatan Bogor Tengah',
                                'villages' => ['3271010001' => 'Kelurahan Pabaton'],
                            ],
                        ],
                    ],
                ],
            ],
            '31' => [
                'name' => 'DKI Jakarta',
                'cities' => [
                    '3171' => [
                        'name' => 'Kota Jakarta Selatan',
                        'districts' => [
                            '3171010' => [
                                'name' => 'Kecamatan Tebet',
                                'villages' => ['3171010001' => 'Kelurahan Tebet Barat'],
                            ],
                        ],
                    ],
                ],
            ],
            '33' => [
                'name' => 'Jawa Tengah',
                'cities' => [
                    '3374' => [
                        'name' => 'Kota Semarang',
                        'districts' => [
                            '3374010' => [
                                'name' => 'Kecamatan Gajahmungkur',
                                'villages' => ['3374010001' => 'Kelurahan Bendungan'],
                            ],
                        ],
                    ],
                ],
            ],
            '35' => [
                'name' => 'Jawa Timur',
                'cities' => [
                    '3578' => [
                        'name' => 'Kota Surabaya',
                        'districts' => [
                            '3578010' => [
                                'name' => 'Kecamatan Wonokromo',
                                'villages' => ['3578010001' => 'Kelurahan Darmo'],
                            ],
                        ],
                    ],
                ],
            ],
            '34' => [
                'name' => 'DI Yogyakarta',
                'cities' => [
                    '3471' => [
                        'name' => 'Kota Yogyakarta',
                        'districts' => [
                            '3471010' => [
                                'name' => 'Kecamatan Gondokusuman',
                                'villages' => ['3471010001' => 'Kelurahan Terban'],
                            ],
                        ],
                    ],
                ],
            ],
            '12' => [
                'name' => 'Sumatera Utara',
                'cities' => [
                    '1275' => [
                        'name' => 'Kota Medan',
                        'districts' => [
                            '1275010' => [
                                'name' => 'Kecamatan Medan Baru',
                                'villages' => ['1275010001' => 'Kelurahan Padang Bulan'],
                            ],
                        ],
                    ],
                ],
            ],
            '73' => [
                'name' => 'Sulawesi Selatan',
                'cities' => [
                    '7371' => [
                        'name' => 'Kota Makassar',
                        'districts' => [
                            '7371010' => [
                                'name' => 'Kecamatan Rappocini',
                                'villages' => ['7371010001' => 'Kelurahan Ballaparang'],
                            ],
                        ],
                    ],
                ],
            ],
            '51' => [
                'name' => 'Bali',
                'cities' => [
                    '5171' => [
                        'name' => 'Kota Denpasar',
                        'districts' => [
                            '5171010' => [
                                'name' => 'Kecamatan Denpasar Selatan',
                                'villages' => ['5171010001' => 'Kelurahan Sanur'],
                            ],
                        ],
                    ],
                ],
            ],
            '13' => [
                'name' => 'Sumatera Barat',
                'cities' => [
                    '1371' => [
                        'name' => 'Kota Padang',
                        'districts' => [
                            '1371010' => [
                                'name' => 'Kecamatan Padang Utara',
                                'villages' => ['1371010001' => 'Kelurahan Lolong Belanti'],
                            ],
                        ],
                    ],
                ],
            ],
            '64' => [
                'name' => 'Kalimantan Timur',
                'cities' => [
                    '6472' => [
                        'name' => 'Kota Samarinda',
                        'districts' => [
                            '6472010' => [
                                'name' => 'Kecamatan Samarinda Ulu',
                                'villages' => ['6472010001' => 'Kelurahan Air Hitam'],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $map = [];

        foreach ($provinces as $provinceCode => $province) {
            $provinceModel = AdministrativeRegion::updateOrCreate(
                ['region_code' => $provinceCode],
                [
                    'region_name' => $province['name'],
                    'region_type' => 'PROVINCE',
                    'parent_region_id' => null,
                ],
            );

            foreach ($province['cities'] as $cityCode => $city) {
                $cityModel = AdministrativeRegion::updateOrCreate(
                    ['region_code' => $cityCode],
                    [
                        'region_name' => $city['name'],
                        'region_type' => 'CITY',
                        'parent_region_id' => $provinceModel->id,
                    ],
                );

                $institution = GovernmentInstitution::updateOrCreate(
                    ['institution_code' => 'DISDUKCAPIL-'.$cityCode],
                    [
                        'institution_name' => 'Disdukcapil '.$city['name'],
                        'region_id' => $cityModel->id,
                    ],
                );

                foreach ($city['districts'] as $districtCode => $district) {
                    $districtModel = AdministrativeRegion::updateOrCreate(
                        ['region_code' => $districtCode],
                        [
                            'region_name' => $district['name'],
                            'region_type' => 'DISTRICT',
                            'parent_region_id' => $cityModel->id,
                        ],
                    );

                    foreach ($district['villages'] as $villageCode => $villageName) {
                        $villageModel = AdministrativeRegion::updateOrCreate(
                            ['region_code' => $villageCode],
                            [
                                'region_name' => $villageName,
                                'region_type' => 'VILLAGE',
                                'parent_region_id' => $districtModel->id,
                            ],
                        );

                        $map[$villageCode] = [
                            'village_id' => $villageModel->id,
                            'city_id' => $cityModel->id,
                            'institution_id' => $institution->id,
                        ];
                    }
                }
            }
        }

        return $map;
    }

    /**
     * @param  array{name: string, birth_date: string, gender: string}  $definition
     * @param  array{village_id: int, city_id: int, institution_id: int}  $geo
     */
    private function createPerson(array $definition, int $sequence, array $geo, PiiProtector $protector): Person
    {
        $person = Person::updateOrCreate(
            ['person_reference' => self::PERSON_REFERENCE_PREFIX.sprintf('%012d', $sequence)],
            [
                'full_name' => $definition['name'],
                'birth_date' => $definition['birth_date'],
                'gender_code' => $definition['gender'],
                'birth_region_id' => $geo['village_id'],
            ],
        );

        $identityNumber = self::IDENTITY_NUMBER_PREFIX.sprintf('%012d', $sequence);

        Identity::updateOrCreate(
            ['identity_number_hash' => $protector->fingerprint($identityNumber)],
            [
                'person_id' => $person->id,
                'identity_type' => self::IDENTITY_TYPE,
                'identity_number_encrypted' => $protector->encrypt($identityNumber),
                'valid_from' => $definition['birth_date'],
                'valid_until' => null,
            ],
        );

        return $person;
    }

    private function createMembership(Family $family, Person $person, string $role, string $validFrom): void
    {
        FamilyMembership::updateOrCreate(
            [
                'family_id' => $family->id,
                'person_id' => $person->id,
                'valid_from' => $validFrom,
            ],
            [
                'membership_role' => $role,
                'valid_until' => null,
            ],
        );
    }

    private function createSpouseRelationship(Person $father, Person $mother, string $validFrom): void
    {
        PersonRelationship::updateOrCreate(
            [
                'person_id' => $father->id,
                'related_person_id' => $mother->id,
                'relationship_type' => RelationshipType::Spouse->value,
                'valid_from' => $validFrom,
            ],
            ['valid_until' => null],
        );
    }

    private function createParentRelationships(Person $child, Person $mother, Person $father, string $validFrom): void
    {
        PersonRelationship::updateOrCreate(
            [
                'person_id' => $child->id,
                'related_person_id' => $mother->id,
                'relationship_type' => RelationshipType::Mother->value,
                'valid_from' => $validFrom,
            ],
            ['valid_until' => null],
        );

        PersonRelationship::updateOrCreate(
            [
                'person_id' => $child->id,
                'related_person_id' => $father->id,
                'relationship_type' => RelationshipType::Father->value,
                'valid_from' => $validFrom,
            ],
            ['valid_until' => null],
        );
    }

    /**
     * @param  array<int, string>  $subjects  person_id => subject_role
     * @param  array{village_id: int, city_id: int, institution_id: int}  $geo
     */
    private function createDocument(
        int &$sequence,
        string $typeCode,
        Family $family,
        array $geo,
        array $subjects,
        string $issueDate,
        ?string $expiryDate,
    ): void {
        $sequence++;
        $documentReference = self::DOCUMENT_REFERENCE_PREFIX.sprintf('%012d', $sequence);
        $documentNumber = self::DOCUMENT_NUMBER_PREFIX.sprintf('%06d', $sequence);
        $issuesAt = CarbonImmutable::parse($issueDate)->setTime(9, 0);

        $document = Document::updateOrCreate(
            ['document_reference' => $documentReference],
            [
                'document_type_id' => $this->documentTypes[$typeCode]->id,
                'family_id' => $family->id,
                'issued_by_id' => $geo['institution_id'],
                'issued_region_id' => $geo['city_id'],
                'data_source_id' => $this->source->id,
                'document_number_encrypted' => $this->protector->encrypt($documentNumber),
                'document_number_hash' => $this->protector->fingerprint($documentNumber),
                'issue_date' => $issueDate,
                'expiry_date' => $expiryDate,
                'last_updated' => $issuesAt->addDays(30)->toDateTimeString(),
            ],
        );

        foreach ($subjects as $personId => $role) {
            DocumentSubject::updateOrCreate(
                [
                    'document_id' => $document->id,
                    'person_id' => $personId,
                    'subject_role' => $role,
                ],
                [],
            );
        }

        foreach ($this->statusEvents($sequence, $issueDate, $expiryDate) as $event) {
            DocumentStatusHistory::updateOrCreate(
                [
                    'document_id' => $document->id,
                    'recorded_at' => $event['recorded_at'],
                ],
                [
                    'status_id' => $this->documentStatuses[$event['code']]->id,
                    'data_source_id' => $this->source->id,
                    'valid_from' => $event['valid_from'],
                    'valid_until' => $event['valid_until'],
                    'status_note' => $event['note'],
                ],
            );
        }
    }

    /**
     * @return list<array{code: string, recorded_at: string, valid_from: ?string, valid_until: ?string, note: ?string}>
     */
    private function statusEvents(int $sequence, string $issueDate, ?string $expiryDate): array
    {
        $issued = CarbonImmutable::parse($issueDate)->setTime(9, 0);
        $validFrom = $issued->toDateTimeString();
        $validUntil = $expiryDate === null
            ? null
            : CarbonImmutable::parse($expiryDate)->setTime(23, 59, 59)->toDateTimeString();
        $recordedValid = $issued->addDays(30)->toDateTimeString();

        if ($sequence % 29 === 0) {
            return [[
                'code' => 'REVOKED',
                'recorded_at' => $recordedValid,
                'valid_from' => $validFrom,
                'valid_until' => null,
                'note' => 'Dicabut pada data uji sintetis.',
            ]];
        }

        if ($sequence % 13 === 0) {
            $until = $issued->addYears(5)->setTime(23, 59, 59)->toDateTimeString();

            return [[
                'code' => 'EXPIRED',
                'recorded_at' => $recordedValid,
                'valid_from' => $validFrom,
                'valid_until' => $until,
                'note' => 'Masa berlaku berakhir pada data uji sintetis.',
            ]];
        }

        if ($sequence % 17 === 0) {
            return [[
                'code' => 'PENDING',
                'recorded_at' => $issued->toDateTimeString(),
                'valid_from' => $validFrom,
                'valid_until' => null,
                'note' => 'Menunggu verifikasi berkas.',
            ]];
        }

        if ($sequence % 10 === 0) {
            return [
                [
                    'code' => 'PENDING',
                    'recorded_at' => $issued->toDateTimeString(),
                    'valid_from' => $validFrom,
                    'valid_until' => null,
                    'note' => 'Berkas diterima untuk verifikasi.',
                ],
                [
                    'code' => 'VALID',
                    'recorded_at' => $recordedValid,
                    'valid_from' => $validFrom,
                    'valid_until' => $validUntil,
                    'note' => 'Berkas terverifikasi.',
                ],
            ];
        }

        return [[
            'code' => 'VALID',
            'recorded_at' => $recordedValid,
            'valid_from' => $validFrom,
            'valid_until' => $validUntil,
            'note' => 'Data uji sintetis valid.',
        ]];
    }

    private function isKtpEligible(string $birthDate): bool
    {
        return CarbonImmutable::parse($birthDate)
            ->addYears(17)
            ->lessThanOrEqualTo(CarbonImmutable::parse(self::KTP_ELIGIBILITY_REFERENCE_DATE));
    }

    /**
     * 25 synthetic families x 4 members = 100 residents.
     *
     * Names include repeated first/last names, similar spellings, duplicate
     * names, and mixed capitalization/spacing to exercise entity resolution.
     *
     * @return list<array{
     *     region_code: string,
     *     father: array{name: string, birth_date: string, gender: string},
     *     mother: array{name: string, birth_date: string, gender: string},
     *     children: list<array{name: string, birth_date: string, gender: string}>
     * }>
     */
    private function familyDefinitions(): array
    {
        return [
            [
                'region_code' => '3273010001',
                'father' => ['name' => 'Budi Santoso', 'birth_date' => '1975-03-12', 'gender' => 'MALE'],
                'mother' => ['name' => 'Siti Aminah', 'birth_date' => '1978-06-20', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Andi Pratama', 'birth_date' => '2002-04-15', 'gender' => 'MALE'],
                    ['name' => 'Dewi Lestari', 'birth_date' => '2006-09-08', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3171010001',
                'father' => ['name' => 'Agus Wijaya', 'birth_date' => '1972-01-10', 'gender' => 'MALE'],
                'mother' => ['name' => 'Rina Kartika', 'birth_date' => '1975-05-18', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Rudi Wijaya', 'birth_date' => '2000-08-21', 'gender' => 'MALE'],
                    ['name' => 'Sari Wijaya', 'birth_date' => '2005-02-14', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3374010001',
                'father' => ['name' => 'Bambang Hidayat', 'birth_date' => '1968-11-03', 'gender' => 'MALE'],
                'mother' => ['name' => 'Sri Rahayu', 'birth_date' => '1971-04-27', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Dwi Hidayat', 'birth_date' => '1998-07-30', 'gender' => 'MALE'],
                    ['name' => 'Putri Hidayat', 'birth_date' => '2003-12-11', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3578010001',
                'father' => ['name' => 'Joko Susilo', 'birth_date' => '1970-09-14', 'gender' => 'MALE'],
                'mother' => ['name' => 'Nur Aisyah', 'birth_date' => '1974-02-09', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Eko Susilo', 'birth_date' => '1999-06-25', 'gender' => 'MALE'],
                    ['name' => 'Indah Susilo', 'birth_date' => '2004-10-03', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3471010001',
                'father' => ['name' => 'Slamet Riyadi', 'birth_date' => '1965-08-17', 'gender' => 'MALE'],
                'mother' => ['name' => 'Sri Lestari', 'birth_date' => '1968-03-05', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Wahyu Riyadi', 'birth_date' => '1995-12-01', 'gender' => 'MALE'],
                    ['name' => 'Rini Riyadi', 'birth_date' => '2000-04-22', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '1275010001',
                'father' => ['name' => 'Muhammad Rizki', 'birth_date' => '1977-06-06', 'gender' => 'MALE'],
                'mother' => ['name' => 'Fatimah Zahra', 'birth_date' => '1980-10-19', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Fajar Rizki', 'birth_date' => '2003-01-27', 'gender' => 'MALE'],
                    ['name' => 'Alya Rizki', 'birth_date' => '2008-05-16', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '7371010001',
                'father' => ['name' => 'Andi Pratama Saputra', 'birth_date' => '1973-12-24', 'gender' => 'MALE'],
                'mother' => ['name' => 'Nurul Hidayah', 'birth_date' => '1976-07-12', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Ilham Saputra', 'birth_date' => '2001-03-19', 'gender' => 'MALE'],
                    ['name' => 'Annisa Saputra', 'birth_date' => '2006-11-29', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '5171010001',
                'father' => ['name' => 'I Made Suryawan', 'birth_date' => '1971-03-21', 'gender' => 'MALE'],
                'mother' => ['name' => 'Ni Luh Sari', 'birth_date' => '1975-09-30', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'I Putu Suryawan', 'birth_date' => '2000-02-11', 'gender' => 'MALE'],
                    ['name' => 'Ni Kadek Suryawan', 'birth_date' => '2005-07-07', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '1371010001',
                'father' => ['name' => 'Hendra Gunawan', 'birth_date' => '1974-05-09', 'gender' => 'MALE'],
                'mother' => ['name' => 'Yuni Safitri', 'birth_date' => '1977-11-14', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Rizky Gunawan', 'birth_date' => '2002-09-02', 'gender' => 'MALE'],
                    ['name' => 'Mutiara Gunawan', 'birth_date' => '2007-01-20', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '6472010001',
                'father' => ['name' => 'Rudi Hartono', 'birth_date' => '1969-10-02', 'gender' => 'MALE'],
                'mother' => ['name' => 'Ani Suryani', 'birth_date' => '1972-08-25', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Bayu Hartono', 'birth_date' => '1997-11-17', 'gender' => 'MALE'],
                    ['name' => 'Citra Hartono', 'birth_date' => '2002-06-05', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3271010001',
                'father' => ['name' => 'Dedi Kurniawan', 'birth_date' => '1976-02-13', 'gender' => 'MALE'],
                'mother' => ['name' => 'Euis Komariah', 'birth_date' => '1979-04-08', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Rizal Kurniawan', 'birth_date' => '2004-08-12', 'gender' => 'MALE'],
                    ['name' => 'Nadia Kurniawan', 'birth_date' => '2009-03-24', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3273010001',
                'father' => ['name' => 'Budi  Santoso', 'birth_date' => '1979-11-05', 'gender' => 'MALE'],
                'mother' => ['name' => 'Neneng Hasanah', 'birth_date' => '1982-01-15', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Firman Santoso', 'birth_date' => '2005-05-23', 'gender' => 'MALE'],
                    ['name' => 'Lina Santoso', 'birth_date' => '2010-09-09', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3171010001',
                'father' => ['name' => 'Yusuf Maulana', 'birth_date' => '1981-07-07', 'gender' => 'MALE'],
                'mother' => ['name' => 'Intan Permata', 'birth_date' => '1984-03-16', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Rafi Maulana', 'birth_date' => '2008-12-04', 'gender' => 'MALE'],
                    ['name' => 'Zahra Maulana', 'birth_date' => '2012-06-18', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3374010001',
                'father' => ['name' => 'Teguh Santoso', 'birth_date' => '1978-04-21', 'gender' => 'MALE'],
                'mother' => ['name' => 'Wulandari', 'birth_date' => '1981-12-02', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Aditya Santoso', 'birth_date' => '2006-02-28', 'gender' => 'MALE'],
                    ['name' => 'Bella Santoso', 'birth_date' => '2011-10-10', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3578010001',
                'father' => ['name' => 'Fauzan Akbar', 'birth_date' => '1980-06-11', 'gender' => 'MALE'],
                'mother' => ['name' => 'Diah Puspita', 'birth_date' => '1983-09-27', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Naufal Akbar', 'birth_date' => '2009-04-07', 'gender' => 'MALE'],
                    ['name' => 'Salsa Akbar', 'birth_date' => '2013-08-15', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3471010001',
                'father' => ['name' => 'Bagus Prasetyo', 'birth_date' => '1974-10-30', 'gender' => 'MALE'],
                'mother' => ['name' => 'Ratna Sari', 'birth_date' => '1977-02-14', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Dimas Prasetyo', 'birth_date' => '2001-07-23', 'gender' => 'MALE'],
                    ['name' => 'Ayu Prasetyo', 'birth_date' => '2006-04-01', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '1275010001',
                'father' => ['name' => 'Robert Sitorus', 'birth_date' => '1972-09-05', 'gender' => 'MALE'],
                'mother' => ['name' => 'Lilis Suryani', 'birth_date' => '1975-01-12', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Daniel Sitorus', 'birth_date' => '2000-11-19', 'gender' => 'MALE'],
                    ['name' => 'Grace Sitorus', 'birth_date' => '2005-05-26', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '7371010001',
                'father' => ['name' => 'Abdul Rahman', 'birth_date' => '1968-04-15', 'gender' => 'MALE'],
                'mother' => ['name' => 'Siti Hajar', 'birth_date' => '1971-08-09', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Fikri Rahman', 'birth_date' => '1996-03-03', 'gender' => 'MALE'],
                    ['name' => 'Nabila Rahman', 'birth_date' => '2001-09-27', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '5171010001',
                'father' => ['name' => 'Wayan Sudarma', 'birth_date' => '1970-12-12', 'gender' => 'MALE'],
                'mother' => ['name' => 'Kadek Dewi', 'birth_date' => '1973-05-21', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Gede Sudarma', 'birth_date' => '1998-01-08', 'gender' => 'MALE'],
                    ['name' => 'Komang Sudarma', 'birth_date' => '2003-07-19', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '1371010001',
                'father' => ['name' => 'BUDI SANTOSO', 'birth_date' => '1982-02-17', 'gender' => 'MALE'],
                'mother' => ['name' => 'Rina Marlina', 'birth_date' => '1985-06-29', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Reza Santoso', 'birth_date' => '2010-01-14', 'gender' => 'MALE'],
                    ['name' => 'Dinda Santoso', 'birth_date' => '2014-05-06', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '6472010001',
                'father' => ['name' => 'Kurniawan Adi', 'birth_date' => '1976-08-08', 'gender' => 'MALE'],
                'mother' => ['name' => 'Siti Nurhaliza', 'birth_date' => '1979-10-20', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Panji Adi', 'birth_date' => '2004-11-11', 'gender' => 'MALE'],
                    ['name' => 'Tania Adi', 'birth_date' => '2009-07-02', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3271010001',
                'father' => ['name' => 'Asep Saepudin', 'birth_date' => '1973-03-27', 'gender' => 'MALE'],
                'mother' => ['name' => 'Imas Masitoh', 'birth_date' => '1976-09-17', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Dani Saepudin', 'birth_date' => '2000-06-09', 'gender' => 'MALE'],
                    ['name' => 'Rina Saepudin', 'birth_date' => '2005-12-21', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3273010001',
                'father' => ['name' => 'Arya Permana', 'birth_date' => '1983-02-02', 'gender' => 'MALE'],
                'mother' => ['name' => 'Siti Aminah', 'birth_date' => '1978-06-20', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Kenzi Permana', 'birth_date' => '2011-04-18', 'gender' => 'MALE'],
                    ['name' => 'Kiara Permana', 'birth_date' => '2015-09-25', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3171010001',
                'father' => ['name' => 'Hendro Wibowo', 'birth_date' => '1977-05-19', 'gender' => 'MALE'],
                'mother' => ['name' => 'Maya Sari', 'birth_date' => '1980-11-23', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Kevin Wibowo', 'birth_date' => '2007-03-12', 'gender' => 'MALE'],
                    ['name' => 'Jessica Wibowo', 'birth_date' => '2011-08-30', 'gender' => 'FEMALE'],
                ],
            ],
            [
                'region_code' => '3374010001',
                'father' => ['name' => 'Surya Dharma', 'birth_date' => '1979-09-09', 'gender' => 'MALE'],
                'mother' => ['name' => 'Dewi Anggraini', 'birth_date' => '1982-04-04', 'gender' => 'FEMALE'],
                'children' => [
                    ['name' => 'Bima Dharma', 'birth_date' => '2008-10-14', 'gender' => 'MALE'],
                    ['name' => 'Kirana Dharma', 'birth_date' => '2013-02-27', 'gender' => 'FEMALE'],
                ],
            ],
        ];
    }
}
