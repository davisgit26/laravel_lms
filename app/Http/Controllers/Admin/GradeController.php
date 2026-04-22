<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\SemesterRecord;
use App\Models\CgpaRecord;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    // ─── Pick a student to enter grades for ──────────────────────────────────
    public function index(Request $request)
    {
        $query = StudentProfile::with(['user', 'programme'])
                               ->where('status', 'active');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('index_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($u) =>
                      $u->where('name', 'like', '%' . $request->search . '%')
                  );
            });
        }

        if ($request->filled('level')) {
            $query->where('current_level', $request->level);
        }

        $students = $query->latest()->paginate(20)->withQueryString();

        return view('admin.grades.index', compact('students'));
    }

    // ─── Show grade entry form for a student ─────────────────────────────────
    public function create(StudentProfile $student, Request $request)
    {
        $student->load(['user', 'programme']);

        // Get the semester we're entering grades for
        $academicYear = $request->get('academic_year', $student->academic_year);
        $semester     = $request->get('semester', 1);

        // Get enrollments for this semester
        $enrollments = Enrollment::where('student_id', $student->id)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->where('status', 'enrolled')
            ->with('course')
            ->get();

        // Get any existing grade records for this semester
        $existingGrades = SemesterRecord::where('student_id', $student->id)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->get()
            ->keyBy('course_id');

        // All semesters this student has grades for — for the semester switcher
        $gradedSemesters = SemesterRecord::where('student_id', $student->id)
            ->select('academic_year', 'semester')
            ->distinct()
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();

        return view('admin.grades.create', compact(
            'student', 'enrollments', 'existingGrades',
            'academicYear', 'semester', 'gradedSemesters'
        ));
    }

    // ─── Save grades ──────────────────────────────────────────────────────────
    public function store(Request $request, StudentProfile $student)
    {
        $request->validate([
            'academic_year'    => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester'         => ['required', 'in:1,2'],
            'grades'           => ['required', 'array', 'min:1'],
            'grades.*.course_id' => ['required', 'exists:courses,id'],
            'grades.*.ca'        => ['required', 'numeric', 'min:0', 'max:30'],
            'grades.*.exam'      => ['required', 'numeric', 'min:0', 'max:70'],
            'grades.*.credit_hours' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $academicYear = $request->academic_year;
        $semester     = (int) $request->semester;

        foreach ($request->grades as $gradeData) {
            $ca    = (float) $gradeData['ca'];
            $exam  = (float) $gradeData['exam'];
            $total = round($ca + $exam, 2);

            // Auto-compute grade and grade point from Ghanaian scale
            $computed = SemesterRecord::computeGrade($total);

            $creditHours        = (int) $gradeData['credit_hours'];
            $weightedGradePoint = round($computed['grade_point'] * $creditHours, 2);

            SemesterRecord::updateOrCreate(
                [
                    'student_id'    => $student->id,
                    'course_id'     => $gradeData['course_id'],
                    'academic_year' => $academicYear,
                    'semester'      => $semester,
                ],
                [
                    'level'                 => $student->current_level,
                    'continuous_assessment' => $ca,
                    'exam_score'            => $exam,
                    'total_score'           => $total,
                    'grade'                 => $computed['grade'],
                    'grade_point'           => $computed['grade_point'],
                    'credit_hours'          => $creditHours,
                    'weighted_grade_point'  => $weightedGradePoint,
                ]
            );
        }

        // Auto-compute CGPA after saving all grades
        CgpaRecord::computeAndStore(
            $student->id,
            $academicYear,
            $semester,
            $student->current_level
        );

        return redirect()
            ->route('admin.grades.create', [
                'student'       => $student->id,
                'academic_year' => $academicYear,
                'semester'      => $semester,
            ])
            ->with('success', "Grades saved and CGPA recomputed for {$student->user->name}.");
    }

    // ─── View full academic transcript for a student ──────────────────────────
    public function transcript(StudentProfile $student)
    {
        $student->load(['user', 'programme.department.faculty']);

        $semesterRecords = SemesterRecord::where('student_id', $student->id)
            ->with('course')
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get()
            ->groupBy(fn($r) => $r->academic_year . '|' . $r->semester);

        $cgpaRecords = CgpaRecord::where('student_id', $student->id)
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get()
            ->keyBy(fn($r) => $r->academic_year . '|' . $r->semester);

        return view('admin.grades.transcript', compact(
            'student', 'semesterRecords', 'cgpaRecords'
        ));
    }
}
