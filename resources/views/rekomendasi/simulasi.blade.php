@extends('layouts.app')

@section('judul', 'Atur bobot sendiri')

@section('isi')
    <h1>Atur bobot sesuai kebutuhan Anda</h1>

    @if ($errors->any())
        <div class="warn">Skor kepentingan harus angka antara 1 dan 5.</div>
    @endif

    <div class="grid2" style="margin-top: 18px">
        <form method="GET" action="{{ route('rekomendasi.simulasi') }}" class="card" id="form-bobot">
            @foreach ($kriteria as $item)
                <div class="slider">
                    <label for="skor-{{ $item['kode'] }}">
                        {{ $item['nama'] }}
                        <span class="pill tipe-{{ $item['tipe']->value }}">{{ $item['tipe']->label() }}</span>
                    </label>
                    <input type="range" id="skor-{{ $item['kode'] }}" name="skor[{{ $item['kode'] }}]"
                           min="1" max="5" step="0.1" value="{{ $item['skor'] }}" data-label="label-{{ $item['kode'] }}">
                    <span class="num">
                        <span id="label-{{ $item['kode'] }}">{{ number_format($item['skor'], 1, ',', '.') }}</span>
                    </span>
                </div>
            @endforeach

            <div class="tools">
                <button type="submit" class="pri">Hitung ulang</button>
                <a class="btn" href="{{ route('rekomendasi.simulasi') }}">Kembali ke bobot kuesioner</a>
            </div>
        </form>

        <div>
            @include('rekomendasi._galat')

            @if ($hasil['galat'] === [])
                @include('rekomendasi._ranking')
                <p style="margin-top: 16px">
                    <a href="{{ route('rekomendasi.perhitungan', request()->query()) }}">Lihat perhitungan lengkap dengan bobot ini</a>
                </p>
            @endif
        </div>
    </div>
@endsection

@push('skrip')
    <script>
        // Angka di samping slider ikut berubah saat digeser; peringkat dihitung ulang saat slider dilepas.
        document.querySelectorAll('#form-bobot input[type=range]').forEach((slider) => {
            slider.addEventListener('input', () => {
                document.getElementById(slider.dataset.label).textContent = Number(slider.value).toFixed(1).replace('.', ',');
            });
            slider.addEventListener('change', () => slider.form.submit());
        });
    </script>
@endpush
