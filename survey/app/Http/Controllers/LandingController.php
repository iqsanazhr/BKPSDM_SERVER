<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use App\Models\SurveyAnswer;
use Illuminate\Support\Facades\DB;
use App\Models\AppSetting;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $tamu_id = $request->query('tamu_id');
        $selectedYear = $request->query('tahun', date('Y'));

        // 1. Ambil seluruh pertanyaan aktif
        $activeQuestions = SurveyQuestion::where('is_active', true)->orderBy('urutan', 'asc')->get();
        $N = $activeQuestions->count();

        // 2. Ambil seluruh respons survei untuk tahun terpilih
        $responsesQuery = SurveyResponse::where(function ($q) use ($selectedYear) {
            $q->whereYear('tanggal_layanan', $selectedYear)
              ->orWhereYear('created_at', $selectedYear);
        });
        $totalResponses = $responsesQuery->count();

        // Jika belum ada data respons untuk tahun ini, fallback ke seluruh data yang ada
        if ($totalResponses === 0) {
            $responsesQuery = SurveyResponse::query();
            $totalResponses = $responsesQuery->count();
        }

        $responseIds = $responsesQuery->pluck('id');

        // 3. Kalkulasi Nilai NRR Tertimbang 9 Unsur Utama PermenPAN-RB (Sheet TOTAL IKM Excel)
        $u9Urutan = [1, 3, 5, 6, 7, 8, 9, 11, 10];
        $nrrTertimbang = 0;
        $validUnsurCount = 0;

        if ($totalResponses > 0) {
            foreach ($u9Urutan as $urutan) {
                $scores = SurveyAnswer::whereIn('survey_response_id', $responseIds)
                    ->whereHas('question', function ($q) use ($urutan) {
                        $q->where('urutan', $urutan);
                    })
                    ->get()
                    ->map(function ($ans) {
                        $val = trim($ans->nilai);
                        if (is_numeric($val)) return (float) $val;
                        return match ($val) {
                            'Sangat Setuju', 'Sangat Baik', 'Ya' => 4.0,
                            'Setuju', 'Baik' => 3.0,
                            'Kurang Setuju', 'Kurang Baik' => 2.0,
                            'Sangat Tidak Setuju', 'Tidak Baik', 'Tidak Setuju', 'Tidak' => 1.0,
                            default => 0.0,
                        };
                    })
                    ->filter(fn($v) => $v > 0);

                if ($scores->count() > 0) {
                    $nrrTertimbang += $scores->avg() * 0.111;
                    $validUnsurCount++;
                }
            }

            if ($validUnsurCount === 0) {
                $uniqueUrutans = SurveyQuestion::where('is_active', true)->pluck('urutan')->unique()->values();
                $weight = count($uniqueUrutans) > 0 ? (1.0 / count($uniqueUrutans)) : 0;
                foreach ($uniqueUrutans as $urutan) {
                    $scores = SurveyAnswer::whereIn('survey_response_id', $responseIds)
                        ->whereHas('question', function ($q) use ($urutan) {
                            $q->where('urutan', $urutan);
                        })
                        ->get()
                        ->map(function ($ans) {
                            $val = trim($ans->nilai);
                            if (is_numeric($val)) return (float) $val;
                            return match ($val) {
                                'Sangat Setuju', 'Sangat Baik', 'Ya' => 4.0,
                                'Setuju', 'Baik' => 3.0,
                                'Kurang Setuju', 'Kurang Baik' => 2.0,
                                'Sangat Tidak Setuju', 'Tidak Baik', 'Tidak Setuju', 'Tidak' => 1.0,
                                default => 0.0,
                            };
                        })
                        ->filter(fn($v) => $v > 0);
                    if ($scores->count() > 0) {
                        $nrrTertimbang += $scores->avg() * $weight;
                    }
                }
            }
        }

        $averageRating = round($nrrTertimbang, 2); // Skala 1 - 4
        // Rumus Resmi IKM PermenPAN-RB (Sheet Excel TOTAL IKM): NRR x 25
        $ikmScore = $nrrTertimbang > 0 ? round($nrrTertimbang * 25, 2) : 0;

        // Kategori Mutu Pelayanan (PermenPAN-RB 14/2017: 81.26 - 100)
        if ($ikmScore >= 81.26) {
            $ikmGrade = 'A (Sangat Baik)';
            $ikmLabel = 'Sangat Baik';
        } elseif ($ikmScore >= 62.51) {
            $ikmGrade = 'B (Baik)';
            $ikmLabel = 'Baik';
        } elseif ($ikmScore >= 43.76) {
            $ikmGrade = 'C (Kurang Baik)';
            $ikmLabel = 'Kurang Baik';
        } else {
            $ikmGrade = 'D (Tidak Baik)';
            $ikmLabel = 'Tidak Baik';
        }

        // 4. Kalkulasi Distribusi Kategori Per Responden (Donut Chart)
        $kategoriCount = ['Sangat Baik' => 0, 'Baik' => 0, 'Kurang Baik' => 0, 'Tidak Baik' => 0];

        $allResponses = $responsesQuery->with('answers')->get();
        foreach ($allResponses as $resp) {
            $scores = [];
            foreach ($resp->answers as $ans) {
                $val = trim($ans->nilai);
                if (is_numeric($val)) {
                    $scores[] = (float) $val;
                } else {
                    $s = match ($val) {
                        'Sangat Setuju', 'Sangat Baik', 'Ya' => 4.0,
                        'Setuju', 'Baik' => 3.0,
                        'Kurang Setuju', 'Kurang Baik' => 2.0,
                        'Sangat Tidak Setuju', 'Tidak Baik', 'Tidak Setuju', 'Tidak' => 1.0,
                        default => 0.0,
                    };
                    if ($s > 0) $scores[] = $s;
                }
            }
            $userAvg = count($scores) > 0 ? ((array_sum($scores) / count($scores)) / 4.0) * 100 : 0;
            if ($userAvg >= 88.31) {
                $kategoriCount['Sangat Baik']++;
            } elseif ($userAvg >= 76.61) {
                $kategoriCount['Baik']++;
            } elseif ($userAvg >= 65.00) {
                $kategoriCount['Kurang Baik']++;
            } else {
                $kategoriCount['Tidak Baik']++;
            }
        }

        $denom = max(1, $totalResponses);
        $kategoriPercent = [
            'Sangat Baik' => round(($kategoriCount['Sangat Baik'] / $denom) * 100, 1),
            'Baik' => round(($kategoriCount['Baik'] / $denom) * 100, 1),
            'Kurang Baik' => round(($kategoriCount['Kurang Baik'] / $denom) * 100, 1),
            'Tidak Baik' => round(($kategoriCount['Tidak Baik'] / $denom) * 100, 1),
        ];

        // 5. Tren IKM Per Trimester (Trimester I, II, III, IV)
        $trimesterData = [];
        $trimesters = [
            'Trimester I (Jan - Mar)' => [1, 2, 3],
            'Trimester II (Apr - Jun)' => [4, 5, 6],
            'Trimester III (Jul - Sep)' => [7, 8, 9],
            'Trimester IV (Okt - Des)' => [10, 11, 12],
        ];

        foreach ($trimesters as $label => $months) {
            $triResponses = SurveyResponse::where(function ($q) use ($selectedYear) {
                    $q->whereYear('tanggal_layanan', $selectedYear)
                      ->orWhereYear('created_at', $selectedYear);
                })
                ->where(function ($q) use ($months) {
                    $q->whereIn(DB::raw('MONTH(tanggal_layanan)'), $months)
                      ->orWhereIn(DB::raw('MONTH(created_at)'), $months);
                })
                ->pluck('id');

            if ($triResponses->count() > 0) {
                $triAnswers = SurveyAnswer::whereIn('survey_response_id', $triResponses)
                    ->pluck('nilai')
                    ->map(function ($v) {
                        $vStr = trim($v);
                        if (is_numeric($vStr)) return (float) $vStr;
                        return match ($vStr) {
                            'Sangat Setuju', 'Sangat Baik', 'Ya' => 4.0,
                            'Setuju', 'Baik' => 3.0,
                            'Kurang Setuju', 'Kurang Baik' => 2.0,
                            'Sangat Tidak Setuju', 'Tidak Baik', 'Tidak Setuju', 'Tidak' => 1.0,
                            default => null,
                        };
                    })
                    ->filter(fn($v) => !is_null($v) && $v > 0);

                $triAvg = $triAnswers->count() > 0 ? round($triAnswers->avg(), 2) : 0;
                $triPercent = round(($triAvg / 4.0) * 100, 1);
            } else {
                $triAvg = 0;
                $triPercent = 0;
            }

            $trimesterData[] = [
                'label' => $label,
                'avg' => $triAvg,
                'percent' => $triPercent,
            ];
        }

        // 6. Featured Review
        $featuredReview = SurveyResponse::with(['tamu', 'answers.question'])
            ->where('is_featured', true)
            ->inRandomOrder()
            ->first();

        $showIkm = AppSetting::getValue('show_ikm', '1') === '1';

        return view('survey.landing', compact(
            'totalResponses',
            'averageRating',
            'ikmScore',
            'ikmGrade',
            'ikmLabel',
            'kategoriPercent',
            'trimesterData',
            'featuredReview',
            'tamu_id',
            'selectedYear',
            'N',
            'showIkm'
        ));
    }
}
