@extends('layouts.app')

@section('title', 'Student Enrollments — Analytics LMS')
@section('page-title', 'Student Enrollments')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection
@section('content')

<div class="page-header animate-in" style="display:flex;align-items:center;justify-content:space-between;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <a href="{{ route('admin.enrollments.index') }}"
           style="width:36px;height:36px;border-radius:8px;border:1px solid var(--grey-200);display:flex;align-items:center;justify-content:center;color:var(--grey-500);text-decoration:none;flex-shrink:0;transition:all 0.15s;"
           onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
           onmouseout="this.style.borderColor='var(--grey-200)';this.style.color='var(--grey-500)'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <h1 class="page-title">{{ $student->user->name }}</h1>
            <p class="page-subtitle">{{ $student->index_number }} · {{ $student->programme->full_name ?? '—' }}</p>
        </div>
    </div>
    <a href="{{ route('admin.enrollments.create', $student) }}"
       style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.7rem 1.25rem;background:var(--navy);color:white;border-radius:10px;text-decoration:none;font-size:0.875rem;font-weight:500;transition:all 0.2s;"
       onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='var(--navy)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Enrollment
    </a>
</div>

@if($enrollments->isEmpty())
    <div class="card animate-in delay-1" style="padding:3rem;text-align:center;">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--grey-300)" stroke-width="1.5"
             style="margin:0 auto 1rem;display:block;">
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
        </svg>
        <div style="font-size:0.9rem;color:var(--grey-400);">No enrollments found for this student.</div>
        <a href="{{ route('admin.enrollments.create', $student) }}"
           style="display:inline-block;margin-top:1rem;color:var(--gold);font-size:0.85rem;font-weight:500;text-decoration:none;">
            + Enroll now
        </a>
    </div>
@else
    @foreach($enrollments as $semesterLabel => $courses)
    <div class="card animate-in delay-1" style="margin-bottom:1.25rem;">
        <div class="card-header">
            <div>
                <div class="card-title">{{ $semesterLabel }}</div>
                <div class="card-subtitle">{{ $courses->count() }} course(s) enrolled</div>
            </div>
            <span class="badge badge-info">
                Level {{ $courses->first()->level }}
            </span>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Department</th>
                    <th>Credits</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $enrollment)
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:0.8rem;color:var(--gold);">
                            {{ $enrollment->course->code }}
                        </div>
                        <div style="font-size:0.85rem;color:var(--grey-900);">
                            {{ $enrollment->course->name }}
                        </div>
                    </td>
                    <td style="font-size:0.8rem;color:var(--grey-500);">
                        {{ $enrollment->course->department->name ?? '—' }}
                    </td>
                    <td style="font-weight:600;color:var(--navy);">
                        {{ $enrollment->course->credit_hours }}
                        <span style="font-size:0.73rem;color:var(--grey-400);font-weight:400;">cr</span>
                    </td>
                    <td>
                        <span class="badge {{ $enrollment->course->course_type === 'core' ? 'badge-info' : 'badge-gold' }}">
                            {{ ucfirst($enrollment->course->course_type) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $enrollment->status === 'enrolled' ? 'badge-success' : 'badge-grey' }}">
                            {{ ucfirst($enrollment->status) }}
                        </span>
                    </td>
                    <td>
                        <form method="POST"
                              action="{{ route('admin.enrollments.destroy', $enrollment) }}"
                              onsubmit="return confirm('Remove {{ $enrollment->course->code }} from this student?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    style="padding:0.3rem 0.65rem;border-radius:6px;border:1px solid var(--danger);color:var(--danger);background:var(--danger-pale);font-size:0.73rem;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;">
                                Remove
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Credit total --}}
        <div style="padding:0.75rem 1.25rem;border-top:1px solid var(--grey-100);display:flex;justify-content:flex-end;gap:1.5rem;font-size:0.82rem;">
            <span style="color:var(--grey-500);">
                Total Credits: <strong style="color:var(--navy);">{{ $courses->sum(fn($e) => $e->course->credit_hours) }}</strong>
            </span>
        </div>
    </div>
    @endforeach
@endif

@endsection
