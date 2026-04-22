@extends('layouts.app')

@section('title', 'Enroll Student — Analytics LMS')
@section('page-title', 'Enroll Student')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection

@section('content')

{{-- Page header --}}
<div class="page-header animate-in" style="display:flex;align-items:center;gap:1rem;">
    <a href="{{ route('admin.enrollments.index') }}"
       style="width:36px;height:36px;border-radius:8px;border:1px solid var(--grey-200);display:flex;align-items:center;justify-content:center;color:var(--grey-500);text-decoration:none;flex-shrink:0;transition:all 0.15s;"
       onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
       onmouseout="this.style.borderColor='var(--grey-200)';this.style.color='var(--grey-500)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </a>
    <div>
        <h1 class="page-title">Enroll Student</h1>
        <p class="page-subtitle">{{ $student->user->name }} · {{ $student->index_number }}</p>
    </div>
</div>

{{-- Student Info Card --}}
<div class="card animate-in delay-1" style="margin-bottom:1.25rem;">
    <div class="card-body" style="display:flex;align-items:center;gap:1.25rem;padding:1.1rem 1.25rem;">
        <div class="avatar avatar-gold" style="width:48px;height:48px;font-size:0.9rem;flex-shrink:0;">
            {{ strtoupper(substr($student->user->name, 0, 2)) }}
        </div>
        <div style="flex:1;">
            <div style="font-size:1rem;font-weight:600;color:var(--navy);">{{ $student->user->name }}</div>
            <div style="font-size:0.82rem;color:var(--grey-500);margin-top:0.2rem;">
                {{ $student->index_number }}
                &nbsp;·&nbsp;
                {{ $student->programme->full_name ?? '—' }}
                &nbsp;·&nbsp;
                <span class="badge badge-gold" style="font-size:0.72rem;">Level {{ $student->current_level }}</span>
            </div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:0.72rem;color:var(--grey-400);">Current Academic Year</div>
            <div style="font-size:0.9rem;font-weight:600;color:var(--navy);">{{ $student->academic_year }}</div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.enrollments.store', $student) }}">
    @csrf

    <div style="display:grid;grid-template-columns:280px 1fr;gap:1.25rem;align-items:start;">

        {{-- ─── Left: Semester Selection ───────────────────────────────── --}}
        <div class="card animate-in delay-1">
            <div class="card-header">
                <div class="card-title">Semester</div>
                <div class="card-subtitle">Which semester to enroll for</div>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:1rem;">

                {{-- Academic Year --}}
                <div>
                    <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                        Academic Year <span style="color:var(--danger);">*</span>
                    </label>
                    <input type="text" name="academic_year"
                           value="{{ old('academic_year', $student->academic_year) }}"
                           placeholder="e.g. 2024/2025"
                           style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('academic_year') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                           onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                    @error('academic_year')
                        <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Semester --}}
                <div>
                    <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                        Semester <span style="color:var(--danger);">*</span>
                    </label>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        @foreach([1 => 'Semester 1', 2 => 'Semester 2'] as $val => $label)
                        <label style="display:flex;align-items:center;gap:0.6rem;padding:0.65rem 0.9rem;border-radius:8px;border:1.5px solid var(--grey-200);cursor:pointer;transition:all 0.15s;"
                               id="semLabel{{ $val }}"
                               onmouseover="this.style.borderColor='var(--gold)'"
                               onmouseout="updateSemBorder({{ $val }})">
                            <input type="radio" name="semester" value="{{ $val }}"
                                   {{ old('semester', 1) == $val ? 'checked' : '' }}
                                   style="accent-color:var(--gold);"
                                   onchange="updateSemBorder({{ $val }})">
                            <span style="font-size:0.85rem;font-weight:500;color:var(--navy);">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('semester')
                        <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Info --}}
                <div style="padding:0.75rem;background:var(--gold-pale);border-radius:8px;border:1px solid rgba(201,146,42,0.2);">
                    <p style="font-size:0.77rem;color:var(--grey-600);line-height:1.5;">
                        Showing courses for <strong>Level {{ $student->current_level }}</strong> from
                        <strong>{{ $student->programme->full_name ?? 'their programme' }}</strong>.
                    </p>
                </div>

            </div>
        </div>

        {{-- ─── Right: Course Selection ──────────────────────────────────── --}}
        <div class="card animate-in delay-2">
            <div class="card-header">
                <div class="card-title">Select Courses</div>
                <div class="card-subtitle">
                    Tick the courses to enroll this student in.
                    Already enrolled courses are pre-ticked and disabled.
                </div>
            </div>
            <div class="card-body">

                @error('course_ids')
                    <div style="padding:0.75rem 1rem;background:var(--danger-pale);border:1px solid #FECACA;border-radius:8px;color:var(--danger);font-size:0.83rem;font-weight:500;margin-bottom:1rem;">
                        {{ $message }}
                    </div>
                @enderror

                @if($availableCourses->isEmpty())
                    <div style="padding:2rem;text-align:center;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--grey-300)" stroke-width="1.5"
                             style="margin:0 auto 0.75rem;display:block;">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                        <div style="font-size:0.85rem;color:var(--grey-400);">
                            No courses found for Level {{ $student->current_level }} in this programme.
                        </div>
                        <a href="{{ route('admin.courses.create') }}"
                           style="display:inline-block;margin-top:0.75rem;color:var(--gold);font-size:0.82rem;font-weight:500;text-decoration:none;">
                            + Add courses to this programme first
                        </a>
                    </div>
                @else
                    @foreach($availableCourses as $semester => $courses)
                        <div style="margin-bottom:1.25rem;">
                            <div style="font-size:0.72rem;font-weight:600;color:var(--grey-500);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:0.6rem;padding-bottom:0.5rem;border-bottom:1px solid var(--grey-100);">
                                Semester {{ $semester }} Courses
                            </div>
                            <div style="display:flex;flex-direction:column;gap:0.5rem;">
                                @foreach($courses as $course)
                                @php $alreadyEnrolled = in_array($course->id, $existingEnrollments); @endphp
                                <label style="display:flex;align-items:center;gap:0.85rem;padding:0.85rem 1rem;border-radius:10px;border:1.5px solid {{ $alreadyEnrolled ? 'var(--success)' : 'var(--grey-200)' }};cursor:{{ $alreadyEnrolled ? 'default' : 'pointer' }};transition:all 0.15s;background:{{ $alreadyEnrolled ? 'var(--success-pale)' : 'white' }};"
                                       @if(!$alreadyEnrolled)
                                       onmouseover="if(!this.querySelector('input').disabled){this.style.borderColor='var(--gold)';this.style.background='var(--gold-pale)';}"
                                       onmouseout="if(!this.querySelector('input').disabled){this.style.borderColor='var(--grey-200)';this.style.background='white';}"
                                       @endif>
                                    <input type="checkbox"
                                           name="course_ids[]"
                                           value="{{ $course->id }}"
                                           {{ $alreadyEnrolled ? 'checked disabled' : (old('course_ids') && in_array($course->id, old('course_ids', [])) ? 'checked' : '') }}
                                           style="width:16px;height:16px;accent-color:var(--gold);flex-shrink:0;">
                                    <div style="flex:1;">
                                        <div style="display:flex;align-items:center;gap:0.5rem;">
                                            <span style="font-size:0.75rem;font-weight:600;color:var(--gold);">{{ $course->code }}</span>
                                            <span class="badge {{ $course->course_type === 'core' ? 'badge-info' : 'badge-gold' }}" style="font-size:0.65rem;">
                                                {{ ucfirst($course->course_type) }}
                                            </span>
                                            @if($alreadyEnrolled)
                                                <span class="badge badge-success" style="font-size:0.65rem;">Already Enrolled</span>
                                            @endif
                                        </div>
                                        <div style="font-size:0.85rem;font-weight:500;color:var(--navy);margin-top:0.1rem;">
                                            {{ $course->name }}
                                        </div>
                                        <div style="font-size:0.72rem;color:var(--grey-400);margin-top:0.1rem;">
                                            {{ $course->credit_hours }} credit hours · {{ $course->department->name }}
                                        </div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    {{-- Submit --}}
    @if(!$availableCourses->isEmpty())
    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;justify-content:flex-end;" class="animate-in delay-3">
        <a href="{{ route('admin.enrollments.index') }}"
           style="padding:0.75rem 1.5rem;border:1.5px solid var(--grey-200);border-radius:10px;font-size:0.875rem;font-weight:500;color:var(--grey-700);text-decoration:none;">
            Cancel
        </a>
        <button type="submit"
                style="padding:0.75rem 2rem;background:var(--navy);color:white;border:none;border-radius:10px;font-size:0.875rem;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s;display:flex;align-items:center;gap:0.5rem;"
                onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='var(--navy)'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            Confirm Enrollment
        </button>
    </div>
    @endif

</form>

@endsection

@push('scripts')
<script>
function updateSemBorder(val) {
    document.querySelectorAll('[id^="semLabel"]').forEach(el => {
        const radio = el.querySelector('input[type="radio"]');
        el.style.borderColor = radio.checked ? 'var(--gold)' : 'var(--grey-200)';
        el.style.background  = radio.checked ? 'var(--gold-pale)' : 'white';
    });
}
// Set initial state
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[name="semester"]').forEach(r => {
        if (r.checked) updateSemBorder(r.value);
    });
});
</script>
@endpush
