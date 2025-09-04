@extends('layouts.app')
@section('title','Pembayaran Kas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Pembayaran Kas</h3>
  <a href="{{ route('kas.create') }}" class="btn btn-primary">+ Catat Pembayaran</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-4">
    <select name="siswa_id" class="form-select">
      <option value="">Semua Siswa</option>
      @foreach($listSiswa as $s)
        <option value="{{ $s->id }}" @selected($siswa_id==$s->id)>{{ $s->nama }} ({{ $s->nis }})</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <input type="date" name="from" value="{{ $from }}" class="form-control" placeholder="Dari tanggal">
  </div>
  <div class="col-md-3">
    <input type="date" name="to" value="{{ $to }}" class="form-control" placeholder="Sampai tanggal">
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-dark w-100">Filter</button>
  </div>
</form>

<div class="alert alert-info d-flex justify-content-between">
  <div><strong>Total halaman ini:</strong> Rp {{ number_format($total,0,',','.') }}</div>
  <div><strong>Total semua (sesuai filter):</strong> Rp {{ number_format($total_all,0,',','.') }}</div>
</div>

<div class="table-responsive">
<table class="table table-hover align-middle">
  <thead class="table-dark">
    <tr>
      <th>#</th><th>Tanggal</th><th>Siswa</th><th>Jumlah</th><th>Keterangan</th><th style="width:160px"></th>
    </tr>
  </thead>
  <tbody class="table-group-divider">
    @forelse($data as $i => $row)
      <tr>
        <td>{{ $data->firstItem()+$i }}</td>
        <td><span class="badge bg-secondary">{{ $row->tanggal->format('d M Y') }}</span></td>
        <td class="fw-semibold">{{ $row->siswa->nama }}</td>
        <td class="fw-bold">Rp {{ number_format($row->jumlah,0,',','.') }}</td>
        <td>{{ $row->keterangan }}</td>
        <td class="text-end">
          <a href="{{ route('kas.edit',$row) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('kas.destroy',$row) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pembayaran ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
    @endforelse
  </tbody>
</table>
</div>

{{ $data->links() }}
@endsection
