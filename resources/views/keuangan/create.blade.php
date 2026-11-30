@extends('layouts.app')

@section('title', 'Tambah Keuangan')

@section('content')
    <h2>Tambah Keuangan</h2>

    <form action="{{ route('keuangan.store') }}" method="POST">
        @csrf

        @include('keuangan._form')

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
