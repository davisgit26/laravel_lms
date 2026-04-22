@extends('layouts.app')

@section('title', 'Enter Grades — Analytics LMS')
@section('page-title', 'Enter Grades')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection

@section('content')

{{-- Header --}}
<div class="page-header animate-in" style="display:flex;align-items:center;gap:1rem;">
    <a href="{{ route('admin.grades.index') }}"
       style="width:36px;height:36px;border-radius:8px;border:1px solid var(--grey-200);display:flex;align-items:center;justify-content:center;color:var(--grey-500);text-decoration:none;flex-shrink:0;transition:all 0.15s;"
       onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
       onmouseout="this.style.borderColor='var(--grey-200)';this.style.color='var(--grey-500)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </a>
    <div>
        <h1 class="page-title">{{ $student->user->name }}</h1>
        <p class="page-subtitle">{{ $student->index_number }} · {{ $student->programme->full_name ?? '—' }} · Level {{ $student->current_level }}</p>
    </div>
</div>

{{-- Semester selector --}}
<div class="card animate-in delay-1" style="margin-bottom:1.25rem;">
    <div class="card-body" style="padding:1rem;">
        <form method="GET" action="{{ route('admin.grades.create', $student) }}"
              style="display:flex;gap:0.75rem;align-items:center;flex-wrap:wrap;">
            <span style="font-size:0.83rem;font-weight:600;color:var(--grey-700);">Viewing:</span>

            <input type="text" name="academic_year" value="{{ $academicYear }}"
                   placeholder="2023/2024"
                   style="padding:0.55rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);width:120px;"
                   onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">

            <select name="semester"
                    style="padding:0.55rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;">
                <option value="1" {{ $semester == 1 ? 'selected' : '' }}>Semester 1</option>
                <option value="2" {{ $semester == 2 ? 'selected' : '' }}>Semester 2</option>
            </select>

            <button type="submit"
                    style="padding:0.55rem 1.1rem;background:var(--navy);color:white;border:none;border-radius:8px;font-size:0.83rem;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;">
                Load
            </button>

            {{-- Quick links to semesters already graded --}}
            @if($gradedSemesters->count() > 0)
                <span style="font-size:0.78rem;color:var(--grey-400);">|</span>
                <span style="font-size:0.78rem;color:var(--grey-500);">Existing:</span>
                @foreach($gradedSemesters as $gs)
                    <a href="{{ route('admin.grades.create', ['student' => $student->id, 'academic_year' => $gs->academic_year, 'semester' => $gs->semester]) }}"
                       style="padding:0.3rem 0.65rem;border-radius:6px;border:1px solid;font-size:0.73rem;font-weight:500;text-decoration:none;transition:all 0.15s;
                              {{ ($gs->academic_year === $academicYear && $gs->semester == $semester) ? 'border-color:var(--gold);color:var(--gold);background:var(--gold-pale);' : 'border-color:var(--grey-200);color:var(--grey-600);' }}">
                        {{ $gs->academic_year }} Sem {{ $gs->semester }}
                    </a>
                @endforeach
            @endif
        </form>
    </div>
</div>

{{-- Grade Entry Form --}}
@if($enrollments->isEmpty())
    <div class="card animate-in delay-2" style="padding:3rem;text-align:center;">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--grey-300)" stroke-width="1.5"
             style="margin:0 auto 1rem;display:block;">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
        </svg>
        <div style="font-size:0.9rem;color:var(--grey-500);margin-bottom:0.5rem;">
            No enrollments found for <strong>{{ $academicYear }} Semester {{ $semester }}</strong>.
        </div>
        <a href="{{ route('admin.enrollments.create', $student) }}"
           style="display:inline-block;margin-top:0.75rem;color:var(--gold);font-size:0.85rem;font-weight:500;text-decoration:none;">
            → Enroll this student in courses first
        </a>
    </div>
