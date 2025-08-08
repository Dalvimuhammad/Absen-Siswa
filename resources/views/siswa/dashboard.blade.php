@extends('layout.siswa')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col text-center">
                        <h4>Absen Siswa</h4>
                    </div>
                    <div class="col text-end">
                        <a href="{{ route('absen',) }}" class="btn btn-primary">
                            Absen
                        </a>    
                    </div>
                </div>
            </div>
            <card class="card-body">
                <form action="{{ route('absen.siswa', $user->id)}} " method="post">
                    @csrf
                    @method('put')
                    <div class="mb-3 mx-3">
                        <label for="">Nama</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" readonly>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 mx-3">
                        <label for="">Nisn</label>
                        <input type="numb" id="nisn" name="nisn" class="form-control" value="{{ old('nisn', $user->nisn) }}" readonly>
                        @error('nisn')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 mx-3">
                        <label for="">Kelas</label>
                        <input type="numb" id="kelas" name="kelas" class="form-control" value="{{ old('kelas') }}" readonly>
                        @error('kelas')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 mx-3">
                        <label for="">Tanggal Absen</label>
                        <input type="date" id="tnggl" name="tnggl" class="form-control" value="{{ old('tnggl') }}" readonly>
                        @error('tnggl')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 mx-3">
                        <label for="">Waktu Absen</label>
                        <input type="time" name="waktu" id="waktu" class="form-control" value="{{ old('waktu') }}" readonly>
                        @error('waktu')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </form>
            </card>
        </div>
    </div>
@endsection