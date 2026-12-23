@extends('layouts.app')

@section('title', 'Tambah Penduduk')

@section('content')
    <div class="breadcrumb"><a href="{{ route('admin.persons.index') }}">Data penduduk</a> · Tambah</div>

    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah penduduk</h1>
            <p class="page-subtitle">Data disimpan ke PostgreSQL dan dicoba disinkronkan ke RDF/Fuseki.</p>
        </div>
    </div>

    <section class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.persons.store') }}">
                @include('admin.persons._form')
            </form>
        </div>
    </section>
@endsection
