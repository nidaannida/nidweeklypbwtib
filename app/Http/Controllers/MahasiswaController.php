<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $datas = Mahasiswa::all();

        return view('datamahasiswa', compact('datas'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }
}
