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
     * Sync a single person resource to Fuseki using SPARQL UPDATE (delta, idempotent).
     * Deletes existing triples for the person URI + its identity nodes, then inserts current triples.
     *
     * @return array{mode: string, mapping_created: bool, bytes: int}
     */
    public function syncPerson(Person $person): array
    {
        $uri = $this->ontology->personUri($person->person_reference);
        $mapping = SemanticResourceMapping::query()->firstOrCreate(
            ['resource_uri' => $uri],
            ['person_id' => $person->id, 'resource_type' => 'PERSON'],
        );

        $payload = $this->builder->buildPerson($person);
        $update = $this->buildPersonReplaceUpdate($uri, $payload);
        $this->client->update($update);

        return ['mode' => 'delta', 'mapping_created' => $mapping->wasRecentlyCreated, 'bytes' => strlen($payload)];
    }

    /**
     * Remove a person resource from Fuseki and clean its RDF mapping (idempotent).
     *
     * @return array{mode: string, mapping_deleted: int}
     */
    public function deletePerson(string $personReference): array
    {
        $uri = $this->ontology->personUri($personReference);
        $update = $this->buildPersonDeleteUpdate($uri);
        $this->client->update($update);

        $deleted = SemanticResourceMapping::query()
            ->where('resource_type', 'PERSON')
            ->where('resource_uri', $uri)
            ->delete();

        return ['mode' => 'delta', 'mapping_deleted' => $deleted];
    }

    private function buildPersonReplaceUpdate(string $personUri, string $personTriples): string
    {
        $delete = $this->buildPersonDeleteWhere($personUri);
        $triples = trim($personTriples);

        if ($triples === '') {
            return "DELETE { {$delete['delete']} } WHERE { {$delete['where']} };";
        }

        return "DELETE { {$delete['delete']} } WHERE { {$delete['where']} }; INSERT DATA { {$triples} }";
    }

    private function buildPersonDeleteUpdate(string $personUri): string
    {
        $delete = $this->buildPersonDeleteWhere($personUri);

        return "DELETE { {$delete['delete']} } WHERE { {$delete['where']} };";
    }

    /**
     * @return array{delete: string, where: string}
     */
    private function buildPersonDeleteWhere(string $personUri): array
    {
        $uri = '<'.$personUri.'>';
        $delete = "{$uri} ?p ?o . ?s ?sp {$uri} . ?identity ?ip ?io . ?s2 ?sp2 ?identity .";
        $where = "  { {$uri} ?p ?o . }
  UNION { ?s ?sp {$uri} . }
  UNION { {$uri} <http://pao.local/ontology/pao#hasIdentity> ?identity . ?identity ?ip ?io . }
  UNION { {$uri} <http://pao.local/ontology/pao#hasIdentity> ?identity . ?s2 ?sp2 ?identity . }";

        // use configured namespace for hasIdentity predicate
        $ns = $this->ontology->namespace();
        $hasIdentity = '<'.$ns.'hasIdentity>';
        $where = str_replace('<http://pao.local/ontology/pao#hasIdentity>', $hasIdentity, $where);

        return ['delete' => $delete, 'where' => $where];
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
