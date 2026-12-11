<?php

namespace Tests\Feature;

use Symfony\Component\Process\Process;
use Tests\TestCase;

class OntologyValidationTest extends TestCase
{
    private const ARTIFACTS = [
        'ontology/population-administration.owl',
        'ontology/population-administration.ttl',
        'ontology/population-shapes.ttl',
        'ontology/synthetic-individuals.ttl',
        'ontology/fixtures/invalid-document.ttl',
    ];

    public function test_ontology_artifacts_are_present(): void
    {
        foreach (self::ARTIFACTS as $relative) {
            $path = base_path($relative);

            $this->assertFileExists($path);
            $this->assertGreaterThan(0, (int) filesize($path), "{$relative} kosong.");
        }

        $queries = glob(base_path('ontology/queries/*.rq')) ?: [];
        $this->assertNotEmpty($queries, 'Query SPARQL contoh tidak ditemukan.');
    }

    public function test_ontology_owl_shacl_and_sparql_pipeline_passes(): void
    {
        $this->requireToolchain();

        $process = Process::fromShellCommandline(
            'bash tools/validation/validate.sh',
            base_path(),
            null,
            null,
            300,
        );
        $process->run();

        $output = $process->getOutput().$process->getErrorOutput();

        $this->assertTrue(
            $process->isSuccessful(),
            "Validasi ontologi gagal:\n{$output}",
        );

        $this->assertStringContainsString('Menjalankan SHACL pada data sintetis', $output);
        $this->assertStringContainsString('fixture invalid', $output);
        $this->assertStringContainsString('SEMUA VALIDASI LULUS.', $output);
    }

    private function requireToolchain(): void
    {
        $java = Process::fromShellCommandline('command -v java');
        $java->run();

        if (! $java->isSuccessful()) {
            $this->markTestSkipped('Java tidak tersedia untuk validasi Apache Jena.');
        }

        $classpath = base_path('tools/validation/target/classpath.txt');

        if (! is_file($classpath) || trim((string) file_get_contents($classpath)) === '') {
            $this->markTestSkipped('Classpath Apache Jena belum disiapkan (jalankan mvn sekali).');
        }
    }
}
