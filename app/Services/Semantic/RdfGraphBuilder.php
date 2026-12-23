<?php

namespace App\Services\Semantic;

use App\Models\AdministrativeRegion;
use App\Models\DataSource;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Family;
use App\Models\GovernmentInstitution;
use App\Models\Person;
use Illuminate\Support\Collection;

class RdfGraphBuilder
{
    private const RDFS_LABEL = 'http://www.w3.org/2000/01/rdf-schema#label';

    private const XSD = 'http://www.w3.org/2001/XMLSchema#';

    public function __construct(private readonly OntologyService $ontology) {}

    /**
     * Build a pseudonymous ABox (N-Triples) from the operational database.
     *
     * Only references and non-sensitive metadata are emitted as required by
     * ADR-011; names, birth dates and identity numbers never leave PostgreSQL.
     */
    public function build(): string
    {
        $lines = [];

        $this->appendDataSources($lines);
        $this->appendRegions($lines);
        $this->appendInstitutions($lines);

        $familyReferences = Family::query()->pluck('family_reference', 'id');
        $personReferences = Person::query()->pluck('person_reference', 'id');
        $documentReferences = Document::query()->pluck('document_reference', 'id');

        $this->appendFamilies($lines);
        $this->appendDocumentTypes($lines);
        $this->appendPersons($lines, $familyReferences, $personReferences, $documentReferences);
        $this->appendDocuments($lines, $personReferences);

        return implode("\n", $lines)."\n";
    }

    /**
     * @param  list<string>  $lines
     */
    private function appendDataSources(array &$lines): void
    {
        foreach (DataSource::query()->get() as $source) {
            $uri = $this->ontology->iri('source/'.$source->id);
            $class = $source->source_type === 'SYNTHETIC' ? 'SyntheticDataSource' : 'OfficialDataSource';

            $this->triple($lines, $uri, 'rdf:type', $this->ontology->iri($class));
            $this->literal($lines, $uri, 'pao:sourceName', $source->source_name);
            $this->literal($lines, $uri, 'pao:sourceType', $source->source_type);

            if ($source->source_version !== null) {
                $this->literal($lines, $uri, 'pao:sourceVersion', $source->source_version);
            }

            if ($source->last_sync_at !== null) {
                $this->typedLiteral(
                    $lines,
                    $uri,
                    'pao:sourceUpdatedAt',
                    $source->last_sync_at->toIso8601String(),
                    self::XSD.'dateTime',
                );
            }
        }
    }

    /**
     * @param  list<string>  $lines
     */
    private function appendRegions(array &$lines): void
    {
        $classMap = [
            'PROVINCE' => 'Province',
            'REGENCY' => 'Regency',
            'CITY' => 'City',
            'DISTRICT' => 'District',
            'VILLAGE' => 'Village',
        ];

        $regions = AdministrativeRegion::query()->get();

        foreach ($regions as $region) {
            $uri = $this->ontology->iri('region/'.$region->region_code);
            $class = $classMap[$region->region_type] ?? 'AdministrativeRegion';

            $this->triple($lines, $uri, 'rdf:type', $this->ontology->iri($class));
            $this->languageLiteral($lines, $uri, 'rdfs:label', $region->region_name);
        }
    }

    /**
     * @param  list<string>  $lines
     */
    private function appendInstitutions(array &$lines): void
    {
        foreach (GovernmentInstitution::query()->get() as $institution) {
            $uri = $this->ontology->iri('institution/'.$institution->institution_code);

            $this->triple($lines, $uri, 'rdf:type', $this->ontology->iri('GovernmentInstitution'));
            $this->languageLiteral($lines, $uri, 'rdfs:label', $institution->institution_name);
        }
    }

    /**
     * @param  list<string>  $lines
     */
    private function appendFamilies(array &$lines): void
    {
        foreach (Family::query()->get() as $family) {
            $uri = $this->ontology->familyUri($family->family_reference);

            $this->triple($lines, $uri, 'rdf:type', $this->ontology->iri('FamilyUnit'));
        }
    }

    /**
     * @param  list<string>  $lines
     */
    private function appendDocumentTypes(array &$lines): void
    {
        foreach (DocumentType::query()->get() as $type) {
            $uri = $this->ontology->iri('document_type/'.strtolower($type->code));

            $this->triple($lines, $uri, 'rdf:type', $this->ontology->iri('DocumentType'));
            $this->languageLiteral($lines, $uri, 'rdfs:label', $type->name);
        }
    }

    /**
     * @param  list<string>  $lines
     * @param  Collection<int, string>  $familyReferences
     * @param  Collection<int, string>  $personReferences
     * @param  Collection<int, string>  $documentReferences
     */
    private function appendPersons(
        array &$lines,
        $familyReferences,
        $personReferences,
        $documentReferences,
    ): void {
        $persons = Person::query()
            ->with([
                'identities',
                'relationships' => fn ($query) => $query->whereNull('valid_until'),
                'familyMemberships' => fn ($query) => $query->whereNull('valid_until'),
                'documentSubjects',
            ])
            ->get();

        foreach ($persons as $person) {
            $this->appendPerson($lines, $person, $familyReferences, $personReferences, $documentReferences);
        }
    }

