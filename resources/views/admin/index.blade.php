@extends('layout.index')

@section('content')
<div class="container mt-5">
    <h3 class="text-center mb-4">Selamat Datang kembali, <strong>Admin</strong></h3>

    <div class="row justify-content-center">
        <!-- Kartu Jumlah Siswa -->
        <div class="col-md-5 mb-3">
            <div class="card shadow rounded bg-success text-white text-center">
                <div class="card-body">
                    <h4 class="card-title">Jumlah Keseluruhan Siswa</h4>
                    <h2 class="card-text mt-2">{{ $jumlahSiswa }}</h2>
                </div>
            </div>
        </div>

        <!-- Kartu Siswa Sudah Absen -->
        <div class="col-md-5 mb-3">
            <div class="card shadow rounded bg-secondary text-white text-center">
                <div class="card-body">
                    <h4 class="card-title">Jumlah Siswa yang Sudah Absen</h4>
                    <div class="d-flex flex-direction-center justify-content-center gap-3">
                        <div>
                            <h2 class="card-text">{{ $siswaAbsen }}</h2>
                        </div>
                        <div>
                            <h2 class="card-text">({{ $presentase }}%)</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-5 text-center">
            <div class="card shadow rounded bg-primary text-white text-center">
                <div class="card-body">
                    <h4 class="card-title">Jumlah Siswa yang belum absen</h4>
                    <h6>
                        @if($belumAbsen->isEmpty())
                            <div class="">
                                Semua siswa sudah absen hari ini.
                            </div>
                        @else
                            <div class="">
                                Ada {{ $belumAbsen->count() }} siswa yang belum absen.
                            </div>
                            <div>
                                <a href="{{ route('alfa.admin') }}" class="btn btn-light shadow mt-2">Lihat Siswa</a>
                            </div>
                        @endif
                    </h6>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
