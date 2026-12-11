@extends('layouts.app')

@section('title', 'Sumber Data')

@section('content')
    @php
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i') : '—';
        $syncBadge = fn (?string $status) => match ($status) {
            'SUCCESS' => 'badge-success',
            'PARTIAL' => 'badge-warning',
            'FAILED' => 'badge-danger',
            default => 'badge-muted',
        };
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Informasi sumber data</h1>
            <p class="page-subtitle">
                Provenance sumber data yang menyuplai dokumen kependudukan, termasuk status
                sinkronisasi terakhir. Halaman ini bersifat baca-saja.
            </p>
        </div>
    </div>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar sumber</h2>
            <span class="muted small">{{ $sources->total() }} sumber</span>
        </div>
        @if ($sources->isEmpty())
            <div class="empty">Belum ada sumber data yang terdaftar.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Sumber</th>
                            <th>Tipe / versi</th>
                            <th>Dokumen</th>
                            <th>Riwayat status</th>
                            <th>Sinkronisasi terakhir</th>
                            <th>Status sinkronisasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sources as $source)
                            @php($latestSync = $source->syncLogs->first())
                            <tr>
                                <td><strong>{{ $source->source_name }}</strong></td>
                                <td>
                                    {{ $source->source_type ?? '—' }}
                                    <div class="muted small">v{{ $source->source_version ?? '—' }}</div>
                                </td>
                                <td>{{ number_format($source->documents_count, 0, ',', '.') }}</td>
                                <td>{{ number_format($source->status_history_count, 0, ',', '.') }}</td>
                                <td>{{ $formatDate($source->last_sync_at) }}</td>
                                <td>
                                    @if ($latestSync)
                                        <span class="badge {{ $syncBadge($latestSync->sync_status) }}">{{ $latestSync->sync_status }}</span>
                                        <div class="muted small">
                                            {{ $latestSync->records_processed }} diproses
                                            @if ($latestSync->records_failed > 0)
                                                · {{ $latestSync->records_failed }} gagal
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge badge-muted">Belum ada log</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $sources])
        @endif
    </section>
@endsection
