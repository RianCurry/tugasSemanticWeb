@extends('layouts.app')

@section('title', 'Status Sistem')

@section('content')
    @php
        $database = $health['checks']['database'];
        $fuseki = $health['checks']['fuseki'];
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i:s') : '—';
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Status sistem</h1>
            <p class="page-subtitle">
                Pemeriksaan langsung koneksi PostgreSQL dan Apache Jena Fuseki.
                Diperbarui pada {{ $formatDate($health['timestamp']) }}.
            </p>
        </div>
        <div class="inline">
            <a class="btn btn-primary" href="{{ route('admin.status.show') }}">Periksa ulang</a>
            <a class="btn" href="{{ route('health') }}">JSON /health</a>
        </div>
    </div>

    <section class="card" style="margin-bottom: 1rem;">
        <div class="card-body">
            <div class="inline" style="justify-content: space-between;">
                <div>
                    <span class="badge {{ $health['status'] === 'ok' ? 'badge-success' : 'badge-danger' }}">
                        {{ $health['status'] === 'ok' ? 'Layanan utama beroperasi' : 'Layanan utama terganggu' }}
                    </span>
                    <span class="muted small">Lingkungan {{ $health['application']['environment'] }}</span>
                </div>
                <span class="muted small">Laravel {{ $health['application']['laravel'] }} · PHP {{ $health['application']['php'] }}</span>
            </div>
        </div>
    </section>

    <div class="grid grid-2">
        <section class="card">
            <div class="card-header"><h2 class="card-title">PostgreSQL</h2></div>
            <div class="card-body">
                <dl class="kv">
                    <dt>Status</dt>
                    <dd>
                        <span class="badge {{ $database['status'] === 'ok' ? 'badge-success' : 'badge-danger' }}">
                            {{ $database['status'] === 'ok' ? 'Terhubung' : 'Gangguan' }}
                        </span>
                    </dd>
                    <dt>Latensi</dt>
                    <dd>{{ $database['latency_ms'] }} ms</dd>
                </dl>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><h2 class="card-title">Apache Jena Fuseki</h2></div>
            <div class="card-body">
                <dl class="kv">
                    <dt>Status</dt>
                    <dd>
                        <span class="badge {{ $fuseki['status'] === 'reachable' ? 'badge-success' : ($fuseki['status'] === 'unavailable' ? 'badge-danger' : 'badge-muted') }}">
                            {{ $fuseki['status'] === 'reachable' ? 'Terjangkau' : ($fuseki['status'] === 'unavailable' ? 'Tidak tersedia' : 'Belum dikonfigurasi') }}
                        </span>
                    </dd>
                    <dt>HTTP status</dt>
                    <dd>{{ $fuseki['http_status'] ?? '—' }}</dd>
                    <dt>Latensi</dt>
                    <dd>{{ $fuseki['latency_ms'] !== null ? $fuseki['latency_ms'].' ms' : '—' }}</dd>
                </dl>
                <p class="muted small" style="margin: 1rem 0 0;">
                    Fuseki bersifat internal. Bila tidak tersedia, pencarian berbasis PostgreSQL tetap berjalan.
                </p>
            </div>
        </section>
    </div>

    <section class="card" style="margin-top: 1rem;">
        <div class="card-header"><h2 class="card-title">Informasi aplikasi</h2></div>
        <div class="card-body">
            <dl class="kv">
                <dt>Nama</dt>
                <dd>{{ $health['application']['name'] }}</dd>
                <dt>Lingkungan</dt>
                <dd>{{ $health['application']['environment'] }}</dd>
                <dt>Versi Laravel</dt>
                <dd>{{ $health['application']['laravel'] }}</dd>
                <dt>Versi PHP</dt>
                <dd>{{ $health['application']['php'] }}</dd>
                <dt>Waktu pemeriksaan</dt>
                <dd>{{ $formatDate($health['timestamp']) }}</dd>
            </dl>
        </div>
    </section>
@endsection
