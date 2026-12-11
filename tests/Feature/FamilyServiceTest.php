<?php

namespace Tests\Feature;

use App\Enums\MembershipRole;
use App\Exceptions\DomainRuleException;
use App\Models\Family;
use App\Models\Person;
use App\Services\Citizen\FamilyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyServiceTest extends TestCase
{
    use RefreshDatabase;

    private FamilyService $families;

    protected function setUp(): void
    {
        parent::setUp();

        $this->families = app(FamilyService::class);
    }

    public function test_it_creates_family_with_reference(): void
    {
        $family = $this->families->create();

        $this->assertNotNull($family->family_reference);
        $this->assertDatabaseHas('families', ['id' => $family->id]);
    }

    public function test_it_adds_active_members_with_roles(): void
    {
        $family = $this->families->create();
        $head = Person::factory()->create();
        $spouse = Person::factory()->create();
        $child = Person::factory()->create();

        $this->families->addMember($family, $head, MembershipRole::Head);
        $this->families->addMember($family, $spouse, MembershipRole::Spouse);
        $this->families->addMember($family, $child, MembershipRole::Child);

        $members = $this->families->currentMembers($family);

        $this->assertCount(3, $members);
        $this->assertNotNull($this->families->headOfFamily($family));
        $this->assertSame($head->id, $this->families->headOfFamily($family)->person_id);
    }

    public function test_membership_is_historical_when_moving_family(): void
    {
        $firstFamily = $this->families->create();
        $secondFamily = $this->families->create();
        $person = Person::factory()->create();

        $this->travelTo('2020-01-01');
        $this->families->addMember($firstFamily, $person, MembershipRole::Head);

        $this->travelTo('2024-01-01');
        $this->families->addMember($secondFamily, $person, MembershipRole::Head);

        $current = $this->families->activeMembershipOf($person);

        $this->assertSame($secondFamily->id, $current->family_id);

        $historical = $this->families->membershipsAsOf($firstFamily, '2021-06-01');
        $this->assertCount(1, $historical);
        $this->assertSame($person->id, $historical[0]->person_id);

        $this->assertCount(0, $this->families->membershipsAsOf($firstFamily, '2024-06-01'));
        $this->assertSame('2023-12-31', $firstFamily->memberships()->first()->valid_until->toDateString());
    }

    public function test_duplicate_membership_on_same_date_is_rejected(): void
    {
        $family = $this->families->create();
        $person = Person::factory()->create();

        $this->families->addMember($family, $person, MembershipRole::Head, '2024-01-01');

        $this->expectException(DomainRuleException::class);

        $this->families->addMember($family, $person, MembershipRole::Spouse, '2024-01-01');
    }

    public function test_membership_can_be_ended(): void
    {
        $family = $this->families->create();
        $person = Person::factory()->create();

        $membership = $this->families->addMember($family, $person, MembershipRole::Child, '2020-01-01');

        $this->families->end($membership, '2022-12-31');

        $this->assertSame('2022-12-31', $membership->valid_until->toDateString());
        $this->assertNull($this->families->activeMembershipOf($person, '2023-01-01'));
        $this->assertNotNull($this->families->activeMembershipOf($person, '2021-01-01'));
    }

    public function test_family_members_are_scoped_by_date(): void
    {
        $family = $this->families->create();
        $past = Person::factory()->create();
        $present = Person::factory()->create();

        $pastMembership = $this->families->addMember($family, $past, MembershipRole::Head, '2020-01-01');
        $this->families->end($pastMembership, '2023-12-31');

        $this->families->addMember($family, $present, MembershipRole::Spouse, '2024-01-01');

        $this->assertCount(1, $this->families->membershipsAsOf($family, '2021-06-01'));
        $this->assertCount(1, $this->families->membershipsAsOf($family, '2024-06-01'));

        $this->assertSame($past->id, $this->families->membershipsAsOf($family, '2021-06-01')[0]->person_id);
        $this->assertSame($present->id, $this->families->membershipsAsOf($family, '2024-06-01')[0]->person_id);
    }

    public function test_cannot_create_head_without_person(): void
    {
        $family = Family::factory()->create();

        $this->expectException(\TypeError::class);

        $this->families->addMember($family, null, MembershipRole::Head);
    }
}