@else
    <form method="POST" action="{{ route('admin.grades.store', $student) }}" id="gradeForm">
        @csrf

        <input type="hidden" name="academic_year" value="{{ $academicYear }}">
        <input type="hidden" name="semester" value="{{ $semester }}">

        <div class="card animate-in delay-2">
            <div class="card-header">
                <div>
                    <div class="card-title">
                        {{ $academicYear }} — Semester {{ $semester }}
                    </div>
                    <div class="card-subtitle">
                        Enter CA (out of 30) and Exam (out of 70) for each course.
                        Grade and CGPA are computed automatically.
                    </div>
                </div>
                {{-- Ghanaian grade scale quick reference --}}
                <div style="font-size:0.7rem;color:var(--grey-500);text-align:right;line-height:1.8;">
                    A≥80 &nbsp;B+≥75 &nbsp;B≥70 &nbsp;C+≥65<br>
                    C≥60 &nbsp;D+≥55 &nbsp;D≥50 &nbsp;F&lt;50
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="min-width:200px;">Course</th>
                            <th style="width:60px;">Credits</th>
                            <th style="width:130px;">CA Score <span style="font-weight:400;color:var(--grey-400);">(/ 30)</span></th>
                            <th style="width:130px;">Exam Score <span style="font-weight:400;color:var(--grey-400);">(/ 70)</span></th>
                            <th style="width:90px;">Total</th>
                            <th style="width:70px;">Grade</th>
                            <th style="width:70px;">Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enrollments as $i => $enrollment)
                        @php
                            $existing = $existingGrades[$enrollment->course_id] ?? null;
                        @endphp
                        <tr id="row-{{ $i }}">
                            <td>
                                <input type="hidden" name="grades[{{ $i }}][course_id]" value="{{ $enrollment->course_id }}">
                                <input type="hidden" name="grades[{{ $i }}][credit_hours]" value="{{ $enrollment->course->credit_hours }}">
                                <div style="font-weight:600;font-size:0.78rem;color:var(--gold);">{{ $enrollment->course->code }}</div>
                                <div style="font-size:0.83rem;color:var(--grey-900);">{{ $enrollment->course->name }}</div>
                            </td>

                            {{-- Credit hours display --}}
                            <td style="text-align:center;font-weight:600;color:var(--navy);">
                                {{ $enrollment->course->credit_hours }}
                            </td>

                            {{-- CA Input --}}
                            <td>
                                <input type="number"
                                       name="grades[{{ $i }}][ca]"
                                       id="ca-{{ $i }}"
                                       value="{{ old("grades.{$i}.ca", $existing?->continuous_assessment ?? '') }}"
                                       min="0" max="30" step="0.01"
                                       placeholder="0 – 30"
                                       oninput="computeRow({{ $i }})"
                                       style="width:100%;padding:0.5rem 0.65rem;border:1.5px solid var(--grey-200);border-radius:6px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);text-align:center;"
                                       onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                            </td>

                            {{-- Exam Input --}}
                            <td>
                                <input type="number"
                                       name="grades[{{ $i }}][exam]"
                                       id="exam-{{ $i }}"
                                       value="{{ old("grades.{$i}.exam", $existing?->exam_score ?? '') }}"
                                       min="0" max="70" step="0.01"
                                       placeholder="0 – 70"
                                       oninput="computeRow({{ $i }})"
                                       style="width:100%;padding:0.5rem 0.65rem;border:1.5px solid var(--grey-200);border-radius:6px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);text-align:center;"
                                       onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                            </td>

                            {{-- Auto-computed Total --}}
                            <td style="text-align:center;">
                                <span id="total-{{ $i }}"
                                      style="font-weight:700;font-size:0.9rem;color:var(--navy);">
                                    {{ $existing ? number_format($existing->total_score, 1) : '—' }}
                                </span>
                            </td>

                            {{-- Auto-computed Grade --}}
                            <td style="text-align:center;">
                                <span id="grade-{{ $i }}"
                                      class="badge {{ $existing ? 'badge-'.$existing->grade_badge_color : 'badge-grey' }}"
                                      data-grade="{{ $existing?->grade ?? '' }}">
                                    {{ $existing?->grade ?? '—' }}
                                </span>
                            </td>

                            {{-- Auto-computed Grade Points --}}
                            <td style="text-align:center;">
                                <span id="gp-{{ $i }}"
                                      style="font-weight:600;color:var(--grey-700);">
                                    {{ $existing ? number_format($existing->grade_point, 1) : '—' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer with submit --}}
            <div style="padding:1.1rem 1.25rem;border-top:1px solid var(--grey-100);display:flex;align-items:center;justify-content:space-between;">
                <div style="font-size:0.8rem;color:var(--grey-500);">
                    CGPA will be automatically recomputed after saving.
                </div>
                <div style="display:flex;gap:0.75rem;">
                    <a href="{{ route('admin.grades.index') }}"
                       style="padding:0.65rem 1.25rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-weight:500;color:var(--grey-700);text-decoration:none;">
                        Cancel
                    </a>
                    <button type="submit"
                            style="padding:0.65rem 1.75rem;background:var(--navy);color:white;border:none;border-radius:8px;font-size:0.875rem;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s;display:flex;align-items:center;gap:0.5rem;"
                            onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='var(--navy)'">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Save Grades & Compute CGPA
                    </button>
                </div>
            </div>
        </div>
    </form>
@endif

@endsection

@push('scripts')
<script>
// Ghanaian grade scale — mirrors SemesterRecord::GRADE_SCALE
const GRADE_SCALE = [
    { grade: 'A',  min: 80, max: 100, point: 4.0 },
    { grade: 'B+', min: 75, max: 79,  point: 3.5 },
    { grade: 'B',  min: 70, max: 74,  point: 3.0 },
    { grade: 'C+', min: 65, max: 69,  point: 2.5 },
    { grade: 'C',  min: 60, max: 64,  point: 2.0 },
    { grade: 'D+', min: 55, max: 59,  point: 1.5 },
    { grade: 'D',  min: 50, max: 54,  point: 1.0 },
    { grade: 'F',  min: 0,  max: 49,  point: 0.0 },
];

const BADGE_COLORS = {
    'A': 'success', 'B+': 'primary', 'B': 'primary',
    'C+': 'info', 'C': 'info', 'D+': 'warning', 'D': 'warning', 'F': 'danger'
};

function computeGrade(total) {
    for (const row of GRADE_SCALE) {
        if (total >= row.min && total <= row.max) return row;
    }
    return { grade: 'F', point: 0.0 };
}

function computeRow(idx) {
    const ca   = parseFloat(document.getElementById(`ca-${idx}`)?.value) || 0;
    const exam = parseFloat(document.getElementById(`exam-${idx}`)?.value) || 0;

    if (ca === 0 && exam === 0) return;

    const total    = Math.round((ca + exam) * 100) / 100;
    const computed = computeGrade(total);
    const color    = BADGE_COLORS[computed.grade] || 'grey';

    document.getElementById(`total-${idx}`).textContent = total.toFixed(1);

    const gradeBadge = document.getElementById(`grade-${idx}`);
    gradeBadge.textContent = computed.grade;
    gradeBadge.className   = `badge badge-${color}`;

    document.getElementById(`gp-${idx}`).textContent = computed.point.toFixed(1);
}

// Compute all rows on load for pre-filled values
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[id^="ca-"]').forEach(el => {
        const idx = el.id.split('-')[1];
        if (el.value) computeRow(idx);
    });
});
</script>
@endpush
