<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan data mahasiswa
    public function index()
    {
        $datas = Mahasiswa::all();

        return view('datamahasiswa', [
            'datas' => $datas,
            'title' => 'mahasiswa'
        ]);
    }

    // Menampilkan halaman tambah mahasiswa
    public function create()
    {
        return view('tambahmahasiswa', [
            'title' => 'mahasiswa'
        ]);
    }

    // Menyimpan data mahasiswa
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'email' => 'nullable|email',
            'no_hp' => 'nullable|string|max:20'
        ]);

        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'email' => $request->email,
            'no_hp' => $request->no_hp
        ]);

        return redirect('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    // Menampilkan halaman edit mahasiswa
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        return view('editmahasiswa', [
            'mahasiswa' => $mahasiswa,
            'title' => 'mahasiswa'
        ]);
    }

    // Memperbarui data mahasiswa
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'email' => 'nullable|email',
            'no_hp' => 'nullable|string|max:20'
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);

        $mahasiswa->update($request->only([
            'nama',
            'nim',
            'prodi',
            'email',
            'no_hp'
        ]));

        return redirect('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // Menghapus data mahasiswa
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $mahasiswa->delete();

        return redirect('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}
