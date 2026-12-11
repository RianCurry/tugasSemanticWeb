@extends('layouts.app')

@section('title', 'Detail Dokumen')

@section('content')
    @php
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i') : '—';
        $formatDay = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y') : '—';
        $mask = function (string $reference): string {
            return strlen($reference) > 12
                ? substr($reference, 0, 8).'…'.substr($reference, -4)
                : $reference;
        };
    @endphp

    <div class="breadcrumb"><a href="{{ route('dashboard') }}">Dashboard</a> · Detail dokumen</div>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $document['classification']['name'] ?? 'Dokumen' }}</h1>
            <p class="page-subtitle mono">{{ $document['document_reference'] }}</p>
        </div>
        <div class="inline">
            <a class="btn" href="{{ route('documents.history', ['document' => $reference]) }}">
                Riwayat status ({{ $document['status_history_count'] }})
            </a>
        </div>
    </div>

    <div class="grid grid-2">
        <section class="card">
            <div class="card-header"><h2 class="card-title">Klasifikasi</h2></div>
            <div class="card-body">
                <dl class="kv">
                    <dt>Kode jenis</dt>
                    <dd class="mono">{{ $document['classification']['code'] ?? '—' }}</dd>
                    <dt>Nama jenis</dt>
                    <dd>{{ $document['classification']['name'] ?? '—' }}</dd>
                    <dt>Kategori</dt>
                    <dd>{{ $document['classification']['category'] ?? '—' }}</dd>
                    <dt>Deskripsi</dt>
                    <dd>{{ $document['classification']['description'] ?? '—' }}</dd>
                    <dt>Tanggal terbit</dt>
                    <dd>{{ $formatDay($document['issue_date']) }}</dd>
                    <dt>Berlaku sampai</dt>
                    <dd>{{ $formatDay($document['expiry_date']) }}</dd>
                </dl>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><h2 class="card-title">Status terkini</h2></div>
            <div class="card-body">
                @if ($document['status'] === null)
                    <p class="muted small" style="margin: 0;">Belum ada status yang tercatat.</p>
                @else
                    <p style="margin-top: 0;">
                        <span class="badge badge-success">{{ $document['status']['name'] }}</span>
                        <span class="muted small mono">{{ $document['status']['code'] }}</span>
                    </p>
                    <dl class="kv">
                        <dt>Berlaku dari</dt>
                        <dd>{{ $formatDate($document['status']['valid_from']) }}</dd>
                        <dt>Berlaku sampai</dt>
                        <dd>{{ $formatDate($document['status']['valid_until']) }}</dd>
                        <dt>Dicatat pada</dt>
                        <dd>{{ $formatDate($document['status']['recorded_at']) }}</dd>
                        <dt>Sumber status</dt>
                        <dd>{{ $document['status']['source'] ?? '—' }}</dd>
                    </dl>
                @endif
            </div>
        </section>
    </div>

    <section class="card" style="margin-top: 1rem;">
        <div class="card-header"><h2 class="card-title">Provenance</h2></div>
        <div class="card-body">
            <dl class="kv">
                <dt>Sumber data</dt>
                <dd>{{ $document['provenance']['source']['name'] ?? '—' }}</dd>
                <dt>Tipe sumber</dt>
                <dd>{{ $document['provenance']['source']['type'] ?? '—' }}</dd>
                <dt>Versi sumber</dt>
                <dd>{{ $document['provenance']['source']['version'] ?? '—' }}</dd>
                <dt>Sinkronisasi sumber</dt>
                <dd>{{ $formatDate($document['provenance']['source']['last_sync_at'] ?? null) }}</dd>
                <dt>Terakhir diperbarui</dt>
                <dd>{{ $formatDate($document['provenance']['last_updated']) }}</dd>
                <dt>Diterbitkan oleh</dt>
                <dd>
                    @if ($document['provenance']['issued_by'])
                        {{ $document['provenance']['issued_by']['name'] }}
                        <span class="muted mono small">({{ $document['provenance']['issued_by']['code'] }})</span>
                    @else
                        —
                    @endif
                </dd>
                <dt>Wilayah terbit</dt>
                <dd>
                    @if ($document['provenance']['issued_region'])
                        {{ $document['provenance']['issued_region']['name'] }}
                        <span class="muted small">({{ $document['provenance']['issued_region']['type'] }})</span>
                    @else
                        —
                    @endif
                </dd>
            </dl>
        </div>
    </section>

    <section class="card" style="margin-top: 1rem;">
        <div class="card-header"><h2 class="card-title">Subjek dokumen</h2></div>
        <div class="card-body">
            @if (count($document['subjects']) === 0)
                <p class="muted small" style="margin: 0;">Tidak ada subjek yang tercatat.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Referensi penduduk</th><th>Peran</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($document['subjects'] as $subject)
                                <tr>
                                    <td class="mono">{{ $subject['person_reference'] ? $mask($subject['person_reference']) : '—' }}</td>
                                    <td>{{ $subject['subject_role'] ?? '—' }}</td>
                                    <td>
                                        @if ($subject['person_reference'])
                                            <a class="btn btn-sm" href="{{ route('citizens.show', ['reference' => $subject['person_reference']]) }}">Profil</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
