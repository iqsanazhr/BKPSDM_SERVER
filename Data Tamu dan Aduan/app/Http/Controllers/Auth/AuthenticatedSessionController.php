<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Kirim Kode OTP via WhatsApp.
     */
    public function sendWaOtp(Request $request)
    {
        $request->validate([
            'no_hp' => 'required|string',
        ]);

        $rawPhone = preg_replace('/[^0-9]/', '', $request->input('no_hp'));
        if (str_starts_with($rawPhone, '0')) {
            $format08 = $rawPhone;
            $format62 = '62' . substr($rawPhone, 1);
        } elseif (str_starts_with($rawPhone, '62')) {
            $format62 = $rawPhone;
            $format08 = '0' . substr($rawPhone, 2);
        } else {
            $format08 = '0' . $rawPhone;
            $format62 = '62' . $rawPhone;
        }

        $user = \App\Models\User::where('no_hp', $format08)
            ->orWhere('no_hp', $format62)
            ->orWhere('wa_id', $format62)
            ->orWhere('wa_id', $format08)
            ->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Nomor WhatsApp tidak terdaftar dalam sistem.'
            ], 404);
        }

        $otp = sprintf('%06d', mt_rand(100000, 999999));
        $cacheKey = "wa_otp_{$format62}";
        \Illuminate\Support\Facades\Cache::put($cacheKey, [
            'otp' => $otp,
            'user_id' => $user->id,
        ], now()->addMinutes(5));

        // Kirim pesan OTP via WA Bot
        $message = "🔐 *KODE OTP LOGIN*\n\nHalo *{$user->name}*,\nKode OTP login Anda adalah: *{$otp}*\n\nKode ini berlaku selama 5 menit. Jangan bagikan kode ini kepada siapapun.";

        
        $sent = $this->sendWaMessage($format62, $message);

        return response()->json([
            'status' => true,
            'message' => 'Kode OTP berhasil dikirim ke WhatsApp Anda (' . substr($format08, 0, 4) . '****' . substr($format08, -3) . ').',
            'phone' => $format62
        ]);
    }

    /**
     * Verifikasi Kode OTP & Autentikasi User.
     */
    public function loginWaOtp(Request $request)
    {
        $request->validate([
            'no_hp' => 'required|string',
            'otp' => 'required|string|size:6',
        ]);

        $rawPhone = preg_replace('/[^0-9]/', '', $request->input('no_hp'));
        if (str_starts_with($rawPhone, '0')) {
            $format62 = '62' . substr($rawPhone, 1);
        } else {
            $format62 = $rawPhone;
        }

        $cacheKey = "wa_otp_{$format62}";
        $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);

        if (!$cached || $cached['otp'] !== $request->input('otp')) {
            return response()->json([
                'status' => false,
                'message' => 'Kode OTP tidak valid atau telah kadaluwarsa.'
            ], 422);
        }

        $user = \App\Models\User::find($cached['user_id']);
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User tidak ditemukan.'
            ], 404);
        }

        // Hapus cache OTP & Login
        \Illuminate\Support\Facades\Cache::forget($cacheKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil!',
            'redirect' => route('dashboard')
        ]);
    }

    /**
     * Helper kirim pesan WhatsApp
     */
    private function sendWaMessage($target, $message)
    {
        $botUrl = config('services.wa_bot.url') ?: env('WA_BOT_URL', 'http://127.0.0.1:3000');

        if ($botUrl) {
            try {
                $endpoint = rtrim($botUrl, '/') . '/send';
                $response = \Illuminate\Support\Facades\Http::timeout(8)->post($endpoint, [
                    'target' => $target,
                    'message' => $message,
                ]);

                if ($response->successful()) {
                    return true;
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Gagal kirim WA OTP via bot microservice: " . $e->getMessage());
            }
        }

        // Fallback Fonnte
        $apiUrl = env('WA_API_URL', 'https://api.fonnte.com/send');
        $apiToken = env('WA_API_TOKEN', 'dummy-token');

        try {
            \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => $apiToken
            ])->post($apiUrl, [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62',
            ]);
            return true;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Gagal kirim WA OTP via Fonnte: " . $e->getMessage());
        }

        return false;
    }
}

