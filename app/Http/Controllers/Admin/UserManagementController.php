<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentProfile;
use App\Models\LecturerProfile;
use App\Models\Programme;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // ─── List all users ───────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = User::with(['studentProfile.programme', 'lecturerProfile.department']);

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Search by name or email
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        // Counts for the filter tabs
        $counts = [
            'all'      => User::count(),
            'admin'    => User::where('role', 0)->count(),
            'lecturer' => User::where('role', 1)->count(),
            'student'  => User::where('role', 2)->count(),
        ];

        return view('admin.users.index', compact('users', 'counts'));
    }

    // ─── Show create form ─────────────────────────────────────────────────────
    public function create()
    {
        $programmes  = Programme::where('is_active', true)
                                ->with('department.faculty')
                                ->get();
        $departments = Department::where('is_active', true)
                                 ->with('faculty')
                                 ->get();

        return view('admin.users.create', compact('programmes', 'departments'));
    }

    // ─── Store new user ───────────────────────────────────────────────────────
    public function store(Request $request)
    {
        // Base validation — password only required for admin accounts
        // Students use index number, lecturers use staff ID as default password
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role'  => ['required', 'in:0,1,2'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        // Admin accounts require a manually set password
        if ((int) $request->role === User::ROLE_ADMIN) {
            $request->validate([
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        }

        // ─── Student profile ──────────────────────────────────────────────
        if ((int) $request->role === User::ROLE_STUDENT) {
            $request->validate([
                'programme_id'       => ['required', 'exists:programmes,id'],
                'index_number'       => ['required', 'string', 'max:30', 'unique:student_profiles,index_number'],
                'current_level'      => ['required', 'in:100,200,300,400'],
                'academic_year'      => ['required', 'regex:/^\d{4}\/\d{4}$/'],
                'enrollment_year'    => ['required', 'integer', 'min:2000', 'max:2099'],
                'entry_qualification'=> ['required', Rule::in(array_keys(\App\Models\StudentProfile::ENTRY_QUALIFICATIONS))],
                'aggregate_score'    => ['nullable', 'numeric', 'min:0', 'max:100'],
                'region_of_origin'   => ['nullable', Rule::in(\App\Models\StudentProfile::GHANA_REGIONS)],
                'residential_status' => ['required', Rule::in(array_keys(\App\Models\StudentProfile::RESIDENTIAL_STATUSES))],
                'sponsorship_type'   => ['required', Rule::in(array_keys(\App\Models\StudentProfile::SPONSORSHIP_TYPES))],
                'gender'             => ['nullable', 'in:male,female,other'],
            ]);

            // Default password = index number (e.g. UG/2022/0101)
            // Student must change this on first login
            $defaultPassword = $request->index_number;

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($defaultPassword),
                'role'     => User::ROLE_STUDENT,
                'phone'    => $request->phone,
            ]);

            StudentProfile::create([
                'user_id'            => $user->id,
                'programme_id'       => $request->programme_id,
                'index_number'       => $request->index_number,
                'current_level'      => $request->current_level,
                'academic_year'      => $request->academic_year,
                'enrollment_year'    => $request->enrollment_year,
                'status'             => 'active',
                'entry_qualification'=> $request->entry_qualification,
                'aggregate_score'    => $request->aggregate_score,
                'region_of_origin'   => $request->region_of_origin,
                'residential_status' => $request->residential_status,
                'sponsorship_type'   => $request->sponsorship_type,
                'gender'             => $request->gender,
            ]);

            return redirect()->route('admin.users.index')
                ->with('success', "Student account for {$user->name} created. Default password is their index number: {$defaultPassword}");
        }

        // ─── Lecturer profile ─────────────────────────────────────────────
        if ((int) $request->role === User::ROLE_LECTURER) {
            $request->validate([
                'department_id'  => ['required', 'exists:departments,id'],
                'staff_id'       => ['required', 'string', 'max:30', 'unique:lecturer_profiles,staff_id'],
                'rank'           => ['required', Rule::in(array_keys(\App\Models\LecturerProfile::RANKS))],
                'specialisation' => ['nullable', 'string', 'max:255'],
            ]);

            // Default password = staff ID (e.g. UG-STAFF-0042)
            // Lecturer must change this on first login
            $defaultPassword = $request->staff_id;

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($defaultPassword),
                'role'     => User::ROLE_LECTURER,
                'phone'    => $request->phone,
            ]);

            LecturerProfile::create([
                'user_id'        => $user->id,
                'department_id'  => $request->department_id,
                'staff_id'       => $request->staff_id,
                'rank'           => $request->rank,
                'specialisation' => $request->specialisation,
            ]);

            return redirect()->route('admin.users.index')
                ->with('success', "Lecturer account for {$user->name} created. Default password is their staff ID: {$defaultPassword}");
        }

        // ─── Admin account ────────────────────────────────────────────────
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => User::ROLE_ADMIN,
            'phone'    => $request->phone,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Admin account for {$user->name} created successfully.");
    }

    // ─── Toggle active/inactive ───────────────────────────────────────────────
    public function toggle(User $user)
    {
        // Prevent admin from deactivating themselves
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', $user->name . ' has been ' . $status . '.');
    }
}
