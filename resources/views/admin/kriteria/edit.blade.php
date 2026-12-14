@extends('layouts.app')

@section('judul', 'Ubah kriteria')

@section('isi')
    <h1>Ubah kriteria {{ $kriteria->kode }}</h1>
    <form method="POST" action="{{ route('admin.kriteria.update', $kriteria) }}">
        @method('PUT')
        @include('admin.kriteria._form')
    </form>
@endsection
