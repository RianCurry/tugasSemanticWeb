<?php

namespace App\Enums;

enum RoleName: string
{
    case Administrator = 'administrator';
    case Operator = 'operator';
    case DataManager = 'data_manager';
    case Researcher = 'researcher';

    /**
     * Human-readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Administrator => 'Administrator',
            self::Operator => 'Operator',
            self::DataManager => 'Data Manager',
            self::Researcher => 'Researcher',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }
}
