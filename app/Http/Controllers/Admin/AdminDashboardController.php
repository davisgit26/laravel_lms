<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\LecturerProfile;
use App\Models\CgpaRecord;
use App\Models\Alert;
use App\Models\Prediction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ─── Headline counts ──────────────────────────────────────────────
        $totalStudents   = StudentProfile::where('status', 'active')->count();
        $totalLecturers  = LecturerProfile::count();
        $totalWithdrawn  = StudentProfile::where('status', 'withdrawn')->count();
        $totalGraduated  = StudentProfile::where('status', 'graduated')->count();

        // ─── Average CGPA across all students ────────────────────────────
        // Use the latest CGPA record per student
        $avgCgpa = DB::table('cgpa_records as c1')
            ->whereRaw('c1.id = (
                SELECT id FROM cgpa_records c2
                WHERE c2.student_id = c1.student_id
                ORDER BY academic_year DESC, semester DESC
                LIMIT 1
            )')
            ->avg('cumulative_gpa');
        $avgCgpa = round($avgCgpa ?? 0, 2);

        // ─── At-risk students (CGPA < 2.0) ───────────────────────────────
        // Derived from latest CGPA record per student — no predictions yet
        $latestCgpaPerStudent = DB::table('cgpa_records as c1')
            ->select('c1.student_id', 'c1.cumulative_gpa', 'c1.academic_standing')
            ->whereRaw('c1.id = (
                SELECT id FROM cgpa_records c2
                WHERE c2.student_id = c1.student_id
                ORDER BY academic_year DESC, semester DESC
                LIMIT 1
            )')
            ->get();

        $highRisk   = $latestCgpaPerStudent->where('cumulative_gpa', '<', 1.5)->count();
        $mediumRisk = $latestCgpaPerStudent->whereBetween('cumulative_gpa', [1.5, 2.49])->count();
        $lowRisk    = $latestCgpaPerStudent->where('cumulative_gpa', '>=', 2.5)->count();
        $atRiskCount = $highRisk + $mediumRisk;

        // ─── GPA trend — average CGPA per semester across all students ────
        $gpaTrend = DB::table('cgpa_records')
            ->select(
                'academic_year',
                'semester',
                DB::raw('ROUND(AVG(cumulative_gpa), 2) as avg_cgpa'),
                DB::raw('COUNT(DISTINCT student_id) as student_count')
            )
            ->groupBy('academic_year', 'semester')
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get()
            ->map(fn($r) => [
                'label'   => 'Sem ' . $r->semester . ' ' . $r->academic_year,
                'avg_cgpa'=> (float) $r->avg_cgpa,
            ])
            ->values();

        // ─── At-risk student list for the table ───────────────────────────
        $atRiskStudents = DB::table('cgpa_records as c1')
            ->join('student_profiles as sp', 'c1.student_id', '=', 'sp.id')
            ->join('users as u', 'sp.user_id', '=', 'u.id')
            ->join('programmes as p', 'sp.programme_id', '=', 'p.id')
            ->select(
                'u.name',
                'sp.index_number',
                'sp.current_level',
                'c1.cumulative_gpa',
                'c1.academic_standing',
                'p.name as programme_name',
                'p.degree_type'
            )
            ->whereRaw('c1.id = (
                SELECT id FROM cgpa_records c2
                WHERE c2.student_id = c1.student_id
                ORDER BY academic_year DESC, semester DESC
                LIMIT 1
            )')
            ->where('c1.cumulative_gpa', '<', 2.0)
            ->orderBy('c1.cumulative_gpa', 'asc')
            ->limit(8)
            ->get();

        // ─── GPA distribution buckets ─────────────────────────────────────
        $gpaDistribution = [
            'first_class'         => $latestCgpaPerStudent->where('cumulative_gpa', '>=', 3.5)->count(),
            'second_upper'        => $latestCgpaPerStudent->whereBetween('cumulative_gpa', [3.0, 3.49])->count(),
            'second_lower'        => $latestCgpaPerStudent->whereBetween('cumulative_gpa', [2.5, 2.99])->count(),
            'pass'                => $latestCgpaPerStudent->whereBetween('cumulative_gpa', [2.0, 2.49])->count(),
            'probation'           => $latestCgpaPerStudent->whereBetween('cumulative_gpa', [1.5, 1.99])->count(),
            'dismissal_warning'   => $latestCgpaPerStudent->where('cumulative_gpa', '<', 1.5)->count(),
        ];

        // ─── Recent alerts ────────────────────────────────────────────────
        $recentAlerts = Alert::with(['student.user', 'student.programme'])
            ->latest()
            ->take(6)
            ->get();

        // ─── Academic standing summary ────────────────────────────────────
        $standingSummary = $latestCgpaPerStudent
            ->groupBy('academic_standing')
            ->map(fn($group) => $group->count())
            ->sortDesc();

        return view('admin.dashboard', compact(
            'user',
            'totalStudents',
            'totalLecturers',
            'totalWithdrawn',
            'totalGraduated',
            'avgCgpa',
            'atRiskCount',
            'highRisk',
            'mediumRisk',
            'lowRisk',
            'gpaTrend',
            'atRiskStudents',
            'gpaDistribution',
            'recentAlerts',
            'standingSummary'
        ));
    }
}
