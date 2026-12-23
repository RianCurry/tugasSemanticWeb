@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
<div class="container" style="max-width:760px;">
    <div class="card">
        <div class="card-body" style="padding:2rem;">
            <span class="badge badge-muted">404</span>
            <h1 class="page-title" style="margin-top:.75rem;">Halaman tidak ditemukan</h1>
            <p class="muted" style="margin-top:.75rem;max-width:60ch;">Halaman atau data yang Anda minta tidak tersedia.</p>
            <div class="form-actions">
                <a class="btn btn-primary" href="{{ auth()->check() ? route('dashboard') : route('home') }}">Kembali</a>
                <a class="btn" href="{{ route('search.index') }}">Pencarian</a>
            </div>
        </div>
    </div>
</div>
@endsection
