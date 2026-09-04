<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function pelanggan()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $dataPelanggan = DB::table('pelanggan')->orderBy('id', 'desc')->get();

        return view('admin.pelanggan', compact('dataPelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'usia' => 'nullable|integer',
            'jenis_kelamin' => 'nullable|string'
        ]);

        DB::table('pelanggan')->insert([
            'nama_lengkap' => $request->nama_lengkap,
            'no_wa' => $request->no_wa,
            'usia' => $request->usia,
            'jenis_kelamin' => $request->jenis_kelamin,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'usia' => 'nullable|integer',
            'jenis_kelamin' => 'nullable|string'
        ]);

        DB::table('pelanggan')->where('id', $id)->update([
            'nama_lengkap' => $request->nama_lengkap,
            'no_wa' => $request->no_wa,
            'usia' => $request->usia,
            'jenis_kelamin' => $request->jenis_kelamin,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('pelanggan')->where('id', $id)->delete();

        return redirect()->route('admin.pelanggan')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}