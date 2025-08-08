@extends('layout.siswa')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col text-center">
                        <h4>Absen Siswa</h4>
                    </div>
                </div>
            </div>
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mx-3 mt-2" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mx-3 mt-2" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <card class="card-body">
                <form action="{{ route('absen.siswa')}} " method="post">
                    @csrf
                    <div class="mb-3 mx-3">
                        <label for="">Nama</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" readonly>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 mx-3">
                        <label for="">Nisn</label>
                        <input type="number" id="nisn" name="nisn" class="form-control" value="{{ old('nisn', $user->nisn) }}" readonly>
                        @error('nisn')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 mx-3">
                        <label for="">Kelas</label>
                        <input type="text" id="kelas" name="kelas" class="form-control" value="{{ old('kelas') }}">
                        @error('kelas')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 mx-3">
                        <label for="">Tanggal Absen</label>
                        <input type="date" id="tnggl" name="tnggl" class="form-control" value="{{ old('tnggl') }}">
                        @error('tnggl')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 mx-3">
                        <label for="">Waktu Absen</label>
                        <input type="time" name="waktu" id="waktu" class="form-control" value="{{ old('waktu') }}">
                        @error('waktu')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mx-3 mb-3">Absen</button>
                </form>
            </card>
        </div>
    </div>
@endsection