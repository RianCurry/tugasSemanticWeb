@extends('layouts.app')

@section('title', 'Hasil Pencarian')

@section('content')
    @php
        $status = $result['status'];
        $apiStatus = $status->apiValue();
        $statusMap = [
            'exact_match' => ['Cocok penuh', 'badge-success', 'Satu kandidat cocok pada seluruh atribut yang diberikan.'],
            'strong_match' => ['Cocok kuat', 'badge-info', 'Satu kandidat paling relevan ditemukan, namun tidak semua atribut cocok secara persis.'],
            'ambiguous_match' => ['Ambigu', 'badge-warning', 'Terdapat lebih dari satu kandidat yang memenuhi kriteria. Sistem tidak memilih otomatis; gunakan atribut tambahan untuk mempersempit hasil.'],
            'no_match' => ['Tidak ditemukan', 'badge-muted', 'Tidak ada kandidat yang memenuhi seluruh kriteria pencarian.'],
        ];
        [$statusLabel, $statusBadge, $statusNote] = $statusMap[$apiStatus] ?? [$apiStatus, 'badge-muted', ''];
        $attributeLabels = [
            'full_name' => 'Nama lengkap',
            'birth_date' => 'Tanggal lahir',
            'mother_name' => 'Nama ibu',
            'identity_number' => 'Nomor identitas',
        ];
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i') : '—';
    @endphp

    <div class="breadcrumb"><a href="{{ route('search.index') }}">Pencarian</a> · Hasil</div>

    <div class="page-header">
        <div>
            <h1 class="page-title">Hasil pencarian</h1>
            <p class="page-subtitle">
                {{ number_format($result['total'], 0, ',', '.') }} kandidat ditemukan dari
                {{ $result['criteria_count'] }} atribut yang diberikan.
            </p>
        </div>
        <div class="inline">
            <a class="btn btn-primary" href="{{ route('search.index') }}">Pencarian baru</a>
            @guest
                <a class="btn" href="{{ route('login') }}">Masuk</a>
            @endguest
        </div>
    </div>

    <section class="card" style="margin-bottom: 1rem;">
        <div class="card-body">
            <div class="inline" style="justify-content: space-between;">
                <div class="inline">
                    <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
                    @unless($publicMode ?? false)
                    <span class="badge {{ $result['semantic_status'] === 'available' ? 'badge-success' : 'badge-muted' }}">
                        Semantic: {{ $result['semantic_status'] === 'available' ? 'tersedia' : 'tidak tersedia' }}
                    </span>
                    @endunless
                </div>
                <span class="muted small">Per halaman {{ $result['per_page'] }}</span>
            </div>

            @if ($statusNote !== '')
                <p class="muted small" style="margin: .75rem 0 0;">{{ $statusNote }}</p>
            @endif

            @if (!($publicMode ?? false) && $result['semantic_status'] !== 'available')
                <p class="muted small" style="margin:.75rem 0 0;">
                    Enrichment semantik sedang tidak tersedia; hasil di bawah berasal dari pencarian basis data operasional.
                </p>
            @endif

            @if ($apiStatus === 'ambiguous_match')
                <div class="alert alert-info" style="margin: .75rem 0 0;">
                    Hasil ambigu memerlukan verifikasi manual. Tambahkan tanggal lahir, nama ibu kandung,
                    atau nomor identitas untuk mempersempit pencarian.
                </div>
            @endif

            @if ($result['last_page'] > 1)
                <div class="alert alert-info" style="margin: .75rem 0 0;">
                    Menampilkan halaman pertama dari {{ $result['last_page'] }}.
                    Persempit kriteria untuk melihat kandidat yang lebih relevan.
                </div>
            @endif
        </div>
    </section>

    @forelse ($result['candidates'] as $candidate)
        @php
            $reference = (string) ($candidate['person_reference'] ?? '');
            $maskedReference = $reference !== '' && strlen($reference) > 12
                ? substr($reference, 0, 8).'…'.substr($reference, -4)
                : ($reference !== '' ? $reference : '—');
        @endphp
        <section class="card" style="margin-bottom: 1rem;">
            <div class="card-header">
                <div>
                    <h2 class="card-title">{{ $candidate['full_name'] }}</h2>
                    @unless($publicMode ?? false)
                        <div class="muted small mono" title="Referensi pseudonim">{{ $maskedReference }}</div>
                    @endunless
                </div>
                <div class="inline">
                    <span class="badge badge-info">Skor {{ number_format((float) $candidate['match_score'], 2) }}</span>
                    @if(!($publicMode ?? false) && $reference !== '')
                        <a class="btn btn-sm" href="{{ route('citizens.show', ['reference' => $reference]) }}">Detail penduduk</a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <dl class="kv" style="margin-bottom: 1rem;">
                    <dt>Tanggal lahir</dt>
                    <dd>
                        @if(!empty($candidate['birth_date']))
                            {{ ($publicMode ?? false) ? $candidate['birth_date'] : \Illuminate\Support\Carbon::parse($candidate['birth_date'])->format('d/m/Y') }}
                        @else
                            —
                        @endif
                    </dd>
                    <dt>Jenis kelamin</dt>
                    <dd>{{ $candidate['gender_code'] === 'MALE' ? 'Laki-laki' : ($candidate['gender_code'] === 'FEMALE' ? 'Perempuan' : '—') }}</dd>
                    <dt>Atribut cocok</dt>
                    <dd>
                        @forelse ($candidate['matched_attributes'] as $attribute)
                            <span class="badge badge-muted">{{ $attributeLabels[$attribute] ?? $attribute }}</span>
                        @empty
                            <span class="muted">—</span>
                        @endforelse
                    </dd>
                </dl>

                <h3 class="card-title" style="margin-bottom: .5rem;">Dokumen terkait</h3>
                @if (count($candidate['documents']) === 0)
                    <p class="muted small" style="margin: 0;">Belum ada dokumen yang dapat ditampilkan.</p>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Referensi</th>
                                    <th>Jenis</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    @unless($publicMode ?? false)
                                    <th>Sumber</th>
                                    <th>Pembaruan</th>
                                    <th></th>
                                    @endunless
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($candidate['documents'] as $document)
                                    <tr>
                                        <td class="mono">{{ $document['document_reference'] }}</td>
                                        <td>{{ $document['document_type'] ?? '—' }}</td>
                                        <td>{{ $document['category'] ?? '—' }}</td>
                                        <td>
                                            @if ($document['status'])
                                                <span class="badge badge-success">{{ $document['status'] }}</span>
                                            @else
                                                <span class="badge badge-muted">Belum tercatat</span>
                                            @endif
                                        </td>
                                        @unless($publicMode ?? false)
                                        <td>{{ $document['source'] ?? '—' }}</td>
                                        <td>{{ $formatDate($document['last_updated']) }}</td>
                                        <td>
                                            @if(!empty($document['document_reference']))
                                                <a class="btn btn-sm" href="{{ route('documents.show', ['document' => $document['document_reference']]) }}">Lihat</a>
                                            @endif
                                        </td>
                                        @endunless
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    @empty
        <section class="card">
            <div class="empty">
                <p style="margin: 0 0 .5rem;">Tidak ada kandidat yang sesuai.</p>
                <p class="small" style="margin: 0;">Periksa kembali ejaan nama dan tanggal lahir, lalu coba lagi.</p>
            </div>
        </section>
    @endforelse
@endsection
