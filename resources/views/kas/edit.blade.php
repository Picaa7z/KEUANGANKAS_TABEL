@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-dark">
        <h5>Edit Pembayaran Kas</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('kas.update', $kas->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="siswa_id" class="form-label">Nama Siswa</label>
                <select name="siswa_id" id="siswa_id" class="form-select" required>
                    @foreach($listSiswa as $siswa)
                        <option value="{{ $siswa->id }}" {{ $siswa->id == $kas->siswa_id ? 'selected' : '' }}>
                            {{ $siswa->nama }} ({{ $siswa->nis }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $kas->tanggal }}" required>
            </div>

            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah (Rp)</label>
                <input type="number" name="jumlah" id="jumlah" class="form-control" value="{{ $kas->jumlah }}" required>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <input type="text" name="keterangan" id="keterangan" class="form-control" value="{{ $kas->keterangan }}">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('kas.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
