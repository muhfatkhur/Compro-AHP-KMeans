<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function login(): View
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email atau password salah!');
    }

 
    public function pelanggan()
    {
        if (!auth()->check()) {
            return redirect()->route('admin.login');
        }
        $dataPelanggan = DB::table('pelanggan')->orderBy('id','desc')->get();

        return view('admin.pelanggan', compact('dataPelanggan'));
    }
    public function kontak()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $dataKontak = DB::table('kontak')->orderBy('id', 'desc')->get();

        return view('admin.kontak', compact('dataKontak'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}