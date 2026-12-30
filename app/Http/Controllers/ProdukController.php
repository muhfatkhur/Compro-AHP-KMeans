<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Penjualan;
use App\Models\Kategori;

class ProdukController extends Controller
{
    public function produk()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $dataProduk = Penjualan::with('kategori')->orderBy('id', 'desc')->get();
        $dataKategori = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('admin.produk', compact('dataProduk', 'dataKategori'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id', // Validasi ke tabel 'kategori'
            'harga' => 'required|numeric',
            'deskripsi' => 'required|string',
            'kapasitas' => 'nullable|string|max:120',
            'daya' => 'nullable|string|max:120',
            'material' => 'nullable|string|max:120',
            'ukuran_roll' => 'nullable|string|max:120',
            'dimensi' => 'nullable|string|max:120',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        Penjualan::create([
            'nama_produk' => $request->nama_produk,
            'kategori_id' => $request->kategori_id,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'kapasitas' => $request->kapasitas,
            'daya' => $request->daya,
            'material' => $request->material,
            'ukuran_roll' => $request->ukuran_roll,
            'dimensi' => $request->dimensi,
            'gambar' => $gambarPath
        ]);

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id', // Validasi ke tabel 'kategori'
            'harga' => 'required|numeric',
            'deskripsi' => 'required|string',
            'kapasitas' => 'nullable|string|max:120',
            'daya' => 'nullable|string|max:120',
            'material' => 'nullable|string|max:120',
            'ukuran_roll' => 'nullable|string|max:120',
            'dimensi' => 'nullable|string|max:120',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $produk = Penjualan::findOrFail($id);
        $gambarPath = $produk->gambar;

        if ($request->hasFile('gambar')) {
            if ($gambarPath && Storage::disk('public')->exists($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'kategori_id' => $request->kategori_id,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'kapasitas' => $request->kapasitas,
            'daya' => $request->daya,
            'material' => $request->material,
            'ukuran_roll' => $request->ukuran_roll,
            'dimensi' => $request->dimensi,
            'gambar' => $gambarPath
        ]);

        return redirect()->route('admin.produk')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Penjualan::findOrFail($id);

        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil dihapus.');
    }
}