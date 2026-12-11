<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    // Menampilkan halaman utama dan daftar pegawai
    public function index()
    {
        $employees = Pegawai::all();

        return view('home', ['employees' => $employees]);
    }

    // Menyimpan data pegawai baru
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'posisi' => 'required',
            'gaji' => 'required|numeric'
        ]);

        Pegawai::create([
            'nama' => $request->nama,
            'posisi' => $request->posisi,
            'gaji' => $request->gaji
        ]);

        return redirect('/')->with('status', 'Data berhasil ditambahkan');
    }

    // Menampilkan halaman tambah pegawai
    public function createView()
    {
        return view('create');
    }
}