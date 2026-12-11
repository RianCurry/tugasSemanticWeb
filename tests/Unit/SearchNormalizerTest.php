<?php

namespace Tests\Unit;

use App\Exceptions\DomainRuleException;
use App\Services\Search\SearchNormalizer;
use Tests\TestCase;

class SearchNormalizerTest extends TestCase
{
    private SearchNormalizer $normalizer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->normalizer = new SearchNormalizer;
    }

    public function test_names_are_trimmed_collapsed_and_lower_cased(): void
    {
        $normalized = $this->normalizer->normalize([
            'full_name' => '  Budi   SANTOSO ',
            'mother_name' => 'Siti   Aminah',
        ]);

        $this->assertSame('budi santoso', $normalized['full_name']);
        $this->assertSame('siti aminah', $normalized['mother_name']);
    }

    public function test_dates_are_normalised_to_iso_format(): void
    {
        foreach (['1990-05-17', '17/05/1990', '17-05-1990'] as $value) {
            $this->assertSame(
                '1990-05-17',
                $this->normalizer->normalizeDate($value),
                "Failed normalising {$value}",
            );
        }
    }

    public function test_invalid_date_is_rejected(): void
    {
        $this->expectException(DomainRuleException::class);

        $this->normalizer->normalizeDate('31/02/1990');
    }

    public function test_identity_number_is_reduced_to_digits(): void
    {
        $this->assertSame(
            '3273010101010001',
            $this->normalizer->normalizeIdentityNumber('3273 0101-0101 0001'),
        );
    }

    public function test_blank_values_are_dropped_from_criteria(): void
    {
        $normalized = $this->normalizer->normalize([
            'full_name' => '   ',
            'birth_date' => null,
            'mother_name' => 'Siti Aminah',
        ]);

        $this->assertSame(['mother_name' => 'siti aminah'], $normalized);
        $this->assertSame(1, $this->normalizer->count($normalized));
    }
}
