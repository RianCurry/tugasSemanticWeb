@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i') : '—';
        $matchLabels = [
            'EXACT' => ['Cocok penuh', 'badge-success'],
            'STRONG' => ['Cocok kuat', 'badge-info'],
            'AMBIGUOUS' => ['Ambigu', 'badge-warning'],
            'NO_MATCH' => ['Tidak ditemukan', 'badge-muted'],
        ];
        $database = $health['checks']['database'];
        $fuseki = $health['checks']['fuseki'];
        $fusekiBadge = match ($fuseki['status']) {
            'reachable' => 'badge-success',
            'unavailable' => 'badge-danger',
            default => 'badge-muted',
        };
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">
                Ringkasan aktivitas pencarian, status layanan, dan pembaruan sumber data.
                Statistik disajikan secara agregat tanpa mengungkap identitas individu.
            </p>
        </div>
        <div class="inline">
            @can('search-citizens')
                <a class="btn btn-primary" href="{{ route('search.index') }}">Mulai pencarian</a>
            @endcan
            <a class="btn" href="{{ route('status.show') }}">Lihat status sistem</a>
        </div>
    </div>

    <section class="grid grid-4" aria-label="Ringkasan pencarian">
        <div class="card"><div class="card-body stat">
            <div class="stat-value">{{ number_format($counts['searches'], 0, ',', '.') }}</div>
            <div class="stat-label">Total pencarian</div>
        </div></div>
        <div class="card"><div class="card-body stat">
            <div class="stat-value">{{ number_format($counts['found'], 0, ',', '.') }}</div>
            <div class="stat-label">Hasil ditemukan</div>
        </div></div>
        <div class="card"><div class="card-body stat">
            <div class="stat-value">{{ number_format($counts['ambiguous'], 0, ',', '.') }}</div>
            <div class="stat-label">Hasil ambigu</div>
        </div></div>
        <div class="card"><div class="card-body stat">
            <div class="stat-value">{{ number_format($counts['no_match'], 0, ',', '.') }}</div>
            <div class="stat-label">Tidak ditemukan</div>
        </div></div>
    </section>

    <section class="grid grid-2" style="margin-top: 1rem;" aria-label="Status layanan">
        <div class="card">
            <div class="card-header"><h2 class="card-title">PostgreSQL</h2></div>
            <div class="card-body">
                <p class="inline" style="margin-top: 0;">
                    <span class="badge {{ $database['status'] === 'ok' ? 'badge-success' : 'badge-danger' }}">
                        {{ $database['status'] === 'ok' ? 'Terhubung' : 'Gangguan' }}
                    </span>
                    <span class="muted small">Latensi {{ $database['latency_ms'] }} ms</span>
                </p>
                <p class="muted small" style="margin-bottom: 0;">
                    Basis data utama untuk data kependudukan dan provenance dokumen.
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Apache Jena Fuseki</h2></div>
            <div class="card-body">
                <p class="inline" style="margin-top: 0;">
                    <span class="badge {{ $fusekiBadge }}">
                        {{ $fuseki['status'] === 'reachable' ? 'Terjangkau' : ($fuseki['status'] === 'unavailable' ? 'Tidak tersedia' : 'Belum dikonfigurasi') }}
                    </span>
                    @if ($fuseki['latency_ms'] !== null)
                        <span class="muted small">Latensi {{ $fuseki['latency_ms'] }} ms</span>
                    @endif
                </p>
                <p class="muted small" style="margin-bottom: 0;">
                    Semantic Web bersifat pelengkap; pencarian dasar tetap berjalan tanpa Fuseki.
                </p>
            </div>
        </div>
    </section>

    <section class="card" style="margin-top: 1rem;">
        <div class="card-header">
            <h2 class="card-title">Pembaruan sumber data</h2>
            <a class="small" href="{{ route('sources.index') }}">Lihat semua sumber</a>
        </div>
        @if ($sources->isEmpty())
            <div class="empty">Belum ada sumber data yang terdaftar.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Sumber</th>
                            <th>Tipe</th>
                            <th>Dokumen</th>
                            <th>Sinkronisasi terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sources as $source)
                            <tr>
                                <td><strong>{{ $source->source_name }}</strong><div class="muted small">Versi {{ $source->source_version ?? '—' }}</div></td>
                                <td>{{ $source->source_type ?? '—' }}</td>
                                <td>{{ number_format($source->documents_count, 0, ',', '.') }}</td>
                                <td>{{ $formatDate($source->last_sync_at) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($recentSearches !== null)
        <section class="card" style="margin-top: 1rem;">
            <div class="card-header">
                <h2 class="card-title">Aktivitas pencarian terbaru</h2>
                <a class="small" href="{{ route('admin.audit-logs.index') }}">Buka audit log</a>
            </div>
            @if ($recentSearches->isEmpty())
                <div class="empty">Belum ada aktivitas pencarian.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Tipe</th>
                                <th>Atribut</th>
                                <th>Hasil</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentSearches as $log)
                                @php([$label, $badge] = $matchLabels[$log->search_result] ?? [$log->search_result, 'badge-muted'])
                                <tr>
                                    <td>{{ $formatDate($log->searched_at) }}</td>
                                    <td>{{ $log->user?->name ?? '—' }}</td>
                                    <td>{{ $log->search_type }}</td>
                                    <td>{{ $log->criteria_count }}</td>
                                    <td><span class="badge {{ $badge }}">{{ $label }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
@endsection
