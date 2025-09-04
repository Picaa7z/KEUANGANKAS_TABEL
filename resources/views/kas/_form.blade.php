@php($editing = isset($kas))
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Siswa</label>
    <select name="siswa_id" class="form-select" required>
      <option value="">Pilih siswa...</option>
      @foreach($listSiswa as $s)
        <option value="{{ $s->id }}" @selected(old('siswa_id',$kas->siswa_id ?? '')==$s->id)>{{ $s->nama }} ({{ $s->nis }})</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal',$kas->tanggal->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Jumlah (Rp)</label>
    <input type="number" name="jumlah" min="0" class="form-control" value="{{ old('jumlah',$kas->jumlah ?? '') }}" required>
  </div>
  <div class="col-12">
    <label class="form-label">Keterangan</label>
    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan',$kas->keterangan ?? '') }}" placeholder="Misal: Pembayaran minggu ke-2">
  </div>
</div>
<div class="mt-3 d-flex gap-2">
  <button class="btn btn-primary">{{ $editing ? 'Update' : 'Simpan' }}</button>
  <a href="{{ route('kas.index') }}" class="btn btn-outline-dark">Batal</a>
</div>
