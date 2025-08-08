<?php

namespace App\Http\Controllers;
use App\Models\Absen;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class AbsenController extends Controller
{
    public function showRekap()
    {
        $user = Auth::user(); 
        
        $absens = Absen::where('nisn', $user->nisn)->get();

        return view('siswa.rekap', compact('absens'));
    }
    public function showRekapAdmin()
    {
        $absens = Absen::all();
        return view('admin.pages.rekap', compact('absens'));
    }

    public function dashboard(){
        $jumlahSiswa = User::where('role', 'siswa')->count();
        $tanggal = now()->toDateString();
        
        $nisnValid = User::where('role', 'siswa')->pluck('nisn');
        $siswaAbsen = Absen::where('tnggl', $tanggal)
                  ->whereIn('nisn', $nisnValid)
                  ->distinct('nisn')
                  ->count('nisn');


        $presentase = $jumlahSiswa > 0 ? round(($siswaAbsen / $jumlahSiswa) * 100, 2) : 0;

        $siswaAbsenHariIni = Absen::where('tnggl', now()->toDateString())->get();

        $sudahAbsenNISN = Absen::where('tnggl', today())->pluck('nisn');
        $belumAbsen = User::where('role', 'siswa')->whereNotIn('nisn', $sudahAbsenNISN)->get();

        return view('admin.index', compact('jumlahSiswa', 'siswaAbsen', 'presentase', 'siswaAbsenHariIni', 'belumAbsen'));
    }

    public function noAbsen(){
        $sudahAbsenNISN = Absen::where('tnggl', today())->pluck('nisn');
        $belumAbsen = User::where('role', 'siswa')->whereNotIn('nisn', $sudahAbsenNISN)->get();
        return view('admin.noabsen', compact('belumAbsen'));
    }
}
