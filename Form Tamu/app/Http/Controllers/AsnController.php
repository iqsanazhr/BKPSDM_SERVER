<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterAsn;

class AsnController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->input('q');
        
        if (empty($q)) {
            return response()->json([]);
        }

        $asns = MasterAsn::where('nip', 'like', "%{$q}%")
            ->orWhere('nama', 'like', "%{$q}%")
            ->limit(10)
            ->get();

        return response()->json($asns);
    }
}
