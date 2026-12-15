@extends('layouts.main')

@section('content')

<div class="container mt-4">

    <h3 class="mb-3">Data Mahasiswa</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <a href="/mahasiswa/tambah" class="btn btn-success">
            + Tambah Mahasiswa
        </a>
    </div>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Email</th>
                <th>Nomor HP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($datas as $data)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $data->nama }}</td>
                <td>{{ $data->nim }}</td>
                <td>{{ $data->prodi }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->no_hp }}</td>
                <td>
                    <a href="/mahasiswa/edit/{{ $data->id }}"
                       class="btn btn-primary btn-sm">
                        Edit
                    </a>

                    <form action="/mahasiswa/{{ $data->id }}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">
                    Belum ada data mahasiswa.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
