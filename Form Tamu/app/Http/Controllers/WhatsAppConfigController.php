<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WhatsAppConfigController extends Controller
{
    public function index()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Akses ditolak. Halaman ini khusus Super Admin.');
        }

        return view('whatsapp.config');
    }

    public function status()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            return response()->json(['status' => 'forbidden'], 403);
        }

        try {
            // Mengambil status dari server Node.js lokal
            $response = Http::timeout(3)->get('http://127.0.0.1:3000/status');
            if ($response->successful()) {
                return response()->json($response->json());
            }
            return response()->json(['status' => 'server_mati']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'server_mati']);
        }
    }

    public function restart()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            return response()->json(['status' => 'forbidden'], 403);
        }

        try {
            $response = Http::timeout(5)->post('http://127.0.0.1:3000/restart');
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Server bot tidak merespon']);
        }
    }
}
