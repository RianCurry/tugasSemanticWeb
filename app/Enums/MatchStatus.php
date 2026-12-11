<?php

namespace App\Enums;

enum MatchStatus: string
{
    case Exact = 'EXACT';
    case Strong = 'STRONG';
    case Ambiguous = 'AMBIGUOUS';
    case NoMatch = 'NO_MATCH';

    /**
     * Snake-cased value exposed by the API (SDD 8.4).
     */
    public function apiValue(): string
    {
        return match ($this) {
            self::Exact => 'exact_match',
            self::Strong => 'strong_match',
            self::Ambiguous => 'ambiguous_match',
            self::NoMatch => 'no_match',
        };
    }

    public function found(): bool
    {
        return $this !== self::NoMatch;
    }
}
