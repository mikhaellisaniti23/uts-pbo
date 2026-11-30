@extends('layouts.app')

@section('title', 'Edit Keuangan')

@section('content')
    <h2>Edit Keuangan: {{ $keuangan['kode'] }}</h2>

    <form action="{{ route('keuangan.update', $keuangan['kode']) }}" method="POST">
        @csrf
        @method('PUT')

        @include('keuangan._form', ['keuangan' => $keuangan])

        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
