@extends('layouts.app')

@section('title', 'Enrollments — Analytics LMS')
@section('page-title', 'Enrollment Management')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection

@section('content')

<div class="page-header animate-in">
    <h1 class="page-title">Enrollment Management</h1>
    <p class="page-subtitle">Select a student to enroll them into courses for the current semester.</p>
</div>

{{-- Search & Filter --}}
<div class="card animate-in delay-1" style="margin-bottom:1.25rem;">
    <div class="card-body" style="padding:1rem;">
        <form method="GET" action="{{ route('admin.enrollments.index') }}"
              style="display:flex;gap:0.75rem;align-items:center;flex-wrap:wrap;">

            <div style="position:relative;flex:1;min-width:200px;">
                <svg style="position:absolute;left:0.75rem;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--grey-400);"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by name or index number..."
                       style="width:100%;padding:0.65rem 1rem 0.65rem 2.25rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                       onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
            </div>

            <select name="programme_id"
                    style="padding:0.65rem 1rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;min-width:180px;"
                    onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                <option value="">All Programmes</option>
                @foreach($programmes as $prog)
                    <option value="{{ $prog->id }}" {{ request('programme_id') == $prog->id ? 'selected' : '' }}>
                        {{ $prog->full_name }}
                    </option>
                @endforeach
            </select>

            <select name="level"
                    style="padding:0.65rem 1rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;">
                <option value="">All Levels</option>
                @foreach([100, 200, 300, 400] as $level)
                    <option value="{{ $level }}" {{ request('level') == $level ? 'selected' : '' }}>
                        Level {{ $level }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    style="padding:0.65rem 1.25rem;background:var(--navy);color:white;border:none;border-radius:8px;font-size:0.85rem;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;">
                Search
            </button>

            @if(request()->hasAny(['search', 'programme_id', 'level']))
                <a href="{{ route('admin.enrollments.index') }}"
                   style="padding:0.65rem 1rem;color:var(--grey-500);text-decoration:none;font-size:0.85rem;">
                    Clear
                </a>
            @endif
        </form>
    </div>
</div>

{{-- Students Table --}}
<div class="card animate-in delay-2">
    <div class="card-header">
        <div>
            <div class="card-title">Active Students</div>
            <div class="card-subtitle">Click "Enroll" to manage a student's course enrollment</div>
        </div>
    </div>

    @if($students->isEmpty())
        <div style="padding:3rem;text-align:center;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--grey-300)" stroke-width="1.5"
                 style="margin:0 auto 1rem;display:block;">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            </svg>
            <div style="font-size:0.9rem;color:var(--grey-400);">No students found.</div>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Programme</th>
                    <th>Level</th>
                    <th>Academic Year</th>
                    <th>Enrolled Courses</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                @php
                    $enrolledCount = \App\Models\Enrollment::where('student_id', $student->id)
                        ->where('academic_year', $student->academic_year)
                        ->count();
                @endphp
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.65rem;">
                            <div class="avatar">{{ strtoupper(substr($student->user->name, 0, 2)) }}</div>
                            <div>
                                <div style="font-weight:500;font-size:0.85rem;color:var(--grey-900);">
                                    {{ $student->user->name }}
                                </div>
                                <div style="font-size:0.73rem;color:var(--grey-400);">
                                    {{ $student->index_number }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:0.82rem;color:var(--grey-600);">
                        {{ $student->programme->full_name ?? '—' }}
                    </td>
                    <td>
                        <span class="badge badge-gold">Level {{ $student->current_level }}</span>
                    </td>
                    <td style="font-size:0.82rem;color:var(--grey-600);">
                        {{ $student->academic_year }}
                    </td>
                    <td>
                        @if($enrolledCount > 0)
                            <span class="badge badge-success">{{ $enrolledCount }} course(s)</span>
                        @else
                            <span class="badge badge-grey">Not enrolled</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:0.5rem;">
                            <a href="{{ route('admin.enrollments.create', $student) }}"
                               style="padding:0.3rem 0.75rem;border-radius:6px;background:var(--navy);color:white;font-size:0.75rem;font-weight:500;text-decoration:none;transition:all 0.15s;"
                               onmouseover="this.style.background='var(--gold)'"
                               onmouseout="this.style.background='var(--navy)'">
                                + Enroll
                            </a>
                            @if($enrolledCount > 0)
                                <a href="{{ route('admin.enrollments.show', $student) }}"
                                   style="padding:0.3rem 0.65rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.75rem;font-weight:500;color:var(--grey-700);text-decoration:none;transition:all 0.15s;"
                                   onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
                                   onmouseout="this.style.borderColor='var(--grey-200)';this.style.color='var(--grey-700)'">
                                    View
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($students->hasPages())
            <div style="padding:1rem 1.25rem;border-top:1px solid var(--grey-100);display:flex;justify-content:space-between;align-items:center;">
                <div style="font-size:0.8rem;color:var(--grey-400);">
                    Page {{ $students->currentPage() }} of {{ $students->lastPage() }}
                </div>
                <div style="display:flex;gap:0.4rem;">
                    @if($students->onFirstPage())
                        <span style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-300);">← Prev</span>
                    @else
                        <a href="{{ $students->previousPageUrl() }}" style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-700);text-decoration:none;">← Prev</a>
                    @endif
                    @if($students->hasMorePages())
                        <a href="{{ $students->nextPageUrl() }}" style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-700);text-decoration:none;">Next →</a>
                    @else
                        <span style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-300);">Next →</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>

@endsection
