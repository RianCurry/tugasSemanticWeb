@extends('layouts.app')

@section('title', 'Detail Data Penduduk')

@section('content')
    @php
        $hideGlobalErrors = true;
        $reference = (string) $profile['reference'];
        $maskedReference = strlen($reference) > 12 ? substr($reference, 0, 8).'…'.substr($reference, -4) : $reference;
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y') : '—';
    @endphp

    <div class="breadcrumb"><a href="{{ route('admin.persons.index') }}">Data penduduk</a> · Detail</div>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $profile['full_name'] }}</h1>
            <p class="page-subtitle">Referensi pseudonim <span class="mono">{{ $maskedReference }}</span>. Identitas ditampilkan tersamarkan.</p>
        </div>
        <div class="inline">
            <a class="btn" href="{{ route('admin.persons.edit', $person) }}">Ubah</a>
            <a class="btn" href="{{ route('admin.persons.index') }}">Kembali</a>
        </div>
    </div>

    @if ($errors->has('delete'))
        <div class="alert alert-error">{{ $errors->first('delete') }}</div>
    @endif

    <div class="grid grid-2">
        <section class="card">
            <div class="card-header"><h2 class="card-title">Profil</h2></div>
            <div class="card-body">
                <dl class="kv">
                    <dt>Nama lengkap</dt><dd>{{ $profile['full_name'] }}</dd>
                    <dt>Tanggal lahir</dt><dd>{{ $formatDate($profile['birth_date']) }}</dd>
                    <dt>Jenis kelamin</dt><dd>{{ $profile['gender_code'] === 'MALE' ? 'Laki-laki' : ($profile['gender_code'] === 'FEMALE' ? 'Perempuan' : '—') }}</dd>
                    <dt>Wilayah lahir</dt><dd>{{ $profile['birth_region'] ?? '—' }}</dd>
                    <dt>Referensi</dt><dd class="mono">{{ $maskedReference }}</dd>
                    <dt>Identitas</dt><dd>{{ $person->identities_count }}</dd>
                    <dt>Keanggotaan keluarga</dt><dd>{{ $person->family_memberships_count }}</dd>
                    <dt>Relasi penduduk</dt><dd>{{ $person->relationships_count + $person->related_to_relationships_count }}</dd>
                    <dt>Subjek dokumen</dt><dd>{{ $person->document_subjects_count }}</dd>
                </dl>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><h2 class="card-title">Identitas tersamarkan</h2></div>
            <div class="card-body">
                @if (count($profile['identities']) === 0)
                    <p class="muted small" style="margin:0;">Belum ada identitas.</p>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Tipe</th><th>Nomor (tersamarkan)</th><th>Berlaku</th></tr></thead>
                            <tbody>
                                @foreach ($profile['identities'] as $identity)
                                    <tr>
                                        <td>{{ $identity['type'] }}</td>
                                        <td class="mono">{{ $identity['masked_number'] }}</td>
                                        <td>{{ $formatDate($identity['valid_from']) }} s/d {{ $formatDate($identity['valid_until']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <section class="card" style="margin-top:1rem;">
        <div class="card-header">
            <h2 class="card-title">Hapus data penduduk</h2>
        </div>
        <div class="card-body">
            @if($deleteBlocked)
                <div class="alert alert-error" style="margin-bottom:0;">
                    Penghapusan diblokir karena {{ implode(', ', $deleteReasons) }}. Lepaskan relasi terkait terlebih dahulu untuk menjaga integritas data.
                </div>
            @else
                <p class="muted small" style="margin-top:0;">Penghapusan bersifat permanen dan hanya tersedia jika tidak ada relasi yang masih terhubung. Tindakan ini dicatat pada log aplikasi.</p>
                <form method="POST" action="{{ route('admin.persons.destroy', $person) }}" onsubmit="return confirm('Hapus data penduduk {{ e($person->full_name) }}? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Hapus data penduduk</button>
                </form>
            @endif
        </div>
    </section>
@endsection
