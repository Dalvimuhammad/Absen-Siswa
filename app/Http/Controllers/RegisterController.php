<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{   
    public function registerShow(Request $request)
    {
        return view('auth.register');
    }
    public function register(Request $request){
        $request->validate([
            'name' => 'required',
             'nisn' => 'required|unique:users,nisn',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
            ]);

        $data = [
            'name' => $request->name,
            'nisn' => $request->nisn,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'siswa', 
        ];

        User::create($data);
        return redirect()->route('login')->with('success', 'Selamat, Berhasil Membuat Akun');
    }
}
