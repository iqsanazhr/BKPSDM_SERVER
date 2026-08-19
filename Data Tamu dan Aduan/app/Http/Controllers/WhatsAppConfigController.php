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

    public function pairingCode(Request $request)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak'], 403);
        }

        $request->validate([
            'phone_number' => 'required|string',
        ]);

        try {
            $baseUrl = rtrim(config('services.wa_bot.url', 'http://127.0.0.1:3000'), '/');
            $response = Http::timeout(15)->post("{$baseUrl}/pairing-code", [
                'phoneNumber' => $request->input('phone_number'),
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json([
                'status' => false,
                'error' => $response->json('error') ?? 'Gagal meminta kode pairing dari WhatsApp Bot'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'error' => 'Gagal menghubungi WhatsApp Bot microservice: ' . $e->getMessage()
            ], 500);
        }
    }

    public function logs(Request $request)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak'], 403);
        }

        try {
            $baseUrl = rtrim(config('services.wa_bot.url', 'http://127.0.0.1:3000'), '/');
            $since = $request->query('since');
            $url = $since ? "{$baseUrl}/logs?since={$since}" : "{$baseUrl}/logs";
            $response = Http::timeout(5)->get($url);
            if ($response->successful()) {
                return response()->json($response->json());
            }
            return response()->json(['status' => false, 'logs' => []]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'logs' => [], 'error' => $e->getMessage()]);
        }
    }

    public function clearLogs()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak'], 403);
        }

        try {
            $baseUrl = rtrim(config('services.wa_bot.url', 'http://127.0.0.1:3000'), '/');
            $response = Http::timeout(5)->post("{$baseUrl}/clear-logs");
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()]);
        }
    }

    public function execCommand(Request $request)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak'], 403);
        }

        $request->validate([
            'command' => 'required|string',
        ]);

        try {
            $baseUrl = rtrim(config('services.wa_bot.url', 'http://127.0.0.1:3000'), '/');
            $response = Http::timeout(10)->post("{$baseUrl}/exec-command", [
                'command' => $request->input('command'),
            ]);
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()]);
        }
    }
}

