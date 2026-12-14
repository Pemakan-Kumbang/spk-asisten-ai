@extends('layouts.app')

@section('judul', 'Tambah kriteria')

@section('isi')
    <h1>Tambah kriteria</h1>
    <form method="POST" action="{{ route('admin.kriteria.store') }}">
        @include('admin.kriteria._form')
    </form>
@endsection
