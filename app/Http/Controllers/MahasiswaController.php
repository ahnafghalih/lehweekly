<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
{
    $datas = Mahasiswa::all();

    return view('datamahasiswa', compact('datas'));
}
    public function create()
    {
        return view('mahasiswa_create');
    }
}
