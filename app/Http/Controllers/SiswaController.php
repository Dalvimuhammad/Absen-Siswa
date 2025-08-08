<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Absen;


class SiswaController extends Controller
{
    public function show(){
        $users = User::where('role', 'siswa')->get();
        $admins = User::where('role', 'admin')->get();
        return view('admin.pages.siswa', compact('users','admins'));
    }
    
    public function edit(string $id){
        $user = User::findOrFail($id);
        return view('admin.pages.edit', compact('user'));
    }

    public function update(Request $request, string $id){
        $request->validate([
            'name' => 'required',
            'nisn' => 'required|unique:users,nisn,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->nisn = $request->nisn;
        $user->email = $request->email;
        $user->save();
        
        return redirect()->route('siswa.show')->with('success', 'Data siswa berhasil diperbarui');
    }
    public function destroy(string $id)
    {
        User::destroy($id);
        return redirect()->route('siswa.show')->with('success', 'Berhasil Menghapus Siswa');
    }
    
    public function dashboardSiswa()
    {   $user = Auth::user(); // ambil data user yang sedang login
        return view('siswa.dashboard', compact('user'));
    }

    public function absen()
{
    $user = Auth::user(); // ambil data user yang sedang login
    return view('siswa.absen', compact('user'));
}

    public function absenSiswa(Request $request)
{
    $request->validate([
        'kelas' => 'required',
        'tnggl' => 'required|date',
        'waktu' => 'required'
    ]);

    $user = Auth::user(); 
    $sudahAbsen = Absen::where('nisn', $user->nisn)
                        ->where('tnggl', $request->tnggl)
                        ->exists();

    if ($sudahAbsen) {
        return redirect()->back()->with('error', 'Anda sudah absen di tanggal ini.');
    }

    $data = [
        'name' => $user->name,
        'nisn' => $user->nisn,
        'kelas' => $request->kelas,
        'tnggl' => $request->tnggl,
        'waktu' => $request->waktu,
    ];

    Absen::create($data);

    return redirect()->route('dashboard')->with('success', 'Selamat, Anda berhasil absen.');
    
}
}
