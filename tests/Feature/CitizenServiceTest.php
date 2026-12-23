<?php

namespace Tests\Feature;

use App\Enums\RelationshipType;
use App\Exceptions\DomainRuleException;
use App\Models\Identity;
use App\Models\Person;
use App\Services\Citizen\CitizenService;
use App\Services\Citizen\RelationshipService;
use App\Services\Security\PiiProtector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CitizenServiceTest extends TestCase
{
    use RefreshDatabase;

    private CitizenService $citizens;

    private PiiProtector $protector;

    protected function setUp(): void
    {
        parent::setUp();

        $this->citizens = app(CitizenService::class);
        $this->protector = app(PiiProtector::class);
    }

    public function test_it_creates_citizen_with_protected_identity(): void
    {
        $person = $this->citizens->create(
            [
                'full_name' => 'Budi Santoso',
                'birth_date' => '1990-05-17',
                'gender_code' => 'MALE',
            ],
            [
                'identity_type' => 'NIK',
                'identity_number' => '3273010101010001',
            ],
        );

        $this->assertNotNull($person->person_reference);
        $this->assertSame('Budi Santoso', $person->full_name);

        $identity = $person->identities()->firstOrFail();

        $this->assertNotSame('3273010101010001', $identity->identity_number_encrypted);
        $this->assertSame('3273010101010001', $this->protector->decrypt($identity->identity_number_encrypted));
        $this->assertSame(
            $this->protector->fingerprint('3273010101010001'),
            $identity->identity_number_hash,
        );
    }

    public function test_profile_masks_identity_number(): void
    {
        $person = $this->citizens->create(
            ['full_name' => 'Siti Aminah'],
            ['identity_number' => '3273010101010002'],
        );

        $profile = $this->citizens->profile($person);

        $this->assertSame('************0002', $profile['identities'][0]['masked_number']);
        $this->assertStringNotContainsString('0101010002', $profile['identities'][0]['masked_number']);
    }

    public function test_duplicate_identity_number_is_rejected(): void
    {
        $this->citizens->create(
            ['full_name' => 'Warga Satu'],
            ['identity_number' => '3273010101010003'],
        );

        $this->expectException(DomainRuleException::class);

        $this->citizens->create(
            ['full_name' => 'Warga Dua'],
            ['identity_number' => '3273010101010003'],
        );
    }

    public function test_full_name_is_required(): void
    {
        $this->expectException(DomainRuleException::class);

        $this->citizens->create(['full_name' => '']);
    }

    public function test_it_finds_citizen_by_reference(): void
    {
        $person = Person::factory()->create();

        $found = $this->citizens->findByReference($person->person_reference);

        $this->assertTrue($person->is($found));
    }

    public function test_it_returns_null_for_invalid_reference(): void
    {
        $this->assertNull($this->citizens->findByReference('not-a-reference'));
    }

    public function test_profile_exposes_parent_names_from_relationships(): void
    {
        $mother = Person::factory()->create(['full_name' => 'Ibu Kartini']);
        $child = Person::factory()->create(['full_name' => 'Anak Kartini']);

        app(RelationshipService::class)->assignParent($child, $mother, RelationshipType::Mother);

        $profile = $this->citizens->profile($child);

        $this->assertSame('Ibu Kartini', $profile['parents'][0]['name']);
        $this->assertSame('MOTHER', $profile['parents'][0]['type']);
    }

    public function test_identity_hash_is_stored_without_plaintext(): void
    {
        $this->citizens->create(
            ['full_name' => 'Rahasia'],
            ['identity_number' => '3273010101010004'],
        );

        $identity = Identity::firstOrFail();

        $this->assertStringNotContainsString('0101010004', $identity->identity_number_encrypted);
        $this->assertStringNotContainsString('3273010101010004', $identity->identity_number_hash);
    }
}
