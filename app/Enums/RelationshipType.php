<?php

namespace App\Enums;

enum RelationshipType: string
{
    case Mother = 'MOTHER';
    case Father = 'FATHER';
    case Child = 'CHILD';
    case Spouse = 'SPOUSE';

    public function isParent(): bool
    {
        return $this === self::Mother || $this === self::Father;
    }

    /**
     * @return list<self>
     */
    public static function parents(): array
    {
        return [self::Mother, self::Father];
    }
}
