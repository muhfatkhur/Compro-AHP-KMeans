<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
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

        $hasUnggulan = Schema::hasColumn('penjualan', 'is_unggulan');
        $query = Penjualan::with('kategori');
        if ($hasUnggulan) {
            $query->orderByDesc('is_unggulan');
        }
        $dataProduk = $query->orderBy('id', 'desc')->get();
        $dataKategori = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('admin.produk', compact('dataProduk', 'dataKategori', 'hasUnggulan'));
    }

    public function storeKategori(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        Kategori::create([
            'nama_kategori' => trim($request->nama_kategori)
        ]);

        return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'harga' => 'required|integer|min:0|max:2147483647',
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

        $payload = [
            'nama_produk' => trim($request->nama_produk),
            'kategori_id' => $request->kategori_id,
            'harga' => (int) $request->harga,
            'deskripsi' => trim($request->deskripsi),
            'kapasitas' => filled($request->kapasitas) ? trim($request->kapasitas) : null,
            'daya' => filled($request->daya) ? trim($request->daya) : null,
            'material' => filled($request->material) ? trim($request->material) : null,
            'ukuran_roll' => filled($request->ukuran_roll) ? trim($request->ukuran_roll) : null,
            'dimensi' => filled($request->dimensi) ? trim($request->dimensi) : null,
            'gambar' => $gambarPath
        ];

        if (Schema::hasColumn('penjualan', 'is_unggulan')) {
            $payload['is_unggulan'] = $request->boolean('is_unggulan');
        }

        Penjualan::create($payload);

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $produk = Penjualan::find($id);
        if (!$produk) {
            return redirect()->route('admin.produk');
        }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'harga' => 'required|integer|min:0|max:2147483647',
            'deskripsi' => 'required|string',
            'kapasitas' => 'nullable|string|max:120',
            'daya' => 'nullable|string|max:120',
            'material' => 'nullable|string|max:120',
            'ukuran_roll' => 'nullable|string|max:120',
            'dimensi' => 'nullable|string|max:120',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $gambarPath = $produk->gambar;

        if ($request->hasFile('gambar')) {
            if ($gambarPath && Storage::disk('public')->exists($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        $payload = [
            'nama_produk' => trim($request->nama_produk),
            'kategori_id' => $request->kategori_id,
            'harga' => (int) $request->harga,
            'deskripsi' => trim($request->deskripsi),
            'kapasitas' => filled($request->kapasitas) ? trim($request->kapasitas) : null,
            'daya' => filled($request->daya) ? trim($request->daya) : null,
            'material' => filled($request->material) ? trim($request->material) : null,
            'ukuran_roll' => filled($request->ukuran_roll) ? trim($request->ukuran_roll) : null,
            'dimensi' => filled($request->dimensi) ? trim($request->dimensi) : null,
            'gambar' => $gambarPath
        ];

        if (Schema::hasColumn('penjualan', 'is_unggulan')) {
            $payload['is_unggulan'] = $request->boolean('is_unggulan');
        }

        $produk->update($payload);

        return redirect()->route('admin.produk')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function toggleUnggulan($id)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        if (!Schema::hasColumn('penjualan', 'is_unggulan')) {
            return redirect()->route('admin.produk')->with('success', 'Kolom is_unggulan belum tersedia di database.');
        }

        $produk = Penjualan::find($id);
        if (!$produk) {
            return redirect()->route('admin.produk');
        }

        $next = !(bool) $produk->is_unggulan;
        $produk->update(['is_unggulan' => $next]);

        $msg = $next
            ? '"' . $produk->nama_produk . '" ditandai sebagai Produk Unggulan.'
            : '"' . $produk->nama_produk . '" dilepas dari Produk Unggulan.';

        return redirect()->route('admin.produk')->with('success', $msg);
    }

    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $produk = Penjualan::find($id);
        if (!$produk) {
            return redirect()->route('admin.produk');
        }

        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil dihapus.');
    }
}
