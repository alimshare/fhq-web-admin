<?php

namespace App\Http\Controllers;

use App\Model\Transaction;
use App\Model\TransactionKategori;
use Illuminate\Http\Request;

class TransactionKategoriController extends Controller
{
    public function index()
    {
        $masuk  = TransactionKategori::where('jenis', 'masuk')->orderBy('urutan')->orderBy('nama')->get();
        $keluar = TransactionKategori::where('jenis', 'keluar')->orderBy('urutan')->orderBy('nama')->get();

        // Set of "jenis|nama" that are already referenced in transactions.
        $usedSet = Transaction::whereNotNull('kategori')
            ->selectRaw("CONCAT(jenis, '|', kategori) as kat_key")
            ->distinct()
            ->pluck('kat_key')
            ->flip()
            ->all();

        return view('pages.finance.kategori.index', compact('masuk', 'keluar', 'usedSet'));
    }

    public function create()
    {
        return view('pages.finance.kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:100',
            'jenis'  => 'required|in:masuk,keluar',
            'urutan' => 'nullable|integer|min:0|max:9999',
        ]);

        $data['urutan'] = $data['urutan'] ?? 0;

        $exists = TransactionKategori::where('nama', $data['nama'])
            ->where('jenis', $data['jenis'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['nama' => 'Kategori "' . $data['nama'] . '" untuk jenis ' . $data['jenis'] . ' sudah ada.']);
        }

        TransactionKategori::create($data);

        return redirect()->route('keuangan.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = TransactionKategori::findOrFail($id);

        return view('pages.finance.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = TransactionKategori::findOrFail($id);

        $data = $request->validate([
            'nama'   => 'required|string|max:100',
            'jenis'  => 'required|in:masuk,keluar',
            'urutan' => 'nullable|integer|min:0|max:9999',
        ]);

        $data['urutan'] = $data['urutan'] ?? 0;

        $exists = TransactionKategori::where('nama', $data['nama'])
            ->where('jenis', $data['jenis'])
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['nama' => 'Kategori "' . $data['nama'] . '" untuk jenis ' . $data['jenis'] . ' sudah ada.']);
        }

        $kategori->update($data);

        return redirect()->route('keuangan.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = TransactionKategori::findOrFail($id);

        $inUse = Transaction::where('kategori', $kategori->nama)
            ->where('jenis', $kategori->jenis)
            ->exists();

        if ($inUse) {
            return redirect()->route('keuangan.kategori.index')
                ->with('error', 'Kategori "' . $kategori->nama . '" tidak dapat dihapus karena sudah digunakan pada transaksi.');
        }

        $kategori->delete();

        return redirect()->route('keuangan.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Simpan kategori baru via AJAX dari form transaksi.
     * Mengembalikan JSON {nama, jenis} atau {message} dengan status 422.
     */
    public function quickStore(Request $request)
    {
        $data = $request->validate([
            'nama'  => 'required|string|max:100',
            'jenis' => 'required|in:masuk,keluar',
        ]);

        $exists = TransactionKategori::where('nama', $data['nama'])
            ->where('jenis', $data['jenis'])
            ->exists();

        if ($exists) {
            return response()->json(
                ['message' => 'Kategori "' . $data['nama'] . '" untuk jenis ' . $data['jenis'] . ' sudah ada.'],
                422
            );
        }

        $kategori = TransactionKategori::create([
            'nama'   => $data['nama'],
            'jenis'  => $data['jenis'],
            'urutan' => 0,
        ]);

        return response()->json(['nama' => $kategori->nama, 'jenis' => $kategori->jenis]);
    }
}
