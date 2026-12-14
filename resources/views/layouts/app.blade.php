<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Rekomendasi') · SPK Asisten AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&family=Sofia+Sans+Condensed:wght@800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/spk.css') }}">
</head>
<body>
    <header>
        <div class="bar">
            <a class="brand" href="{{ route('rekomendasi.index') }}">SPK <b>Asisten AI</b></a>
            <nav>
                <a href="{{ route('rekomendasi.index') }}" @class(['aktif' => request()->routeIs('rekomendasi.index')])>Rekomendasi</a>
                <a href="{{ route('rekomendasi.simulasi') }}" @class(['aktif' => request()->routeIs('rekomendasi.simulasi')])>Atur bobot sendiri</a>
                <a href="{{ route('rekomendasi.perhitungan') }}" @class(['aktif' => request()->routeIs('rekomendasi.perhitungan')])>Perhitungan</a>
                @auth
                    <span class="sep"></span>
                    <a href="{{ route('admin.alternatif.index') }}" @class(['aktif' => request()->routeIs('admin.alternatif.*')])>Alternatif</a>
                    <a href="{{ route('admin.kriteria.index') }}" @class(['aktif' => request()->routeIs('admin.kriteria.*')])>Kriteria</a>
                    <a href="{{ route('admin.penilaian.edit') }}" @class(['aktif' => request()->routeIs('admin.penilaian.*')])>Penilaian</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" @class(['aktif' => request()->routeIs('login')])>Masuk admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="band">
        @if (session('status'))
            <div class="info" role="status">{{ session('status') }}</div>
        @endif

        @yield('isi')
    </main>

    @stack('skrip')
</body>
</html>
