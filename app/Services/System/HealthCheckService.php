<?php

namespace App\Services\System;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class HealthCheckService
{
    /**
     * Check the operational PostgreSQL connection.
     *
     * @return array{status: string, latency_ms: int}
     */
    public function database(): array
    {
        $start = microtime(true);

        try {
            DB::connection()->getPdo();
            DB::select('select 1');

            return ['status' => 'ok', 'latency_ms' => $this->elapsed($start)];
        } catch (Throwable $e) {
            Log::error('health.database.failed', ['exception' => $e->getMessage()]);

            return ['status' => 'error', 'latency_ms' => $this->elapsed($start)];
        }
    }

    /**
     * Check whether the internal Fuseki service is reachable.
     *
     * A missing or unreachable Fuseki is not treated as a hard failure: core
     * search can still run on PostgreSQL (SDD 12.2).
     *
     * @return array{status: string, latency_ms: int|null, http_status?: int}
     */
    public function fuseki(): array
    {
        $config = config('pao.fuseki');

        if (blank($config['base_url'] ?? null)) {
            return ['status' => 'unconfigured', 'latency_ms' => null];
        }

        $start = microtime(true);

        try {
            $request = Http::timeout((int) ($config['timeout'] ?? 5))->acceptJson();

            if (! empty($config['username'])) {
                $request = $request->withBasicAuth(
                    (string) $config['username'],
                    (string) $config['password'],
                );
            }

            $base = rtrim((string) $config['base_url'], '/');
            $response = $request->get($base.'/$/ping');

            if ($response->status() === 404) {
                $response = $request->get($base);
            }

            $reachable = $response->successful();

            return [
                'status' => $reachable ? 'reachable' : 'unavailable',
                'http_status' => $response->status(),
                'latency_ms' => $this->elapsed($start),
            ];
        } catch (Throwable $e) {
            Log::warning('health.fuseki.unreachable', ['exception' => $e->getMessage()]);

            return [
                'status' => 'unavailable',
                'latency_ms' => $this->elapsed($start),
                'error' => 'Koneksi ke Fuseki gagal.',
            ];
        }
    }

    /**
     * Build an aggregated health report.
     *
     * @return array<string, mixed>
     */
    public function report(): array
    {
        $database = $this->database();
        $fuseki = $this->fuseki();

        return [
            'status' => $database['status'] === 'ok' ? 'ok' : 'error',
            'application' => [
                'name' => config('app.name'),
                'environment' => app()->environment(),
                'laravel' => app()->version(),
                'php' => PHP_VERSION,
            ],
            'checks' => [
                'database' => $database,
                'fuseki' => $fuseki,
            ],
            'timestamp' => now()->toIso8601String(),
        ];
    }

    private function elapsed(float $start): int
    {
        return (int) round((microtime(true) - $start) * 1000);
    }
}
