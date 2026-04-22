@extends('layouts.app')

@section('title', 'Transcript — Analytics LMS')
@section('page-title', 'Academic Transcript')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection
@section('content')

{{-- Header --}}
<div class="page-header animate-in" style="display:flex;align-items:center;justify-content:space-between;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <a href="{{ route('admin.grades.index') }}"
           style="width:36px;height:36px;border-radius:8px;border:1px solid var(--grey-200);display:flex;align-items:center;justify-content:center;color:var(--grey-500);text-decoration:none;flex-shrink:0;transition:all 0.15s;"
           onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
           onmouseout="this.style.borderColor='var(--grey-200)';this.style.color='var(--grey-500)'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <h1 class="page-title">Academic Transcript</h1>
            <p class="page-subtitle">{{ $student->user->name }} · {{ $student->index_number }}</p>
        </div>
    </div>
    <a href="{{ route('admin.grades.create', $student) }}"
       style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.7rem 1.25rem;background:var(--navy);color:white;border-radius:10px;text-decoration:none;font-size:0.875rem;font-weight:500;transition:all 0.2s;"
       onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='var(--navy)'">
        Enter / Edit Grades
    </a>
</div>

{{-- Student summary card --}}
<div class="card animate-in delay-1" style="margin-bottom:1.25rem;">
    <div class="card-body" style="display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem;padding:1.25rem;">
        @php
            $latestCgpa = $cgpaRecords->last();
        @endphp
        <div>
            <div style="font-size:0.72rem;color:var(--grey-400);text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Programme</div>
            <div style="font-size:0.88rem;font-weight:600;color:var(--navy);">{{ $student->programme->full_name ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size:0.72rem;color:var(--grey-400);text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Current Level</div>
            <div style="font-size:0.88rem;font-weight:600;color:var(--navy);">Level {{ $student->current_level }}</div>
        </div>
        <div>
            <div style="font-size:0.72rem;color:var(--grey-400);text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Cumulative GPA</div>
            <div style="font-size:1.4rem;font-weight:700;color:{{ ($latestCgpa?->cumulative_gpa ?? 0) >= 2.0 ? 'var(--navy)' : 'var(--danger)' }};">
                {{ $latestCgpa ? number_format($latestCgpa->cumulative_gpa, 2) : '—' }}
            </div>
        </div>
        <div>
            <div style="font-size:0.72rem;color:var(--grey-400);text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Academic Standing</div>
            @if($latestCgpa)
                <span class="badge badge-{{ $latestCgpa->standing_color }}" style="font-size:0.78rem;">
                    {{ $latestCgpa->academic_standing }}
                </span>
            @else
                <span style="font-size:0.85rem;color:var(--grey-400);">No records yet</span>
            @endif
        </div>
    </div>
</div>

{{-- Semester records --}}
@if($semesterRecords->isEmpty())
    <div class="card animate-in delay-2" style="padding:3rem;text-align:center;">
        <div style="font-size:0.9rem;color:var(--grey-400);">No grade records found for this student.</div>
        <a href="{{ route('admin.grades.create', $student) }}"
           style="display:inline-block;margin-top:1rem;color:var(--gold);font-size:0.85rem;font-weight:500;text-decoration:none;">
            → Enter grades now
        </a>
    </div>
@else
    @foreach($semesterRecords as $key => $records)
    @php
        [$year, $sem] = explode('|', $key);
        $cgpa = $cgpaRecords[$key] ?? null;
    @endphp
    <div class="card animate-in delay-2" style="margin-bottom:1.25rem;">
        <div class="card-header">
            <div>
                <div class="card-title">{{ $year }} — Semester {{ $sem }}</div>
                <div class="card-subtitle">Level {{ $records->first()->level }}</div>
            </div>
            @if($cgpa)
            <div style="display:flex;gap:1.5rem;text-align:right;">
                <div>
                    <div style="font-size:0.7rem;color:var(--grey-400);text-transform:uppercase;letter-spacing:0.07em;">Sem GPA</div>
                    <div style="font-size:1.1rem;font-weight:700;color:var(--navy);">{{ number_format($cgpa->semester_gpa, 2) }}</div>
                </div>
                <div>
                    <div style="font-size:0.7rem;color:var(--grey-400);text-transform:uppercase;letter-spacing:0.07em;">CGPA</div>
                    <div style="font-size:1.1rem;font-weight:700;color:var(--navy);">{{ number_format($cgpa->cumulative_gpa, 2) }}</div>
                </div>
                <div>
                    <div style="font-size:0.7rem;color:var(--grey-400);text-transform:uppercase;letter-spacing:0.07em;">Standing</div>
                    <span class="badge badge-{{ $cgpa->standing_color }}" style="font-size:0.72rem;">
                        {{ $cgpa->academic_standing }}
                    </span>
                </div>
            </div>
            @endif
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Course</th>
                    <th style="text-align:center;">Credits</th>
                    <th style="text-align:center;">CA (/30)</th>
                    <th style="text-align:center;">Exam (/70)</th>
                    <th style="text-align:center;">Total</th>
                    <th style="text-align:center;">Grade</th>
                    <th style="text-align:center;">Points</th>
                    <th style="text-align:center;">Weighted</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:0.78rem;color:var(--gold);">{{ $record->course->code }}</div>
                        <div style="font-size:0.83rem;color:var(--grey-900);">{{ $record->course->name }}</div>
                    </td>
                    <td style="text-align:center;font-weight:600;color:var(--navy);">{{ $record->credit_hours }}</td>
                    <td style="text-align:center;color:var(--grey-700);">{{ number_format($record->continuous_assessment, 1) }}</td>
                    <td style="text-align:center;color:var(--grey-700);">{{ number_format($record->exam_score, 1) }}</td>
                    <td style="text-align:center;font-weight:600;color:var(--navy);">{{ number_format($record->total_score, 1) }}</td>
                    <td style="text-align:center;">
                        <span class="badge badge-{{ $record->grade_badge_color }}">{{ $record->grade }}</span>
                    </td>
                    <td style="text-align:center;font-weight:600;color:var(--grey-700);">{{ number_format($record->grade_point, 1) }}</td>
                    <td style="text-align:center;color:var(--grey-500);">{{ number_format($record->weighted_grade_point, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Semester totals --}}
        @if($cgpa)
        <div style="padding:0.75rem 1.25rem;border-top:1px solid var(--grey-100);display:flex;gap:2rem;justify-content:flex-end;font-size:0.8rem;color:var(--grey-600);">
            <span>Credits Attempted: <strong style="color:var(--navy);">{{ $cgpa->credits_attempted }}</strong></span>
            <span>Credits Earned: <strong style="color:var(--success);">{{ $cgpa->credits_earned }}</strong></span>
            <span>Passed: <strong style="color:var(--success);">{{ $cgpa->courses_passed }}</strong></span>
            <span>Failed: <strong style="color:var(--danger);">{{ $cgpa->courses_failed }}</strong></span>
        </div>
        @endif
    </div>
    @endforeach
@endif

@endsection
