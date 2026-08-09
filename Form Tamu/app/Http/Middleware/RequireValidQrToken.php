<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Helpers\QrTokenHelper;

class RequireValidQrToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->get('token') ?? $request->input('token');
        $interval = (int) ($request->get('int') ?? $request->get('interval') ?? $request->input('int') ?? $request->input('interval') ?? 300);
        $isSubmission = $request->isMethod('post');

        if (!QrTokenHelper::isValidToken($token, $interval, $isSubmission)) {
            if ($isSubmission) {
                return redirect()->route('form-tamu.index')
                    ->withInput()
                    ->with('error', 'Sesi QR Code sudah kadaluarsa. Silakan scan ulang QR Code terbaru pada layar resepsionis.');
            }
            return response()->view('form_tamu.expired');
        }

        return $next($request);
    }
}
