@php
    $keuangan = $keuangan ?? [];
@endphp

<div class="form-group">
    <label for="kode">Kode</label>
    <input type="text" id="kode" name="kode" value="{{ old('kode', $keuangan['kode'] ?? '') }}"
           @if (isset($keuangan['kode'])) readonly @else required @endif>
    @error('kode') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="nama">Nama Keuangan</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $keuangan['nama'] ?? '') }}" required>
    @error('nama') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="kategori">Kategori</label>
    <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $keuangan['kategori'] ?? '') }}" required>
    @error('kategori') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="lokasi">Lokasi</label>
    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $keuangan['lokasi'] ?? '') }}" required>
    @error('lokasi') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="jumlah">Jumlah</label>
    <input type="number" id="jumlah" name="jumlah" min="0" value="{{ old('jumlah', $keuangan['jumlah'] ?? '') }}" required>
    @error('jumlah') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="kondisi">Kondisi</label>
    <input type="text" id="kondisi" name="kondisi" value="{{ old('kondisi', $keuangan['kondisi'] ?? '') }}" required>
    @error('kondisi') <div class="error-text">{{ $message }}</div> @enderror
</div>
