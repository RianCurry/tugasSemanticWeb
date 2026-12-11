<?php

namespace Tests\Feature;

use App\Models\AdministrativeRegion;
use App\Models\DataSource;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\GovernmentInstitution;
use App\Models\Person;
use App\Services\Document\DocumentService;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentServiceTest extends TestCase
{
    use RefreshDatabase;

    private DocumentService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ReferenceDataSeeder::class);
        $this->service = app(DocumentService::class);
    }

    public function test_document_is_resolved_by_reference_and_primary_key(): void
    {
        $document = Document::factory()->create();

        $this->assertTrue($this->service->find($document->document_reference)->is($document));
        $this->assertTrue($this->service->find((string) $document->id)->is($document));
    }

    public function test_unknown_identifier_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->service->find('not-a-valid-identifier');
    }

    public function test_summary_exposes_classification_status_and_provenance(): void
    {
        [$document, $person] = $this->documentFixture();

        $summary = $this->service->show($document);

        $this->assertSame($document->document_reference, $summary['document_reference']);
        $this->assertSame('KTP_EL', $summary['classification']['code']);
        $this->assertSame('IDENTITY', $summary['classification']['category']);
        $this->assertSame('VALID', $summary['status']['code']);
        $this->assertSame('DUKCAPIL_SIMULASI', $summary['provenance']['source']['name']);
        $this->assertSame('DISDUKCAPIL-3273', $summary['provenance']['issued_by']['code']);
        $this->assertSame($person->person_reference, $summary['subjects'][0]['person_reference']);
        $this->assertSame(1, $summary['status_history_count']);
    }

    public function test_latest_status_prefers_the_entry_effective_at_reference_time(): void
    {
        [$document] = $this->documentFixture();

        $expired = DocumentStatus::query()->where('code', 'EXPIRED')->firstOrFail();

        $document->statusHistory()->create([
            'status_id' => $expired->id,
            'data_source_id' => DataSource::query()->value('id'),
            'valid_from' => now()->subDay(),
            'valid_until' => now()->subHour(),
            'recorded_at' => now()->subMinute(),
        ]);

        $latest = $this->service->latestStatus($document);

        $this->assertSame('VALID', $latest?->status?->code);
    }

    public function test_latest_status_falls_back_to_newest_record_when_nothing_is_effective(): void
    {
        [$document] = $this->documentFixture();

        $expired = DocumentStatus::query()->where('code', 'EXPIRED')->firstOrFail();
        $sourceId = DataSource::query()->value('id');

        $document->statusHistory()->update([
            'valid_from' => now()->subDays(4),
            'valid_until' => now()->subDays(2),
        ]);

        $document->statusHistory()->create([
            'status_id' => $expired->id,
            'data_source_id' => $sourceId,
            'valid_from' => now()->subDay(),
            'valid_until' => now()->subHour(),
            'recorded_at' => now()->subMinute(),
        ]);

        $latest = $this->service->latestStatus($document);

        $this->assertSame('EXPIRED', $latest?->status?->code);
    }

    public function test_history_is_ordered_from_newest_to_oldest(): void
    {
        [$document] = $this->documentFixture();

        $pending = DocumentStatus::query()->where('code', 'PENDING')->firstOrFail();

        $document->statusHistory()->create([
            'status_id' => $pending->id,
            'data_source_id' => DataSource::query()->value('id'),
            'valid_from' => now(),
            'recorded_at' => now()->addMinute(),
        ]);

        $history = $this->service->history($document);

        $this->assertSame(2, $history['total']);
        $this->assertSame('PENDING', $history['history'][0]['status']['code']);
        $this->assertSame('VALID', $history['history'][1]['status']['code']);
        $this->assertSame('DUKCAPIL_SIMULASI', $history['history'][0]['source']);
    }

    /**
     * @return array{0: Document, 1: Person}
     */
    private function documentFixture(): array
    {
        $type = DocumentType::query()->where('code', 'KTP_EL')->firstOrFail();
        $valid = DocumentStatus::query()->where('code', 'VALID')->firstOrFail();
        $source = DataSource::query()->where('source_name', 'DUKCAPIL_SIMULASI')->firstOrFail();
        $institution = GovernmentInstitution::query()->firstOrFail();
        $region = AdministrativeRegion::query()->where('region_type', 'VILLAGE')->firstOrFail();

        $person = Person::factory()->create();

        $document = Document::factory()->create([
            'document_type_id' => $type->id,
            'data_source_id' => $source->id,
            'issued_by_id' => $institution->id,
            'issued_region_id' => $region->id,
        ]);

        $document->subjects()->create([
            'person_id' => $person->id,
            'subject_role' => 'OWNER',
        ]);

        $document->statusHistory()->create([
            'status_id' => $valid->id,
            'data_source_id' => $source->id,
            'valid_from' => now()->subDay(),
            'recorded_at' => now()->subDay(),
        ]);

        return [$document->fresh(), $person];
    }
}
