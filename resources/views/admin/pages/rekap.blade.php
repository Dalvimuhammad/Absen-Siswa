@extends('layout.index')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title text-center">
                            Daftar Rekap Absen
                        </h4>
                    </div>
             
                </div> 
            </div>
            <div class="card-body">
                <table class="table table-striped " id="rekap-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($absens->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center">Data Tidak Ditemukan</td>
                            </tr>
                        @endif
                        @foreach ($absens as $absen )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $absen->name }}</td>
                                <td>{{ $absen->nisn }}</td>
                                <td>{{ $absen->kelas }}</td>
                                <td>{{ $absen->tnggl }}</td>
                                <td>{{ $absen->waktu }}</td>                                
                            </tr>
                        @endforeach    
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection