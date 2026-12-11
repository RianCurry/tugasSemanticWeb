<?php

namespace Tests\Unit;

use App\Exceptions\DomainRuleException;
use App\Services\Semantic\SparqlService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SparqlServiceTest extends TestCase
{
    private SparqlService $sparql;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sparql = app(SparqlService::class);
    }

    public function test_literals_are_escaped_for_sparql(): void
    {
        $this->assertSame(
            'a\\"b\\\\c\\nd',
            $this->sparql->escapeLiteral("a\"b\\c\nd"),
        );
    }

    public function test_valid_iri_is_accepted(): void
    {
        $iri = 'http://example.org/pao#person/8c1e11f4-0000-4000-8000-000000000000';

        $this->assertSame($iri, $this->sparql->assertIri($iri));
    }

    public function test_injection_attempts_are_rejected(): void
    {
        $this->expectException(DomainRuleException::class);

        $this->sparql->assertIri('http://example.org/pao#person/1> . ?s ?p ?o');
    }

    public function test_javascript_or_relative_iri_is_rejected(): void
    {
        $this->expectException(DomainRuleException::class);

        $this->sparql->assertIri('javascript:alert(1)');
    }

    public function test_empty_person_list_returns_no_rows(): void
    {
        $this->assertSame([], $this->sparql->documentsForPersons([]));
    }

    public function test_document_query_walks_the_subclass_hierarchy(): void
    {
        config([
            'pao.fuseki.base_url' => 'http://127.0.0.1:3030',
            'pao.fuseki.dataset' => 'pao',
        ]);

        Http::fake([
            '*' => Http::response(['results' => ['bindings' => []]]),
        ]);

        $this->sparql->documentsForPersons(['http://example.org/pao#person/abc']);

        Http::assertSent(function (Request $request): bool {
            $query = (string) ($request->data()['query'] ?? '');

            return str_contains($query, 'rdfs:subClassOf*')
                && str_contains($query, 'pao:PopulationDocument');
        });
    }
}
