<?php

namespace App\Console\Commands;

use App\Models\Person;
use App\Models\User;
use App\Services\Search\SearchService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class BenchmarkSearchCommand extends Command
{
    protected $signature = 'pao:benchmark-search
                            {--iterations=20 : Jumlah pengulangan per kasus}
                            {--per-page=15 : Ukuran halaman hasil}
                            {--threshold=3000 : Ambang p95 dalam milidetik}
                            {--user= : Email pengguna untuk atribusi audit (opsional)}';

    protected $description = 'Ukur latensi pencarian (p50/p95) pada dataset sintetis';

    public function handle(SearchService $search): int
    {
        $iterations = max((int) $this->option('iterations'), 1);
        $perPage = max((int) $this->option('per-page'), 1);
        $threshold = max((int) $this->option('threshold'), 1);

        $user = null;

        if (filled($this->option('user'))) {
            $user = User::query()->where('email', $this->option('user'))->first();

            if ($user === null) {
                $this->error('Pengguna tidak ditemukan: '.$this->option('user'));

                return self::FAILURE;
            }
        }

        $cases = $this->cases();

        if ($cases === []) {
            $this->error('Tidak ada data penduduk. Jalankan seeder sintetis terlebih dahulu.');

            return self::FAILURE;
        }

        $durations = [];
        $statuses = [];

        DB::beginTransaction();

        try {
            foreach (range(1, $iterations) as $iteration) {
                foreach ($cases as $index => $criteria) {
                    $start = microtime(true);
                    $result = $search->search($criteria['criteria'], $user, $perPage, 1);
                    $durations[] = (microtime(true) - $start) * 1000;
                    $statuses[$criteria['label']][$result['status']->apiValue()] = true;
                }
            }
        } catch (Throwable $e) {
            DB::rollBack();

            $this->error('Benchmark gagal: '.$e->getMessage());

            return self::FAILURE;
        }

        DB::rollBack();

        sort($durations);

        $count = count($durations);
        $p50 = $durations[(int) floor(($count - 1) * 0.50)];
        $p95 = $durations[(int) floor(($count - 1) * 0.95)];
        $max = $durations[$count - 1];
        $average = array_sum($durations) / $count;

        $this->table(
            ['Metrik', 'Nilai'],
            [
                ['Kasus', count($cases)],
                ['Total sampel', $count],
                ['Min (ms)', number_format($durations[0], 2)],
                ['Rata-rata (ms)', number_format($average, 2)],
                ['p50 (ms)', number_format($p50, 2)],
                ['p95 (ms)', number_format($p95, 2)],
                ['Maksimum (ms)', number_format($max, 2)],
                ['Ambang p95 (ms)', number_format($threshold, 0, ',', '.')],
            ],
        );

        foreach ($statuses as $label => $values) {
            $this->line(sprintf('  %-28s %s', $label, implode(', ', array_keys($values))));
        }

        if ($p95 > $threshold) {
            $this->error(sprintf('p95 %.2f ms melebihi ambang %d ms.', $p95, $threshold));

            return self::FAILURE;
        }

        $this->info(sprintf('p95 %.2f ms berada di bawah ambang %d ms.', $p95, $threshold));

        return self::SUCCESS;
    }

    /**
     * @return list<array{label: string, criteria: array<string, string>}>
     */
    private function cases(): array
    {
        $persons = Person::query()
            ->orderBy('id')
            ->limit(4)
            ->get(['full_name', 'birth_date']);

        $cases = [];

        foreach ($persons as $person) {
            if (blank($person->full_name) || $person->birth_date === null) {
                continue;
            }

            $cases[] = [
                'label' => 'cocok: '.$person->full_name,
                'criteria' => [
                    'full_name' => $person->full_name,
                    'birth_date' => $person->birth_date->toDateString(),
                ],
            ];
        }

        if ($cases === []) {
            return [];
        }

        $cases[] = [
            'label' => 'tidak ditemukan',
            'criteria' => [
                'full_name' => 'Nama Tidak Ada '.bin2hex(random_bytes(4)),
                'birth_date' => '1900-01-01',
            ],
        ];

        return $cases;
    }
}
