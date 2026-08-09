<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\QrTokenHelper;
use App\Models\AppSetting;

class QrTamuController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->hasAnyRole(['Super Admin', 'Admin', 'Resepsionis'])) {
            abort(403, 'Akses ditolak. Layar QR Tamu hanya dapat diakses oleh Admin atau Resepsionis.');
        }

        $interval = (int) $request->get('interval', 300);
        if ($interval <= 0) {
            $interval = 300;
        }

        $token = QrTokenHelper::generateToken(null, $interval);
        $remainingSeconds = QrTokenHelper::getSecondsRemaining($interval);

        // Host IP Detection (Default to HTTP Host IP or Localhost port 8003)
        $host = $request->get('host', $request->getHost());
        $port = 8003;
        $baseUrl = "http://{$host}:{$port}";
        $fullQrUrl = "{$baseUrl}/?token={$token}&int={$interval}";

        $enableAutofill = AppSetting::getValue('enable_autofill_tamu', '1') === '1';
        $saveTamuAsn = AppSetting::getValue('save_tamu_asn', '1') === '1';
        $saveTamuUmum = AppSetting::getValue('save_tamu_umum', '1') === '1';

        return view('qr_tamu.index', compact('token', 'remainingSeconds', 'interval', 'host', 'port', 'baseUrl', 'fullQrUrl', 'enableAutofill', 'saveTamuAsn', 'saveTamuUmum'));
    }

    public function apiToken(Request $request)
    {
        $interval = (int) $request->get('interval', 300);
        if ($interval <= 0) {
            $interval = 300;
        }

        $token = QrTokenHelper::generateToken(null, $interval);
        $remainingSeconds = QrTokenHelper::getSecondsRemaining($interval);

        $host = $request->get('host', $request->getHost());
        $port = 8003;
        $baseUrl = "http://{$host}:{$port}";
        $fullQrUrl = "{$baseUrl}/?token={$token}&int={$interval}";

        return response()->json([
            'token' => $token,
            'interval' => $interval,
            'remaining_seconds' => $remainingSeconds,
            'url' => $fullQrUrl,
        ]);
    }

    public function toggleAutofill(Request $request)
    {
        if (!auth()->user()->hasAnyRole(['Super Admin', 'Admin', 'Resepsionis'])) {
            abort(403, 'Akses ditolak.');
        }

        $enable = $request->input('enable_autofill') === '1' ? '1' : '0';
        AppSetting::setValue('enable_autofill_tamu', $enable);

        $msg = $enable === '1'
            ? 'Fitur Isi Data dari Database di Form Tamu berhasil DIAKTIFKAN.'
            : 'Fitur Isi Data dari Database di Form Tamu berhasil DINONAKTIFKAN.';

        return redirect()->back()->with('success', $msg);
    }
}
