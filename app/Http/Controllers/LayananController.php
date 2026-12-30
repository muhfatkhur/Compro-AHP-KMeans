<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LayananController extends Controller
{
    public function layanan()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $dataLayanan = DB::table('layanan')->orderBy('id', 'desc')->get();

        return view('admin.layanan', compact('dataLayanan'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('layanan', 'public');
        }

        DB::table('layanan')->insert([
            'nama_layanan' => trim($request->nama_layanan),
            'deskripsi' => trim($request->deskripsi),
            'gambar' => $gambarPath,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.layanan')->with('success', 'Master layanan baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $layanan = DB::table('layanan')->where('id', $id)->first();
        if (!$layanan) {
            return redirect()->route('admin.layanan');
        }

        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $gambarPath = $layanan->gambar;

        if ($request->hasFile('gambar')) {
            if ($gambarPath && Storage::disk('public')->exists($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('layanan', 'public');
        }

        DB::table('layanan')->where('id', $id)->update([
            'nama_layanan' => trim($request->nama_layanan),
            'deskripsi' => trim($request->deskripsi),
            'gambar' => $gambarPath,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.layanan')->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $layanan = DB::table('layanan')->where('id', $id)->first();
        if (!$layanan) {
            return redirect()->route('admin.layanan');
        }

        if ($layanan->gambar && Storage::disk('public')->exists($layanan->gambar)) {
            Storage::disk('public')->delete($layanan->gambar);
        }

        DB::table('layanan')->where('id', $id)->delete();

        return redirect()->route('admin.layanan')->with('success', 'Master layanan berhasil dihapus permanen.');
    }
}
