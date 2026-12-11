@extends('layouts.app')

@section('title', 'Riwayat Status Dokumen')

@section('content')
    @php
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i') : '—';
    @endphp

    <div class="breadcrumb">
        <a href="{{ route('documents.show', ['document' => $reference]) }}">Detail dokumen</a> · Riwayat status
    </div>

    <div class="page-header">
        <div>
            <h1 class="page-title">Riwayat status</h1>
            <p class="page-subtitle">
                {{ $document['classification']['name'] ?? 'Dokumen' }}
                <span class="mono">· {{ $document['document_reference'] }}</span>
            </p>
        </div>
        <div class="inline">
            <a class="btn" href="{{ route('documents.show', ['document' => $reference]) }}">Kembali ke detail</a>
        </div>
    </div>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Catatan status (append-only)</h2>
            <span class="muted small">{{ $document['total'] }} catatan</span>
        </div>
        @if (count($document['history']) === 0)
            <div class="empty">Belum ada riwayat status untuk dokumen ini.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Berlaku dari</th>
                            <th>Berlaku sampai</th>
                            <th>Dicatat pada</th>
                            <th>Sumber</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($document['history'] as $entry)
                            <tr>
                                <td>
                                    <span class="badge badge-success">{{ $entry['status']['name'] ?? '—' }}</span>
                                    <div class="muted small mono">{{ $entry['status']['code'] ?? '' }}</div>
                                </td>
                                <td>{{ $formatDate($entry['valid_from']) }}</td>
                                <td>{{ $formatDate($entry['valid_until']) }}</td>
                                <td>{{ $formatDate($entry['recorded_at']) }}</td>
                                <td>{{ $entry['source'] ?? '—' }}</td>
                                <td class="small">{{ $entry['status_note'] ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
