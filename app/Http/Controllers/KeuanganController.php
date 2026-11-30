<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    /**
     * Kunci session tempat data keuangan disimpan.
     */
    private const SESSION_KEY = 'keuangan';

    /**
     * Mengambil seluruh data keuangan dari session.
     */
    private function ambilSemua(): array
    {
        return session(self::SESSION_KEY, []);
    }

    /**
     * Menyimpan seluruh data keuangan ke session.
     */
    private function simpanSemua(array $daftarKeuangan): void
    {
        session([self::SESSION_KEY => $daftarKeuangan]);
    }

    /**
     * Aturan validasi untuk field selain kode.
     */
    private function aturanValidasi(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'lokasi' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:50',
        ];
    }

    /**
     * Menampilkan daftar data keuangan.
     */
    public function index()
    {
        $daftarKeuangan = $this->ambilSemua();

        return view('keuangan.index', compact('daftarKeuangan'));
    }

    /**
     * Menampilkan form tambah data keuangan.
     */
    public function create()
    {
        return view('keuangan.create');
    }

    /**
     * Menyimpan data keuangan baru ke session.
     */
    public function store(Request $request)
    {
        $daftarKeuangan = $this->ambilSemua();

        $validated = $request->validate(
            ['kode' => 'required|string|max:20'] + $this->aturanValidasi()
        );

        if (array_key_exists($validated['kode'], $daftarKeuangan)) {
            return back()
                ->withInput()
                ->with('error', 'Kode ' . $validated['kode'] . ' sudah digunakan.');
        }

        $keuangan = [
            'kode' => $validated['kode'],
            'nama' => $validated['nama'],
            'kategori' => $validated['kategori'],
            'lokasi' => $validated['lokasi'],
            'jumlah' => (int) $validated['jumlah'],
            'kondisi' => $validated['kondisi'],
        ];

        $daftarKeuangan[$keuangan['kode']] = $keuangan;
        $this->simpanSemua($daftarKeuangan);

        return redirect()
            ->route('keuangan.index')
            ->with('success', 'Data keuangan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu data keuangan berdasarkan kode.
     */
    public function show($kode)
    {
        $daftarKeuangan = $this->ambilSemua();

        if (! array_key_exists($kode, $daftarKeuangan)) {
            return $this->tidakDitemukan($kode);
        }

        $keuangan = $daftarKeuangan[$kode];

        return view('keuangan.show', compact('keuangan'));
    }

    /**
     * Menampilkan form edit data keuangan.
     */
    public function edit($kode)
    {
        $daftarKeuangan = $this->ambilSemua();

        if (! array_key_exists($kode, $daftarKeuangan)) {
            return $this->tidakDitemukan($kode);
        }

        $keuangan = $daftarKeuangan[$kode];

        return view('keuangan.edit', compact('keuangan'));
    }

    /**
     * Memperbarui data keuangan di session berdasarkan kode.
     */
    public function update(Request $request, $kode)
    {
        $daftarKeuangan = $this->ambilSemua();

        if (! array_key_exists($kode, $daftarKeuangan)) {
            return $this->tidakDitemukan($kode);
        }

        $validated = $request->validate($this->aturanValidasi());

        $daftarKeuangan[$kode] = [
            'kode' => $kode,
            'nama' => $validated['nama'],
            'kategori' => $validated['kategori'],
            'lokasi' => $validated['lokasi'],
            'jumlah' => (int) $validated['jumlah'],
            'kondisi' => $validated['kondisi'],
        ];
        $this->simpanSemua($daftarKeuangan);

        return redirect()
            ->route('keuangan.index')
            ->with('success', 'Data keuangan berhasil diperbarui.');
    }

    /**
     * Menghapus data keuangan dari session berdasarkan kode.
     */
    public function destroy($kode)
    {
        $daftarKeuangan = $this->ambilSemua();

        if (! array_key_exists($kode, $daftarKeuangan)) {
            return $this->tidakDitemukan($kode);
        }

        unset($daftarKeuangan[$kode]);
        $this->simpanSemua($daftarKeuangan);

        return redirect()
            ->route('keuangan.index')
            ->with('success', 'Data keuangan berhasil dihapus.');
    }

    /**
     * Respons ketika kode tidak ditemukan.
     */
    private function tidakDitemukan($kode)
    {
        return redirect()
            ->route('keuangan.index')
            ->with('error', 'Data keuangan dengan kode ' . $kode . ' tidak ditemukan.');
    }
}
