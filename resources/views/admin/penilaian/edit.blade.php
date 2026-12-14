@extends('layouts.app')

@section('judul', 'Penilaian')

@section('isi')
    <h1>Penilaian alternatif</h1>
    <p class="mut">Isi nilai x setiap alternatif pada setiap kriteria (matriks keputusan X). Semua nilai harus lebih dari 0, termasuk biaya.</p>

    @if ($errors->any())
        <div class="warn">
            <b>Nilai belum tersimpan.</b>
            <ul>
                @foreach (array_unique($errors->all()) as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($daftarAlternatif->isEmpty() || $daftarKriteria->isEmpty())
        <div class="warn">Tambahkan alternatif dan kriteria dulu sebelum mengisi nilai.</div>
    @else
        <form method="POST" action="{{ route('admin.penilaian.update') }}">
            @csrf
            @method('PUT')
            <div class="scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            @foreach ($daftarKriteria as $kriteria)
                                <th class="n">{{ $kriteria->kode }}<br>{{ $kriteria->satuan }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarAlternatif as $alternatif)
                            <tr>
                                <td>{{ $alternatif->kode }} {{ $alternatif->nama }}</td>
                                @foreach ($daftarKriteria as $kriteria)
                                    <td class="n">
                                        <input type="number" step="any" min="0" required
                                               @class(['num', 'salah' => $errors->has("nilai.{$alternatif->id}.{$kriteria->id}")])
                                               name="nilai[{{ $alternatif->id }}][{{ $kriteria->id }}]"
                                               aria-label="{{ $alternatif->nama }} {{ $kriteria->kode }}"
                                               value="{{ old("nilai.{$alternatif->id}.{$kriteria->id}", $nilaiTersimpan[$alternatif->id][$kriteria->id] ?? '') }}">
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="tools"><button type="submit" class="pri">Simpan semua nilai</button></div>
        </form>
    @endif
@endsection
