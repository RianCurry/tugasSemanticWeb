<?php

namespace Tests\Feature;

use App\Exceptions\SemanticUnavailableException;
use App\Services\Semantic\FusekiClient;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FusekiClientTest extends TestCase
{
    private FusekiClient $client;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'pao.fuseki.base_url' => 'http://127.0.0.1:3030',
            'pao.fuseki.dataset' => 'pao',
            'pao.fuseki.query_path' => '/query',
            'pao.fuseki.timeout' => 2,
        ]);

        $this->client = app(FusekiClient::class);
    }

    public function test_select_returns_plain_binding_values(): void
    {
        Http::fake([
            'http://127.0.0.1:3030/pao/query' => Http::response([
                'results' => [
                    'bindings' => [
                        [
                            'person' => ['type' => 'uri', 'value' => 'http://example.org/pao#person/1'],
                            'category' => ['type' => 'uri', 'value' => 'http://example.org/pao#IdentityDocument'],
                        ],
                    ],
                ],
            ]),
        ]);

        $rows = $this->client->select('SELECT * WHERE { ?s ?p ?o }');

        $this->assertSame('http://example.org/pao#person/1', $rows[0]['person']);
        $this->assertSame('http://example.org/pao#IdentityDocument', $rows[0]['category']);
    }

    public function test_select_posts_the_query_to_the_dataset_endpoint(): void
    {
        Http::fake([
            'http://127.0.0.1:3030/pao/query' => Http::response(['results' => ['bindings' => []]]),
        ]);

        $this->client->select('ASK { ?s ?p ?o }');

        Http::assertSent(function (Request $request): bool {
            return $request->method() === 'POST'
                && $request->url() === 'http://127.0.0.1:3030/pao/query'
                && $request['query'] === 'ASK { ?s ?p ?o }';
        });
    }

    public function test_query_failure_raises_semantic_unavailable(): void
    {
        Http::fake([
            'http://127.0.0.1:3030/pao/query' => Http::response('error', 503),
        ]);

        $this->expectException(SemanticUnavailableException::class);

        $this->client->select('SELECT * WHERE { ?s ?p ?o }');
    }

    public function test_unconfigured_client_raises_semantic_unavailable(): void
    {
        config(['pao.fuseki.base_url' => null]);

        $this->assertFalse($this->client->configured());

        $this->expectException(SemanticUnavailableException::class);

        $this->client->select('SELECT * WHERE { ?s ?p ?o }');
    }

    public function test_ping_returns_false_when_fuseki_is_down(): void
    {
        Http::fake([
            '*' => Http::response('', 500),
        ]);

        $this->assertFalse($this->client->ping());
    }
}
