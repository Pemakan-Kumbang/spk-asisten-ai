@extends('layouts.app')

@section('judul', 'Alternatif')

@section('isi')
    <h1>Data alternatif</h1>
    <p class="mut">Asisten AI yang dibandingkan. Minimal {{ $minimal }} alternatif agar perhitungan bisa dijalankan.</p>

    @if ($daftarAlternatif->count() < $minimal)
        <div class="warn">Alternatif baru ada {{ $daftarAlternatif->count() }}, perhitungan belum bisa dijalankan.</div>
    @endif

    <div class="tools"><a class="btn pri" href="{{ route('admin.alternatif.create') }}">+ Tambah alternatif</a></div>

    <div class="scroll">
        <table>
            <thead>
                <tr><th>Kode</th><th>Nama</th><th>Keterangan</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($daftarAlternatif as $alternatif)
                    <tr>
                        <td>{{ $alternatif->kode }}</td>
                        <td>{{ $alternatif->nama }}</td>
                        <td>{{ $alternatif->keterangan ?? '–' }}</td>
                        <td class="aksi">
                            <a class="btn" href="{{ route('admin.alternatif.edit', $alternatif) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.alternatif.destroy', $alternatif) }}" onsubmit="return confirm('Hapus alternatif ini beserta semua nilainya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="del">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="mut">Belum ada alternatif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