    /**
     * Build N-Triples for a single person (pseudonymous ABox only).
     */
    public function buildPerson(Person $person): string
    {
        $person->loadMissing([
            'identities',
            'relationships' => fn ($query) => $query->whereNull('valid_until'),
            'familyMemberships' => fn ($query) => $query->whereNull('valid_until'),
            'documentSubjects',
        ]);

        $familyReferences = Family::query()->pluck('family_reference', 'id');
        $personReferences = Person::query()->pluck('person_reference', 'id');
        $documentReferences = Document::query()->pluck('document_reference', 'id');

        $lines = [];
        $this->appendPerson($lines, $person, $familyReferences, $personReferences, $documentReferences);

        return implode("\n", $lines).($lines === [] ? '' : "\n");
    }

    /**
     * @param  list<string>  $lines
     * @param  Collection<int, string>  $familyReferences
     * @param  Collection<int, string>  $personReferences
     * @param  Collection<int, string>  $documentReferences
     */
    private function appendPerson(
        array &$lines,
        Person $person,
        $familyReferences,
        $personReferences,
        $documentReferences,
    ): void {
        $uri = $this->ontology->personUri($person->person_reference);

        $this->triple($lines, $uri, 'rdf:type', $this->ontology->iri('Citizen'));
        $this->literal($lines, $uri, 'pao:personReference', $person->person_reference);

        foreach ($person->identities as $identity) {
            $identityUri = $this->ontology->iri('identity/'.$identity->id);

            $this->triple($lines, $uri, 'pao:hasIdentity', $identityUri);
            $this->triple($lines, $identityUri, 'rdf:type', $this->ontology->iri('PersonalIdentity'));
            $this->literal($lines, $identityUri, 'pao:identityReference', 'IDENTITY-'.$identity->id);
        }

        foreach ($person->relationships as $relationship) {
            $relatedReference = $personReferences[$relationship->related_person_id] ?? null;

            if ($relatedReference === null) {
                continue;
            }

            $predicate = match ($relationship->relationship_type) {
                'MOTHER' => 'pao:hasMother',
                'FATHER' => 'pao:hasFather',
                default => null,
            };

            if ($predicate === null) {
                continue;
            }

            $this->triple(
                $lines,
                $uri,
                $predicate,
                $this->ontology->personUri($relatedReference),
            );
        }

        foreach ($person->familyMemberships as $membership) {
            $familyReference = $familyReferences[$membership->family_id] ?? null;

            if ($familyReference === null) {
                continue;
            }

            $familyUri = $this->ontology->familyUri($familyReference);

            $this->triple($lines, $uri, 'pao:belongsToFamily', $familyUri);
            $this->triple($lines, $familyUri, 'pao:hasFamilyMember', $uri);
        }

        foreach ($person->documentSubjects as $subject) {
            $documentReference = $documentReferences[$subject->document_id] ?? null;

            if ($documentReference === null) {
                continue;
            }

            $this->triple(
                $lines,
                $uri,
                'pao:hasDocument',
                $this->ontology->documentUri($documentReference),
            );
        }
    }

