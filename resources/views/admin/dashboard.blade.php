@extends('layouts.app')

@section('title', 'Admin Dashboard — Analytics LMS')
@section('page-title', 'Admin Dashboard')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection

@section('content')

<div class="page-header animate-in">
    <h1 class="page-title">Good morning, {{ explode(' ', $user->name)[0] }} 👋</h1>
    <p class="page-subtitle">
        Academic performance overview · {{ now()->format('l, d F Y') }}
    </p>
</div>

{{-- ─── Stat Cards ──────────────────────────────────────────────────────── --}}
<div class="stats-grid">

    <div class="stat-card accent-gold animate-in delay-1">
        <div class="stat-icon icon-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-value">{{ number_format($totalStudents) }}</div>
        <div class="stat-label">Active Students</div>
        <div class="stat-change" style="color:var(--grey-400);">
            {{ number_format($totalGraduated) }} graduated · {{ number_format($totalWithdrawn) }} withdrawn
        </div>
    </div>

    <div class="stat-card accent-info animate-in delay-2">
        <div class="stat-icon icon-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        </div>
        <div class="stat-value">{{ number_format($totalLecturers) }}</div>
        <div class="stat-label">Active Lecturers</div>
        <div class="stat-change" style="color:var(--grey-400);">Academic staff on record</div>
    </div>

    <div class="stat-card accent-danger animate-in delay-3">
        <div class="stat-icon icon-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div class="stat-value">{{ number_format($atRiskCount) }}</div>
        <div class="stat-label">At-Risk Students</div>
        <div class="stat-change down">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            @if($totalStudents > 0)
                {{ number_format(($atRiskCount / ($totalStudents + $totalGraduated + $totalWithdrawn)) * 100, 1) }}% of all students
            @endif
        </div>
    </div>

    <div class="stat-card accent-success animate-in delay-4">
        <div class="stat-icon icon-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div class="stat-value">{{ number_format($avgCgpa, 2) }}</div>
        <div class="stat-label">Average CGPA</div>
        <div class="stat-change {{ $avgCgpa >= 2.5 ? 'up' : 'down' }}">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                @if($avgCgpa >= 2.5)
                    <polyline points="18 15 12 9 6 15"/>
                @else
                    <polyline points="6 9 12 15 18 9"/>
                @endif
            </svg>
            {{ $avgCgpa >= 3.0 ? 'First Class average' : ($avgCgpa >= 2.5 ? 'Second Class Upper' : 'Below Second Class') }}
        </div>
    </div>
</div>

{{-- ─── Charts Row ──────────────────────────────────────────────────────── --}}
<div class="grid-2-1" style="margin-bottom:1.25rem;">

    <div class="card animate-in delay-1">
        <div class="card-header">
            <div>
                <div class="card-title">Average CGPA Trend</div>
                <div class="card-subtitle">Semester-by-semester across all students</div>
            </div>
        </div>
        <div class="card-body">
            @if($gpaTrend->isEmpty())
                <div style="text-align:center;padding:2rem;color:var(--grey-400);font-size:0.85rem;">
                    No grade data available yet.
                </div>
            @else
                <canvas id="gpaTrendChart" height="100"></canvas>
            @endif
        </div>
    </div>

    <div class="card animate-in delay-2">
        <div class="card-header">
            <div>
                <div class="card-title">Risk Distribution</div>
                <div class="card-subtitle">Based on current CGPA</div>
            </div>
            <a href="{{ route('admin.predictions.index') }}" class="card-link">View predictions →</a>
        </div>
        <div class="card-body">
            @php
                $totalForRisk = $highRisk + $mediumRisk + $lowRisk;
                $lowPct    = $totalForRisk > 0 ? round(($lowRisk    / $totalForRisk) * 100) : 0;
                $medPct    = $totalForRisk > 0 ? round(($mediumRisk / $totalForRisk) * 100) : 0;
                $highPct   = $totalForRisk > 0 ? round(($highRisk   / $totalForRisk) * 100) : 0;
            @endphp
            <canvas id="riskChart" height="160"></canvas>
            <div style="display:flex;flex-direction:column;gap:0.6rem;margin-top:1.25rem;">
                <div style="display:flex;align-items:center;justify-content:space-between;font-size:0.8rem;">
                    <span style="display:flex;align-items:center;gap:0.4rem;color:var(--grey-700);">
                        <span style="width:10px;height:10px;border-radius:50%;background:var(--success);display:inline-block;"></span>
                        Low Risk (CGPA ≥ 2.5)
                    </span>
                    <span style="font-weight:600;color:var(--grey-900);">
                        {{ number_format($lowRisk) }} <span style="color:var(--grey-400);font-weight:400;">({{ $lowPct }}%)</span>
                    </span>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;font-size:0.8rem;">
                    <span style="display:flex;align-items:center;gap:0.4rem;color:var(--grey-700);">
                        <span style="width:10px;height:10px;border-radius:50%;background:var(--warning);display:inline-block;"></span>
                        Medium Risk (1.5 – 2.49)
                    </span>
                    <span style="font-weight:600;color:var(--grey-900);">
                        {{ number_format($mediumRisk) }} <span style="color:var(--grey-400);font-weight:400;">({{ $medPct }}%)</span>
                    </span>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;font-size:0.8rem;">
                    <span style="display:flex;align-items:center;gap:0.4rem;color:var(--grey-700);">
                        <span style="width:10px;height:10px;border-radius:50%;background:var(--danger);display:inline-block;"></span>
                        High Risk (CGPA &lt; 1.5)
                    </span>
                    <span style="font-weight:600;color:var(--grey-900);">
                        {{ number_format($highRisk) }} <span style="color:var(--grey-400);font-weight:400;">({{ $highPct }}%)</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ─── At-Risk Students + GPA Distribution ────────────────────────────── --}}
