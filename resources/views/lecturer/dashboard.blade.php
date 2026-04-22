@extends('layouts.app')

@section('title', 'Lecturer Dashboard — Analytics LMS')
@section('page-title', 'Lecturer Dashboard')

@section('sidebar-nav')
    @include('lecturer.partials.sidebar')
@endsection

@section('content')

{{-- Page header --}}
<div class="page-header animate-in">
    <h1 class="page-title">Good morning, {{ $lecturer->rank }} {{ explode(' ', $user->name)[1] ?? $user->name }} 👋</h1>
    <p class="page-subtitle">
        @if($atRiskCount > 0)
            You have <strong>{{ $atRiskCount }} at-risk {{ Str::plural('student', $atRiskCount) }}</strong> across your courses this semester.
        @else
            All your students are performing well this semester.
        @endif
    </p>
</div>

{{-- ─── Stat Cards ──────────────────────────────────────────────────────── --}}
<div class="stats-grid">

    {{-- Total Students --}}
    <div class="stat-card accent-gold animate-in delay-1">
        <div class="stat-icon icon-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-value">{{ $totalStudents }}</div>
        <div class="stat-label">My Students</div>
        <div class="stat-change" style="color:var(--grey-400);">
            {{ $currentYear }} Sem {{ $currentSemester }}
        </div>
    </div>

    {{-- Courses --}}
    <div class="stat-card accent-info animate-in delay-2">
        <div class="stat-icon icon-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div class="stat-value">{{ $courseStats->count() }}</div>
        <div class="stat-label">Courses This Semester</div>
        <div class="stat-change" style="color:var(--grey-400);">
            {{ $lecturer->department->name ?? '—' }}
        </div>
    </div>

    {{-- At-Risk --}}
    <div class="stat-card accent-danger animate-in delay-3">
        <div class="stat-icon icon-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
        </div>
        <div class="stat-value">{{ $atRiskCount }}</div>
        <div class="stat-label">At-Risk Students</div>
        <div class="stat-change {{ $atRiskCount > 0 ? 'down' : 'up' }}" style="{{ $atRiskCount === 0 ? 'color:var(--success)' : '' }}">
            {{ $highRisk }} high · {{ $mediumRisk }} medium risk
        </div>
    </div>

    {{-- Average CGPA --}}
    <div class="stat-card accent-success animate-in delay-4">
        <div class="stat-icon icon-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div class="stat-value">{{ number_format($avgCgpa, 2) }}</div>
        <div class="stat-label">Class Avg CGPA</div>
        <div class="stat-change {{ $avgCgpa >= 2.5 ? 'up' : 'down' }}">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                @if($avgCgpa >= 2.5)
                    <polyline points="18 15 12 9 6 15"/>
                @else
                    <polyline points="6 9 12 15 18 9"/>
                @endif
            </svg>
            {{ $avgCgpa >= 3.0 ? 'First Class average' : ($avgCgpa >= 2.5 ? 'Second Class Upper' : 'Needs improvement') }}
        </div>
    </div>
</div>

