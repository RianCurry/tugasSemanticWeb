<?php

namespace Database\Factories;

use App\Models\Identity;
use App\Models\Person;
use App\Services\Security\PiiProtector;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Identity>
 */
class IdentityFactory extends Factory
{
    protected $model = Identity::class;

    public function definition(): array
    {
        $protector = app(PiiProtector::class);
        $number = fake()->unique()->numerify('################');

        return [
            'person_id' => Person::factory(),
            'identity_type' => 'NIK',
            'identity_number_encrypted' => $protector->encrypt($number),
            'identity_number_hash' => $protector->fingerprint($number),
            'valid_from' => null,
            'valid_until' => null,
        ];
    }
}
