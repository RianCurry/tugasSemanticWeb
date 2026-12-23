@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<div class="container" style="max-width:760px;">
    <div class="card">
        <div class="card-body" style="padding:2rem;">
            <span class="badge badge-danger">403</span>
            <h1 class="page-title" style="margin-top:.75rem;">Akses ditolak</h1>
            <p class="muted" style="margin-top:.75rem;max-width:60ch;">Anda tidak memiliki izin untuk membuka halaman ini. Jika Anda merasa ini kesalahan, hubungi administrator sistem.</p>
            <div class="form-actions">
                <a class="btn btn-primary" href="{{ auth()->check() ? route('dashboard') : route('home') }}">Kembali</a>
                @auth
                    <a class="btn" href="{{ route('search.index') }}">Pencarian</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
