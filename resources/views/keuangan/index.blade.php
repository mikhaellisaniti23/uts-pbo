@extends('layouts.app')

@section('title', 'Daftar Keuangan')

@section('content')
    <h2>Daftar Keuangan</h2>

    <p>
        <a href="{{ route('keuangan.create') }}" class="btn btn-primary">Tambah Keuangan</a>
    </p>

    @if (count($daftarKeuangan) > 0)
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Keuangan</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Jumlah</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarKeuangan as $keuangan)
                    <tr>
                        <td>{{ $keuangan['kode'] }}</td>
                        <td>{{ $keuangan['nama'] }}</td>
                        <td>{{ $keuangan['kategori'] }}</td>
                        <td>{{ $keuangan['lokasi'] }}</td>
                        <td>{{ $keuangan['jumlah'] }}</td>
                        <td>{{ $keuangan['kondisi'] }}</td>
                        <td>
                            <a href="{{ route('keuangan.show', $keuangan['kode']) }}" class="btn btn-info">Detail</a>
                            <a href="{{ route('keuangan.edit', $keuangan['kode']) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('keuangan.destroy', $keuangan['kode']) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data {{ $keuangan['kode'] }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">Data keuangan belum tersedia.</div>
    @endif
@endsection
