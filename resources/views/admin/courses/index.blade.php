@extends('layouts.app')

@section('title', 'Courses — Analytics LMS')
@section('page-title', 'Course Management')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection
@section('content')

<div class="page-header animate-in" style="display:flex;justify-content:space-between;align-items:flex-start;">
    <div>
        <h1 class="page-title">Courses</h1>
        <p class="page-subtitle">Manage all courses across departments and programmes.</p>
    </div>
    <a href="{{ route('admin.courses.create') }}"
       style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.7rem 1.25rem;background:var(--navy);color:white;border-radius:10px;text-decoration:none;font-size:0.875rem;font-weight:500;transition:all 0.2s;"
       onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='var(--navy)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Course
    </a>
</div>

{{-- Filter tabs --}}
<div style="display:flex;gap:0.5rem;margin-bottom:1.25rem;flex-wrap:wrap;" class="animate-in delay-1">
    @php
        $tabs = [
            ['label' => 'All',      'value' => '',         'count' => $counts['all']],
            ['label' => 'Core',     'value' => 'core',     'count' => $counts['core']],
            ['label' => 'Elective', 'value' => 'elective', 'count' => $counts['elective']],
        ];
        $currentType = request('course_type');
    @endphp
    @foreach($tabs as $tab)
        @php $isActive = $currentType === $tab['value'] || ($tab['value'] === '' && !$currentType); @endphp
        <a href="{{ route('admin.courses.index', array_merge(request()->except('page'), ['course_type' => $tab['value']])) }}"
           style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;font-size:0.82rem;font-weight:500;transition:all 0.15s;
                  {{ $isActive ? 'background:var(--navy);color:white;' : 'background:white;color:var(--grey-500);border:1px solid var(--grey-200);' }}">
            {{ $tab['label'] }}
            <span style="padding:0.1rem 0.45rem;border-radius:999px;font-size:0.7rem;
                         {{ $isActive ? 'background:rgba(255,255,255,0.2);color:white;' : 'background:var(--grey-100);color:var(--grey-500);' }}">
                {{ $tab['count'] }}
            </span>
        </a>
    @endforeach
</div>

{{-- Search & Filter --}}
<div class="card animate-in delay-1" style="margin-bottom:1.25rem;">
    <div class="card-body" style="padding:1rem;">
        <form method="GET" action="{{ route('admin.courses.index') }}"
              style="display:flex;gap:0.75rem;align-items:center;flex-wrap:wrap;">

            {{-- Search --}}
            <div style="position:relative;flex:1;min-width:200px;">
                <svg style="position:absolute;left:0.75rem;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--grey-400);"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by code or name..."
                       style="width:100%;padding:0.65rem 1rem 0.65rem 2.25rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                       onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
            </div>

            {{-- Department filter --}}
            <select name="department_id"
                    style="padding:0.65rem 1rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;min-width:180px;"
                    onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    style="padding:0.65rem 1.25rem;background:var(--navy);color:white;border:none;border-radius:8px;font-size:0.85rem;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;">
                Filter
            </button>

            @if(request()->hasAny(['search', 'department_id']))
                <a href="{{ route('admin.courses.index') }}"
                   style="padding:0.65rem 1rem;color:var(--grey-500);text-decoration:none;font-size:0.85rem;">
                    Clear
                </a>
            @endif
        </form>
    </div>
</div>

{{-- Courses Table --}}
<div class="card animate-in delay-2">
    <div class="card-header">
        <div>
            <div class="card-title">{{ $courses->total() }} {{ Str::plural('Course', $courses->total()) }}</div>
            <div class="card-subtitle">Showing {{ $courses->firstItem() ?? 0 }}–{{ $courses->lastItem() ?? 0 }} of {{ $courses->total() }}</div>
        </div>
    </div>

    @if($courses->isEmpty())
        <div style="padding:3rem;text-align:center;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--grey-300)" stroke-width="1.5"
                 style="margin:0 auto 1rem;display:block;">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
            <div style="font-size:0.9rem;color:var(--grey-400);">No courses found.</div>
            <a href="{{ route('admin.courses.create') }}"
               style="display:inline-block;margin-top:1rem;color:var(--gold);font-size:0.85rem;font-weight:500;text-decoration:none;">
                + Add the first course
            </a>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Department</th>
                    <th>Credits</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                <tr>
                    {{-- Course name + code --}}
                    <td>
                        <div style="font-weight:600;font-size:0.82rem;color:var(--gold);">
                            {{ $course->code }}
                        </div>
                        <div style="font-size:0.85rem;color:var(--grey-900);font-weight:500;">
                            {{ $course->name }}
                        </div>
                    </td>

                    {{-- Department --}}
                    <td style="font-size:0.8rem;">
                        <div style="color:var(--grey-700);">{{ $course->department->name }}</div>
                        <div style="color:var(--grey-400);font-size:0.73rem;">
                            {{ $course->department->faculty->name ?? '' }}
                        </div>
                    </td>

                    {{-- Credits --}}
                    <td>
                        <span style="font-weight:600;color:var(--navy);">{{ $course->credit_hours }}</span>
                        <span style="font-size:0.75rem;color:var(--grey-400);"> cr</span>
                    </td>

                    {{-- Type --}}
                    <td>
                        <span class="badge {{ $course->course_type === 'core' ? 'badge-info' : 'badge-gold' }}">
                            {{ ucfirst($course->course_type) }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($course->is_active)
                            <span class="badge badge-success">
                                <span class="badge-dot" style="background:currentColor;"></span> Active
                            </span>
                        @else
                            <span class="badge badge-grey">
                                <span class="badge-dot" style="background:currentColor;"></span> Inactive
                            </span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div style="display:flex;align-items:center;gap:0.5rem;">
                            <a href="{{ route('admin.courses.edit', $course) }}"
                               style="padding:0.3rem 0.65rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.75rem;font-weight:500;color:var(--grey-700);text-decoration:none;transition:all 0.15s;"
                               onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
                               onmouseout="this.style.borderColor='var(--grey-200)';this.style.color='var(--grey-700)'">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('admin.courses.toggle', $course) }}"
                                  onsubmit="return confirm('{{ $course->is_active ? 'Deactivate' : 'Activate' }} {{ $course->code }}?')">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        style="padding:0.3rem 0.65rem;border-radius:6px;border:1px solid;font-size:0.75rem;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.15s;
                                               {{ $course->is_active
                                                   ? 'border-color:var(--danger);color:var(--danger);background:var(--danger-pale);'
                                                   : 'border-color:var(--success);color:var(--success);background:var(--success-pale);' }}">
                                    {{ $course->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($courses->hasPages())
            <div style="padding:1rem 1.25rem;border-top:1px solid var(--grey-100);display:flex;justify-content:space-between;align-items:center;">
                <div style="font-size:0.8rem;color:var(--grey-400);">
                    Page {{ $courses->currentPage() }} of {{ $courses->lastPage() }}
                </div>
                <div style="display:flex;gap:0.4rem;">
                    @if($courses->onFirstPage())
                        <span style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-300);">← Prev</span>
                    @else
                        <a href="{{ $courses->previousPageUrl() }}" style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-700);text-decoration:none;">← Prev</a>
                    @endif
                    @if($courses->hasMorePages())
                        <a href="{{ $courses->nextPageUrl() }}" style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-700);text-decoration:none;">Next →</a>
                    @else
                        <span style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-300);">Next →</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>

@endsection
