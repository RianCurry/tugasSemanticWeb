<?php

namespace App\Services\Semantic;

use App\Exceptions\DomainRuleException;

class SparqlService
{
    public function __construct(
        private readonly FusekiClient $client,
        private readonly OntologyService $ontology,
    ) {}

    /**
     * Retrieve semantic document summaries (category, type, status, provenance)
     * for a set of pseudonymous person resources.
     *
     * @param  list<string>  $personUris
     * @return list<array<string, string|null>>
     */
    public function documentsForPersons(array $personUris): array
    {
        if ($personUris === []) {
            return [];
        }

        $values = implode(' ', array_map(fn (string $uri): string => '<'.$this->assertIri($uri).'>', $personUris));
        $namespace = $this->ontology->namespace();

        $query = <<<SPARQL
PREFIX pao: <{$namespace}>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>

SELECT ?person ?document ?documentReference ?category ?documentType ?status ?source ?lastUpdated
WHERE {
    VALUES ?person { {$values} }

    ?person pao:hasDocument ?document .

    OPTIONAL { ?document pao:documentReference ?documentReference }

    OPTIONAL {
        ?document a ?documentClass .
        ?documentClass rdfs:subClassOf* ?category .
        ?category rdfs:subClassOf pao:PopulationDocument .
        FILTER (?category != pao:PopulationDocument)
    }

    OPTIONAL {
        ?document pao:hasDocumentType ?type .
        ?type rdfs:label ?documentType .
    }

    OPTIONAL {
        ?document pao:hasStatusAssertion ?assertion .
        ?assertion pao:assertsStatus ?statusIri .
        ?statusIri rdfs:label ?status .
        ?assertion pao:sourcedFrom ?sourceIri .
        ?sourceIri pao:sourceName ?source .
    }

    OPTIONAL { ?document pao:documentLastUpdated ?lastUpdated }
}
ORDER BY ?person ?documentReference
SPARQL;

        return $this->client->select($query);
    }

    /**
     * Retrieve the pseudonymous family members of a person.
     *
     * @return list<array<string, string|null>>
     */
    public function familyMembers(string $personUri): array
    {
        $iri = '<'.$this->assertIri($personUri).'>';
        $namespace = $this->ontology->namespace();

        $query = <<<SPARQL
PREFIX pao: <{$namespace}>

SELECT ?family ?member ?memberReference
WHERE {
    {$iri} pao:belongsToFamily ?family .
    ?family pao:hasFamilyMember ?member .
    OPTIONAL { ?member pao:personReference ?memberReference }
}
ORDER BY ?memberReference
SPARQL;

        return $this->client->select($query);
    }

    /**
     * Escape a literal for safe embedding inside a SPARQL query.
     */
    public function escapeLiteral(string $value): string
    {
        return str_replace(
            ['\\', '"', "\n", "\r", "\t", "\f", "\x08"],
            ['\\\\', '\\"', '\\n', '\\r', '\\t', '\\f', '\\b'],
            $value,
        );
    }

    /**
     * Validate and return an IRI that is safe to embed in a query.
     */
    public function assertIri(string $iri): string
    {
        if (
            preg_match('~^https?://[^\s<>"{}|^`\\\\]+$~', $iri) !== 1
        ) {
            throw new DomainRuleException('IRI semantik tidak valid.');
        }

        return $iri;
    }
}
