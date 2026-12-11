@extends('layouts.app')

@section('title', 'Administrasi Pengguna')

@section('content')
    @php
        $formatDate = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y H:i') : '—';
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Administrasi pengguna</h1>
            <p class="page-subtitle">
                Daftar akun dan peran yang terdaftar. Halaman ini hanya dapat diakses administrator.
            </p>
        </div>
        <span class="badge badge-info">{{ $users->total() }} akun</span>
    </div>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Akun pengguna</h2>
            <span class="muted small">Peran dikelola melalui prosedur administrator</span>
        </div>
        @if ($users->isEmpty())
            <div class="empty">Belum ada akun pengguna.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @forelse ($user->roles as $role)
                                        <span class="badge badge-info">
                                            {{ \App\Enums\RoleName::tryFrom($role->name)?->label() ?? $role->name }}
                                        </span>
                                    @empty
                                        <span class="badge badge-muted">Tanpa peran</span>
                                    @endforelse
                                </td>
                                <td>{{ $formatDate($user->created_at) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $users])
        @endif
    </section>
@endsection
