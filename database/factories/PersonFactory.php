<?php

namespace Database\Factories;

use App\Models\AdministrativeRegion;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Person>
 */
class PersonFactory extends Factory
{
    protected $model = Person::class;

    public function definition(): array
    {
        return [
            'person_reference' => (string) Str::uuid(),
            'full_name' => fake()->name(),
            'birth_date' => fake()->dateTimeBetween('-80 years', '-17 years'),
            'gender_code' => fake()->randomElement(['MALE', 'FEMALE']),
            'birth_region_id' => null,
        ];
    }

    public function inRegion(AdministrativeRegion $region): static
    {
        return $this->state(fn () => ['birth_region_id' => $region->id]);
    }
}
