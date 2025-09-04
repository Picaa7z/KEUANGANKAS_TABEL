@extends('layouts.app')
@section('title','Edit Siswa')
@section('content')
<h3 class="mb-3">Edit Siswa</h3>
<form action="{{ route('siswas.update',$siswa) }}" method="POST">
  @csrf @method('PUT')
  @include('siswas._form',['siswa'=>$siswa])
</form>
@endsection
