<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prediction;
use App\Services\PredictionService;

class AnalyticsController extends Controller
{
    public function __construct(private PredictionService $predictionService) {}

    public function index()
    {
        $totalPredictions = Prediction::count();
        $highRisk         = Prediction::where('risk_level', 'high')->count();
        $mediumRisk       = Prediction::where('risk_level', 'medium')->count();
        $lowRisk          = Prediction::where('risk_level', 'low')->count();

        // ─── High risk students — eager load cgpaRecords for current_cgpa ──
        $highRiskStudents = Prediction::with([
                'student.user',
                'student.programme',
                'student.cgpaRecords',  // needed for current_cgpa computed attribute
            ])
            ->where('risk_level', 'high')
            ->orderBy('predicted_gpa', 'asc')
            ->get();

        // Model results from Python API
        $modelResults = $this->predictionService->getResults();

        return view('admin.analytics.index', compact(
            'totalPredictions', 'highRisk', 'mediumRisk', 'lowRisk',
            'highRiskStudents', 'modelResults'
        ));
    }
}
