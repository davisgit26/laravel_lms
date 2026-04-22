<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SemesterRecord;
use App\Models\CgpaRecord;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $student = $user->studentProfile;

        if (!$student) {
            abort(404, 'Student profile not found.');
        }

        // ─── Load programme info ──────────────────────────────────────────
        $student->load('programme');

        // ─── All CGPA records ordered chronologically ─────────────────────
        $cgpaRecords = CgpaRecord::where('student_id', $student->id)
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();

        // ─── Latest CGPA record ───────────────────────────────────────────
        $latestCgpa = $cgpaRecords->last();

        // ─── Previous CGPA record (for trend) ────────────────────────────
        $previousCgpa = $cgpaRecords->count() > 1
            ? $cgpaRecords->nth(1)->last()
            : null;

        $cgpaChange = null;
        if ($latestCgpa && $previousCgpa) {
            $cgpaChange = round(
                (float)$latestCgpa->cumulative_gpa - (float)$previousCgpa->cumulative_gpa,
                2
            );
        }

        // ─── GPA trend data for chart ─────────────────────────────────────
        $gpaTrend = $cgpaRecords->map(fn($r) => [
            'label' => 'Sem ' . $r->semester . ' ' . $r->academic_year,
            'sgpa'  => (float) $r->semester_gpa,
            'cgpa'  => (float) $r->cumulative_gpa,
        ])->values();

        // ─── Current semester grade records ───────────────────────────────
        $currentGrades = collect();
        if ($latestCgpa) {
            $currentGrades = SemesterRecord::where('student_id', $student->id)
                ->where('academic_year', $latestCgpa->academic_year)
                ->where('semester', $latestCgpa->semester)
                ->with('course')
                ->get();
        }

        // ─── Full semester history ────────────────────────────────────────
        $semesterHistory = $cgpaRecords;

        // ─── Alerts ───────────────────────────────────────────────────────
        $recentAlerts = $student->alerts()->latest()->take(5)->get();
        $unreadCount  = $student->alerts()->where('is_read', false)->count();

        // ─── Recommendations ──────────────────────────────────────────────
        $recommendations = $student->recommendations()
            ->where('status', 'pending')
            ->latest()
            ->take(3)
            ->get();

        // ─── Prediction (traffic light) ───────────────────────────────────
        $prediction = $student->predictions()
            ->latest()
            ->first();

        return view('student.dashboard', compact(
            'user',
            'student',
            'latestCgpa',
            'previousCgpa',
            'cgpaChange',
            'gpaTrend',
            'currentGrades',
            'semesterHistory',
            'recentAlerts',
            'unreadCount',
            'recommendations',
            'prediction'
        ));
    }
}
