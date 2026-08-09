<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use App\Models\SurveyAnswer;
use App\Models\SurveyService;
use App\Models\AppSetting;
use Illuminate\Support\Facades\Response;

class SurveyAdminController extends Controller
{
    /**
     * Halaman Manajemen Pertanyaan & Format Jawaban serta Daftar Layanan SKM
     */
    public function index(Request $request)
    {
        $services = SurveyService::orderBy('urutan', 'asc')->get();

        $serviceId = $request->query('survey_service_id');
        $questionsQuery = SurveyQuestion::with('service');

        if ($serviceId) {
            if ($serviceId === 'global') {
                $questionsQuery->whereNull('survey_service_id');
            } else {
                $questionsQuery->where('survey_service_id', $serviceId);
            }
        }

        $questions = $questionsQuery->orderBy('urutan', 'asc')->orderBy('id', 'asc')->get();

        return view('survey_admin.index', compact('questions', 'services', 'serviceId'));
    }

    /**
     * Tambah Pertanyaan Baru & Format Jawabannya
     */
    public function storeQuestion(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
            'tipe' => 'required|string',
            'survey_service_id' => 'nullable|exists:survey_services,id',
            'opsi_jawaban_raw' => 'nullable|string',
        ]);

        $opsi = null;
        if ($request->tipe === 'choice' && !empty($request->opsi_jawaban_raw)) {
            $opsi = array_values(array_filter(array_map('trim', explode(',', $request->opsi_jawaban_raw))));
        }

        $maxUrutan = SurveyQuestion::max('urutan') ?? 0;

        SurveyQuestion::create([
            'pertanyaan' => $request->pertanyaan,
            'tipe' => $request->tipe,
            'survey_service_id' => $request->survey_service_id ?: null,
            'opsi_jawaban' => $opsi,
            'is_active' => true,
            'urutan' => $maxUrutan + 1,
        ]);

        return redirect()->back()->with('success', 'Pertanyaan & format jawaban berhasil ditambahkan.');
    }

    /**
     * Update Pertanyaan & Format Jawaban
     */
    public function updateQuestion(Request $request, SurveyQuestion $question)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
            'tipe' => 'required|string',
            'survey_service_id' => 'nullable|exists:survey_services,id',
            'opsi_jawaban_raw' => 'nullable|string',
        ]);

        $opsi = null;
        if ($request->tipe === 'choice' && !empty($request->opsi_jawaban_raw)) {
            $opsi = array_values(array_filter(array_map('trim', explode(',', $request->opsi_jawaban_raw))));
        }

        $question->update([
            'pertanyaan' => $request->pertanyaan,
            'tipe' => $request->tipe,
            'survey_service_id' => $request->survey_service_id ?: null,
            'opsi_jawaban' => $opsi,
        ]);

        return redirect()->back()->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    /**
     * Reorder Urutan Pertanyaan via Drag and Drop
     */
    public function reorderQuestions(Request $request)
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*.id' => 'required|exists:survey_questions,id',
            'orders.*.urutan' => 'required|integer',
        ]);

        foreach ($request->orders as $item) {
            SurveyQuestion::where('id', $item['id'])->update(['urutan' => $item['urutan']]);
        }

        return response()->json(['success' => true, 'message' => 'Urutan pertanyaan berhasil disimpan.']);
    }

    /**
     * Toggle Aktif/Nonaktif Pertanyaan
     */
    public function toggleQuestion(SurveyQuestion $question)
    {
        $question->update(['is_active' => !$question->is_active]);
        return redirect()->back()->with('success', 'Status pertanyaan berhasil diubah.');
    }

    /**
     * Hapus Pertanyaan
     */
    public function destroyQuestion(SurveyQuestion $question)
    {
        $question->delete();
        return redirect()->back()->with('success', 'Pertanyaan berhasil dihapus.');
    }

    /**
     * Toggle Status Layanan SKM (Aktif/Nonaktif)
     */
    public function toggleService(SurveyService $service)
    {
        $service->update(['is_active' => !$service->is_active]);
        return redirect()->back()->with('success', 'Status layanan ' . $service->jenis_layanan . ' berhasil diubah.');
    }

    /**
     * HALAMAN BARU: Rekap & Analisis Semua Jawaban Survei
     */
    public function responses(Request $request)
    {
        $query = SurveyResponse::with(['answers.question', 'tamu', 'service']);

        // Filter Layanan
        if ($request->filled('survey_service_id')) {
            $query->where('survey_service_id', $request->survey_service_id);
        }

        // Filter Pencarian (Nama Responden, Instansi, atau Saran)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('tamu', function ($tamuQ) use ($search) {
                    $tamuQ->where('nama', 'like', "%{$search}%")
                          ->orWhere('instansi_opd', 'like', "%{$search}%");
                })->orWhere('saran_masukan', 'like', "%{$search}%");
            });
        }

        // Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Hitung Statistik IKM (Indeks Kepuasan Masyarakat) PermenPAN-RB No. 14 Tahun 2017 (9 Unsur Utama)
        $responseIds = (clone $query)->pluck('id');
        $totalResponses = $responseIds->count();

        // 9 Unsur Utama PermenPAN-RB sesuai Sheet TOTAL IKM Excel (Urutan 1, 3, 5, 6, 7, 8, 9, 11, 10)
        $u9Urutan = [1, 3, 5, 6, 7, 8, 9, 11, 10];
        $nrrWeightedSum = 0;
        $validUnsurCount = 0;

        if ($totalResponses > 0) {
            foreach ($u9Urutan as $urutan) {
                $scores = SurveyAnswer::whereIn('survey_response_id', $responseIds)
                    ->whereHas('question', function ($q) use ($urutan) {
                        $q->where('urutan', $urutan);
                    })
                    ->pluck('nilai')
                    ->map(function ($val) {
                        $v = trim($val);
                        if (is_numeric($v)) return (float) $v;
                        return match ($v) {
                            'Sangat Setuju', 'Sangat Baik', 'Ya' => 4.0,
                            'Setuju', 'Baik' => 3.0,
                            'Kurang Setuju', 'Kurang Baik' => 2.0,
                            'Sangat Tidak Setuju', 'Tidak Baik', 'Tidak Setuju', 'Tidak' => 1.0,
                            default => 0.0,
                        };
                    })
                    ->filter(fn($v) => $v > 0);

                if ($scores->count() > 0) {
                    $avgForUnsur = $scores->avg();
                    $nrrWeightedSum += $avgForUnsur * 0.111;
                    $validUnsurCount++;
                }
            }

            // Fallback jika 9 unsur utama tidak ditemukan, hitung rata-rata per-urutan unik yang ada
            if ($validUnsurCount === 0) {
                $uniqueUrutans = SurveyQuestion::where('is_active', true)->pluck('urutan')->unique()->values();
                $weight = count($uniqueUrutans) > 0 ? (1.0 / count($uniqueUrutans)) : 0;

                foreach ($uniqueUrutans as $urutan) {
                    $scores = SurveyAnswer::whereIn('survey_response_id', $responseIds)
                        ->whereHas('question', function ($q) use ($urutan) {
                            $q->where('urutan', $urutan);
                        })
                        ->pluck('nilai')
                        ->map(function ($val) {
                            $v = trim($val);
                            if (is_numeric($v)) return (float) $v;
                            return match ($v) {
                                'Sangat Setuju', 'Sangat Baik', 'Ya' => 4.0,
                                'Setuju', 'Baik' => 3.0,
                                'Kurang Setuju', 'Kurang Baik' => 2.0,
                                'Sangat Tidak Setuju', 'Tidak Baik', 'Tidak Setuju', 'Tidak' => 1.0,
                                default => 0.0,
                            };
                        })
                        ->filter(fn($v) => $v > 0);

                    if ($scores->count() > 0) {
                        $nrrWeightedSum += $scores->avg() * $weight;
                    }
                }
            }
        }

        $avgScore = round($nrrWeightedSum, 2);
        // Rumus Resmi IKM PermenPAN-RB (Sheet Excel TOTAL IKM): NRR Tertimbang x 25
        $ikmScore = round($nrrWeightedSum * 25, 2);

        // Kategori Mutu Pelayanan (Interval PermenPAN-RB No. 14 Tahun 2017: 81.26 - 100)
        $ikmGrade = 'Belum Ada Data';
        if ($ikmScore >= 81.26) {
            $ikmGrade = 'A (Sangat Baik)';
        } elseif ($ikmScore >= 62.51) {
            $ikmGrade = 'B (Baik)';
        } elseif ($ikmScore >= 43.76) {
            $ikmGrade = 'C (Kurang Baik)';
        } elseif ($ikmScore > 0) {
            $ikmGrade = 'D (Tidak Baik)';
        }

        $questions = SurveyQuestion::orderBy('urutan', 'asc')->orderBy('id', 'asc')->get();
        $services = SurveyService::orderBy('urutan', 'asc')->get();
        $responses = $query->latest()->paginate(12)->withQueryString();

        $showIkm = AppSetting::getValue('show_ikm', '1') === '1';

        return view('survey_admin.responses', compact(
            'responses',
            'questions',
            'services',
            'totalResponses',
            'avgScore',
            'ikmScore',
            'ikmGrade',
            'showIkm'
        ));
    }

    /**
     * Toggle Tampilkan/Sembunyikan IKM di Web Survei Publik
     */
    public function toggleIkm()
    {
        $current = AppSetting::getValue('show_ikm', '1');
        $newValue = $current === '1' ? '0' : '1';
        AppSetting::setValue('show_ikm', $newValue);

        $status = $newValue === '1' ? 'ditampilkan' : 'disembunyikan';
        return redirect()->back()->with('success', 'Indeks Kepuasan Masyarakat (IKM) berhasil ' . $status . ' di halaman publik survei.');
    }

    /**
     * Toggle Featured Review
     */
    public function toggleFeatured(SurveyResponse $response)
    {
        if (!$response->is_featured) {
            SurveyResponse::where('is_featured', true)->update(['is_featured' => false]);
            $response->update(['is_featured' => true]);
            $msg = 'Respons berhasil dijadikan Featured Review di landing page.';
        } else {
            $response->update(['is_featured' => false]);
            $msg = 'Status Featured Review dicabut.';
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Hapus Respons Survei
     */
    public function destroyResponse(SurveyResponse $response)
    {
        $response->answers()->delete();
        $response->delete();

        return redirect()->back()->with('success', 'Jawaban survei berhasil dihapus.');
    }

    /**
     * Ekspor Rekap Jawaban Survei ke Excel Sesuai Format Template (format_import_survey.xlsx)
     */
    public function exportResponses(Request $request)
    {
        $query = SurveyResponse::with(['answers.question', 'tamu', 'service']);

        if ($request->filled('survey_service_id')) {
            $query->where('survey_service_id', $request->survey_service_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('tamu', function ($tamuQ) use ($search) {
                    $tamuQ->where('nama', 'like', "%{$search}%")
                          ->orWhere('instansi_opd', 'like', "%{$search}%");
                })->orWhere('saran_masukan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $responses = $query->latest()->get();

        // Path ke template format_import_survey.xlsx (Prioritaskan di folder laravel_temp)
        $templatePath = base_path('format_import_survey.xlsx');
        if (!file_exists($templatePath)) {
            $templatePath = storage_path('app/format_import_survey.xlsx');
        }
        if (!file_exists($templatePath)) {
            $templatePath = base_path('../format_import_survey.xlsx');
        }

        if (file_exists($templatePath)) {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $spreadsheet = $reader->load($templatePath);
        } else {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        }

        $sheet = $spreadsheet->getSheetByName('Template Data') ?? $spreadsheet->getActiveSheet();

        // Mapping kode sesuai Petunjuk Pengisian
        $pendidikanMap = [
            'Tidak Sekolah' => 1,
            'SD/Sederajat' => 2,
            'SMP/Sederajat' => 3,
            'SMA/Sederajat' => 4,
            'D1/D2/D3' => 5,
            'D4/S1' => 6,
            'S2' => 7,
            'S3' => 8,
        ];

        $pekerjaanMap = [
            'ASN (PNS/PPPK)' => 1,
            'TNI/POLRI' => 2,
            'SWASTA' => 3,
            'WIRASWASTA' => 4,
            'Ibu Rumah Tangga' => 5,
            'Pelajar/Mahasiswa' => 6,
            'Petani/Nelayan' => 7,
            'Pekerja Lepas/Freelance' => 8,
            'Pensiunan' => 9,
            'Tidak Bekerja' => 10,
            'Lain-lain' => 11,
        ];

        $disabilitasMap = [
            'Disabilitas Fisik' => 1,
            'Disabilitas Intelektual' => 2,
            'Disabilitas Mental' => 3,
            'Disabilitas Mentalan' => 3,
            'Disabilitas Sensorik' => 4,
            'Disabilitas Sensory' => 4,
        ];

        $rowNum = 7; // Data 1 dimulai dari baris 7 sesuai template excel baru
        foreach ($responses as $index => $res) {
            $tamu = $res->tamu;

            $pendidikanVal = $res->pendidikan;
            $pendidikanCode = $pendidikanMap[$pendidikanVal] ?? (is_numeric($pendidikanVal) ? (int)$pendidikanVal : '');

            $pekerjaanVal = $res->pekerjaan;
            $pekerjaanCode = $pekerjaanMap[$pekerjaanVal] ?? (is_numeric($pekerjaanVal) ? (int)$pekerjaanVal : '');

            $disabilitasCodeArr = [];
            if (!empty($res->disabilitas)) {
                $disArr = array_map('trim', explode(',', $res->disabilitas));
                foreach ($disArr as $d) {
                    if (isset($disabilitasMap[$d])) {
                        $disabilitasCodeArr[] = $disabilitasMap[$d];
                    } elseif (is_numeric($d)) {
                        $disabilitasCodeArr[] = (int)$d;
                    }
                }
            }
            $disabilitasCodeStr = !empty($disabilitasCodeArr) ? implode(',', array_unique($disabilitasCodeArr)) : '';

            // Answer map by urutan 1..16
            $answersByUrutan = [];
            foreach ($res->answers as $ans) {
                if ($ans->question) {
                    $answersByUrutan[$ans->question->urutan] = $ans->nilai;
                }
            }

            $sheet->setCellValue('A' . $rowNum, $index + 1);
            $sheet->setCellValue('B' . $rowNum, $tamu->nama ?? ($res->nama ?? 'Anonim'));
            $sheet->setCellValue('C' . $rowNum, $tamu->email ?? ($res->email ?? '-'));
            $sheet->setCellValue('D' . $rowNum, $tamu->no_hp ?? ($res->no_hp ?? '-'));
            $sheet->setCellValue('E' . $rowNum, $res->tanggal_layanan ? date('Y-m-d', strtotime($res->tanggal_layanan)) : date('Y-m-d'));
            $sheet->setCellValue('F' . $rowNum, $pendidikanCode);
            $sheet->setCellValue('G' . $rowNum, $res->usia ? (int)$res->usia : '');
            $sheet->setCellValue('H' . $rowNum, $pekerjaanCode);
            $sheet->setCellValue('I' . $rowNum, $disabilitasCodeStr);

            // 16 Pertanyaan Likert (Urutan 1 s/d 16 -> Kolom J s/d Y)
            $colAscii = ord('J');
            for ($u = 1; $u <= 16; $u++) {
                $colLetter = chr($colAscii++);
                $val = $answersByUrutan[$u] ?? '';
                $sheet->setCellValue($colLetter . $rowNum, is_numeric($val) ? (int)$val : $val);
            }

            // Penutup (Z, AA, AB)
            $sheet->setCellValue('Z' . $rowNum, $res->saran_masukan ?? '');
            $sheet->setCellValue('AA' . $rowNum, $res->kepercayaan_pusat ? (int)$res->kepercayaan_pusat : '');
            $sheet->setCellValue('AB' . $rowNum, $res->kepercayaan_daerah ? (int)$res->kepercayaan_daerah : '');

            $rowNum++;
        }

        // Hapus sheet selain Sheet 1 (Template Data) agar hasil ekspor hanya berisi 1 sheet
        while ($spreadsheet->getSheetCount() > 1) {
            $spreadsheet->removeSheetByIndex(1);
        }

        $filename = 'rekap_jawaban_survei_skm_' . date('Y-m-d_H-i') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
