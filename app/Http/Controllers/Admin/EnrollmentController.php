<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Programme;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // ─── List enrollments / pick a student ───────────────────────────────────
    public function index(Request $request)
    {
        $query = StudentProfile::with(['user', 'programme.department'])
                               ->where('status', 'active');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('index_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($u) =>
                      $u->where('name', 'like', '%' . $request->search . '%')
                  );
            });
        }

        if ($request->filled('programme_id')) {
            $query->where('programme_id', $request->programme_id);
        }

        if ($request->filled('level')) {
            $query->where('current_level', $request->level);
        }

        $students   = $query->latest()->paginate(20)->withQueryString();
        $programmes = Programme::where('is_active', true)->get();

        return view('admin.enrollments.index', compact('students', 'programmes'));
    }

    // ─── Show enrollment form for a student ──────────────────────────────────
    public function create(StudentProfile $student)
    {
        $student->load(['user', 'programme.department.faculty']);

        // Get courses available for this student's programme and level
        // via the programme_courses pivot
        $availableCourses = Course::whereHas('programmes', function ($q) use ($student) {
            $q->where('programme_id', $student->programme_id)
              ->where('level', $student->current_level);
        })->with('department')
          ->where('is_active', true)
          ->get()
          ->groupBy(function ($course) {
              // Group by semester for display
              return $course->programmes->first()?->pivot->semester ?? 1;
          });

        // Already enrolled courses this academic year
        $existingEnrollments = Enrollment::where('student_id', $student->id)
            ->where('academic_year', $student->academic_year)
            ->pluck('course_id')
            ->toArray();

        return view('admin.enrollments.create', compact(
            'student', 'availableCourses', 'existingEnrollments'
        ));
    }

    // ─── Store enrollments ────────────────────────────────────────────────────
    public function store(Request $request, StudentProfile $student)
    {
        $request->validate([
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester'      => ['required', 'in:1,2'],
            'course_ids'    => ['required', 'array', 'min:1'],
            'course_ids.*'  => ['exists:courses,id'],
        ]);

        $enrolled = 0;
        $skipped  = 0;

        foreach ($request->course_ids as $courseId) {
            // Check not already enrolled
            $exists = Enrollment::where('student_id', $student->id)
                ->where('course_id', $courseId)
                ->where('academic_year', $request->academic_year)
                ->where('semester', $request->semester)
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            Enrollment::create([
                'student_id'    => $student->id,
                'course_id'     => $courseId,
                'academic_year' => $request->academic_year,
                'semester'      => $request->semester,
                'level'         => $student->current_level,
                'status'        => 'enrolled',
            ]);

            $enrolled++;
        }

        $message = "{$enrolled} course(s) enrolled successfully for {$student->user->name}.";
        if ($skipped > 0) {
            $message .= " {$skipped} already enrolled course(s) were skipped.";
        }

        return redirect()->route('admin.enrollments.index')
                         ->with('success', $message);
    }

    // ─── View a student's enrollments ────────────────────────────────────────
    public function show(StudentProfile $student)
    {
        $student->load(['user', 'programme']);

        $enrollments = Enrollment::where('student_id', $student->id)
            ->with('course.department')
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get()
            ->groupBy(fn($e) => $e->academic_year . ' — Semester ' . $e->semester);

        return view('admin.enrollments.show', compact('student', 'enrollments'));
    }

    // ─── Remove an enrollment ─────────────────────────────────────────────────
    public function destroy(Enrollment $enrollment)
    {
        $studentName = $enrollment->student->user->name;
        $courseCode  = $enrollment->course->code;

        $enrollment->delete();

        return back()->with('success', "{$studentName} unenrolled from {$courseCode}.");
    }
}
