<?php

namespace App\Models;

class Biodata
{
    public function simpan($nama, $nim)
    {
        session()->put('nama', $nama);
        session()->put('nim', $nim);
    }

    public function ambil()
    {
        return [
            'nama' => session()->get('nama'),
            'nim' => session()->get('nim'),
        ];
    }
}
