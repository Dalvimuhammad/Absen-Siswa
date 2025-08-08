@extends('layout.index')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title text-center">
                            Daftar Seluruh Siswa
                        </h4>
                    </div>
             
                </div> 
            </div>
            <div class="card-body">
                <table class="table table-striped " id="siswa-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Email</th>
                            <th class="text-center me-3">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($users->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center">Data Tidak Ditemukan</td>
                            </tr>
                        @endif

                        @foreach ($users as $user )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->nisn }}</td>
                                <td>{{ $user->email }}</td>                                
                                <td class="text-center">
                                    <a href="{{ route('siswa.edit', $user->id) }}" class="btn btn-warning">
                                        Edit
                                    </a>
                                    <form action="{{ route('siswa.destroy', $user->id) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        
                        @endforeach
    
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title text-center">
                            Daftar Admin
                        </h4>
                    </div>
                </div> 
            </div>
            <div class="card-body">
                <table class="table table-striped " id="siswa-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Nisn</th>
                            <th>Email</th>
                            <th class="text-center me-3">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($admins->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center">Data Tidak Ditemukan</td>
                            </tr>
                        @endif

                        @foreach ($admins as $admin )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $admin->name }}</td>
                                <td>{{ $admin->nisn }}</td>
                                <td>{{ $admin->email }}</td>                                
                                <td class="text-center">
                                    <a href="{{ route('siswa.edit', $admin->id) }}" class="btn btn-warning">
                                        Edit
                                    </a>
                                    <form action="{{ route('siswa.destroy', $admin->id) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        
                        @endforeach
    
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection