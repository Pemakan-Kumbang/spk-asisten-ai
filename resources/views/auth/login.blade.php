@extends('layouts.app')

@section('judul', 'Masuk admin')

@section('isi')
    <div class="sempit card">
        <h1>Masuk admin</h1>
        <p class="mut">Khusus kelompok pengelola data. Mahasiswa bisa langsung memakai menu Rekomendasi tanpa akun.</p>

        <form method="POST" action="{{ route('login.store') }}" style="margin-top: 16px">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email') <span class="galat">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
                @error('password') <span class="galat">{{ $message }}</span> @enderror
            </div>
            <label class="cek"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button type="submit" class="pri">Masuk</button>
        </form>
    </div>
@endsection
