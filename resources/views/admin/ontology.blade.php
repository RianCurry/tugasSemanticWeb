@extends('layouts.app')

@section('title', 'Ontologi')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Ontologi PAO</h1>
            <p class="page-subtitle">
                Metadata dan artefak ontologi Population Administration Ontology yang dipakai
                oleh lapisan Semantic Web.
            </p>
        </div>
        <span class="badge badge-info">versi {{ $config['version'] ?? '—' }}</span>
    </div>

    <section class="card" style="margin-bottom: 1rem;">
        <div class="card-header"><h2 class="card-title">Metadata</h2></div>
        <div class="card-body">
            <dl class="kv">
                <dt>Namespace</dt>
                <dd class="mono">{{ $config['namespace'] ?? '—' }}</dd>
                <dt>Versi</dt>
                <dd>{{ $config['version'] ?? '—' }}</dd>
                <dt>Direktori</dt>
                <dd class="mono">{{ $config['path'] ?? '—' }}</dd>
            </dl>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Artefak ontology</h2>
            <span class="muted small">{{ $files->count() }} berkas</span>
        </div>
        @if ($files->isEmpty())
            <div class="empty">Direktori ontology belum berisi artefak.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Berkas</th>
                            <th>Ukuran</th>
                            <th>Diubah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($files as $file)
                            <tr>
                                <td class="mono">{{ $file['name'] }}</td>
                                <td>{{ number_format($file['size'] / 1024, 1, ',', '.') }} KB</td>
                                <td>{{ $file['modified'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
