@csrf
<div class="field">
    <label for="kode">Kode</label>
    <input id="kode" name="kode" value="{{ old('kode', $kriteria->kode) }}" required maxlength="10" placeholder="C7">
    @error('kode') <span class="galat">{{ $message }}</span> @enderror
</div>
<div class="field">
    <label for="nama">Nama kriteria</label>
    <input id="nama" name="nama" value="{{ old('nama', $kriteria->nama) }}" required maxlength="100">
    @error('nama') <span class="galat">{{ $message }}</span> @enderror
</div>
<div class="field">
    <label for="tipe">Tipe</label>
    <select id="tipe" name="tipe" required>
        @foreach ($daftarTipe as $tipe)
            <option value="{{ $tipe->value }}" @selected(old('tipe', $kriteria->tipe?->value) === $tipe->value)>{{ $tipe->label() }}</option>
        @endforeach
    </select>
    <span class="mut">Benefit: makin besar makin baik. Cost: makin kecil makin baik (biaya, waktu).</span>
    @error('tipe') <span class="galat">{{ $message }}</span> @enderror
</div>
<div class="field">
    <label for="satuan">Satuan (opsional)</label>
    <input id="satuan" name="satuan" value="{{ old('satuan', $kriteria->satuan) }}" maxlength="50" placeholder="skala 1–5, detik, ribu Rp/bulan">
    @error('satuan') <span class="galat">{{ $message }}</span> @enderror
</div>
<div class="field">
    <label for="skor">Skor kepentingan (1–5)</label>
    <input id="skor" name="skor" type="number" min="1" max="5" step="0.01" class="num" value="{{ old('skor', $kriteria->skor) }}" required>
    @error('skor') <span class="galat">{{ $message }}</span> @enderror
</div>
<div class="field">
    <label for="sumber_data">Sumber data nilai (opsional)</label>
    <input id="sumber_data" name="sumber_data" value="{{ old('sumber_data', $kriteria->sumber_data) }}" maxlength="150" placeholder="Uji soal kelompok, harga resmi, kuesioner">
    @error('sumber_data') <span class="galat">{{ $message }}</span> @enderror
</div>
<div class="tools">
    <button type="submit" class="pri">Simpan</button>
    <a class="btn" href="{{ route('admin.kriteria.index') }}">Batal</a>
</div>
