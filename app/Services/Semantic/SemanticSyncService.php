<?php

namespace App\Services\Semantic;

use App\Exceptions\SemanticUnavailableException;
use App\Models\Document;
use App\Models\Family;
use App\Models\Person;
use App\Models\SemanticResourceMapping;

class SemanticSyncService
{
    public function __construct(
        private readonly OntologyService $ontology,
        private readonly RdfGraphBuilder $builder,
        private readonly FusekiClient $client,
    ) {}

    /**
     * Ensure every operational resource has a stable PostgreSQL↔RDF mapping.
     */
    public function ensureMappings(): int
    {
        $created = 0;

        foreach (Person::query()->cursor() as $person) {
            $created += $this->ensureMapping(
                'PERSON',
                'person_id',
                $person->id,
                $this->ontology->personUri($person->person_reference),
            );
        }

        foreach (Family::query()->cursor() as $family) {
            $created += $this->ensureMapping(
                'FAMILY',
                'family_id',
                $family->id,
                $this->ontology->familyUri($family->family_reference),
            );
        }

        foreach (Document::query()->cursor() as $document) {
            $created += $this->ensureMapping(
                'DOCUMENT',
                'document_id',
                $document->id,
                $this->ontology->documentUri($document->document_reference),
            );
        }

        return $created;
    }

    /**
     * Build the full Turtle payload (TBox + pseudonymous ABox).
     */
    public function payload(): string
    {
        return $this->ontology->turtle()."\n".$this->builder->build();
    }

    /**
     * Replace the default Fuseki graph with the current ontology and ABox.
     *
     * @return array{mappings_created: int, bytes: int}
     */
    public function publish(): array
    {
        $created = $this->ensureMappings();
        $payload = $this->payload();

        $this->client->replaceDefaultGraph($payload, 'text/turtle');

        return ['mappings_created' => $created, 'bytes' => strlen($payload)];
    }

    /**
     * Compare operational counts against the semantic graph.
     *
     * @return array<string, mixed>
     */
    public function verify(): array
    {
        $operational = [
            'persons' => Person::query()->count(),
            'families' => Family::query()->count(),
            'documents' => Document::query()->count(),
        ];

        if (! $this->client->configured() || ! $this->client->ping()) {
            return [
                'operational' => $operational,
                'semantic' => ['status' => 'unavailable'],
            ];
        }

        $namespace = $this->ontology->namespace();

        try {
            $semantic = [
                'status' => 'available',
                'persons' => $this->countInstances($namespace, 'Citizen'),
                'families' => $this->countInstances($namespace, 'FamilyUnit'),
                'documents' => $this->countInstances($namespace, 'PopulationDocument'),
            ];
        } catch (SemanticUnavailableException) {
            $semantic = ['status' => 'unavailable'];
        }

        return ['operational' => $operational, 'semantic' => $semantic];
    }

    private function ensureMapping(string $type, string $foreignKey, int $id, string $uri): int
    {
        $mapping = SemanticResourceMapping::query()->firstOrCreate(
            ['resource_uri' => $uri],
            [$foreignKey => $id, 'resource_type' => $type],
        );

        return $mapping->wasRecentlyCreated ? 1 : 0;
    }

    private function countInstances(string $namespace, string $class): int
    {
        $query = <<<SPARQL
PREFIX pao: <{$namespace}>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
SELECT (COUNT(DISTINCT ?instance) AS ?total)
WHERE { ?instance a/rdfs:subClassOf* pao:{$class} . }
SPARQL;

        $rows = $this->client->select($query);

        return (int) ($rows[0]['total'] ?? 0);
    }
}
