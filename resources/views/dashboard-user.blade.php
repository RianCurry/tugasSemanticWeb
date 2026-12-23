@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang, {{ $user->name }}. Gunakan pencarian untuk menelusuri data penduduk yang tersedia sesuai hak akses Anda.</p>
    </div>
</div>

<div class="grid grid-3">
    <div class="card">
        <div class="card-body">
            <p class="stat-label">Akun</p>
            <p style="margin-top:.5rem;font-weight:700;color:#122033;">{{ $user->name }}</p>
            <p class="muted small">{{ $user->email }}</p>
            <div style="margin-top:.9rem;"><span class="badge badge-info">User</span></div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <p class="stat-label">Pencarian Warga</p>
            <p class="muted small" style="margin-top:.5rem;">Cari data berdasarkan atribut identitas yang tersedia. Hasil publik dibatasi untuk melindungi privasi.</p>
            <div style="margin-top:1rem;"><a class="btn btn-primary btn-sm" href="{{ route('search.index') }}">Buka Pencarian</a></div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <p class="stat-label">Akun Saya</p>
            <p class="muted small" style="margin-top:.5rem;">Lihat informasi akun dan status akses Anda.</p>
            <div style="margin-top:1rem;"><a class="btn btn-sm" href="{{ route('account.show') }}">Lihat Akun</a></div>
        </div>
    </div>
</div>

<div class="card" style="margin-top:1rem;">
    <div class="card-header">
        <h2 class="card-title">Panduan Singkat</h2>
    </div>
    <div class="card-body">
        <ul class="steps">
            <li><span class="step-num">1</span><span>Buka menu <strong>Pencarian Warga</strong>.</span></li>
            <li><span class="step-num">2</span><span>Masukkan minimal dua atribut identitas (mis. nama lengkap dan tanggal lahir).</span></li>
            <li><span class="step-num">3</span><span>Tinjau hasil yang ditampilkan. Informasi sensitif dibatasi sesuai kebijakan privasi.</span></li>
        </ul>
    </div>
</div>
@endsection
