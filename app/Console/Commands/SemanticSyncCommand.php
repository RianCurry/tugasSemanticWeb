<?php

namespace App\Console\Commands;

use App\Exceptions\SemanticUnavailableException;
use App\Services\Semantic\SemanticSyncService;
use Illuminate\Console\Command;

class SemanticSyncCommand extends Command
{
    protected $signature = 'pao:semantic-sync
                            {--verify : Bandingkan jumlah entitas PostgreSQL dengan graf semantik}';

    protected $description = 'Bangun ABox pseudonim dan unggah ontologi + data ke Fuseki';

    public function handle(SemanticSyncService $sync): int
    {
        try {
            $result = $sync->publish();
        } catch (SemanticUnavailableException $e) {
            $this->error('Sinkronisasi semantik gagal: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf(
            'Graf semantik diperbarui (%d byte, %d mapping baru).',
            $result['bytes'],
            $result['mappings_created'],
        ));

        if ($this->option('verify')) {
            $report = $sync->verify();

            $this->table(
                ['Sumber', 'Warga', 'Keluarga', 'Dokumen'],
                [
                    [
                        'PostgreSQL',
                        $report['operational']['persons'],
                        $report['operational']['families'],
                        $report['operational']['documents'],
                    ],
                    [
                        'Fuseki ('.$report['semantic']['status'].')',
                        $report['semantic']['persons'] ?? '-',
                        $report['semantic']['families'] ?? '-',
                        $report['semantic']['documents'] ?? '-',
                    ],
                ],
            );
        }

        return self::SUCCESS;
    }
}
