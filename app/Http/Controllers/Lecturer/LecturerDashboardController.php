<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\CourseAssignment;
use App\Models\Enrollment;
use App\Models\CgpaRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LecturerDashboardController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $lecturer = $user->lecturerProfile;

        if (!$lecturer) {
            abort(404, 'Lecturer profile not found.');
        }

        // ─── Courses assigned to this lecturer ────────────────────────────
        $courseAssignments = CourseAssignment::where('lecturer_id', $lecturer->id)
            ->where('is_active', true)
            ->with('course.department')
            ->orderBy('academic_year', 'desc')
            ->orderBy('semester', 'desc')
            ->get();

        // Latest academic year/semester for this lecturer
        $latestAssignment = $courseAssignments->first();
        $currentYear      = $latestAssignment?->academic_year ?? date('Y') . '/' . (date('Y') + 1);
        $currentSemester  = $latestAssignment?->semester ?? 1;

        // Course IDs for this lecturer
        $courseIds = $courseAssignments->pluck('course_id')->unique();

        // ─── Students enrolled in lecturer's courses ──────────────────────
        $enrolledStudentIds = Enrollment::whereIn('course_id', $courseIds)
            ->where('academic_year', $currentYear)
            ->where('semester', $currentSemester)
            ->pluck('student_id')
            ->unique();

        $totalStudents = $enrolledStudentIds->count();

        // ─── Latest CGPA per student ──────────────────────────────────────
        $studentCgpas = DB::table('cgpa_records as c1')
            ->whereIn('c1.student_id', $enrolledStudentIds)
            ->whereRaw('c1.id = (
                SELECT id FROM cgpa_records c2
                WHERE c2.student_id = c1.student_id
                ORDER BY academic_year DESC, semester DESC
                LIMIT 1
            )')
            ->select('c1.student_id', 'c1.cumulative_gpa', 'c1.academic_standing')
            ->get();

        // ─── Average CGPA for this lecturer's students ────────────────────
        $avgCgpa = $studentCgpas->isNotEmpty()
            ? round($studentCgpas->avg('cumulative_gpa'), 2)
            : 0.00;

        // ─── Risk counts ──────────────────────────────────────────────────
        $highRisk   = $studentCgpas->where('cumulative_gpa', '<', 1.5)->count();
        $mediumRisk = $studentCgpas->whereBetween('cumulative_gpa', [1.5, 2.49])->count();
        $lowRisk    = $studentCgpas->where('cumulative_gpa', '>=', 2.5)->count();
        $atRiskCount = $highRisk + $mediumRisk;

        // ─── At-risk student list ─────────────────────────────────────────
        $atRiskStudents = DB::table('cgpa_records as c1')
            ->join('student_profiles as sp', 'c1.student_id', '=', 'sp.id')
            ->join('users as u', 'sp.user_id', '=', 'u.id')
            ->whereIn('c1.student_id', $enrolledStudentIds)
            ->whereRaw('c1.id = (
                SELECT id FROM cgpa_records c2
                WHERE c2.student_id = c1.student_id
                ORDER BY academic_year DESC, semester DESC
                LIMIT 1
            )')
            ->where('c1.cumulative_gpa', '<', 2.5)
            ->select(
                'u.name',
                'sp.id as student_id',
                'sp.index_number',
                'sp.current_level',
                'c1.cumulative_gpa',
                'c1.academic_standing'
            )
            ->orderBy('c1.cumulative_gpa', 'asc')
            ->limit(8)
            ->get();

        // ─── Per-course stats ─────────────────────────────────────────────
        $courseStats = $courseAssignments
            ->where('academic_year', $currentYear)
            ->where('semester', $currentSemester)
            ->map(function ($assignment) use ($enrolledStudentIds) {
                $course = $assignment->course;

                // Count enrolled in this specific course
                $enrolled = Enrollment::where('course_id', $course->id)
                    ->where('academic_year', $assignment->academic_year)
                    ->where('semester', $assignment->semester)
                    ->count();

                // Average grade in this course
                $avgGrade = DB::table('semester_records')
                    ->where('course_id', $course->id)
                    ->where('academic_year', $assignment->academic_year)
                    ->where('semester', $assignment->semester)
                    ->avg('grade_point');

                // Students with F grade in this course
                $failing = DB::table('semester_records')
                    ->where('course_id', $course->id)
                    ->where('academic_year', $assignment->academic_year)
                    ->where('semester', $assignment->semester)
                    ->where('grade', 'F')
                    ->count();

                return [
                    'code'     => $course->code,
                    'name'     => $course->name,
                    'level'    => $assignment->course->programmes->first()?->pivot->level ?? '—',
                    'enrolled' => $enrolled,
                    'avg_gpa'  => round($avgGrade ?? 0, 2),
                    'failing'  => $failing,
                ];
            })
            ->values();

        // ─── GPA distribution for chart ───────────────────────────────────
        $gpaDistribution = [
            $studentCgpas->where('cumulative_gpa', '>=', 3.5)->count(),
            $studentCgpas->whereBetween('cumulative_gpa', [3.0, 3.499])->count(),
            $studentCgpas->whereBetween('cumulative_gpa', [2.5, 2.999])->count(),
            $studentCgpas->whereBetween('cumulative_gpa', [2.0, 2.499])->count(),
            $studentCgpas->whereBetween('cumulative_gpa', [1.5, 1.999])->count(),
            $studentCgpas->where('cumulative_gpa', '<', 1.5)->count(),
        ];

        return view('lecturer.dashboard', compact(
            'user',
            'lecturer',
            'totalStudents',
            'courseAssignments',
            'courseStats',
            'currentYear',
            'currentSemester',
            'avgCgpa',
            'atRiskCount',
            'highRisk',
            'mediumRisk',
            'lowRisk',
            'atRiskStudents',
            'gpaDistribution'
        ));
    }
}
