<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Person;
use App\Models\Role;
use App\Models\SemanticResourceMapping;
use App\Models\User;
use App\Services\Semantic\OntologyService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SemanticSearchTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $role = Role::query()->where('name', RoleName::Operator->value)->firstOrFail();
        $this->operator = User::factory()->create();
        $this->operator->roles()->attach($role);

        config([
            'pao.fuseki.base_url' => 'http://127.0.0.1:3030',
            'pao.fuseki.dataset' => 'pao',
            'pao.fuseki.query_path' => '/query',
        ]);
    }

    public function test_search_still_works_when_fuseki_is_unavailable(): void
    {
        Sanctum::actingAs($this->operator);

        $person = $this->personWithMapping();

        Http::fake([
            '*' => Http::response('down', 503),
        ]);

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Andi Pratama',
            'birth_date' => '2002-04-15',
        ])
            ->assertOk()
            ->assertJsonPath('data.match_status', 'exact_match')
            ->assertJsonPath('data.candidates.0.person_reference', $person->person_reference)
            ->assertJsonPath('data.semantic.status', 'unavailable')
            ->assertJsonPath('data.candidates.0.semantic.documents', []);
    }

    public function test_search_works_when_fuseki_is_not_configured(): void
    {
        Sanctum::actingAs($this->operator);

        config(['pao.fuseki.base_url' => null]);

        $this->personWithMapping();

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Andi Pratama',
            'birth_date' => '2002-04-15',
        ])
            ->assertOk()
            ->assertJsonPath('data.match_status', 'exact_match')
            ->assertJsonPath('data.semantic.status', 'unavailable');
    }

    public function test_semantic_documents_are_merged_when_fuseki_responds(): void
    {
        Sanctum::actingAs($this->operator);

        $person = $this->personWithMapping();

        Http::fake([
            '*' => Http::response([
                'results' => [
                    'bindings' => [
                        [
                            'person' => ['value' => app(OntologyService::class)->personUri($person->person_reference)],
                            'document' => ['value' => 'http://example.org/pao#document/DOC-1'],
                            'documentReference' => ['value' => 'DOC-1'],
                            'category' => ['value' => 'http://example.org/pao#IdentityDocument'],
                            'documentType' => ['value' => 'KTP Elektronik'],
                            'status' => ['value' => 'Aktif'],
                            'source' => ['value' => 'DUKCAPIL_SIMULASI'],
                            'lastUpdated' => ['value' => '2026-11-20T00:00:00+00:00'],
                        ],
                    ],
                ],
            ]),
        ]);

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Andi Pratama',
            'birth_date' => '2002-04-15',
        ])
            ->assertOk()
            ->assertJsonPath('data.semantic.status', 'available')
            ->assertJsonPath('data.candidates.0.semantic.documents.0.category', 'IdentityDocument')
            ->assertJsonPath('data.candidates.0.semantic.documents.0.document_type', 'KTP Elektronik')
            ->assertJsonPath('data.candidates.0.semantic.documents.0.status', 'Aktif')
            ->assertJsonPath('data.candidates.0.semantic.documents.0.source', 'DUKCAPIL_SIMULASI');
    }

    private function personWithMapping(): Person
    {
        $person = Person::factory()->create([
            'full_name' => 'Andi Pratama',
            'birth_date' => '2002-04-15',
        ]);

        SemanticResourceMapping::create([
            'person_id' => $person->id,
            'resource_uri' => app(OntologyService::class)->personUri($person->person_reference),
            'resource_type' => 'PERSON',
        ]);

        return $person;
    }
}
