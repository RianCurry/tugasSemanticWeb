<?php

namespace Tests\Feature;

use App\Exceptions\SemanticUnavailableException;
use App\Models\Document;
use App\Models\Family;
use App\Models\FamilyMembership;
use App\Models\Person;
use App\Models\SemanticResourceMapping;
use App\Services\Search\SearchService;
use App\Services\Semantic\FusekiClient;
use App\Services\Semantic\OntologyService;
use App\Services\Semantic\RdfGraphBuilder;
use App\Services\Semantic\SemanticEnrichmentService;
use App\Services\Semantic\SemanticSyncService;
use App\Services\Semantic\SparqlService;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SyntheticDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FusekiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! app(FusekiClient::class)->ping()) {
            $this->markTestSkipped('Fuseki pengujian tidak tersedia di port 3031.');
        }
    }

    public function test_configuration_points_to_isolated_test_instance(): void
    {
        $endpoints = app(FusekiClient::class)->endpoints();

        $this->assertSame('http://127.0.0.1:3031', $endpoints['base_url']);
        $this->assertSame('pao_test', $endpoints['dataset']);
        $this->assertStringNotContainsString('3030', $endpoints['base_url']);
    }

    public function test_publish_and_verify_against_test_graph(): void
    {
        $this->seed([ReferenceDataSeeder::class, SyntheticDataSeeder::class]);

        /** @var SemanticSyncService $sync */
        $sync = app(SemanticSyncService::class);

        $result = $sync->publish();

        $this->assertGreaterThan(0, $result['bytes']);
        $this->assertSame(Family::query()->count() + Document::query()->count(), $result['mappings_created']);

        $verification = $sync->verify();

        $this->assertSame('available', $verification['semantic']['status']);
        $this->assertSame(Person::query()->count(), $verification['semantic']['persons']);
        $this->assertSame(Document::query()->count(), $verification['semantic']['documents']);

        $payload = $sync->payload();
        $person = Person::query()->firstOrFail();

        $this->assertStringNotContainsString($person->full_name, $payload);
        $abox = app(RdfGraphBuilder::class)->build();
        $this->assertStringNotContainsString('fullName', $abox);
        $this->assertStringNotContainsString('birthDate', $abox);
        $this->assertStringContainsString($this->app->make(OntologyService::class)->personUri($person->person_reference), $payload);
    }

    public function test_sparql_and_stored_queries_return_semantic_documents_and_family(): void
    {
        $this->seed([ReferenceDataSeeder::class, SyntheticDataSeeder::class]);

        /** @var SemanticSyncService $sync */
        $sync = app(SemanticSyncService::class);
        $sync->publish();

        /** @var SparqlService $sparql */
        $sparql = app(SparqlService::class);

        $mapping = SemanticResourceMapping::query()
            ->where('resource_type', 'PERSON')
            ->whereHas('person.documentSubjects')
            ->firstOrFail();

        $rows = $sparql->documentsForPersons([$mapping->resource_uri]);

        $this->assertNotEmpty($rows);
        $this->assertNotEmpty($rows[0]['documentReference'] ?? null);
        $this->assertSame(
            app(OntologyService::class)->iri('IdentityDocument'),
            $rows[0]['category'] ?? null,
        );
        $this->assertNotEmpty($rows[0]['source'] ?? null);

        $familyMember = FamilyMembership::query()->firstOrFail();
        $familyMapping = SemanticResourceMapping::query()
            ->where('resource_type', 'PERSON')
            ->where('person_id', $familyMember->person_id)
            ->firstOrFail();

        $this->assertNotEmpty($sparql->familyMembers($familyMapping->resource_uri));

        /** @var FusekiClient $client */
        $client = app(FusekiClient::class);

        $documentSummary = $client->select((string) file_get_contents(base_path('ontology/queries/document-summary.rq')));
        $personFamily = $client->select((string) file_get_contents(base_path('ontology/queries/person-family.rq')));

        $this->assertNotEmpty($documentSummary);
        $this->assertNotEmpty($personFamily);
    }

    public function test_graph_replace_and_update_are_observable(): void
    {
        /** @var FusekiClient $client */
        $client = app(FusekiClient::class);
        $namespace = app(OntologyService::class)->namespace();

        $client->replaceDefaultGraph(
            "<{$namespace}testing/one> <{$namespace}value> \"1\" .",
        );

        $this->assertSame('1', $client->select('SELECT (COUNT(*) AS ?n) WHERE { ?s ?p ?o }')[0]['n']);

        $client->update(
            "INSERT DATA { <{$namespace}testing/two> <{$namespace}value> \"2\" . }",
        );

        $this->assertSame('2', $client->select('SELECT (COUNT(*) AS ?n) WHERE { ?s ?p ?o }')[0]['n']);

        $client->replaceDefaultGraph(
            "<{$namespace}testing/one> <{$namespace}value> \"1\" .",
        );

        $this->assertSame('1', $client->select('SELECT (COUNT(*) AS ?n) WHERE { ?s ?p ?o }')[0]['n']);
    }

    public function test_fuseki_outage_keeps_postgresql_search_and_marks_semantic_unavailable(): void
    {
        $this->seed([RoleSeeder::class, ReferenceDataSeeder::class, SyntheticDataSeeder::class]);

        config([
            'pao.fuseki.base_url' => 'http://127.0.0.1:3099',
            'pao.fuseki.timeout' => 1,
        ]);

        /** @var FusekiClient $client */
        $client = app(FusekiClient::class);

        $this->assertFalse($client->ping());

        $person = Person::query()->firstOrFail();

        $result = app(SearchService::class)->search([
            'full_name' => $person->full_name,
            'birth_date' => $person->birth_date->toDateString(),
        ], null, 15, 1);

        $this->assertNotSame('no_match', $result['status']);
        $this->assertSame('unavailable', $result['semantic_status']);
        $this->assertNotEmpty($result['candidates']);

        $evaluations = [['person' => $person]];
        $enrichment = app(SemanticEnrichmentService::class)->enrich($evaluations);

        $this->assertSame('unavailable', $enrichment['status']);
        $this->assertSame([], $enrichment['by_person']);
    }

    public function test_query_failure_raises_unavailable_exception(): void
    {
        config([
            'pao.fuseki.base_url' => 'http://127.0.0.1:3099',
            'pao.fuseki.timeout' => 1,
        ]);

        $this->expectException(SemanticUnavailableException::class);

        app(FusekiClient::class)->select('SELECT * WHERE { ?s ?p ?o }');
    }
}
