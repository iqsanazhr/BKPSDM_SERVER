<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Bidang;

class BidangController extends Controller
{
    public function getPegawais(Bidang $bidang)
    {
        $pegawais = $bidang->pegawais()->get(['id', 'nama', 'jabatan']);
        return response()->json($pegawais);
    }
}
