@php($editing = isset($siswa))
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" value="{{ old('nama',$siswa->nama ?? '') }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">NIS</label>
    <input type="text" name="nis" value="{{ old('nis',$siswa->nis ?? '') }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Jenis Kelamin</label>
    <select name="jenis_kelamin" class="form-select" required>
      <option value="">Pilih...</option>
      <option value="L" @selected(old('jenis_kelamin',$siswa->jenis_kelamin ?? '')==='L')>Laki-laki</option>
      <option value="P" @selected(old('jenis_kelamin',$siswa->jenis_kelamin ?? '')==='P')>Perempuan</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat',$siswa->alamat ?? '') }}</textarea>
  </div>
</div>
<div class="mt-3 d-flex gap-2">
  <button class="btn btn-primary">{{ $editing ? 'Update' : 'Simpan' }}</button>
  <a href="{{ route('siswas.index') }}" class="btn btn-outline-dark">Batal</a>
</div>
