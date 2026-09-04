<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_wa' => 'required|string|max:13|unique:pelanggan',
            'usia' => 'required|integer',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nama_lengkap.required' => 'Identitas lengkap wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'no_wa.max' => 'Nomor WhatsApp maksimal 13 digit.',
            'no_wa.unique' => 'Nomor WhatsApp ini sudah terdaftar di sistem.',
            'usia.required' => 'Usia wajib diisi.',
            'jenis_kelamin.required' => 'Gender wajib dipilih.',
            'jenis_kelamin.in' => 'Pilihan gender tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.'
        ]);

        Pelanggan::create([
            'nama_lengkap' => $request->nama_lengkap,
            'no_wa' => $request->no_wa,
            'usia' => $request->usia,
            'jenis_kelamin' => $request->jenis_kelamin,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/')->with('success', 'Pendaftaran berhasil! Silakan login menggunakan Nomor WA dan Password Anda.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'no_wa' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('pelanggan')->attempt(['no_wa' => $request->no_wa, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect('/#konsultasi')->with('success', 'login berhasil');
        }

        return redirect('/')->withErrors([
            'login_error' => 'Nomor WhatsApp atau Password salah',
        ])->withInput($request->only('no_wa'));
    }

    public function logout(Request $request)
    {
        Auth::guard('pelanggan')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'login telah diakhiri.');
    }
}