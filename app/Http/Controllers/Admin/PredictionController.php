<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prediction;
use App\Models\StudentProfile;
use App\Services\PredictionService;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function __construct(private PredictionService $predictionService) {}

    // ─── Show predictions dashboard ───────────────────────────────────────────
    public function index()
    {
        $apiStatus = $this->predictionService->getStatus();

        // ─── Eager load cgpaRecords so current_cgpa attribute works ───────────
        $predictions = Prediction::with([
                'student.user',
                'student.programme',
                'student.cgpaRecords',
            ])
            ->latest()
            ->paginate(20);

        $counts = [
            'total'  => Prediction::count(),
            'high'   => Prediction::where('risk_level', 'high')->count(),
            'medium' => Prediction::where('risk_level', 'medium')->count(),
            'low'    => Prediction::where('risk_level', 'low')->count(),
        ];

        $modelResults = $this->predictionService->getResults();

        return view('admin.predictions.index', compact(
            'apiStatus', 'predictions', 'counts', 'modelResults'
        ));
    }

    // ─── Individual student prediction detail ─────────────────────────────────
    public function show(int $studentId)
    {
        $student = StudentProfile::with([
                'user',
                'programme',
                'cgpaRecords',
            ])->findOrFail($studentId);

        $prediction  = $student->latestPrediction;
        $cgpaHistory = $student->cgpaRecords()
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();

        return view('admin.predictions.show', compact(
            'student', 'prediction', 'cgpaHistory'
        ));
    }

    // ─── Run batch prediction for all students ────────────────────────────────
    public function runBatch(Request $request)
    {
        if (!$this->predictionService->isReady()) {
            return back()->with('error',
                'Python API is not running. Start it with: python -m main'
            );
        }

        $result = $this->predictionService->predictBatch();

        if (empty($result['predictions'])) {
            return back()->with('error',
                'Batch prediction failed. Check the Python API logs.'
            );
        }

        $stored = 0;
        foreach ($result['predictions'] as $pred) {
            $student = StudentProfile::find($pred['student_id']);
            if (!$student) continue;

            Prediction::updateOrCreate(
                [
                    'student_id'                  => $pred['student_id'],
                    'predicted_for_academic_year' => $pred['predicted_for_academic_year'],
                    'predicted_for_semester'      => $pred['predicted_for_semester'],
                ],
                [
                    'predicted_for_level'    => $pred['predicted_for_level'],
                    'predicted_gpa'          => $pred['predicted_gpa'],
                    'risk_level'             => $pred['risk_level'],
                    'confidence_score'       => $pred['confidence_score'],
                    'traffic_light'          => $pred['traffic_light'],
                    'student_message'        => $pred['student_message'],
                    'model_used'             => $pred['model_used'],
                    'semesters_of_data_used' => $pred['semesters_of_data_used'],
                ]
            );
            $stored++;
        }

        return back()->with('success',
            "Predictions generated for {$stored} students using {$result['predictions'][0]['model_used']}."
        );
    }

    // ─── Run prediction for a single student ─────────────────────────────────
    public function predictOne(StudentProfile $student)
    {
        if (!$this->predictionService->isReady()) {
            return back()->with('error',
                'Python API is not running. Start it with: python -m main'
            );
        }

        $pred = $this->predictionService->predictStudent($student->id);

        if (!$pred) {
            return back()->with('error',
                "Could not generate prediction for {$student->user->name}."
            );
        }

        Prediction::updateOrCreate(
            [
                'student_id'                  => $pred['student_id'],
                'predicted_for_academic_year' => $pred['predicted_for_academic_year'],
                'predicted_for_semester'      => $pred['predicted_for_semester'],
            ],
            [
                'predicted_for_level'    => $pred['predicted_for_level'],
                'predicted_gpa'          => $pred['predicted_gpa'],
                'risk_level'             => $pred['risk_level'],
                'confidence_score'       => $pred['confidence_score'],
                'traffic_light'          => $pred['traffic_light'],
                'student_message'        => $pred['student_message'],
                'model_used'             => $pred['model_used'],
                'semesters_of_data_used' => $pred['semesters_of_data_used'],
            ]
        );

        return back()->with('success',
            "Prediction generated for {$student->user->name}: " .
            strtoupper($pred['risk_level']) . " risk ({$pred['predicted_gpa']} GPA)"
        );
    }
}
