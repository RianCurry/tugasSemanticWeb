<?php

namespace Database\Factories;

use App\Enums\MembershipRole;
use App\Models\Family;
use App\Models\FamilyMembership;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FamilyMembership>
 */
class FamilyMembershipFactory extends Factory
{
    protected $model = FamilyMembership::class;

    public function definition(): array
    {
        return [
            'family_id' => Family::factory(),
            'person_id' => Person::factory(),
            'membership_role' => fake()->randomElement(MembershipRole::cases())->value,
            'valid_from' => now()->toDateString(),
            'valid_until' => null,
        ];
    }
}
