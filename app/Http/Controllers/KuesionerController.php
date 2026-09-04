<?php

namespace App\Http\Controllers;

use App\Models\Kuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KuesionerController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $dataKuesioner = Kuesioner::with('pelanggan')->orderBy('created_at', 'desc')->get();

        return view('admin.kuesioner', compact('dataKuesioner'));
    }

    public function destroy($id)
    {
        $kuesioner = Kuesioner::findOrFail($id);
        $kuesioner->delete();

        return redirect()->back()->with('success', 'Data kuesioner berhasil dihapus dari sistem.');
    }
}