@extends('layouts.app')
@section('title','Data Siswa')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Data Siswa <span class="badge badge-soft">{{ $data->total() }} total</span></h3>
  <a href="{{ route('siswas.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-4">
    <input type="text" name="q" class="form-control" value="{{ $q }}" placeholder="Cari nama / NIS...">
  </div>
  <div class="col-md-3">
    <select name="gender" class="form-select">
      <option value="">Semua Gender</option>
      <option value="L" @selected($gender==='L')>Laki-laki</option>
      <option value="P" @selected($gender==='P')>Perempuan</option>
    </select>
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-dark w-100">Filter</button>
  </div>
</form>

<div class="table-responsive">
<table class="table table-hover align-middle">
  <thead class="table-dark">
    <tr>
      <th>#</th><th>Nama</th><th>NIS</th><th>JK</th><th>Alamat</th><th style="width:160px"></th>
    </tr>
  </thead>
  <tbody class="table-group-divider">
    @forelse($data as $i => $row)
      <tr>
        <td>{{ $data->firstItem()+$i }}</td>
        <td class="fw-semibold">{{ $row->nama }}</td>
        <td><span class="badge bg-light text-dark">{{ $row->nis }}</span></td>
        <td>
          @if($row->jenis_kelamin==='L')
            <span class="badge bg-primary">L</span>
          @else
            <span class="badge bg-pink" style="background:#ff5ea2;">P</span>
          @endif
        </td>
        <td>{{ $row->alamat }}</td>
        <td class="text-end">
          <a href="{{ route('siswas.edit',$row) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('siswas.destroy',$row) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data</td></tr>
    @endforelse
  </tbody>
</table>
</div>

{{ $data->links() }}
@endsection
