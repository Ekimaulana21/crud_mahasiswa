@extends('layouts.app')

@section('content')
<h2>Edit Mahasiswa</h2>
<form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST">
    @csrf
    @method('PUT')
    @include('mahasiswa.form')
</form>
@endsection