@extends('layouts.main')

@section('content')

<div class="container mt-4">

    <h3>Tambah Data Mahasiswa</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/mahasiswa" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama" class="form-control"
                   value="{{ old('nama') }}" required>
        </div>

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control"
                   value="{{ old('nim') }}" required>
        </div>

        <div class="mb-3">
            <label>Program Studi</label>
            <input type="text" name="prodi" class="form-control"
                   value="{{ old('prodi') }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label>Nomor HP</label>
            <input type="text" name="no_hp" class="form-control"
                   value="{{ old('no_hp') }}">
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="/mahasiswa" class="btn btn-secondary">
            Kembali
        </a>
    </form>

</div>

@endsection
