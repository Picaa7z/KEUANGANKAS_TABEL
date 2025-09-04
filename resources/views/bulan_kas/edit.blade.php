@extends('layouts.app')
@section('title','Edit Target Bulan')
@section('content')
<h3 class="mb-3">Edit Target Bulan</h3>
<form action="{{ route('bulan-kas.update',$bulanKas) }}" method="POST">
  @csrf @method('PUT')
  @include('bulan_kas._form',['bulanKas'=>$bulanKas])
</form>
@endsection
