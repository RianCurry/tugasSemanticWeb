@extends('layouts.app')

@section('title', 'Akun Saya')

@section('content')
    @php
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i') : '—';
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Akun saya</h1>
            <p class="page-subtitle">Informasi akun, peran, dan hak akses yang berlaku pada sesi ini.</p>
        </div>
    </div>

    <div class="grid grid-2">
        <section class="card">
            <div class="card-header"><h2 class="card-title">Profil akun</h2></div>
            <div class="card-body">
                <dl class="kv">
                    <dt>Nama</dt>
                    <dd>{{ $user->name }}</dd>
                    <dt>Email</dt>
                    <dd>{{ $user->email }}</dd>
                    <dt>Terdaftar</dt>
                    <dd>{{ $formatDate($user->created_at) }}</dd>
                    <dt>Verifikasi email</dt>
                    <dd>{{ $user->email_verified_at ? $formatDate($user->email_verified_at) : 'Belum diverifikasi' }}</dd>
                </dl>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><h2 class="card-title">Peran</h2></div>
            <div class="card-body">
                @if ($user->roles->isEmpty())
                    <p class="muted small" style="margin: 0;">Akun ini belum memiliki peran.</p>
                @else
                    <ul class="stack" style="margin: 0; padding: 0; list-style: none;">
                        @foreach ($user->roles as $role)
                            <li>
                                <span class="badge badge-info">
                                    {{ \App\Enums\RoleName::tryFrom($role->name)?->label() ?? $role->name }}
                                </span>
                                <div class="muted small">{{ $role->description ?? '—' }}</div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>

    <section class="card" style="margin-top: 1rem;">
        <div class="card-header"><h2 class="card-title">Hak akses</h2></div>
        <div class="card-body">
            <dl class="kv">
                <dt>Pencarian penduduk</dt>
                <dd>{{ \Illuminate\Support\Facades\Gate::allows('search-citizens') ? 'Diizinkan' : 'Tidak diizinkan' }}</dd>
                <dt>Administrasi sistem</dt>
                <dd>{{ \Illuminate\Support\Facades\Gate::allows('access-admin') ? 'Diizinkan' : 'Tidak diizinkan' }}</dd>
                <dt>Audit log</dt>
                <dd>{{ \Illuminate\Support\Facades\Gate::allows('view-audit-logs') ? 'Diizinkan' : 'Tidak diizinkan' }}</dd>
                <dt>Ontologi</dt>
                <dd>{{ \Illuminate\Support\Facades\Gate::allows('view-ontology') ? 'Diizinkan' : 'Tidak diizinkan' }}</dd>
                <dt>Sumber data & status sistem</dt>
                <dd>{{ \Illuminate\Support\Facades\Gate::allows('manage-sources') ? 'Diizinkan' : 'Tidak diizinkan' }}</dd>
            </dl>
            <div class="form-actions" style="margin-top: 1.25rem;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger" type="submit">Keluar dari sesi</button>
                </form>
                @can('view-system-status')
                <a class="btn" href="{{ route('admin.status.show') }}">Status sistem</a>
                @endcan
            </div>
        </div>
    </section>
@endsection
