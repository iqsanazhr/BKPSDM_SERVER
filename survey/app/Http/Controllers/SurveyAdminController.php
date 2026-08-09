<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;

class SurveyAdminController extends Controller
{
    public function index()
    {
        $questions = SurveyQuestion::all();
        $responses = SurveyResponse::with('answers', 'tamu')->latest()->paginate(10);
        return view('survey_admin.index', compact('questions', 'responses'));
    }

    public function storeQuestion(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
            'tipe' => 'required|in:rating,text',
        ]);

        SurveyQuestion::create([
            'pertanyaan' => $request->pertanyaan,
            'tipe' => $request->tipe,
            'is_active' => true,
        ]);

        return redirect()->route('survey_admin.index')->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function toggleQuestion(SurveyQuestion $question)
    {
        $question->update(['is_active' => !$question->is_active]);
        return redirect()->route('survey_admin.index')->with('success', 'Status pertanyaan berhasil diubah.');
    }

    public function destroyQuestion(SurveyQuestion $question)
    {
        $question->delete();
        return redirect()->route('survey_admin.index')->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
