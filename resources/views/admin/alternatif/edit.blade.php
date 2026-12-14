@extends('layouts.app')

@section('judul', 'Ubah alternatif')

@section('isi')
    <h1>Ubah alternatif {{ $alternatif->kode }}</h1>
    <form method="POST" action="{{ route('admin.alternatif.update', $alternatif) }}">
        @method('PUT')
        @include('admin.alternatif._form')
    </form>
@endsection
