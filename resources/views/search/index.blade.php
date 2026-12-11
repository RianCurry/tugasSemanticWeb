@extends('layouts.app')

@section('title', 'Pencarian Penduduk')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Pencarian penduduk</h1>
            <p class="page-subtitle">
                Masukkan minimal dua atribut identitas. Pencarian dicatat pada audit log
                dalam bentuk sidik jari (fingerprint) tanpa menyimpan nilai mentah.
            </p>
        </div>
    </div>

    <div class="grid grid-2">
        <section class="card">
            <div class="card-header"><h2 class="card-title">Kriteria pencarian</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('search.perform') }}" id="search-form">
                    @csrf

                    <div class="field">
                        <label for="full_name">Nama lengkap</label>
                        <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}"
                               maxlength="255" autocomplete="off" autofocus>
                        @error('full_name') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="birth_date">Tanggal lahir</label>
                        <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date') }}">
                        @error('birth_date') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="mother_name">Nama ibu kandung</label>
                        <input id="mother_name" type="text" name="mother_name" value="{{ old('mother_name') }}"
                               maxlength="255" autocomplete="off">
                        @error('mother_name') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="identity_number">Nomor identitas <span class="muted">(opsional)</span></label>
                        <input id="identity_number" type="text" name="identity_number" value="{{ old('identity_number') }}"
                               maxlength="64" autocomplete="off">
                        <p class="help">Nomor identitas hanya digunakan untuk pencocokan dan tidak ditampilkan kembali.</p>
                        @error('identity_number') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit" id="search-submit">Cari penduduk</button>
                        <a class="btn" href="{{ route('dashboard') }}">Batal</a>
                    </div>
                </form>
            </div>
        </section>

        <aside class="card">
            <div class="card-header"><h2 class="card-title">Panduan penggunaan</h2></div>
            <div class="card-body stack">
                <div class="notice">
                    Minimal dua atribut diperlukan agar hasil pencarian cukup akurat dan
                    tidak mengungkap data secara berlebihan.
                </div>
                <ul class="muted small" style="margin: 0; padding-left: 1.1rem;">
                    <li>Gunakan nama lengkap sesuai dokumen kependudukan.</li>
                    <li>Tanggal lahir memperkuat pembeda antar-individu.</li>
                    <li>Nama ibu kandung membantu membedakan nama yang sama.</li>
                    <li>Hasil dapat berupa cocok penuh, cocok kuat, ambigu, atau tidak ditemukan.</li>
                    <li>Setiap pencarian tercatat untuk kebutuhan audit keamanan.</li>
                </ul>
                <div>
                    <span class="badge badge-info">Akses terbatas</span>
                    <span class="muted small">Hanya administrator dan operator.</span>
                </div>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('search-form')?.addEventListener('submit', function () {
            const button = document.getElementById('search-submit');
            if (!button) return;
            button.disabled = true;
            button.textContent = 'Mencari…';
        });
    </script>
@endpush
