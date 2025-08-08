@extends('layout.index')

@section('content')
    <div class="container">
        <div class="card mb-3">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title">
                            Edit Siswa
                        </h4>
                    </div>
                    <div class="col text-end">
                        <a href="{{ route('siswa.show') }}" class="btn btn-danger">
                             Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('siswa.update', $user->id) }}" method="post">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label for="">Nama</label>
                        <input type="text" name="name" id="name" placeholder="Masukkan Nama Panjang" class="form-control" value="{{ old('name', $user->name) }}">
                    </div>
                    <div class="mb-3">
                        <label for="">NISN</label>
                        <input type="numb" name="nisn" id="nisn" placeholder="Masukkan NISN Siswa" class="form-control" value="{{ old('nisn', $user->nisn) }}">
                    </div>
                    <div class="mb-3">
                        <label for="">Email</label>
                        <input type="email" name="email" id="email" placeholder="Masukkan Nama Kelas" class="form-control" value="{{ old('email', $user->email) }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
@endsection