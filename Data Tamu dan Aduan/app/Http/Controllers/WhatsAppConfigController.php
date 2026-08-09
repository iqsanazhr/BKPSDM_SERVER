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
            $baseUrl = rtrim(config('services.wa_bot.url', 'http://127.0.0.1:3000'), '/');
            $response = Http::timeout(6)->retry(2, 300)->get("{$baseUrl}/status");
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
            $baseUrl = rtrim(config('services.wa_bot.url', 'http://127.0.0.1:3000'), '/');
            $response = Http::timeout(8)->post("{$baseUrl}/restart");
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Server bot tidak merespon']);
        }
    }
}
