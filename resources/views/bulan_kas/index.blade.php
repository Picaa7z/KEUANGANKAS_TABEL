@extends('layouts.app')
@section('title','Target Bulanan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Target Kas Bulanan</h3>
  <a href="{{ route('bulan-kas.create') }}" class="btn btn-primary">+ Tambah Target</a>
</div>

<div class="table-responsive">
<table class="table align-middle table-hover">
  <thead class="table-dark">
    <tr>
      <th>#</th><th>Bulan</th><th>Target</th><th>Masuk</th><th>Capaian</th><th style="width:160px"></th>
    </tr>
  </thead>
  <tbody class="table-group-divider">
    @forelse($data as $i => $row)
      @php($percent = $row->persen_capaian)
      <tr>
        <td>{{ $data->firstItem()+$i }}</td>
        <td class="fw-semibold">{{ $row->bulan_label }}</td>
        <td>Rp {{ number_format($row->jumlah_target,0,',','.') }}</td>
        <td>Rp {{ number_format($row->total_masuk,0,',','.') }}</td>
        <td style="min-width:240px">
          <div class="progress" role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar" style="width: {{ $percent }}%;">
              {{ $percent }}%
            </div>
          </div>
        </td>
        <td class="text-end">
          <a href="{{ route('bulan-kas.edit',$row) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('bulan-kas.destroy',$row) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus target bulan ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted py-4">Belum ada target</td></tr>
    @endforelse
  </tbody>
</table>
</div>

{{ $data->links() }}
@endsection
