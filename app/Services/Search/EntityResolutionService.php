<?php

namespace App\Services\Search;

use App\Enums\MatchStatus;
use App\Enums\RelationshipType;
use App\Models\Identity;
use App\Models\Person;
use App\Services\Security\PiiProtector;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class EntityResolutionService
{
    /**
     * Minimum similarity for a candidate to be considered a strong match.
     */
    private const STRONG_THRESHOLD = 0.80;

    /**
     * Looser similarity used only to fetch candidates from PostgreSQL.
     */
    private const CANDIDATE_THRESHOLD = 0.45;

    public function __construct(
        private readonly SearchNormalizer $normalizer,
        private readonly PiiProtector $protector,
    ) {}

    /**
     * Resolve normalised search criteria into ranked candidates.
     *
     * Every supplied attribute must match at least strongly for a candidate to
     * qualify. When more than one candidate qualifies the result is ambiguous;
     * the system never auto-selects a single identity (SDD 7.4 / 12.4).
     *
     * @param  array<string, string>  $criteria
     * @return array{status: MatchStatus, candidates: list<array<string, mixed>>}
     */
    public function resolve(array $criteria): array
    {
        $candidates = $this->retrieve($criteria);

        $evaluated = [];

        foreach ($candidates as $person) {
            $evaluation = $this->evaluate($person, $criteria);

            if ($evaluation !== null) {
                $evaluated[] = $evaluation;
            }
        }

        usort(
            $evaluated,
            static fn (array $a, array $b): int => [$b['score'], $a['person']->full_name]
                <=> [$a['score'], $b['person']->full_name],
        );

        return [
            'status' => $this->classify($evaluated),
            'candidates' => $evaluated,
        ];
    }

    /**
     * @param  array<string, string>  $criteria
     */
    private function retrieve(array $criteria): Collection
    {
        return Person::query()
            ->with([
                'identities',
                'activeMotherRelationship.relatedPerson',
                'documentSubjects.document.type',
                'documentSubjects.document.dataSource',
                'documentSubjects.document.latestStatus.status',
            ])
            ->where(function (Builder $query) use ($criteria): void {
                $query->whereRaw('1 = 0');

                if (isset($criteria['full_name'])) {
                    $query->orWhere(function (Builder $query) use ($criteria): void {
                        $this->whereNameMatches($query, 'full_name', $criteria['full_name']);
                    });
                }

                if (isset($criteria['birth_date'])) {
                    $query->orWhereDate('birth_date', $criteria['birth_date']);
                }

                if (isset($criteria['mother_name'])) {
                    $query->orWhereHas('relationships', function (Builder $relationships) use ($criteria): void {
                        $relationships
                            ->ofType(RelationshipType::Mother)
                            ->active()
                            ->whereHas('relatedPerson', function (Builder $parent) use ($criteria): void {
                                $this->whereNameMatches($parent, 'full_name', $criteria['mother_name']);
                            });
                    });
                }

                if (isset($criteria['identity_number'])) {
                    $hash = $this->protector->fingerprint($criteria['identity_number']);

                    $query->orWhereHas('identities', function (Builder $identities) use ($hash): void {
                        $identities->where('identity_number_hash', $hash);
                    });
                }
            })
            ->get();
    }

    private function whereNameMatches(Builder $query, string $column, string $name): void
    {
        $query
            ->whereRaw("lower({$column}) LIKE ?", ['%'.$name.'%'])
            ->orWhereRaw("similarity(lower({$column}), ?) >= ?", [$name, self::CANDIDATE_THRESHOLD]);
    }

    /**
     * @param  array<string, string>  $criteria
     * @return array<string, mixed>|null
     */
    private function evaluate(Person $person, array $criteria): ?array
    {
        $scores = [];

        if (isset($criteria['full_name'])) {
            $score = $this->nameScore($criteria['full_name'], $person->full_name);

            if ($score < self::STRONG_THRESHOLD) {
                return null;
            }

            $scores['full_name'] = $score;
        }

        if (isset($criteria['birth_date'])) {
            if ($person->birth_date?->toDateString() !== $criteria['birth_date']) {
                return null;
            }

            $scores['birth_date'] = 1.0;
        }

        if (isset($criteria['mother_name'])) {
            $score = $this->nameScore(
                $criteria['mother_name'],
                $person->activeMotherRelationship?->relatedPerson?->full_name,
            );

            if ($score < self::STRONG_THRESHOLD) {
                return null;
            }

            $scores['mother_name'] = $score;
        }

        if (isset($criteria['identity_number'])) {
            $hash = $this->protector->fingerprint($criteria['identity_number']);

            $found = $person->identities->contains(
                static fn (Identity $identity): bool => $identity->identity_number_hash === $hash,
            );

            if (! $found) {
                return null;
            }

            $scores['identity_number'] = 1.0;
        }

        $allExact = ! in_array(false, array_map(
            static fn (float $score): bool => $score >= 1.0,
            $scores,
        ), true);

        return [
            'person' => $person,
            'score' => round(array_sum($scores) / count($scores), 4),
            'all_exact' => $allExact,
            'matched_attributes' => array_keys($scores),
            'attribute_scores' => $scores,
        ];
    }

    private function nameScore(?string $expected, ?string $actual): float
    {
        if ($expected === null || $actual === null) {
            return 0.0;
        }

        $actual = $this->normalizer->normalizeName($actual);

        if ($actual === null) {
            return 0.0;
        }

        if ($actual === $expected) {
            return 1.0;
        }

        if (str_contains($actual, $expected) || str_contains($expected, $actual)) {
            return 0.9;
        }

        similar_text($actual, $expected, $percent);

        return round($percent / 100, 4);
    }

    /**
     * @param  list<array<string, mixed>>  $evaluated
     */
    private function classify(array $evaluated): MatchStatus
    {
        if ($evaluated === []) {
            return MatchStatus::NoMatch;
        }

        if (count($evaluated) > 1) {
            return MatchStatus::Ambiguous;
        }

        return $evaluated[0]['all_exact'] ? MatchStatus::Exact : MatchStatus::Strong;
    }
}
