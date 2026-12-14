@extends('layouts.app')

@section('judul', 'Perhitungan')

@section('isi')
    <h1>Detail perhitungan SAW</h1>
    @if ($skorPengguna !== [])
        <p class="mut">Memakai bobot yang Anda atur sendiri. <a href="{{ route('rekomendasi.perhitungan') }}">Pakai bobot kuesioner</a>.</p>
    @endif

    @include('rekomendasi._galat')

    @if ($hasil['galat'] === [])
        <h2>1. Bobot kriteria</h2>
        <p class="mut">w = skor / Σ skor</p>
        <div class="scroll">
            <table>
                <thead>
                    <tr><th>Kriteria</th><th>Tipe</th><th>Sumber data</th><th class="n">Skor</th><th class="n">Bobot w</th></tr>
                </thead>
                <tbody>
                    @foreach ($kriteria as $item)
                        <tr>
                            <td>{{ $item['kode'] }} {{ $item['nama'] }}</td>
                            <td>{{ $item['tipe']->label() }}</td>
                            <td>{{ $item['sumber_data'] ?? '–' }}</td>
                            <td class="n">{{ number_format($item['skor'], 2, ',', '.') }}</td>
                            <td class="n">{{ number_format($hasil['bobot'][$item['kode']], 3, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td><b>Σ</b></td><td></td><td></td>
                        <td class="n"><b>{{ number_format(array_sum(array_column($kriteria, 'skor')), 2, ',', '.') }}</b></td>
                        <td class="n"><b>{{ number_format(array_sum($hasil['bobot']), 3, ',', '.') }}</b></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2>2. Matriks keputusan X</h2>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        @foreach ($kriteria as $item)
                            <th class="n">{{ $item['kode'] }}<br>{{ $item['satuan'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil['matriksX'] as $kodeAlternatif => $baris)
                        <tr>
                            <td>{{ $kodeAlternatif }} {{ $namaAlternatif[$kodeAlternatif] }}</td>
                            @foreach ($kriteria as $item)
                                <td class="n">{{ rtrim(rtrim(number_format($baris[$item['kode']], 4, ',', '.'), '0'), ',') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        <td><b>max / min</b></td>
                        @foreach ($kriteria as $item)
                            <td class="n">
                                {{ $item['tipe'] === \App\Enums\TipeKriteria::Benefit ? 'max' : 'min' }}
                                {{ rtrim(rtrim(number_format($hasil['acuan'][$item['kode']], 4, ',', '.'), '0'), ',') }}
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>

        <h2>3. Matriks ternormalisasi R</h2>
        <p class="mut">Benefit: r = x / max. Cost: r = min / x.</p>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        @foreach ($kriteria as $item)
                            <th class="n">{{ $item['kode'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil['matriksR'] as $kodeAlternatif => $baris)
                        <tr>
                            <td>{{ $kodeAlternatif }} {{ $namaAlternatif[$kodeAlternatif] }}</td>
                            @foreach ($kriteria as $item)
                                <td class="n">{{ number_format($baris[$item['kode']], 3, ',', '.') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <h2>4. Nilai preferensi V dan peringkat</h2>
        <p class="mut">V = Σ (w × r)</p>
        <div class="scroll">
            <table>
                <thead>
                    <tr><th>Peringkat</th><th>Alternatif</th><th class="n">V</th></tr>
                </thead>
                <tbody>
                    @foreach ($hasil['peringkat'] as $kodeAlternatif)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kodeAlternatif }} {{ $namaAlternatif[$kodeAlternatif] }}</td>
                            <td class="n">{{ number_format($hasil['nilaiV'][$kodeAlternatif], 3, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
