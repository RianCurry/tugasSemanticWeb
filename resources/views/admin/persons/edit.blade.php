@extends('layouts.app')

@section('title', 'Ubah Data Penduduk')

@section('content')
    <div class="breadcrumb"><a href="{{ route('admin.persons.index') }}">Data penduduk</a> · <a href="{{ route('admin.persons.show', $person) }}">Detail</a> · Ubah</div>

    <div class="page-header">
        <div>
            <h1 class="page-title">Ubah data penduduk</h1>
            <p class="page-subtitle">{{ $person->full_name }}</p>
        </div>
    </div>

    <section class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.persons.update', $person) }}">
                @include('admin.persons._form')
            </form>
        </div>
    </section>
@endsection
