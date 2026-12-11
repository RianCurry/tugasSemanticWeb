<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'pao.fuseki.base_url' => 'http://127.0.0.1:3030',
            'pao.fuseki.dataset' => 'pao',
            'pao.fuseki.timeout' => 1,
        ]);
    }

    public function test_health_endpoint_reports_database_and_reachable_fuseki(): void
    {
        Http::fake([
            '*' => Http::response('', 200),
        ]);

        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('checks.database.status', 'ok')
            ->assertJsonPath('checks.fuseki.status', 'reachable')
            ->assertJsonStructure([
                'application' => ['name', 'environment', 'laravel', 'php'],
                'checks' => [
                    'database' => ['status', 'latency_ms'],
                    'fuseki' => ['status', 'latency_ms'],
                ],
                'timestamp',
            ]);
    }

    public function test_web_health_alias_matches_the_api_contract(): void
    {
        Http::fake([
            '*' => Http::response('', 200),
        ]);

        $this->get('/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('checks.database.status', 'ok');
    }

    public function test_health_degrades_gracefully_when_fuseki_is_down(): void
    {
        Http::fake(function (): void {
            throw new ConnectionException('Semantic store down');
        });

        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('checks.database.status', 'ok')
            ->assertJsonPath('checks.fuseki.status', 'unavailable');
    }

    public function test_health_marks_fuseki_as_unconfigured_without_a_base_url(): void
    {
        config(['pao.fuseki.base_url' => null]);

        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('checks.fuseki.status', 'unconfigured')
            ->assertJsonPath('checks.fuseki.latency_ms', null);
    }
}
