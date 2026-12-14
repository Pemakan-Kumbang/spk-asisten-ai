{{-- Diagram batang peringkat. Panjang batang = V alternatif dibagi V tertinggi. --}}
<div class="rows">
    @foreach ($hasil['peringkat'] as $kode)
        <div @class(['row', 'top' => $loop->first])>
            <span class="rk">{{ $loop->iteration }}</span>
            <span>{{ $namaAlternatif[$kode] }}</span>
            <div class="track">
                <div class="fill" style="width: {{ round($hasil['nilaiV'][$kode] / max($hasil['nilaiV']) * 100, 1) }}%"></div>
            </div>
            <span class="num">{{ number_format($hasil['nilaiV'][$kode], 3, ',', '.') }}</span>
        </div>
    @endforeach
</div>