<div class="grid-2" style="margin-bottom:1.25rem;">

    <div class="card animate-in delay-1">
        <div class="card-header">
            <div>
                <div class="card-title">Lowest Performing Students</div>
                <div class="card-subtitle">CGPA below 2.0 — requiring intervention</div>
            </div>
            <a href="{{ route('admin.users.index', ['role' => 2]) }}" class="card-link">View all →</a>
        </div>

        @if($atRiskStudents->isEmpty())
            <div style="padding:2rem;text-align:center;color:var(--grey-400);font-size:0.85rem;">
                No at-risk students found. 🎉
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Programme</th>
                        <th>CGPA</th>
                        <th>Standing</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($atRiskStudents as $s)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.6rem;">
                                <div class="avatar">{{ strtoupper(substr($s->name, 0, 2)) }}</div>
                                <div>
                                    <div style="font-weight:500;font-size:0.83rem;color:var(--grey-900);">
                                        {{ $s->name }}
                                    </div>
                                    <div style="font-size:0.72rem;color:var(--grey-400);">
                                        {{ $s->index_number }} · Level {{ $s->current_level }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:0.78rem;color:var(--grey-500);">
                            {{ $s->degree_type }} {{ $s->programme_name }}
                        </td>
                        <td>
                            <span style="font-weight:700;color:{{ $s->cumulative_gpa < 1.5 ? 'var(--danger)' : 'var(--warning)' }};">
                                {{ number_format($s->cumulative_gpa, 2) }}
                            </span>
                        </td>
                        <td>
                            @php
                                $badgeColor = match(true) {
                                    $s->cumulative_gpa < 1.5 => 'badge-danger',
                                    $s->cumulative_gpa < 2.0 => 'badge-warning',
                                    default                  => 'badge-info',
                                };
                            @endphp
                            <span class="badge {{ $badgeColor }}">
                                {{ $s->academic_standing }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card animate-in delay-2">
        <div class="card-header">
            <div>
                <div class="card-title">GPA Distribution</div>
                <div class="card-subtitle">Students by academic classification</div>
            </div>
        </div>
        <div class="card-body">
            @php
            $distTotal = array_sum($gpaDistribution);
            $distItems = [
                ['label' => "Dean's List (≥ 3.5)",       'key' => 'first_class',       'color' => 'fill-success'],
                ['label' => 'First Class (3.0 – 3.49)',  'key' => 'second_upper',      'color' => ''],
                ['label' => 'Second Upper (2.5 – 2.99)', 'key' => 'second_lower',      'color' => 'fill-info'],
                ['label' => 'Second Lower (2.0 – 2.49)', 'key' => 'pass',              'color' => 'fill-warning'],
                ['label' => 'Probation (1.5 – 1.99)',    'key' => 'probation',         'color' => 'fill-danger'],
                ['label' => 'Dismissal Warning (< 1.5)', 'key' => 'dismissal_warning', 'color' => 'fill-danger'],
            ];
            @endphp
            <div style="display:flex;flex-direction:column;gap:1rem;">
                @foreach($distItems as $item)
                @php
                    $count = $gpaDistribution[$item['key']] ?? 0;
                    $pct   = $distTotal > 0 ? round(($count / $distTotal) * 100, 1) : 0;
                @endphp
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.3rem;">
                        <div style="font-size:0.78rem;color:var(--grey-700);">{{ $item['label'] }}</div>
                        <div style="font-size:0.78rem;font-weight:600;color:var(--navy);">
                            {{ number_format($count) }}
                            <span style="color:var(--grey-400);font-weight:400;">({{ $pct }}%)</span>
                        </div>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill {{ $item['color'] }}" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ─── Recent Alerts ───────────────────────────────────────────────────── --}}
<div class="card animate-in delay-3">
    <div class="card-header">
        <div>
            <div class="card-title">Recent Alerts</div>
            <div class="card-subtitle">System-generated and manual alerts</div>
        </div>
    </div>

    @if($recentAlerts->isEmpty())
        <div style="padding:2rem;text-align:center;color:var(--grey-400);font-size:0.85rem;">
            No alerts yet. Alerts will appear here once predictions have been run.
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Alert Type</th>
                    <th>Severity</th>
                    <th>Programme</th>
                    <th>Generated</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentAlerts as $alert)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.5rem;">
                            <div class="avatar" style="width:28px;height:28px;font-size:0.65rem;">
                                {{ strtoupper(substr($alert->student->user->name ?? 'NA', 0, 2)) }}
                            </div>
                            <span style="font-weight:500;font-size:0.83rem;">
                                {{ $alert->student->user->name ?? '—' }}
                            </span>
                        </div>
                    </td>
                    <td style="font-size:0.82rem;">{{ $alert->title }}</td>
                    <td>
                        <span class="badge badge-{{ $alert->severity_color }}">
                            {{ ucfirst($alert->severity) }}
                        </span>
                    </td>
                    <td style="font-size:0.78rem;color:var(--grey-500);">
                        {{ $alert->student->programme->full_name ?? '—' }}
                    </td>
                    <td style="font-size:0.78rem;color:var(--grey-400);">
                        {{ $alert->created_at->diffForHumans() }}
                    </td>
                    <td>
                        @if(!$alert->is_read)
                            <span class="badge badge-gold">New</span>
                        @else
                            <span style="font-size:0.75rem;color:var(--grey-400);">Read</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    @if($gpaTrend->isNotEmpty())
    const gpaTrendCtx = document.getElementById('gpaTrendChart').getContext('2d');
    new Chart(gpaTrendCtx, {
        type: 'line',
        data: {
            labels: @json($gpaTrend->pluck('label')),
            datasets: [{
                label: 'Average CGPA',
                data: @json($gpaTrend->pluck('avg_cgpa')),
                borderColor: '#C9922A',
                backgroundColor: 'rgba(201,146,42,0.08)',
                borderWidth: 2.5,
                pointBackgroundColor: '#C9922A',
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4,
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
                    min: 0, max: 4,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { size: 11 }, color: '#9CA3AF' }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10 }, color: '#9CA3AF', maxRotation: 45, maxTicksLimit: 8 }
                }
            }
        }
    });
    @endif

    const riskCtx = document.getElementById('riskChart').getContext('2d');
    new Chart(riskCtx, {
        type: 'doughnut',
        data: {
            labels: ['Low Risk', 'Medium Risk', 'High Risk'],
            datasets: [{
                data: [{{ $lowRisk }}, {{ $mediumRisk }}, {{ $highRisk }}],
                backgroundColor: ['#16A34A', '#D97706', '#DC2626'],
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0B1F3A',
                    titleColor: '#E8B048',
                    bodyColor: '#fff',
                    padding: 10,
                    cornerRadius: 8,
                }
            }
        }
    });
});
</script>
@endpush
