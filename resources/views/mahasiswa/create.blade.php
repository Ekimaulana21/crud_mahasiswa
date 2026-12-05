@extends('layouts.app')

@section('content')
<h2>Tambah Mahasiswa</h2>
<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    @include('mahasiswa.form')
</form>
@endsection