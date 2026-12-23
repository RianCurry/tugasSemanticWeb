<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\DocumentStatusHistory;
use App\Models\DocumentSubject;
use App\Models\Family;
use App\Models\FamilyMembership;
use App\Models\Identity;
use App\Models\Person;
use App\Models\PersonRelationship;
use App\Models\SemanticResourceMapping;
use Database\Seeders\DummyPopulationSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PurgeDummyPopulation extends Command
{
    protected $signature = 'pao:purge-dummy-population
                            {--force : Hapus tanpa konfirmasi interaktif}';

    protected $description = 'Hapus hanya data penduduk dummy berpenanda (tidak menyentuh data lain)';

    public function handle(): int
    {
        $personIds = Person::query()
            ->whereRaw('person_reference::text LIKE ?', [DummyPopulationSeeder::PERSON_REFERENCE_PREFIX.'%'])
            ->pluck('id')
            ->all();
        $familyIds = Family::query()
            ->whereRaw('family_reference::text LIKE ?', [DummyPopulationSeeder::FAMILY_REFERENCE_PREFIX.'%'])
            ->pluck('id')
            ->all();
        $documentIds = Document::query()
            ->whereRaw('document_reference::text LIKE ?', [DummyPopulationSeeder::DOCUMENT_REFERENCE_PREFIX.'%'])
            ->pluck('id')
            ->all();

        if ($personIds === [] && $familyIds === [] && $documentIds === []) {
            $this->info('Tidak ada data dummy berpenanda yang ditemukan.');

            return self::SUCCESS;
        }

        if (! $this->option('force') && ! $this->confirm(sprintf(
            'Hapus %d penduduk, %d keluarga, dan %d dokumen dummy?',
            count($personIds),
            count($familyIds),
            count($documentIds),
        ))) {
            $this->info('Dibatalkan.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($personIds, $familyIds, $documentIds): void {
            $this->deleteSemanticMappings($personIds, $familyIds, $documentIds);

            if ($documentIds !== []) {
                DocumentStatusHistory::query()->whereIn('document_id', $documentIds)->delete();
            }

            if ($documentIds !== [] || $personIds !== []) {
                DocumentSubject::query()
                    ->where(function ($query) use ($documentIds, $personIds): void {
                        if ($documentIds !== []) {
                            $query->whereIn('document_id', $documentIds);

                            if ($personIds !== []) {
                                $query->orWhereIn('person_id', $personIds);
                            }
                        } else {
                            $query->whereIn('person_id', $personIds);
                        }
                    })
                    ->delete();
            }

            if ($personIds !== []) {
                PersonRelationship::query()
                    ->where(function ($query) use ($personIds): void {
                        $query->whereIn('person_id', $personIds)
                            ->orWhereIn('related_person_id', $personIds);
                    })
                    ->delete();
            }

            if ($familyIds !== [] || $personIds !== []) {
                FamilyMembership::query()
                    ->where(function ($query) use ($familyIds, $personIds): void {
                        if ($familyIds !== []) {
                            $query->whereIn('family_id', $familyIds);

                            if ($personIds !== []) {
                                $query->orWhereIn('person_id', $personIds);
                            }
                        } else {
                            $query->whereIn('person_id', $personIds);
                        }
                    })
                    ->delete();
            }

            if ($personIds !== []) {
                Identity::query()->whereIn('person_id', $personIds)->delete();
            }

            if ($documentIds !== []) {
                Document::query()->whereIn('id', $documentIds)->delete();
            }

            if ($familyIds !== []) {
                Family::query()->whereIn('id', $familyIds)->delete();
            }

            if ($personIds !== []) {
                Person::query()->whereIn('id', $personIds)->delete();
            }
        });

        $this->info(sprintf(
            'Data dummy dihapus: %d penduduk, %d keluarga, %d dokumen.',
            count($personIds),
            count($familyIds),
            count($documentIds),
        ));

        return self::SUCCESS;
    }

    /**
     * @param  list<int>  $personIds
     * @param  list<int>  $familyIds
     * @param  list<int>  $documentIds
     */
    private function deleteSemanticMappings(array $personIds, array $familyIds, array $documentIds): void
    {
        if ($personIds === [] && $familyIds === [] && $documentIds === []) {
            return;
        }

        SemanticResourceMapping::query()
            ->where(function ($query) use ($personIds, $familyIds, $documentIds): void {
                $hasCondition = false;

                if ($personIds !== []) {
                    $query->whereIn('person_id', $personIds);
                    $hasCondition = true;
                }

                if ($familyIds !== []) {
                    if ($hasCondition) {
                        $query->orWhereIn('family_id', $familyIds);
                    } else {
                        $query->whereIn('family_id', $familyIds);
                        $hasCondition = true;
                    }
                }

                if ($documentIds !== []) {
                    if ($hasCondition) {
                        $query->orWhereIn('document_id', $documentIds);
                    } else {
                        $query->whereIn('document_id', $documentIds);
                    }
                }
            })
            ->delete();
    }
}
