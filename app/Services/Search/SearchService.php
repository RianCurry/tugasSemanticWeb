<?php

namespace App\Services\Search;

use App\Enums\SearchType;
use App\Exceptions\DomainRuleException;
use App\Models\DocumentSubject;
use App\Models\Person;
use App\Models\User;
use App\Services\Audit\AuditService;
use App\Services\Semantic\SemanticEnrichmentService;

class SearchService
{
    public function __construct(
        private readonly SearchNormalizer $normalizer,
        private readonly EntityResolutionService $resolver,
        private readonly AuditService $audit,
        private readonly SemanticEnrichmentService $semantic,
    ) {}

    /**
     * Execute a multi-attribute citizen search and record the audit trail.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function search(array $input, ?User $user, int $perPage, int $page): array
    {
        $criteria = $this->normalizer->normalize($input);
        $criteriaCount = $this->normalizer->count($criteria);

        $minimum = (int) config('pao.search.min_attributes', 2);

        if ($criteriaCount < $minimum) {
            throw new DomainRuleException("Pencarian membutuhkan minimal {$minimum} atribut identitas.");
        }

        $resolution = $this->resolver->resolve($criteria);

        $this->audit->recordSearch(
            $user,
            SearchType::Attribute,
            $resolution['status'],
            $criteriaCount,
            $criteria,
        );

        $semantic = $this->semantic->enrich($resolution['candidates']);

        $candidates = array_map(
            fn (array $evaluation): array => $this->presentCandidate(
                $evaluation,
                $semantic['by_person'][(int) $evaluation['person']->getKey()] ?? [],
            ),
            $resolution['candidates'],
        );

        $perPage = $this->clampPerPage($perPage);
        $total = count($candidates);
        $page = max($page, 1);

        return [
            'status' => $resolution['status'],
            'semantic_status' => $semantic['status'],
            'criteria_count' => $criteriaCount,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => max((int) ceil($total / $perPage), 1),
            'candidates' => array_slice($candidates, ($page - 1) * $perPage, $perPage),
        ];
    }

    /**
     * @param  array<string, mixed>  $evaluation
     * @param  list<array<string, mixed>>  $semanticDocuments
     * @return array<string, mixed>
     */
    private function presentCandidate(array $evaluation, array $semanticDocuments): array
    {
        /** @var Person $person */
        $person = $evaluation['person'];

        return [
            'person_reference' => $person->person_reference,
            'full_name' => $person->full_name,
            'birth_date' => $person->birth_date?->toDateString(),
            'gender_code' => $person->gender_code,
            'matched_attributes' => $evaluation['matched_attributes'],
            'match_score' => $evaluation['score'],
            'documents' => $person->documentSubjects
                ->map(fn (DocumentSubject $subject): ?array => $this->presentDocument($subject))
                ->filter()
                ->unique('document_reference')
                ->values()
                ->all(),
            'semantic' => [
                'documents' => $semanticDocuments,
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function presentDocument(DocumentSubject $subject): ?array
    {
        $document = $subject->document;

        if ($document === null) {
            return null;
        }

        return [
            'document_reference' => $document->document_reference,
            'document_type' => $document->type?->name,
            'category' => $document->type?->category,
            'status' => $document->latestStatus?->status?->name,
            'source' => $document->dataSource?->source_name,
            'last_updated' => ($document->last_updated ?? $document->updated_at)?->toIso8601String(),
        ];
    }

    private function clampPerPage(int $perPage): int
    {
        $maximum = (int) config('pao.search.max_per_page', 50);

        return min(max($perPage, 1), $maximum);
    }
}
