<?php

namespace App\Services\Semantic;

use App\Exceptions\SemanticUnavailableException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class FusekiClient
{
    /**
     * Whether the internal Fuseki service is configured.
     */
    public function configured(): bool
    {
        $config = config('pao.fuseki');

        return filled($config['base_url'] ?? null) && filled($config['dataset'] ?? null);
    }

    /**
     * Check whether Fuseki answers its ping endpoint.
     */
    public function ping(): bool
    {
        if (! $this->configured()) {
            return false;
        }

        try {
            return $this->request()->get($this->baseUrl().'/$/ping')->successful();
        } catch (Throwable $e) {
            Log::warning('semantic.fuseki.ping_failed', ['exception' => $e->getMessage()]);

            return false;
        }
    }

    /**
     * Execute a SELECT query and return plain binding values.
     *
     * @return list<array<string, string|null>>
     */
    public function select(string $sparql): array
    {
        $response = $this->query($sparql);

        $payload = $response->json();

        $bindings = $payload['results']['bindings'] ?? [];

        return array_map(
            static fn (array $row): array => array_map(
                static fn (array $cell): ?string => $cell['value'] ?? null,
                $row,
            ),
            $bindings,
        );
    }

    /**
     * Execute an ASK query.
     */
    public function ask(string $sparql): bool
    {
        $response = $this->query($sparql);

        return (bool) ($response->json('boolean') ?? false);
    }

    /**
     * Apply a SPARQL update statement.
     */
    public function update(string $sparql): void
    {
        if (! $this->configured()) {
            throw new SemanticUnavailableException('Fuseki tidak dikonfigurasi.');
        }

        try {
            $response = $this->request()
                ->asForm()
                ->post($this->datasetUrl((string) config('pao.fuseki.update_path', '/update')), [
                    'update' => $sparql,
                ]);
        } catch (Throwable $e) {
            Log::warning('semantic.fuseki.update_failed', ['exception' => $e->getMessage()]);

            throw new SemanticUnavailableException('Fuseki tidak tersedia.', previous: $e);
        }

        if (! $response->successful()) {
            Log::warning('semantic.fuseki.update_error', ['status' => $response->status()]);

            throw new SemanticUnavailableException('Fuseki menolak permintaan update.');
        }
    }

    /**
     * Replace the default graph through the Graph Store Protocol (internal use only).
     */
    public function replaceDefaultGraph(string $payload, string $contentType = 'text/turtle'): void
    {
        if (! $this->configured()) {
            throw new SemanticUnavailableException('Fuseki tidak dikonfigurasi.');
        }

        try {
            $response = $this->request()
                ->withBody($payload, $contentType)
                ->put($this->datasetUrl('data').'?default');
        } catch (Throwable $e) {
            Log::warning('semantic.fuseki.upload_failed', ['exception' => $e->getMessage()]);

            throw new SemanticUnavailableException('Fuseki tidak tersedia.', previous: $e);
        }

        if (! $response->successful()) {
            Log::warning('semantic.fuseki.upload_error', ['status' => $response->status()]);

            throw new SemanticUnavailableException('Fuseki menolak unggahan graf.');
        }
    }

    /**
     * @return array{base_url: string, dataset: string, query_path: string, update_path: string}
     */
    public function endpoints(): array
    {
        $config = config('pao.fuseki');

        return [
            'base_url' => rtrim((string) ($config['base_url'] ?? ''), '/'),
            'dataset' => (string) ($config['dataset'] ?? ''),
            'query_path' => (string) ($config['query_path'] ?? '/query'),
            'update_path' => (string) ($config['update_path'] ?? '/update'),
        ];
    }

    private function query(string $sparql): Response
    {
        if (! $this->configured()) {
            throw new SemanticUnavailableException('Fuseki tidak dikonfigurasi.');
        }

        try {
            $response = $this->request()
                ->accept('application/sparql-results+json')
                ->asForm()
                ->post($this->datasetUrl((string) config('pao.fuseki.query_path', '/query')), [
                    'query' => $sparql,
                ]);
        } catch (Throwable $e) {
            Log::warning('semantic.fuseki.query_failed', ['exception' => $e->getMessage()]);

            throw new SemanticUnavailableException('Fuseki tidak tersedia.', previous: $e);
        }

        if (! $response->successful()) {
            Log::warning('semantic.fuseki.query_error', ['status' => $response->status()]);

            throw new SemanticUnavailableException('Fuseki menolak permintaan query.');
        }

        return $response;
    }

    private function request()
    {
        $config = config('pao.fuseki');

        $request = Http::timeout((int) ($config['timeout'] ?? 5));

        if (! empty($config['username'])) {
            $request = $request->withBasicAuth(
                (string) $config['username'],
                (string) $config['password'],
            );
        }

        return $request;
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('pao.fuseki.base_url'), '/');
    }

    private function datasetUrl(string $path): string
    {
        return $this->baseUrl()
            .'/'.trim((string) config('pao.fuseki.dataset'), '/')
            .'/'.ltrim($path, '/');
    }
}
