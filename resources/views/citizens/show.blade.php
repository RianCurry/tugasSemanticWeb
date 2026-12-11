@extends('layouts.app')

@section('title', 'Detail Penduduk')

@section('content')
    @php
        $reference = (string) $profile['reference'];
        $maskedReference = strlen($reference) > 12
            ? substr($reference, 0, 8).'…'.substr($reference, -4)
            : $reference;
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i') : '—';
        $relationshipLabels = [
            'MOTHER' => 'Ibu',
            'FATHER' => 'Ayah',
            'SPOUSE' => 'Pasangan',
            'CHILD' => 'Anak',
        ];
    @endphp

    <div class="breadcrumb"><a href="{{ route('search.index') }}">Pencarian</a> · Detail penduduk</div>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $profile['full_name'] }}</h1>
            <p class="page-subtitle">
                Referensi pseudonim <span class="mono">{{ $maskedReference }}</span>.
                Nomor identitas ditampilkan dalam bentuk tersamarkan.
            </p>
        </div>
        <div class="inline">
            <a class="btn btn-primary" href="{{ route('search.index') }}">Pencarian baru</a>
        </div>
    </div>

    <div class="grid grid-2">
        <section class="card">
            <div class="card-header"><h2 class="card-title">Profil</h2></div>
            <div class="card-body">
                <dl class="kv">
                    <dt>Nama lengkap</dt>
                    <dd>{{ $profile['full_name'] }}</dd>
                    <dt>Tanggal lahir</dt>
                    <dd>{{ $profile['birth_date'] ? \Illuminate\Support\Carbon::parse($profile['birth_date'])->format('d/m/Y') : '—' }}</dd>
                    <dt>Jenis kelamin</dt>
                    <dd>{{ $profile['gender_code'] === 'MALE' ? 'Laki-laki' : ($profile['gender_code'] === 'FEMALE' ? 'Perempuan' : '—') }}</dd>
                    <dt>Wilayah lahir</dt>
                    <dd>{{ $profile['birth_region'] ?? '—' }}</dd>
                    <dt>Referensi</dt>
                    <dd class="mono">{{ $maskedReference }}</dd>
                </dl>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><h2 class="card-title">Hubungan keluarga</h2></div>
            <div class="card-body">
                @if (count($profile['parents']) === 0)
                    <p class="muted small" style="margin: 0;">Tidak ada data hubungan keluarga yang tercatat.</p>
                @else
                    <dl class="kv">
                        @foreach ($profile['parents'] as $parent)
                            <dt>{{ $relationshipLabels[$parent['type']] ?? $parent['type'] }}</dt>
                            <dd>{{ $parent['name'] ?? '—' }}</dd>
                        @endforeach
                    </dl>
                @endif
            </div>
        </section>
    </div>

    <section class="card" style="margin-top: 1rem;">
        <div class="card-header"><h2 class="card-title">Identitas tersamarkan</h2></div>
        <div class="card-body">
            @if (count($profile['identities']) === 0)
                <p class="muted small" style="margin: 0;">Tidak ada identitas yang tercatat.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tipe</th>
                                <th>Nomor (disamarkan)</th>
                                <th>Berlaku dari</th>
                                <th>Berlaku sampai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($profile['identities'] as $identity)
                                <tr>
                                    <td>{{ $identity['type'] }}</td>
                                    <td class="mono">{{ $identity['masked_number'] }}</td>
                                    <td>{{ $identity['valid_from'] ? \Illuminate\Support\Carbon::parse($identity['valid_from'])->format('d/m/Y') : '—' }}</td>
                                    <td>{{ $identity['valid_until'] ? \Illuminate\Support\Carbon::parse($identity['valid_until'])->format('d/m/Y') : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    <section class="card" style="margin-top: 1rem;">
        <div class="card-header"><h2 class="card-title">Dokumen kependudukan</h2></div>
        @if ($documents->isEmpty())
            <div class="empty">Belum ada dokumen terkait.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Referensi</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Sumber</th>
                            <th>Pembaruan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documents as $document)
                            <tr>
                                <td class="mono">{{ $document->document_reference }}</td>
                                <td>{{ $document->type?->name ?? '—' }}</td>
                                <td>{{ $document->type?->category ?? '—' }}</td>
                                <td>
                                    @if ($document->latestStatus?->status)
                                        <span class="badge badge-success">{{ $document->latestStatus->status->name }}</span>
                                    @else
                                        <span class="badge badge-muted">Belum tercatat</span>
                                    @endif
                                </td>
                                <td>{{ $document->dataSource?->source_name ?? '—' }}</td>
                                <td>{{ $formatDate($document->last_updated ?? $document->updated_at) }}</td>
                                <td class="inline">
                                    <a class="btn btn-sm" href="{{ route('documents.show', ['document' => $document->document_reference]) }}">Detail</a>
                                    <a class="btn btn-sm" href="{{ route('documents.history', ['document' => $document->document_reference]) }}">Riwayat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
