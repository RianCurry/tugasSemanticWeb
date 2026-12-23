@extends('layouts.app')

@section('title', 'Kesalahan Sistem')

@section('content')
<div class="container" style="max-width:760px;">
    <div class="card">
        <div class="card-body" style="padding:2rem;">
            <span class="badge badge-warning">500</span>
            <h1 class="page-title" style="margin-top:.75rem;">Terjadi kesalahan sistem</h1>
            <p class="muted" style="margin-top:.75rem;max-width:60ch;">Permintaan tidak dapat diproses saat ini. Silakan coba lagi beberapa saat lagi.</p>
            <div class="form-actions">
                <a class="btn btn-primary" href="{{ route('home') }}">Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
