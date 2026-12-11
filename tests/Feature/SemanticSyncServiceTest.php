<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Family;
use App\Models\Person;
use App\Models\SemanticResourceMapping;
use App\Services\Semantic\OntologyService;
use App\Services\Semantic\SemanticSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SemanticSyncServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'pao.fuseki.base_url' => 'http://127.0.0.1:3030',
            'pao.fuseki.dataset' => 'pao',
            'pao.fuseki.query_path' => '/query',
            'pao.fuseki.timeout' => 2,
        ]);
    }

    public function test_mappings_are_created_for_all_resource_types(): void
    {
        $ontology = app(OntologyService::class);

        $person = Person::factory()->create();
        $family = Family::factory()->create();
        $document = Document::factory()->create();

        $created = app(SemanticSyncService::class)->ensureMappings();

        $this->assertSame(3, $created);

        $this->assertDatabaseHas('semantic_resource_mappings', [
            'person_id' => $person->id,
            'resource_type' => 'PERSON',
            'resource_uri' => $ontology->personUri($person->person_reference),
        ]);

        $this->assertDatabaseHas('semantic_resource_mappings', [
            'family_id' => $family->id,
            'resource_type' => 'FAMILY',
            'resource_uri' => $ontology->familyUri($family->family_reference),
        ]);

        $this->assertDatabaseHas('semantic_resource_mappings', [
            'document_id' => $document->id,
            'resource_type' => 'DOCUMENT',
            'resource_uri' => $ontology->documentUri($document->document_reference),
        ]);
    }

    public function test_publish_uploads_ontology_and_abox_to_fuseki(): void
    {
        $person = Person::factory()->create();

        Http::fake([
            '*' => Http::response('', 204),
        ]);

        $result = app(SemanticSyncService::class)->publish();

        $this->assertGreaterThan(0, $result['bytes']);
        $this->assertSame(1, $result['mappings_created']);

        Http::assertSent(function (Request $request) use ($person): bool {
            $body = $request->body();

            return $request->method() === 'PUT'
                && $request->url() === 'http://127.0.0.1:3030/pao/data?default'
                && str_contains($body, 'owl:Ontology')
                && str_contains($body, $person->person_reference);
        });
    }

    public function test_verify_states_semantic_unavailable_when_fuseki_is_down(): void
    {
        Person::factory()->count(2)->create();
        Family::factory()->create();
        Document::factory()->create();

        Http::fake([
            '*' => Http::response('', 500),
        ]);

        $report = app(SemanticSyncService::class)->verify();

        $this->assertSame(2, $report['operational']['persons']);
        $this->assertSame('unavailable', $report['semantic']['status']);
    }

    public function test_verify_counts_document_subclasses(): void
    {
        Person::factory()->count(2)->create();
        Family::factory()->create();
        Document::factory()->create();

        Http::fake(function (Request $request) {
            if (str_ends_with($request->url(), '/$/ping')) {
                return Http::response('', 200);
            }

            $query = $request->data()['query'] ?? '';

            $count = match (true) {
                str_contains($query, 'FamilyUnit') => 1,
                str_contains($query, 'PopulationDocument') => 6,
                default => 2,
            };

            return Http::response([
                'results' => ['bindings' => [['total' => ['value' => (string) $count]]]],
            ]);
        });

        $report = app(SemanticSyncService::class)->verify();

        $this->assertSame('available', $report['semantic']['status']);
        $this->assertSame(2, $report['semantic']['persons']);
        $this->assertSame(1, $report['semantic']['families']);
        $this->assertSame(6, $report['semantic']['documents']);

        Http::assertSent(fn (Request $request): bool => str_contains(
            (string) ($request->data()['query'] ?? ''),
            'a/rdfs:subClassOf*',
        ));
    }

    public function test_mappings_are_idempotent(): void
    {
        Person::factory()->create();

        $sync = app(SemanticSyncService::class);

        $this->assertSame(1, $sync->ensureMappings());
        $this->assertSame(0, $sync->ensureMappings());
        $this->assertSame(1, SemanticResourceMapping::query()->count());
    }
}
