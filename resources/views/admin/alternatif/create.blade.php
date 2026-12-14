@extends('layouts.app')

@section('judul', 'Tambah alternatif')

@section('isi')
    <h1>Tambah alternatif</h1>
    <form method="POST" action="{{ route('admin.alternatif.store') }}">
        @include('admin.alternatif._form')
    </form>
@endsection
