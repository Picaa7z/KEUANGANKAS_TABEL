@php($editing = isset($bulanKas))
<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Bulan (YYYY-MM)</label>
    <input type="text" name="bulan" class="form-control" placeholder="2025-09" value="{{ old('bulan',$bulanKas->bulan ?? '') }}" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Target (Rp)</label>
    <input type="number" min="0" name="jumlah_target" class="form-control" value="{{ old('jumlah_target',$bulanKas->jumlah_target ?? '') }}" required>
  </div>
</div>
<div class="mt-3 d-flex gap-2">
  <button class="btn btn-primary">{{ $editing ? 'Update' : 'Simpan' }}</button>
  <a href="{{ route('bulan-kas.index') }}" class="btn btn-outline-dark">Batal</a>
</div>
