<?php

namespace App\Services\Search;

use App\Exceptions\DomainRuleException;

class SearchNormalizer
{
    /**
     * Supported search attributes, in canonical order.
     *
     * @var list<string>
     */
    public const ATTRIBUTES = ['full_name', 'birth_date', 'mother_name', 'identity_number'];

    private const DATE_FORMATS = ['Y-m-d', 'd/m/Y', 'd-m-Y'];

    /**
     * Normalise the raw search input into a canonical, comparable form.
     *
     * Names are trimmed, whitespace-collapsed and lower-cased; dates are
     * converted to `Y-m-d`; identity numbers are reduced to digits.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, string>
     */
    public function normalize(array $input): array
    {
        $normalized = [];

        if (($name = $this->normalizeName($input['full_name'] ?? null)) !== null) {
            $normalized['full_name'] = $name;
        }

        if (($date = $this->normalizeDate($input['birth_date'] ?? null)) !== null) {
            $normalized['birth_date'] = $date;
        }

        if (($mother = $this->normalizeName($input['mother_name'] ?? null)) !== null) {
            $normalized['mother_name'] = $mother;
        }

        if (($identity = $this->normalizeIdentityNumber($input['identity_number'] ?? null)) !== null) {
            $normalized['identity_number'] = $identity;
        }

        return $normalized;
    }

    /**
     * Number of distinct search attributes that were supplied.
     *
     * @param  array<string, mixed>  $criteria
     */
    public function count(array $criteria): int
    {
        return count(array_intersect_key($criteria, array_flip(self::ATTRIBUTES)));
    }

    public function normalizeName(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $value = preg_replace('/\s+/u', ' ', $value) ?? $value;

        return mb_strtolower($value);
    }

    public function normalizeDate(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $value = trim($value);

        foreach (self::DATE_FORMATS as $format) {
            $date = \DateTimeImmutable::createFromFormat('!'.$format, $value);

            if ($date !== false && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }

        throw new DomainRuleException('Format tanggal lahir tidak valid.');
    }

    public function normalizeIdentityNumber(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $value) ?? '';

        return $digits === '' ? null : $digits;
    }
}
