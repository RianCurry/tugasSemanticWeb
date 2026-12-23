@extends('layouts.app')

@section('title', 'Data Penduduk')

@section('content')
    @php
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y') : '—';
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Data penduduk</h1>
            <p class="page-subtitle">Kelola data penduduk operasional. Nomor identitas tidak ditampilkan mentah.</p>
        </div>
        <div class="inline">
            <span class="badge badge-info">{{ $persons->total() }} data</span>
            <a class="btn btn-primary" href="{{ route('admin.persons.create') }}">Tambah penduduk</a>
        </div>
    </div>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar penduduk</h2>
            <form method="GET" action="{{ route('admin.persons.index') }}" class="inline">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama..." style="padding:.45rem .65rem;border:1px solid #cbd5e1;border-radius:8px;">
                <button class="btn btn-sm" type="submit">Cari</button>
            </form>
        </div>
        @if ($persons->isEmpty())
            <div class="empty">Belum ada data penduduk.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal lahir</th>
                            <th>Jenis kelamin</th>
                            <th>Identitas</th>
                            <th>Keluarga</th>
                            <th>Dokumen</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($persons as $person)
                            <tr>
                                <td>
                                    <strong>{{ $person->full_name }}</strong>
                                    <div class="muted small mono">{{ \Illuminate\Support\Str::limit($person->person_reference, 13, '…') }}</div>
                                </td>
                                <td>{{ $formatDate($person->birth_date) }}</td>
                                <td>{{ $person->gender_code === 'MALE' ? 'Laki-laki' : ($person->gender_code === 'FEMALE' ? 'Perempuan' : '—') }}</td>
                                <td>{{ $person->identities_count }}</td>
                                <td>{{ $person->family_memberships_count }}</td>
                                <td>{{ $person->document_subjects_count }}</td>
                                <td class="inline">
                                    <a class="btn btn-sm" href="{{ route('admin.persons.show', $person) }}">Detail</a>
                                    <a class="btn btn-sm" href="{{ route('admin.persons.edit', $person) }}">Ubah</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $persons])
        @endif
    </section>
@endsection
