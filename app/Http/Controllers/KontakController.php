<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KontakController extends Controller
{
    public function kontak()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $dataKontak = DB::table('kontak')->orderBy('id', 'desc')->get();

        return view('admin.kontak', compact('dataKontak'));
    }

    public function destroy($id)
    {
        DB::table('kontak')->where('id', $id)->delete();

        return redirect()->route('admin.kontak')->with('success', 'Pesan masuk berhasil dihapus.');
    }
}