<?php

namespace App\Services\Document;

use App\Models\Document;
use App\Models\DocumentStatusHistory;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class DocumentService
{
    /**
     * Resolve a document by UUID reference or numeric primary key.
     *
     * Only pseudonymous references and non-sensitive metadata are eager loaded;
     * encrypted numbers are never read into the response layer.
     */
    public function find(string $identifier): Document
    {
        $query = Document::query()->with([
            'type',
            'dataSource',
            'issuedBy',
            'issuedRegion',
            'subjects:id,document_id,person_id,subject_role',
            'subjects.person:id,person_reference',
            'statusHistory' => fn ($history) => $history
                ->orderByDesc('recorded_at')
                ->orderByDesc('id'),
            'statusHistory.status',
            'statusHistory.dataSource',
        ]);

        $document = match (true) {
            Str::isUuid($identifier) => $query->where('document_reference', $identifier)->first(),
            ctype_digit($identifier) => $query->whereKey((int) $identifier)->first(),
            default => null,
        };

        if ($document === null) {
            throw (new ModelNotFoundException)->setModel(Document::class, [$identifier]);
        }

        return $document;
    }

    /**
     * Status terkini dihitung dari riwayat: assertion yang berlaku pada waktu
     * acuan, lalu yang paling akhir dicatat. Bila tidak ada yang berlaku,
     * dipakai catatan terbaru agar status historis tetap dapat ditampilkan.
     */
    public function latestStatus(Document $document, ?CarbonInterface $at = null): ?DocumentStatusHistory
    {
        $at ??= now();

        $history = $document->statusHistory;

        if ($history->isEmpty()) {
            return null;
        }

        $effective = $history->filter(
            fn (DocumentStatusHistory $entry): bool => $this->isEffective($entry, $at),
        );

        $pool = $effective->isNotEmpty() ? $effective : $history;

        return $pool
            ->sort(fn (DocumentStatusHistory $a, DocumentStatusHistory $b): int => $this->compare($a, $b))
            ->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function show(Document $document): array
    {
        $latest = $this->latestStatus($document);

        return [
            'document_reference' => $document->document_reference,
            'classification' => [
                'code' => $document->type?->code,
                'name' => $document->type?->name,
                'category' => $document->type?->category,
                'description' => $document->type?->description,
            ],
            'status' => $latest === null ? null : $this->presentStatus($latest),
            'provenance' => $this->presentProvenance($document),
            'subjects' => $document->subjects
                ->map(fn ($subject): array => [
                    'person_reference' => $subject->person?->person_reference,
                    'subject_role' => $subject->subject_role,
                ])
                ->values()
                ->all(),
            'issue_date' => $document->issue_date?->toDateString(),
            'expiry_date' => $document->expiry_date?->toDateString(),
            'status_history_count' => $document->statusHistory->count(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function history(Document $document): array
    {
        $history = $document->statusHistory
            ->sort(fn (DocumentStatusHistory $a, DocumentStatusHistory $b): int => $this->compare($a, $b))
            ->values()
            ->map(fn (DocumentStatusHistory $entry): array => [
                'status' => [
                    'code' => $entry->status?->code,
                    'name' => $entry->status?->name,
                ],
                'source' => $entry->dataSource?->source_name,
                'valid_from' => $entry->valid_from?->toIso8601String(),
                'valid_until' => $entry->valid_until?->toIso8601String(),
                'recorded_at' => $entry->recorded_at?->toIso8601String(),
                'status_note' => $entry->status_note,
            ])
            ->all();

        return [
            'document_reference' => $document->document_reference,
            'classification' => [
                'code' => $document->type?->code,
                'name' => $document->type?->name,
                'category' => $document->type?->category,
            ],
            'history' => $history,
            'total' => count($history),
        ];
    }

    private function isEffective(DocumentStatusHistory $entry, CarbonInterface $at): bool
    {
        $from = $entry->valid_from;
        $until = $entry->valid_until;

        return ($from === null || $from->lessThanOrEqualTo($at))
            && ($until === null || $until->greaterThanOrEqualTo($at));
    }

    private function compare(DocumentStatusHistory $a, DocumentStatusHistory $b): int
    {
        return [
            $b->recorded_at?->getTimestamp() ?? 0,
            $b->valid_from?->getTimestamp() ?? 0,
            $b->id,
        ] <=> [
            $a->recorded_at?->getTimestamp() ?? 0,
            $a->valid_from?->getTimestamp() ?? 0,
            $a->id,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function presentStatus(DocumentStatusHistory $entry): array
    {
        return [
            'code' => $entry->status?->code,
            'name' => $entry->status?->name,
            'valid_from' => $entry->valid_from?->toIso8601String(),
            'valid_until' => $entry->valid_until?->toIso8601String(),
            'recorded_at' => $entry->recorded_at?->toIso8601String(),
            'source' => $entry->dataSource?->source_name,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function presentProvenance(Document $document): array
    {
        return [
            'source' => $document->dataSource === null ? null : [
                'name' => $document->dataSource->source_name,
                'type' => $document->dataSource->source_type,
                'version' => $document->dataSource->source_version,
                'last_sync_at' => $document->dataSource->last_sync_at?->toIso8601String(),
            ],
            'last_updated' => ($document->last_updated ?? $document->updated_at)?->toIso8601String(),
            'issued_by' => $document->issuedBy === null ? null : [
                'code' => $document->issuedBy->institution_code,
                'name' => $document->issuedBy->institution_name,
            ],
            'issued_region' => $document->issuedRegion === null ? null : [
                'code' => $document->issuedRegion->region_code,
                'name' => $document->issuedRegion->region_name,
                'type' => $document->issuedRegion->region_type,
            ],
        ];
    }
}
