<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }
    public function loginSiswa(Request $request)
{
    $request->validate([
        'name' => 'required',
        'nisn' => 'required',
    ]);

    $credentials = [
        'name' => $request->name,
        'nisn' => $request->nisn,
        'role' => 'siswa',
    ];

    $siswa = User::where($credentials)->first();

    if ($siswa) {
        Auth::login($siswa);
        return redirect('dashboard')->with('success', 'Login berhasil. Selamat datang!');
    }

    return redirect()->back()->with('error', 'Nama atau NISN salah.')->withInput();
}
public function loginAdminShow(Request $request)
{
    return view('admin.login');
}

public function loginAdmin(Request $request)
{
    $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Tambahkan role pada kondisi login
        if (Auth::attempt(array_merge($credentials, ['role' => 'admin']))) {
            $request->session()->regenerate();
            return redirect()->route('dashboard.admin');
        }

        return back()->withErrors([
            'email' => 'Email, password, atau role tidak cocok.'
        ])->onlyInput('email');
}
public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
