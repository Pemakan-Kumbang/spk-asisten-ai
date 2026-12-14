@extends('layouts.app')

@section('judul', 'Rekomendasi')

@section('isi')
    <div class="grid2">
        <div>
            <h1>Peringkat asisten AI untuk belajar pemrograman</h1>

            @include('rekomendasi._galat')

            @if ($hasil['galat'] === [])
                <div style="margin-top: 20px">
                    @include('rekomendasi._ranking')
                </div>
            @endif
        </div>

        @if ($ringkasan !== null)
            <div class="rows">
                <div class="hero">
                    <span>Rekomendasi peringkat 1</span>
                    <span class="big">{{ $ringkasan['nama'] }}</span>
                    <span>V = {{ number_format($ringkasan['nilaiV'], 3, ',', '.') }}</span>
                    @if ($ringkasan['namaKedua'] !== null)
                        <span>Unggul {{ number_format($ringkasan['selisih'], 3, ',', '.') }} dari {{ $ringkasan['namaKedua'] }}</span>
                    @endif
                </div>

                <div class="card">
                    <b>Mengapa?</b>
                    @if ($ringkasan['unggul'] !== [])
                        <p>Unggul atau setara terbaik pada {{ implode(', ', $ringkasan['unggul']) }}.</p>
                    @else
                        <p>Tidak menjadi yang terbaik di satu kriteria pun, tetapi nilainya merata.</p>
                    @endif

                    @if ($ringkasan['kelemahan'] !== null)
                        <p>Kehilangan nilai terbesar ada di {{ $ringkasan['kelemahan']['nama'] }} (r = {{ number_format($ringkasan['kelemahan']['r'], 3, ',', '.') }}).</p>
                    @endif

                    @if ($ringkasan['selisih'] !== null && $ringkasan['selisih'] < 0.02)
                        <p class="bad">Selisih dengan peringkat 2 sangat tipis, jadi peringkat bisa berubah bila bobot sedikit diubah.</p>
                    @endif

                    <p class="mut">Hasil ini rekomendasi, bukan keputusan. Pilihan akhir tetap di tangan pengguna sesuai kebutuhan dan anggarannya.</p>
                </div>
            </div>
        @endif
    </div>
@endsection
