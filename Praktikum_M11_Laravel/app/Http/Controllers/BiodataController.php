<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;

class BiodataController extends Controller
{
    public function index()
    {
        return view('biodata.form');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|max:20',
        ]);

        $biodata = new Biodata();

        $biodata->simpan(
            $request->nama,
            $request->nim
        );

        return redirect()->route('biodata.hasil');
    }

    public function hasil()
    {
        if (!session()->has('nama') || !session()->has('nim')) {
            return redirect()->route('biodata.index');
        }

        $biodata = new Biodata();

        $data = $biodata->ambil();

        return view('biodata.hasil', $data);
    }
}
