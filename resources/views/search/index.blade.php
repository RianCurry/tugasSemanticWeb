@extends('layouts.app')

@section('title', 'Pencarian Data Penduduk')

@section('content')
    <div class="page-header">
        <div>
            @if($publicMode ?? false)
                <span class="eyebrow">Layanan Publik</span>
            @endif
            <h1 class="page-title" style="margin-top:.6rem;">Pencarian Data Penduduk</h1>
            <p class="page-subtitle">
                Masukkan minimal dua atribut untuk menjalankan pencarian. Sistem menampilkan kandidat berdasarkan kecocokan atribut dan membatasi informasi sensitif sesuai hak akses.
            </p>
        </div>
    </div>

    <div class="grid grid-2">
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Kriteria pencarian</h2>
                <span class="muted small">Minimal 2 atribut</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('search.perform') }}" id="search-form" novalidate>
                    @csrf

                    <div class="field-row">
                        <div class="field">
                            <label for="full_name">Nama lengkap</label>
                            <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" maxlength="255" autocomplete="off" placeholder="Contoh: nama sesuai dokumen">
                            @error('full_name') <p class="error">{{ $message }}</p> @enderror
                        </div>

                        <div class="field">
                            <label for="birth_date">Tanggal lahir</label>
                            <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date') }}">
                            @error('birth_date') <p class="error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="mother_name">Nama ibu kandung</label>
                            <input id="mother_name" type="text" name="mother_name" value="{{ old('mother_name') }}" maxlength="255" autocomplete="off" placeholder="Opsional jika atribut lain cukup">
                            @error('mother_name') <p class="error">{{ $message }}</p> @enderror
                        </div>

                        @unless($publicMode ?? false)
                        <div class="field">
                            <label for="identity_number">Nomor identitas <span class="muted">(opsional)</span></label>
                            <input id="identity_number" type="text" name="identity_number" value="{{ old('identity_number') }}" maxlength="64" autocomplete="off" placeholder="Digunakan untuk pencocokan">
                            <p class="help">Nomor identitas hanya digunakan untuk pencocokan dan tidak ditampilkan kembali.</p>
                            @error('identity_number') <p class="error">{{ $message }}</p> @enderror
                        </div>
                        @else
                        <div class="field">
                            <label>Status akses</label>
                            <div class="notice" style="margin:0;">Mode publik aktif. Nomor identitas dan detail sensitif tidak ditampilkan.</div>
                        </div>
                        @endunless
                    </div>

                    <p id="search-client-error" class="error" style="display:none;margin-top:-.25rem;"></p>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit" id="search-submit">Cari</button>
                        <button class="btn" type="reset" id="search-reset">Reset</button>
                        @unless($publicMode ?? false)
                            <a class="btn" href="{{ route('dashboard') }}">Kembali</a>
                        @endunless
                    </div>
                </form>
            </div>
        </section>

        <aside class="card">
            <div class="card-header"><h2 class="card-title">Panduan pencarian</h2></div>
            <div class="card-body stack">
                <div class="notice">
                    Minimal dua atribut diperlukan untuk menjaga akurasi hasil dan melindungi privasi data.
                </div>
                <ul class="muted small" style="margin: 0; padding-left: 1.1rem;">
                    <li>Gunakan nama lengkap sesuai dokumen kependudukan.</li>
                    <li>Tanggal lahir membantu mempersempit kandidat.</li>
                    <li>Nama ibu kandung membantu membedakan nama yang sama.</li>
                    <li>Hasil dapat berupa cocok penuh, cocok kuat, ambigu, atau tidak ditemukan.</li>
                    @if($publicMode ?? false)
                        <li>Untuk akses administrasi, petugas harus login dengan akun terverifikasi.</li>
                    @else
                        <li>Setiap pencarian dicatat pada audit log tanpa menyimpan nilai identitas mentah.</li>
                    @endif
                </ul>
                <div class="card" style="box-shadow:none;">
                    <div class="card-body">
                        <div class="muted small">Status pencarian</div>
                        <div class="inline" style="margin-top:.5rem;">
                            <span class="badge badge-muted">Siap</span>
                            <span class="muted small">Sumber: PostgreSQL / layanan semantik saat tersedia</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const form = document.getElementById('search-form');
            const button = document.getElementById('search-submit');
            const reset = document.getElementById('search-reset');
            const error = document.getElementById('search-client-error');
            if (!form) return;
            form.addEventListener('submit', function (e) {
                const fields = ['full_name', 'birth_date', 'mother_name', 'identity_number'];
                let filled = 0;
                fields.forEach((name) => {
                    const el = form.querySelector('[name="' + name + '"]');
                    if (el && el.value.trim() !== '') filled++;
                });
                if (filled < 2) {
                    e.preventDefault();
                    if (error) { error.style.display = 'block'; error.textContent = 'Masukkan minimal dua atribut pencarian.'; }
                    return;
                }
                if (error) { error.style.display = 'none'; error.textContent = ''; }
                if (button) { button.disabled = true; button.textContent = 'Mencari…'; }
            });
            reset?.addEventListener('click', function () {
                if (error) { error.style.display = 'none'; error.textContent = ''; }
                if (button) { button.disabled = false; button.textContent = 'Cari'; }
            });
        })();
    </script>
@endpush
