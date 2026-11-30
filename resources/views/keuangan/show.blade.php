@extends('layouts.app')

@section('title', 'Detail Keuangan')

@section('content')
    <h2>Detail Keuangan</h2>

    <table>
        <tr>
            <th style="width: 200px;">Kode</th>
            <td>{{ $keuangan['kode'] }}</td>
        </tr>
        <tr>
            <th>Nama Keuangan</th>
            <td>{{ $keuangan['nama'] }}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $keuangan['kategori'] }}</td>
        </tr>
        <tr>
            <th>Lokasi</th>
            <td>{{ $keuangan['lokasi'] }}</td>
        </tr>
        <tr>
            <th>Jumlah</th>
            <td>{{ $keuangan['jumlah'] }}</td>
        </tr>
        <tr>
            <th>Kondisi</th>
            <td>{{ $keuangan['kondisi'] }}</td>
        </tr>
    </table>

    <div style="margin-top: 16px;">
        <a href="{{ route('keuangan.edit', $keuangan['kode']) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('keuangan.destroy', $keuangan['kode']) }}" method="POST" class="inline"
              onsubmit="return confirm('Yakin ingin menghapus data {{ $keuangan['kode'] }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
        <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection
