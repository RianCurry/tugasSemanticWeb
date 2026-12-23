<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\DocumentStatusHistory;
use App\Models\DocumentSubject;
use App\Models\Family;
use App\Models\FamilyMembership;
use App\Models\Identity;
use App\Models\Person;
use App\Services\Security\PiiProtector;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_canonical_tables_exist(): void
    {
        $tables = [
            'users', 'roles', 'user_roles', 'persons', 'identities', 'families',
            'family_memberships', 'person_relationships', 'document_types', 'documents',
            'document_subjects', 'document_statuses', 'document_status_history',
            'administrative_regions', 'government_institutions', 'data_sources',
            'data_sync_logs', 'search_audit_logs', 'semantic_resource_mappings',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Table [{$table}] is missing.");
        }
    }

    public function test_pg_trgm_extension_and_search_index_exist(): void
    {
        $this->assertNotNull(
            DB::selectOne("select extname from pg_extension where extname = 'pg_trgm'")
        );

        $this->assertNotNull(
            DB::selectOne("select indexname from pg_indexes where indexname = 'persons_lower_full_name_trgm'")
        );
    }

    public function test_person_relationship_cannot_reference_itself(): void
    {
        $person = Person::factory()->create();

        $this->expectException(QueryException::class);

        DB::table('person_relationships')->insert([
            'person_id' => $person->id,
            'related_person_id' => $person->id,
            'relationship_type' => 'MOTHER',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_only_one_open_mother_relationship_per_person(): void
    {
        $person = Person::factory()->create();
        $first = Person::factory()->create();
        $second = Person::factory()->create();

        DB::table('person_relationships')->insert([
            'person_id' => $person->id,
            'related_person_id' => $first->id,
            'relationship_type' => 'MOTHER',
            'valid_until' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->expectException(QueryException::class);

        DB::table('person_relationships')->insert([
            'person_id' => $person->id,
            'related_person_id' => $second->id,
            'relationship_type' => 'MOTHER',
            'valid_until' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_semantic_mapping_requires_exactly_one_owner(): void
    {
        $this->expectException(QueryException::class);

        DB::table('semantic_resource_mappings')->insert([
            'person_id' => null,
            'document_id' => null,
            'family_id' => null,
            'resource_uri' => 'http://example.org/pao#orphan/'.Str::uuid(),
            'resource_type' => 'PERSON',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_semantic_mapping_rejects_multiple_owners(): void
    {
        $person = Person::factory()->create();
        $family = Family::factory()->create();

        $this->expectException(QueryException::class);

        DB::table('semantic_resource_mappings')->insert([
            'person_id' => $person->id,
            'document_id' => null,
            'family_id' => $family->id,
            'resource_uri' => 'http://example.org/pao#multi/'.Str::uuid(),
            'resource_type' => 'PERSON',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_search_audit_criteria_count_cannot_be_negative(): void
    {
        $this->expectException(QueryException::class);

        DB::table('search_audit_logs')->insert([
            'search_type' => 'EXACT',
            'search_result' => 'NO_MATCH',
            'criteria_count' => -1,
            'searched_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_data_source_type_is_restricted(): void
    {
        $this->expectException(QueryException::class);

        DB::table('data_sources')->insert([
            'source_name' => 'INVALID_SOURCE',
            'source_type' => 'BOGUS',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_pii_cloak_round_trips_and_fingerprints_deterministically(): void
    {
        $protector = app(PiiProtector::class);
        $value = '3273010101010001';

        $encrypted = $protector->encrypt($value);

        $this->assertNotSame($value, $encrypted);
        $this->assertSame($value, $protector->decrypt($encrypted));
        $this->assertSame($protector->fingerprint($value), $protector->fingerprint($value));
        $this->assertNotSame($protector->fingerprint($value), $protector->fingerprint($value.'0'));
    }

    public function test_eloquent_relationships_resolve(): void
    {
        $person = Person::factory()->create();
        Identity::factory()->create(['person_id' => $person->id]);

        $family = Family::factory()->create();
        FamilyMembership::factory()->create([
            'family_id' => $family->id,
            'person_id' => $person->id,
        ]);

        $document = Document::factory()->create(['family_id' => $family->id]);
        DocumentSubject::factory()->create([
            'document_id' => $document->id,
            'person_id' => $person->id,
        ]);
        DocumentStatusHistory::factory()->create(['document_id' => $document->id]);

        $this->assertCount(1, $person->identities);
        $this->assertTrue($family->members->contains($person));
        $this->assertTrue($document->persons->contains($person));
        $this->assertCount(1, $document->statusHistory);
        $this->assertNotNull($document->latestStatus);
    }
}
