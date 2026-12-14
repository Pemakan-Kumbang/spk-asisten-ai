@csrf
<div class="field">
    <label for="kode">Kode</label>
    <input id="kode" name="kode" value="{{ old('kode', $alternatif->kode) }}" required maxlength="10" placeholder="A6">
    @error('kode') <span class="galat">{{ $message }}</span> @enderror
</div>
<div class="field">
    <label for="nama">Nama asisten AI</label>
    <input id="nama" name="nama" value="{{ old('nama', $alternatif->nama) }}" required maxlength="100">
    @error('nama') <span class="galat">{{ $message }}</span> @enderror
</div>
<div class="field">
    <label for="keterangan">Keterangan (opsional)</label>
    <input id="keterangan" name="keterangan" value="{{ old('keterangan', $alternatif->keterangan) }}" maxlength="255">
    @error('keterangan') <span class="galat">{{ $message }}</span> @enderror
</div>
<div class="tools">
    <button type="submit" class="pri">Simpan</button>
    <a class="btn" href="{{ route('admin.alternatif.index') }}">Batal</a>
</div>
