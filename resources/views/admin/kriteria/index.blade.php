@extends('layouts.app')

@section('judul', 'Kriteria')

@section('isi')
    <h1>Kriteria dan bobot</h1>
    <p class="mut">Skor diisi dari rata-rata tingkat kepentingan di kuesioner (1–5). Bobot dihitung otomatis: w = skor / Σ skor. Minimal {{ $minimal }} kriteria.</p>

    @if ($daftarKriteria->count() < $minimal)
        <div class="warn">Kriteria baru ada {{ $daftarKriteria->count() }}, perhitungan belum bisa dijalankan.</div>
    @endif

    <div class="tools"><a class="btn pri" href="{{ route('admin.kriteria.create') }}">+ Tambah kriteria</a></div>

    <div class="scroll">
        <table>
            <thead>
                <tr><th>Kode</th><th>Kriteria</th><th>Tipe</th><th>Satuan</th><th>Sumber data</th><th class="n">Skor</th><th class="n">Bobot w</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($daftarKriteria as $kriteria)
                    <tr>
                        <td>{{ $kriteria->kode }}</td>
                        <td>{{ $kriteria->nama }}</td>
                        <td>{{ $kriteria->tipe->label() }}</td>
                        <td>{{ $kriteria->satuan ?? '–' }}</td>
                        <td>{{ $kriteria->sumber_data ?? '–' }}</td>
                        <td class="n">{{ number_format($kriteria->skor, 2, ',', '.') }}</td>
                        <td class="n">{{ $totalSkor > 0 ? number_format($kriteria->skor / $totalSkor, 3, ',', '.') : '–' }}</td>
                        <td class="aksi">
                            <a class="btn" href="{{ route('admin.kriteria.edit', $kriteria) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.kriteria.destroy', $kriteria) }}" onsubmit="return confirm('Hapus kriteria ini beserta semua nilainya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="del">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="mut">Belum ada kriteria.</td></tr>
                @endforelse
                @if ($daftarKriteria->isNotEmpty())
                    <tr>
                        <td></td><td><b>Total</b></td><td></td><td></td><td></td>
                        <td class="n"><b>{{ number_format($totalSkor, 2, ',', '.') }}</b></td>
                        <td class="n">@if ($totalSkor > 0)<span class="ok">1,000</span>@else – @endif</td>
                        <td></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
