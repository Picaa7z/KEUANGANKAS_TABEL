@extends('layouts.app')
@section('title','Tambah Siswa')
@section('content')
<h3 class="mb-3">Tambah Siswa</h3>
<form action="{{ route('siswas.store') }}" method="POST">@csrf
  @include('siswas._form')
</form>
@endsection
