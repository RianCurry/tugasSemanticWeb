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
use App\Models\SemanticResourceMapping;
use Illuminate\Database\Seeder;

class SyntheticDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Person::exists()) {
            $this->command?->info('Synthetic persons already present; skipping.');

            return;
        }

        $source = DataSource::where('source_name', 'DUKCAPIL_SIMULASI')->firstOrFail();
        $region = AdministrativeRegion::where('region_type', 'VILLAGE')->firstOrFail();
        $institution = GovernmentInstitution::where('institution_code', 'DISDUKCAPIL-3273')->firstOrFail();
        $ktp = DocumentType::where('code', 'KTP_EL')->firstOrFail();
        $valid = DocumentStatus::where('code', 'VALID')->firstOrFail();

        $persons = Person::factory()
            ->count(8)
            ->inRegion($region)
            ->create();

        foreach ([0 => 'MALE', 1 => 'FEMALE', 2 => 'MALE', 3 => 'FEMALE', 4 => 'MALE', 5 => 'FEMALE'] as $index => $gender) {
            $persons[$index]->update(['gender_code' => $gender]);
        }

        foreach ($persons as $person) {
            Identity::factory()->create(['person_id' => $person->id]);
        }

        $createdFamilies = [];

        foreach ([0, 2, 4] as $familyIndex) {
            $family = Family::factory()->create();

            $head = $persons[$familyIndex];
            $spouse = $persons[$familyIndex + 1];

            $createdFamilies[] = $family;

            FamilyMembership::factory()->create([
                'family_id' => $family->id,
                'person_id' => $head->id,
                'membership_role' => MembershipRole::Head->value,
            ]);

            FamilyMembership::factory()->create([
                'family_id' => $family->id,
                'person_id' => $spouse->id,
                'membership_role' => MembershipRole::Spouse->value,
            ]);

            PersonRelationship::factory()->create([
                'person_id' => $head->id,
                'related_person_id' => $spouse->id,
                'relationship_type' => RelationshipType::Spouse->value,
                'valid_from' => now()->subYears(5)->toDateString(),
            ]);

            foreach ([$head, $spouse] as $member) {
                $document = Document::factory()->create([
                    'document_type_id' => $ktp->id,
                    'family_id' => $family->id,
                    'issued_by_id' => $institution->id,
                    'issued_region_id' => $region->id,
                    'data_source_id' => $source->id,
                ]);

                DocumentSubject::factory()->create([
                    'document_id' => $document->id,
                    'person_id' => $member->id,
                    'subject_role' => 'OWNER',
                ]);

                DocumentStatusHistory::factory()->create([
                    'document_id' => $document->id,
                    'status_id' => $valid->id,
                    'data_source_id' => $source->id,
                ]);
            }
        }

        $family = $createdFamilies[0];
        $father = $persons[0];
        $mother = $persons[1];

        foreach ([6, 7] as $childIndex) {
            $child = $persons[$childIndex];

            FamilyMembership::factory()->create([
                'family_id' => $family->id,
                'person_id' => $child->id,
                'membership_role' => MembershipRole::Child->value,
            ]);

            PersonRelationship::factory()->create([
                'person_id' => $child->id,
                'related_person_id' => $mother->id,
                'relationship_type' => RelationshipType::Mother->value,
            ]);

            PersonRelationship::factory()->create([
                'person_id' => $child->id,
                'related_person_id' => $father->id,
                'relationship_type' => RelationshipType::Father->value,
            ]);
        }

        foreach ($persons as $person) {
            SemanticResourceMapping::create([
                'person_id' => $person->id,
                'resource_uri' => 'http://example.org/pao#person/'.$person->person_reference,
                'resource_type' => 'PERSON',
            ]);
        }
    }
}