    /**
     * @param  list<string>  $lines
     * @param  Collection<int, string>  $personReferences
     */
    private function appendDocuments(array &$lines, $personReferences): void
    {
        $statusClassMap = [
            'VALID' => 'ActiveStatus',
            'EXPIRED' => 'InactiveStatus',
            'INVALID' => 'InvalidStatus',
            'REVOKED' => 'RevokedStatus',
            'PENDING' => 'UnknownStatus',
        ];

        $regionCodes = AdministrativeRegion::query()->pluck('region_code', 'id');
        $institutionCodes = GovernmentInstitution::query()->pluck('institution_code', 'id');
        $sourceIds = DataSource::query()->pluck('id', 'id');

        $documents = Document::query()
            ->with(['type', 'statusHistory.status', 'statusHistory.dataSource'])
            ->get();

        foreach ($documents as $document) {
            $uri = $this->ontology->documentUri($document->document_reference);

            $this->triple($lines, $uri, 'rdf:type', $this->ontology->iri($this->documentClass($document->type)));
            $this->literal($lines, $uri, 'pao:documentReference', $document->document_reference);

            if ($document->type !== null) {
                $this->triple(
                    $lines,
                    $uri,
                    'pao:hasDocumentType',
                    $this->ontology->iri('document_type/'.strtolower($document->type->code)),
                );
            }

            if ($document->issued_by_id !== null && isset($institutionCodes[$document->issued_by_id])) {
                $this->triple(
                    $lines,
                    $uri,
                    'pao:issuedBy',
                    $this->ontology->iri('institution/'.$institutionCodes[$document->issued_by_id]),
                );
            }

            if ($document->issued_region_id !== null && isset($regionCodes[$document->issued_region_id])) {
                $this->triple(
                    $lines,
                    $uri,
                    'pao:issuedInRegion',
                    $this->ontology->iri('region/'.$regionCodes[$document->issued_region_id]),
                );
            }

            if ($document->issue_date !== null) {
                $this->typedLiteral($lines, $uri, 'pao:documentIssueDate', $document->issue_date->toDateString(), self::XSD.'date');
            }

            if ($document->expiry_date !== null) {
                $this->typedLiteral($lines, $uri, 'pao:documentExpiryDate', $document->expiry_date->toDateString(), self::XSD.'date');
            }

            if ($document->last_updated !== null) {
                $this->typedLiteral($lines, $uri, 'pao:documentLastUpdated', $document->last_updated->toIso8601String(), self::XSD.'dateTime');
            }

            $latest = $document->statusHistory
                ->sortByDesc(fn ($history) => $history->recorded_at?->getTimestamp() ?? 0)
                ->first();

            if ($latest === null) {
                continue;
            }

            $assertionUri = $this->ontology->iri('status_assertion/'.$latest->id);
            $statusCode = $latest->status?->code ?? 'UNKNOWN';

            $this->triple($lines, $uri, 'pao:hasStatusAssertion', $assertionUri);
            $this->triple($lines, $assertionUri, 'rdf:type', $this->ontology->iri('DocumentStatusAssertion'));
            $this->triple(
                $lines,
                $assertionUri,
                'pao:assertsStatus',
                $this->ontology->iri($statusClassMap[$statusCode] ?? 'UnknownStatus'),
            );

            $sourceId = $latest->data_source_id;

            if ($sourceId !== null && isset($sourceIds[$sourceId])) {
                $this->triple($lines, $assertionUri, 'pao:sourcedFrom', $this->ontology->iri('source/'.$sourceId));
            }

            if ($latest->valid_from !== null) {
                $this->typedLiteral($lines, $assertionUri, 'pao:statusValidFrom', $latest->valid_from->toIso8601String(), self::XSD.'dateTime');
            }

            if ($latest->valid_until !== null) {
                $this->typedLiteral($lines, $assertionUri, 'pao:statusValidUntil', $latest->valid_until->toIso8601String(), self::XSD.'dateTime');
            }

            if ($latest->recorded_at !== null) {
                $this->typedLiteral($lines, $assertionUri, 'pao:statusRecordedAt', $latest->recorded_at->toIso8601String(), self::XSD.'dateTime');
            }
        }
    }

    private function documentClass(?DocumentType $type): string
    {
        return match ($type?->code) {
            'KTP_EL' => 'ElectronicIdentityCard',
            'KARTU_KELUARGA' => 'FamilyCard',
            'AKTA_KELAHIRAN' => 'BirthCertificate',
            'AKTA_PERKAWINAN' => 'MarriageCertificate',
            default => match ($type?->category) {
                'IDENTITY' => 'IdentityDocument',
                'FAMILY' => 'FamilyDocument',
                'CIVIL_REGISTRATION' => 'CivilRegistrationDocument',
                default => 'PopulationDocument',
            },
        };
    }

    /**
     * @param  list<string>  $lines
     */
    private function triple(array &$lines, string $subject, string $predicate, string $object): void
    {
        $lines[] = sprintf(
            '<%s> %s <%s> .',
            $subject,
            $this->expandPredicate($predicate),
            $object,
        );
    }

    /**
     * @param  list<string>  $lines
     */
    private function literal(array &$lines, string $subject, string $predicate, string $value): void
    {
        $lines[] = sprintf(
            '<%s> %s "%s" .',
            $subject,
            $this->expandPredicate($predicate),
            $this->escapeLiteral($value),
        );
    }

    /**
     * @param  list<string>  $lines
     */
    private function languageLiteral(array &$lines, string $subject, string $predicate, string $value, string $language = 'id'): void
    {
        $lines[] = sprintf(
            '<%s> %s "%s"@%s .',
            $subject,
            $this->expandPredicate($predicate),
            $this->escapeLiteral($value),
            $language,
        );
    }

    /**
     * @param  list<string>  $lines
     */
    private function typedLiteral(array &$lines, string $subject, string $predicate, string $value, string $datatype): void
    {
        $lines[] = sprintf(
            '<%s> %s "%s"^^<%s> .',
            $subject,
            $this->expandPredicate($predicate),
            $this->escapeLiteral($value),
            $datatype,
        );
    }

    private function expandPredicate(string $predicate): string
    {
        return match (true) {
            $predicate === 'rdf:type' => '<http://www.w3.org/1999/02/22-rdf-syntax-ns#type>',
            $predicate === 'rdfs:label' => '<'.self::RDFS_LABEL.'>',
            default => '<'.$this->ontology->iri(substr($predicate, strpos($predicate, ':') + 1)).'>',
        };
    }

    private function escapeLiteral(string $value): string
    {
        return str_replace(
            ['\\', '"', "\n", "\r", "\t"],
            ['\\\\', '\\"', '\\n', '\\r', '\\t'],
            $value,
        );
    }
}
