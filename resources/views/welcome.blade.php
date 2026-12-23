@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero">
        <div>
            <span class="eyebrow">Semantic Web · Administrasi Kependudukan</span>
            <h1>PAO Semantic</h1>
            <p class="page-subtitle" style="font-size:1.05rem;max-width:62ch;">
                Sistem Pencarian Data Kependudukan Berbasis Ontologi. Membantu pencocokan data secara multi-atribut dengan jejak sumber data dan perlindungan informasi sensitif.
            </p>
            <form class="quick-search" action="{{ route('search.index') }}" method="GET" role="search" aria-label="Pencarian cepat">
                <input type="text" name="full_name" placeholder="Masukkan nama lengkap untuk mulai mencari..." aria-label="Nama lengkap">
                <button class="btn btn-primary" type="submit">Buka Pencarian</button>
            </form>
            <div class="inline" style="margin-top:1rem;">
                <a class="btn" href="{{ route('search.index') }}">Halaman pencarian lengkap</a>
                @guest
                    <a class="btn" href="{{ route('login') }}">Masuk</a>
                @endguest
            </div>
        </div>
        <div class="hero-panel" aria-hidden="true">
            <svg viewBox="0 0 520 360" xmlns="http://www.w3.org/2000/svg" role="img">
                <rect x="1" y="1" width="518" height="358" rx="14" fill="#fafafa" stroke="#e5e7eb"/>
                <rect x="28" y="28" width="180" height="304" rx="10" fill="#fff" stroke="#d1d5db"/>
                <rect x="46" y="52" width="90" height="8" rx="4" fill="#111827"/>
                <rect x="46" y="82" width="144" height="10" rx="5" fill="#e5e7eb"/>
                <rect x="46" y="104" width="144" height="10" rx="5" fill="#e5e7eb"/>
                <rect x="46" y="126" width="110" height="10" rx="5" fill="#e5e7eb"/>
                <rect x="46" y="166" width="70" height="28" rx="8" fill="#111827"/>
                <rect x="236" y="28" width="256" height="132" rx="10" fill="#fff" stroke="#d1d5db"/>
                <circle cx="286" cy="94" r="34" fill="#f3f4f6" stroke="#9ca3af"/>
                <path d="M286 78a16 16 0 1 0 0 32 16 16 0 0 0 0-32Zm0 40c-18 0-34 9-38 24h76c-4-15-20-24-38-24Z" fill="#6b7280"/>
                <rect x="340" y="58" width="120" height="10" rx="5" fill="#111827"/>
                <rect x="340" y="80" width="96" height="8" rx="4" fill="#d1d5db"/>
                <rect x="340" y="98" width="110" height="8" rx="4" fill="#d1d5db"/>
                <rect x="340" y="116" width="84" height="8" rx="4" fill="#d1d5db"/>
                <rect x="236" y="184" width="256" height="148" rx="10" fill="#fff" stroke="#d1d5db"/>
                <rect x="258" y="208" width="212" height="18" rx="4" fill="#f3f4f6"/>
                <rect x="258" y="236" width="212" height="18" rx="4" fill="#fff" stroke="#e5e7eb"/>
                <rect x="258" y="262" width="212" height="18" rx="4" fill="#fff" stroke="#e5e7eb"/>
                <rect x="258" y="288" width="212" height="18" rx="4" fill="#fff" stroke="#e5e7eb"/>
                <text x="266" y="221" font-size="9" font-family="Arial" fill="#6b7280">HASIL PENCARIAN TERSTRUKTUR</text>
            </svg>
            <p class="muted small" style="margin:.75rem 0 0;text-align:center;">Ilustrasi antarmuka administrasi kependudukan yang aman dan terstruktur.</p>
        </div>
    </section>

    <section id="tentang" class="grid grid-3" aria-label="Informasi aplikasi" style="margin-top:1rem;">
        <article class="card">
            <div class="card-body">
                <h2 class="card-title">Pencarian semantik</h2>
                <p class="muted small" style="margin-bottom:0;">Pencocokan menggunakan lebih dari satu atribut untuk mengurangi ambiguitas dan meningkatkan akurasi kandidat data.</p>
            </div>
        </article>
        <article class="card">
            <div class="card-body">
                <h2 class="card-title">Atribut pencarian</h2>
                <p class="muted small" style="margin-bottom:0;">Gunakan nama lengkap, tanggal lahir, nama ibu kandung, atau atribut lain yang tersedia sesuai hak akses Anda.</p>
            </div>
        </article>
        <article class="card">
            <div class="card-body">
                <h2 class="card-title">Privasi dan akses</h2>
                <p class="muted small" style="margin-bottom:0;">Pengguna publik hanya melihat informasi yang diizinkan. Data sensitif disamarkan, dan akses administrasi memerlukan login.</p>
            </div>
        </article>
    </section>

    <section class="grid grid-2" style="margin-top:1rem;">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Panduan singkat</h2></div>
            <div class="card-body">
                <ol class="steps">
                    <li>Buka halaman pencarian.</li>
                    <li>Masukkan minimal dua atribut identitas.</li>
                    <li>Jalankan pencarian dan tunggu hasil.</li>
                    <li>Pilih hasil yang sesuai dari daftar kandidat.</li>
                    <li>Lihat detail informasi sesuai batas akses yang diizinkan.</li>
                </ol>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h2 class="card-title">Akses akun</h2></div>
            <div class="card-body stack">
                <p class="muted small" style="margin-top:0;">Admin dapat masuk untuk mengelola data, memeriksa audit, dan melihat informasi operasional sistem.</p>
                <div class="inline">
                    <a class="btn btn-primary" href="{{ route('login') }}">Masuk</a>
                    <a class="btn" href="{{ route('search.index') }}">Mulai Pencarian</a>
                </div>
                <p class="notice" style="margin-bottom:0;">Akses publik tidak memerlukan login. Fitur administrasi hanya tersedia untuk akun Admin setelah autentikasi.</p>
            </div>
        </div>
    </section>
@endsection
