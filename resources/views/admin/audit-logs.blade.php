@extends('layouts.app')

@section('title', 'Audit Log')

@section('content')
    @php
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i') : '—';
        $matchLabels = [
            'EXACT' => ['Cocok penuh', 'badge-success'],
            'STRONG' => ['Cocok kuat', 'badge-info'],
            'AMBIGUOUS' => ['Ambigu', 'badge-warning'],
            'NO_MATCH' => ['Tidak ditemukan', 'badge-muted'],
        ];
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Audit log</h1>
            <p class="page-subtitle">
                Jejak pencarian disimpan tanpa nilai identitas mentah. Setiap baris hanya memuat
                metadata pencarian dan sidik jari kriteria (fingerprint).
            </p>
        </div>
    </div>

    <section class="grid grid-4" aria-label="Ringkasan audit" style="margin-bottom: 1rem;">
        <div class="card"><div class="card-body stat">
            <div class="stat-value">{{ number_format($summary['total'], 0, ',', '.') }}</div>
            <div class="stat-label">Total pencarian</div>
        </div></div>
        <div class="card"><div class="card-body stat">
            <div class="stat-value">{{ number_format($summary['found'], 0, ',', '.') }}</div>
            <div class="stat-label">Ditemukan</div>
        </div></div>
        <div class="card"><div class="card-body stat">
            <div class="stat-value">{{ number_format($summary['ambiguous'], 0, ',', '.') }}</div>
            <div class="stat-label">Ambigu</div>
        </div></div>
        <div class="card"><div class="card-body stat">
            <div class="stat-value">{{ number_format($summary['no_match'], 0, ',', '.') }}</div>
            <div class="stat-label">Tidak ditemukan</div>
        </div></div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Aktivitas pencarian</h2>
            <span class="muted small">{{ $logs->total() }} catatan</span>
        </div>
        @if ($logs->isEmpty())
            <div class="empty">Belum ada catatan audit.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Tipe</th>
                            <th>Jumlah atribut</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            @php([$label, $badge] = $matchLabels[$log->search_result] ?? [$log->search_result, 'badge-muted'])
                            <tr>
                                <td>{{ $formatDate($log->searched_at) }}</td>
                                <td>
                                    {{ $log->user?->name ?? 'Sistem' }}
                                    <div class="muted small">{{ $log->user?->email ?? '—' }}</div>
                                </td>
                                <td>{{ $log->search_type }}</td>
                                <td>{{ $log->criteria_count }}</td>
                                <td><span class="badge {{ $badge }}">{{ $label }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $logs])
        @endif
    </section>
@endsection
