<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\AlumniProfile; // PENTING: Import model AlumniProfile

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'password'         => 'required|min:6|confirmed',
            'no_wa'            => 'required|string|max:20',
            'status'           => 'required|in:bekerja,kuliah,wirausaha,mencari_kerja,umum',
            'nisn'             => 'nullable|string|max:10',
            'tahun_lulus'      => 'nullable|numeric',
            'pengalaman_kerja' => 'nullable|string',
            'cv'               => 'nullable|mimes:pdf|max:2048',
        ]);

        // 2. Simpan User Utama
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'alumni',
        ]);

        // 3. Simpan File CV jika ada
        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cv_files', 'public');
        }

        // Gabungkan pilihan checkbox bidang keahlian menjadi teks yang dipisahkan koma
        $bidangStr = $request->has('bidang_keahlian') && is_array($request->bidang_keahlian)
            ? implode(', ', $request->bidang_keahlian)
            : null;

        AlumniProfile::create([
            'user_id'          => $user->id,
            'no_wa'            => $request->input('no_wa'),
            'nisn'             => $request->input('nisn'),
            'tahun_lulus'      => $request->input('tahun_lulus'),
            'status'           => $request->input('status', 'mencari_kerja'),
            'bidang_keahlian'  => $bidangStr,
            'pengalaman_kerja' => $request->input('pengalaman_kerja') ?: 'Fresh Graduate / Belum Ada',
            'tempat_lahir'     => $request->input('tempat_lahir'),
            'tanggal_lahir'    => $request->input('tanggal_lahir'),
            'alamat'           => $request->input('alamat'),
            'usia'             => $request->input('usia'),
            'tinggi_badan'     => $request->input('tinggi_badan'),
            'berat_badan'      => $request->input('berat_badan'),
            'asal_sekolah'     => $request->input('asal_sekolah'),
            'jurusan'          => $request->input('jurusan'),
            'cv_path'          => $cvPath,
        ]);

        // 5. Auto Login & Redirect
        Auth::login($user);

        return redirect('/')->with('success', 'Pendaftaran berhasil! Selamat datang di BKK SMKS PGRI 2 Kota Baru.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}