{{-- ─── At-Risk Students + My Courses ─────────────────────────────────── --}}
<div class="grid-2-1" style="margin-bottom:1.25rem;">

    {{-- At-Risk Students Table --}}
    <div class="card animate-in delay-1">
        <div class="card-header">
            <div>
                <div class="card-title">At-Risk Students</div>
                <div class="card-subtitle">CGPA below 2.5 — may need your support</div>
            </div>
        </div>

        @if($atRiskStudents->isEmpty())
            <div style="padding:2.5rem;text-align:center;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--success)" stroke-width="1.5" style="margin:0 auto 0.75rem;display:block;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <div style="font-size:0.85rem;color:var(--grey-500);">All your students are performing well!</div>
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Level</th>
                        <th>CGPA</th>
                        <th>Standing</th>
                        <th>Risk</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($atRiskStudents as $s)
                    @php
                        $riskLevel = $s->cumulative_gpa < 1.5 ? 'high' : 'medium';
                        $tlClass   = $riskLevel === 'high' ? 'tl-red' : 'tl-amber';
                        $badgeColor = $riskLevel === 'high' ? 'badge-danger' : 'badge-warning';
                    @endphp
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.6rem;">
                                <div class="avatar">{{ strtoupper(substr($s->name, 0, 2)) }}</div>
                                <div>
                                    <div style="font-weight:500;font-size:0.83rem;">{{ $s->name }}</div>
                                    <div style="font-size:0.7rem;color:var(--grey-400);">{{ $s->index_number }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-gold">Level {{ $s->current_level }}</span>
                        </td>
                        <td>
                            <span style="font-weight:700;color:{{ $s->cumulative_gpa < 1.5 ? 'var(--danger)' : 'var(--warning)' }};">
                                {{ number_format($s->cumulative_gpa, 2) }}
                            </span>
                        </td>
                        <td style="font-size:0.78rem;color:var(--grey-500);">
                            {{ $s->academic_standing }}
                        </td>
                        <td>
                            <span class="badge {{ $badgeColor }}">
                                <span class="badge-dot" style="background:currentColor;"></span>
                                {{ ucfirst($riskLevel) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- My Courses --}}
    <div class="card animate-in delay-2">
        <div class="card-header">
            <div class="card-title">My Courses</div>
            <div class="card-subtitle">{{ $currentYear }} · Semester {{ $currentSemester }}</div>
        </div>
        <div class="card-body">
            @if($courseStats->isEmpty())
                <div style="text-align:center;padding:2rem;color:var(--grey-400);font-size:0.85rem;">
                    No courses assigned this semester.
                </div>
            @else
                <div style="display:flex;flex-direction:column;gap:1rem;">
                    @foreach($courseStats as $c)
                    <div style="padding:1rem;background:var(--grey-50);border-radius:10px;border:1px solid var(--grey-200);">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.5rem;">
                            <div>
                                <div style="font-size:0.72rem;color:var(--gold);font-weight:600;letter-spacing:0.05em;">
                                    {{ $c['code'] }}
                                    @if($c['level'] !== '—') · Level {{ $c['level'] }} @endif
                                </div>
                                <div style="font-size:0.85rem;font-weight:500;color:var(--navy);">{{ $c['name'] }}</div>
                            </div>
                            @if($c['failing'] > 0)
                                <span class="badge badge-danger">{{ $c['failing'] }} failing</span>
                            @else
                                <span class="badge badge-success">All passing</span>
                            @endif
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;font-size:0.75rem;color:var(--grey-500);">
                            <span>{{ $c['enrolled'] }} enrolled</span>
                            <span>Avg GPA: <strong style="color:var(--navy);">{{ number_format($c['avg_gpa'], 2) }}</strong></span>
                        </div>
                        <div class="progress-bar" style="margin-top:0.5rem;">
                            <div class="progress-fill {{ $c['avg_gpa'] >= 3.0 ? 'fill-success' : ($c['avg_gpa'] >= 2.0 ? '' : 'fill-danger') }}"
                                 style="width:{{ ($c['avg_gpa'] / 4) * 100 }}%">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ─── Class CGPA Distribution Chart ──────────────────────────────────── --}}
<div class="card animate-in delay-3">
    <div class="card-header">
        <div>
            <div class="card-title">Class CGPA Distribution</div>
            <div class="card-subtitle">Across all my students · {{ $currentYear }} Semester {{ $currentSemester }}</div>
        </div>
    </div>
    <div class="card-body">
        @if($totalStudents === 0)
            <div style="text-align:center;padding:2rem;color:var(--grey-400);font-size:0.85rem;">
                No student data available yet.
            </div>
        @else
            <canvas id="classDistChart" height="70"></canvas>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if($totalStudents > 0)
    const ctx = document.getElementById('classDistChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                "Dean's List (≥3.5)",
                'First Class (3.0–3.49)',
                'Second Upper (2.5–2.99)',
                'Second Lower (2.0–2.49)',
                'Probation (1.5–1.99)',
                'At Risk (<1.5)'
            ],
            datasets: [{
                label: 'Number of Students',
                data: @json($gpaDistribution),
                backgroundColor: ['#16A34A','#2563EB','#C9922A','#9CA3AF','#D97706','#DC2626'],
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0B1F3A',
                    titleColor: '#E8B048',
                    bodyColor: '#fff',
                    padding: 10,
                    cornerRadius: 8,
                }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { size: 11 }, color: '#9CA3AF', stepSize: 1 }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 }, color: '#9CA3AF' }
                }
            }
        }
    });
    @endif
});
</script>
@endpush
