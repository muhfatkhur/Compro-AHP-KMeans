<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KontakController extends Controller
{
    public function kontak()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $hasStatus = Schema::hasColumn('kontak', 'status');
        $dataKontak = DB::table('kontak')->orderBy('id', 'desc')->get();

        return view('admin.kontak', compact('dataKontak', 'hasStatus'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        if (!Schema::hasColumn('kontak', 'status')) {
            return redirect()->route('admin.kontak')->with('success', 'Status belum aktif — jalankan migrasi kolom status terlebih dahulu.');
        }

        $row = DB::table('kontak')->where('id', $id)->first();
        if (!$row) {
            return redirect()->route('admin.kontak');
        }

        $current = $row->status ?? 'baru';
        $next = $current === 'dibalas' ? 'baru' : 'dibalas';

        DB::table('kontak')->where('id', $id)->update([
            'status' => $next,
            'updated_at' => now(),
        ]);

        $msg = $next === 'dibalas'
            ? 'Pesan ditandai sudah dibalas.'
            : 'Pesan dikembalikan ke status baru.';

        return redirect()->route('admin.kontak')->with('success', $msg);
    }

    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        DB::table('kontak')->where('id', $id)->delete();

        return redirect()->route('admin.kontak')->with('success', 'Pesan masuk berhasil dihapus.');
    }
}
