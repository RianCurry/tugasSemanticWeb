<?php

namespace App\Services\Semantic;

use App\Exceptions\SemanticUnavailableException;
use App\Models\Person;
use App\Models\SemanticResourceMapping;
use Illuminate\Support\Facades\Log;

class SemanticEnrichmentService
{
    public function __construct(
        private readonly FusekiClient $client,
        private readonly SparqlService $sparql,
    ) {}

    /**
     * Enrich resolved candidates with semantic document information.
     *
     * A missing or failing Fuseki never breaks the base search; the semantic
     * layer is reported as unavailable instead (SDD 12.2 / FT-09).
     *
     * @param  list<array{person: Person}>  $evaluations
     * @return array{status: string, by_person: array<int, list<array<string, mixed>>>}
     */
    public function enrich(array $evaluations): array
    {
        if ($evaluations === []) {
            return [
                'status' => $this->client->configured() ? 'available' : 'unavailable',
                'by_person' => [],
            ];
        }

        $personIds = array_map(
            static fn (array $evaluation): int => (int) $evaluation['person']->getKey(),
            $evaluations,
        );

        $mappings = SemanticResourceMapping::query()
            ->where('resource_type', 'PERSON')
            ->whereIn('person_id', $personIds)
            ->get();

        if ($mappings->isEmpty()) {
            return ['status' => 'unavailable', 'by_person' => []];
        }

        try {
            $rows = $this->sparql->documentsForPersons($mappings->pluck('resource_uri')->all());
        } catch (SemanticUnavailableException $e) {
            Log::warning('semantic.enrichment.unavailable', ['exception' => $e->getMessage()]);

            return ['status' => 'unavailable', 'by_person' => []];
        }

        $grouped = [];

        foreach ($rows as $row) {
            $personUri = $row['person'] ?? null;

            if ($personUri === null) {
                continue;
            }

            $grouped[$personUri][] = $this->presentDocument($row);
        }

        $byPerson = [];

        foreach ($mappings as $mapping) {
            $byPerson[(int) $mapping->person_id] = collect($grouped[$mapping->resource_uri] ?? [])
                ->unique('document_reference')
                ->values()
                ->all();
        }

        return ['status' => 'available', 'by_person' => $byPerson];
    }

    /**
     * @param  array<string, string|null>  $row
     * @return array<string, mixed>
     */
    private function presentDocument(array $row): array
    {
        return [
            'document_reference' => $row['documentReference'] ?? null,
            'category' => $this->localName($row['category'] ?? null),
            'document_type' => $row['documentType'] ?? null,
            'status' => $row['status'] ?? null,
            'source' => $row['source'] ?? null,
            'last_updated' => $row['lastUpdated'] ?? null,
        ];
    }

    private function localName(?string $iri): ?string
    {
        if ($iri === null || $iri === '') {
            return null;
        }

        $hash = strrpos($iri, '#');

        if ($hash !== false) {
            return substr($iri, $hash + 1);
        }

        $slash = strrpos($iri, '/');

        return $slash !== false ? substr($iri, $slash + 1) : $iri;
    }
}
