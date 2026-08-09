<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use App\Models\SurveyAnswer;
use App\Models\SurveyService;
use App\Models\Tamu;

class SurveyController extends Controller
{
    public function index(Request $request)
    {
        $services = SurveyService::where('is_active', true)->orderBy('urutan', 'asc')->get();

        $selectedServiceId = $request->query('survey_service_id') ?? $request->query('service_id');
        
        // Default ke layanan SKM - PENGUSULAN PENETAPAN NIP ASN jika responden belum memilih
        if (!$selectedServiceId && $services->isNotEmpty()) {
            $nipService = $services->first(function($s) {
                return str_contains($s->nama_survei, 'NIP') || str_contains($s->jenis_layanan, 'NIP');
            });
            $selectedServiceId = $nipService ? $nipService->id : $services->first()->id;
        }

        if ($selectedServiceId) {
            $questions = SurveyQuestion::where('is_active', true)
                ->where(function($q) use ($selectedServiceId) {
                    $q->where('survey_service_id', $selectedServiceId)
                      ->orWhereNull('survey_service_id');
                })
                ->orderBy('urutan', 'asc')
                ->orderBy('id', 'asc')
                ->get();
        } else {
            $questions = SurveyQuestion::where('is_active', true)->orderBy('urutan', 'asc')->orderBy('id', 'asc')->get();
        }

        $selectedService = $selectedServiceId ? SurveyService::find($selectedServiceId) : null;
        
        // Coba pre-fill dari URL parameter kunjungan/tamu jika ada
        $tamu_id = $request->query('tamu_id');
        $tamu = $tamu_id ? Tamu::find($tamu_id) : null;
        
        return view('survey.index', compact('questions', 'services', 'selectedService', 'selectedServiceId', 'tamu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'survey_service_id' => 'required|exists:survey_services,id',
            'tanggal_layanan' => 'required|date',
            'pendidikan' => 'required|string',
            'usia' => 'required|numeric|min:1|max:120',
            'pekerjaan' => 'required|string',
            'disabilitas' => 'nullable',
            'answers' => 'required|array',
            'answers.*' => 'required',
            'saran_masukan' => 'required|string',
            'kepercayaan_pusat' => 'required|integer|min:1|max:10',
            'kepercayaan_daerah' => 'required|integer|min:1|max:10',
            'tamu_id' => 'nullable|exists:tamus,id',
            'nama' => 'required_without:tamu_id|nullable|string|max:255',
            'email' => 'required_without:tamu_id|nullable|email|max:255',
            'no_hp' => 'required_without:tamu_id|nullable|string|max:20',
            'instansi_opd' => 'required_without:tamu_id|nullable|string|max:255',
        ]);

        $tamu_id = $request->tamu_id;

        if (!$tamu_id) {
            $tamu = Tamu::create([
                'nama' => $request->nama,
                'email' => $request->email,
                'no_hp' => $request->no_hp ?? '-',
                'instansi_opd' => $request->instansi_opd,
                'nip' => null,
                'alamat' => '-',
            ]);
            $tamu_id = $tamu->id;
        }

        $disabilitasVal = is_array($request->disabilitas) ? implode(', ', $request->disabilitas) : $request->disabilitas;

        $response = SurveyResponse::create([
            'tamu_id' => $tamu_id,
            'survey_service_id' => $request->survey_service_id,
            'tanggal_layanan' => $request->tanggal_layanan,
            'pendidikan' => $request->pendidikan,
            'usia' => $request->usia,
            'pekerjaan' => $request->pekerjaan,
            'disabilitas' => $disabilitasVal ?: 'Tidak Ada',
            'kepercayaan_pusat' => $request->kepercayaan_pusat,
            'kepercayaan_daerah' => $request->kepercayaan_daerah,
            'saran_masukan' => $request->saran_masukan,
        ]);

        foreach ($request->answers as $question_id => $nilai) {
            SurveyAnswer::create([
                'survey_response_id' => $response->id,
                'survey_question_id' => $question_id,
                'nilai' => is_array($nilai) ? implode(', ', $nilai) : $nilai,
            ]);
        }

        return redirect()->route('survey.success')->with('success', 'Terima kasih atas partisipasi Anda!');
    }

    public function success()
    {
        return view('survey.success');
    }
}
