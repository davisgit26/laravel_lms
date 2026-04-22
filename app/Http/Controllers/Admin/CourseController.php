<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Department;
use App\Models\Programme;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // ─── List all courses ─────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Course::with('department.faculty');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('code', 'like', '%' . $request->search . '%')
                  ->orWhere('name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $courses     = $query->latest()->paginate(20)->withQueryString();
        $departments = Department::where('is_active', true)->with('faculty')->get();

        $counts = [
            'all'      => Course::count(),
            'core'     => Course::where('course_type', 'core')->count(),
            'elective' => Course::where('course_type', 'elective')->count(),
        ];

        return view('admin.courses.index', compact('courses', 'departments', 'counts'));
    }

    // ─── Show create form ─────────────────────────────────────────────────────
    public function create()
    {
        $departments = Department::where('is_active', true)
                                 ->with('faculty')
                                 ->get();
        $programmes  = Programme::where('is_active', true)
                                ->with('department.faculty')
                                ->get();

        return view('admin.courses.create', compact('departments', 'programmes'));
    }

    // ─── Store new course ─────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'code'          => ['required', 'string', 'max:20', 'unique:courses,code'],
            'name'          => ['required', 'string', 'max:255'],
            'credit_hours'  => ['required', 'integer', 'min:1', 'max:6'],
            'course_type'   => ['required', Rule::in(array_keys(Course::COURSE_TYPES))],
            'description'   => ['nullable', 'string'],
        ]);

        $course = Course::create($validated);

        // Link course to programmes via pivot (programme_courses)
        if ($request->filled('programmes')) {
            $request->validate([
                'programmes'          => ['array'],
                'programmes.*.id'     => ['required', 'exists:programmes,id'],
                'programmes.*.level'  => ['required', 'in:100,200,300,400'],
                'programmes.*.semester' => ['required', 'in:1,2'],
                'programmes.*.is_core'  => ['boolean'],
            ]);

            $pivotData = [];
            foreach ($request->programmes as $prog) {
                $pivotData[$prog['id']] = [
                    'level'    => $prog['level'],
                    'semester' => $prog['semester'],
                    'is_core'  => $prog['is_core'] ?? true,
                ];
            }
            $course->programmes()->attach($pivotData);
        }

        return redirect()->route('admin.courses.index')
                         ->with('success', "Course {$course->code} — {$course->name} created successfully.");
    }

    // ─── Show single course ───────────────────────────────────────────────────
    public function show(Course $course)
    {
        $course->load([
            'department.faculty',
            'programmes.department',
        ]);

        return view('admin.courses.show', compact('course'));
    }

    // ─── Show edit form ───────────────────────────────────────────────────────
    public function edit(Course $course)
    {
        $course->load(['department', 'programmes']);
        $departments = Department::where('is_active', true)->with('faculty')->get();
        $programmes  = Programme::where('is_active', true)->with('department.faculty')->get();

        return view('admin.courses.edit', compact('course', 'departments', 'programmes'));
    }

    // ─── Update course ────────────────────────────────────────────────────────
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'code'          => ['required', 'string', 'max:20', Rule::unique('courses', 'code')->ignore($course->id)],
            'name'          => ['required', 'string', 'max:255'],
            'credit_hours'  => ['required', 'integer', 'min:1', 'max:6'],
            'course_type'   => ['required', Rule::in(array_keys(Course::COURSE_TYPES))],
            'description'   => ['nullable', 'string'],
            'is_active'     => ['boolean'],
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses.index')
                         ->with('success', "Course {$course->code} updated successfully.");
    }

    // ─── Toggle active ────────────────────────────────────────────────────────
    public function toggle(Course $course)
    {
        $course->update(['is_active' => !$course->is_active]);
        $status = $course->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Course {$course->code} {$status}.");
    }
}
