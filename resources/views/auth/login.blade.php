@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
@php($hideGlobalErrors = true)
<div class="auth-wrap">
    <div class="auth-brand">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark" aria-hidden="true">PAO</span>
            <span class="brand-text">
                <span>PAO Semantic</span>
                <small>Portal Administrasi Kependudukan</small>
            </span>
        </a>
    </div>

    <div class="card auth-card">
        <div class="card-header">
            <div>
                <h1 class="card-title" style="font-size:1.25rem;">Masuk</h1>
                <p class="muted small" style="margin-top:.3rem;">Gunakan akun terdaftar untuk mengakses sistem.</p>
            </div>
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Gagal masuk.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@contoh.go.id">
                    @error('email') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
                    @error('password') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field" style="margin-bottom:.25rem;">
                    <label style="display:flex;align-items:center;gap:.55rem;font-weight:500;">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} style="width:auto;min-height:auto;">
                        Ingat saya
                    </label>
                </div>

                <div class="form-actions" style="flex-direction:column;align-items:stretch;">
                    <button class="btn btn-primary" type="submit">Masuk</button>
                </div>
            </form>

            <p class="muted small" style="margin-top:1.25rem;text-align:center;">
                <a href="{{ route('home') }}">Kembali ke beranda</a>
            </p>
        </div>
    </div>
    <p class="muted small" style="margin-top:1rem;text-align:center;">Akses dibatasi untuk pengguna terotorisasi.</p>
</div>
@endsection
