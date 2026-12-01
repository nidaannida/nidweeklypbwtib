@extends('layouts.backend')

@section('content')
    <div class="container text-center mt-4">
        <h3>Data Mahasiswa</h3>
    </div>


<div class>
<table class="table table-striped mb-0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
            <th>Email</th>
            <th>No.Hp</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
    </thead>

   

<tbody>
    @foreach($datas as $data)
    <tr>
        <th>{{ $loop->iteration }}</th>
        <td>{{ $data['nama'] }}</td>
        <td>{{ $data['nim'] }}</td>
        <td>{{ $data['prodi'] }}</td>
        <td>{{ $data['email'] }}</td>
        <td>{{ $data['nohp'] }}</td>
        <td>{{ $data['foto'] }}</td>
        <td>
            <a href="#" class="btn btn-primary btn-sm">Edit</a>
            <a href="#" class="btn btn-danger btn-sm">Hapus</a>
        </td>
    </tr>
    @endforeach
</tbody>


</table>
    </div>
@endsection