@extends('layouts.app')

@section('title', 'My Dashboard — Analytics LMS')
@section('page-title', 'My Dashboard')

@section('sidebar-nav')
    @include('student.partials.sidebar')
@endsection
@section('content')

{{-- Page header --}}
<div class="page-header animate-in">
    <h1 class="page-title">Hello, {{ explode(' ', $user->name)[0] }} 👋</h1>
    <p class="page-subtitle">
        {{ $student->programme->full_name ?? 'BSc Computer Science' }}
        &nbsp;·&nbsp; Level {{ $student->current_level }}
        &nbsp;·&nbsp; Index: <strong>{{ $student->index_number }}</strong>
        &nbsp;·&nbsp; {{ $student->academic_year }}
    </p>
</div>

{{-- ─── Traffic Light Prediction Banner ───────────────────────────────── --}}
@php
    // Derive traffic light from prediction or fall back to CGPA
    $tlColor      = '#16A34A';
    $tlBorder     = '#16A34A';
    $tlBg         = 'rgba(22,163,74,0.15)';
    $tlLabel      = 'ON TRACK';
    $tlLabelColor = '#4ADE80';
    $tlMessage    = 'Keep up the good work and maintain your study habits.';
    $tlIcon       = '<polyline points="20 6 9 17 4 12"/>';
    $confidence   = null;
    $aiPowered    = false;

    if ($prediction) {
        $aiPowered  = true;
        $confidence = number_format($prediction->confidence_score * 100, 1) . '%';
        $tlMessage  = $prediction->student_message;

        if ($prediction->traffic_light === 'red') {
            $tlColor = '#DC2626'; $tlBorder = '#DC2626';
            $tlBg = 'rgba(220,38,38,0.15)'; $tlLabel = 'NEEDS SUPPORT';
            $tlLabelColor = '#FCA5A5';
            $tlIcon = '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>';
        } elseif ($prediction->traffic_light === 'amber') {
            $tlColor = '#D97706'; $tlBorder = '#D97706';
            $tlBg = 'rgba(217,119,6,0.15)'; $tlLabel = 'NEEDS ATTENTION';
            $tlLabelColor = '#FCD34D';
            $tlIcon = '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>';
        }
    } elseif ($latestCgpa) {
        // No prediction yet — derive traffic light from CGPA
        $cgpaVal = (float) $latestCgpa->cumulative_gpa;
        if ($cgpaVal < 1.5) {
            $tlColor = '#DC2626'; $tlBorder = '#DC2626';
            $tlBg = 'rgba(220,38,38,0.15)'; $tlLabel = 'NEEDS SUPPORT';
            $tlLabelColor = '#FCA5A5';
            $tlMessage = 'Your CGPA indicates you may need additional academic support. Please speak with your academic advisor as soon as possible.';
            $tlIcon = '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>';
        } elseif ($cgpaVal < 2.5) {
            $tlColor = '#D97706'; $tlBorder = '#D97706';
            $tlBg = 'rgba(217,119,6,0.15)'; $tlLabel = 'NEEDS ATTENTION';
            $tlLabelColor = '#FCD34D';
            $tlMessage = 'Your performance shows some areas that need attention. Consider visiting your lecturer during office hours.';
            $tlIcon = '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>';
        }
    }
@endphp

<div style="background:linear-gradient(135deg,#0B1F3A,#122848);border-radius:14px;padding:1.5rem;margin-bottom:1.75rem;display:flex;align-items:center;justify-content:space-between;gap:1.5rem;position:relative;overflow:hidden;" class="animate-in delay-1">
    <div style="position:absolute;inset:0;background-image:repeating-linear-gradient(45deg,transparent,transparent 20px,rgba(201,146,42,0.04) 20px,rgba(201,146,42,0.04) 21px);pointer-events:none;"></div>

    <div style="position:relative;z-index:1;flex:1;">
        <div style="font-size:0.72rem;color:var(--gold-light);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:0.4rem;font-weight:500;">
            Next Semester Outlook · {{ $aiPowered ? 'Powered by AI' : 'Based on Current Performance' }}
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:white;margin-bottom:0.5rem;">
            @if($tlLabel === 'ON TRACK')
                You are on track for a strong semester.
            @elseif($tlLabel === 'NEEDS ATTENTION')
                Some areas need your attention.
            @else
                Academic support is recommended.
            @endif
        </div>
        <div style="font-size:0.85rem;color:rgba(255,255,255,0.65);line-height:1.6;max-width:500px;">
            {{ $tlMessage }}
        </div>
    </div>

    <div style="position:relative;z-index:1;display:flex;flex-direction:column;align-items:center;gap:0.75rem;flex-shrink:0;">
        <div style="width:80px;height:80px;border-radius:50%;background:{{ $tlBg }};border:3px solid {{ $tlBorder }};display:flex;align-items:center;justify-content:center;">
            <div style="width:52px;height:52px;border-radius:50%;background:{{ $tlColor }};display:flex;align-items:center;justify-content:center;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">{!! $tlIcon !!}</svg>
            </div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:0.75rem;font-weight:600;color:{{ $tlLabelColor }};letter-spacing:0.05em;">{{ $tlLabel }}</div>
            @if($confidence)
                <div style="font-size:0.68rem;color:rgba(255,255,255,0.4);margin-top:0.15rem;">{{ $confidence }} confidence</div>
            @endif
        </div>
    </div>
</div>

{{-- ─── Stat Cards ──────────────────────────────────────────────────────── --}}
<div class="stats-grid">

    {{-- CGPA --}}
    <div class="stat-card accent-gold animate-in delay-1">
        <div class="stat-icon icon-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div class="stat-value">
            {{ $latestCgpa ? number_format($latestCgpa->cumulative_gpa, 2) : '—' }}
        </div>
        <div class="stat-label">Current CGPA</div>
        <div class="stat-change {{ $cgpaChange !== null && $cgpaChange >= 0 ? 'up' : 'down' }}">
            @if($cgpaChange !== null)
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    @if($cgpaChange >= 0)
                        <polyline points="18 15 12 9 6 15"/>
                    @else
                        <polyline points="6 9 12 15 18 9"/>
                    @endif
                </svg>
                {{ $cgpaChange >= 0 ? '+' : '' }}{{ number_format($cgpaChange, 2) }} from last semester
            @else
                <span style="color:var(--grey-400);">First recorded semester</span>
            @endif
        </div>
    </div>

    {{-- Courses --}}
    <div class="stat-card accent-info animate-in delay-2">
        <div class="stat-icon icon-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div class="stat-value">{{ $currentGrades->count() }}</div>
        <div class="stat-label">Courses This Semester</div>
        <div class="stat-change" style="color:var(--grey-400);">
            {{ $currentGrades->sum('credit_hours') }} credit hours total
        </div>
    </div>

    {{-- Semesters --}}
    <div class="stat-card accent-success animate-in delay-3">
        <div class="stat-icon icon-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div class="stat-value">{{ $semesterHistory->count() }}</div>
        <div class="stat-label">Semesters Completed</div>
        <div class="stat-change" style="color:var(--grey-400);">
            Since {{ $student->enrollment_year }}/{{ $student->enrollment_year + 1 }}
        </div>
    </div>

    {{-- Alerts --}}
    <div class="stat-card accent-warning animate-in delay-4">
        <div class="stat-icon icon-warning">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"/></svg>
        </div>
        <div class="stat-value">{{ $unreadCount }}</div>
        <div class="stat-label">Unread Alerts</div>
        <div class="stat-change" style="color:{{ $unreadCount > 0 ? 'var(--warning)' : 'var(--grey-400)' }};">
            {{ $unreadCount > 0 ? 'Requires your attention' : 'All caught up' }}
        </div>
    </div>
</div>

{{-- ─── GPA Trend + Current Courses ────────────────────────────────────── --}}
<div class="grid-2-1" style="margin-bottom:1.25rem;">

    {{-- GPA Trend Chart --}}
    <div class="card animate-in delay-1">
        <div class="card-header">
            <div>
                <div class="card-title">My CGPA Trend</div>
                <div class="card-subtitle">Semester-by-semester performance</div>
            </div>
            @if($latestCgpa)
                <span class="badge badge-{{ $latestCgpa->standing_color }}">
                    {{ $latestCgpa->academic_standing }}
                </span>
            @endif
        </div>
        <div class="card-body">
            @if($gpaTrend->isEmpty())
                <div style="text-align:center;padding:2rem;color:var(--grey-400);font-size:0.85rem;">
                    No grade records yet.
                </div>
            @else
                <canvas id="studentGpaChart" height="110"></canvas>
            @endif
        </div>
    </div>

    {{-- Current Semester Courses --}}
    <div class="card animate-in delay-2">
        <div class="card-header">
            <div class="card-title">Current Courses</div>
            <div class="card-subtitle">
                @if($latestCgpa)
                    Sem {{ $latestCgpa->semester }} · {{ $latestCgpa->academic_year }}
                @else
                    No semester data yet
                @endif
            </div>
        </div>
        <div class="card-body">
            @if($currentGrades->isEmpty())
                <div style="text-align:center;padding:2rem;color:var(--grey-400);font-size:0.85rem;">
                    No courses for current semester.
                </div>
            @else
                <div style="display:flex;flex-direction:column;gap:0.85rem;">
                    @foreach($currentGrades as $rec)
                    <div style="padding:0.9rem;background:var(--grey-50);border-radius:10px;border:1px solid var(--grey-200);">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.35rem;">
                            <div style="font-size:0.72rem;color:var(--gold);font-weight:600;">
                                {{ $rec->course->code }}
                            </div>
                            <span class="badge badge-{{ $rec->grade_badge_color }}">
                                {{ $rec->grade }} ({{ number_format($rec->grade_point, 1) }})
                            </span>
                        </div>
                        <div style="font-size:0.84rem;font-weight:500;color:var(--navy);margin-bottom:0.4rem;">
                            {{ $rec->course->name }}
                        </div>
                        <div style="font-size:0.75rem;color:var(--grey-500);">
                            CA: {{ number_format($rec->continuous_assessment, 1) }}/30
                            &nbsp;·&nbsp;
                            Exam: {{ number_format($rec->exam_score, 1) }}/70
                            &nbsp;·&nbsp;
                            Total: {{ number_format($rec->total_score, 1) }}
                        </div>
                        <div class="progress-bar" style="margin-top:0.4rem;">
                            <div class="progress-fill fill-{{ $rec->grade === 'F' ? 'danger' : 'info' }}"
                                 style="width:{{ ($rec->continuous_assessment / 30) * 100 }}%">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ─── Semester History + Recommendations ─────────────────────────────── --}}
<div class="grid-2" style="margin-bottom:1.25rem;">

    {{-- Semester History --}}
    <div class="card animate-in delay-1">
        <div class="card-header">
            <div class="card-title">Semester History</div>
            <div class="card-subtitle">Full academic record</div>
        </div>
        @if($semesterHistory->isEmpty())
            <div style="padding:2rem;text-align:center;color:var(--grey-400);font-size:0.85rem;">
                No semester records yet.
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Academic Year</th>
                        <th>Semester</th>
                        <th>Level</th>
                        <th>Sem GPA</th>
                        <th>CGPA</th>
                        <th>Standing</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($semesterHistory as $h)
                    <tr>
                        <td>{{ $h->academic_year }}</td>
                        <td>Semester {{ $h->semester }}</td>
                        <td><span class="badge badge-gold">Level {{ $h->level }}</span></td>
                        <td style="font-weight:600;color:var(--navy);">
                            {{ number_format($h->semester_gpa, 2) }}
                        </td>
                        <td style="font-weight:600;color:var(--navy);">
                            {{ number_format($h->cumulative_gpa, 2) }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $h->standing_color }}">
                                {{ $h->academic_standing }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Recommendations --}}
    <div class="card animate-in delay-2">
        <div class="card-header">
            <div class="card-title">Recommendations for You</div>
            <div class="card-subtitle">Based on your performance trends</div>
        </div>
        <div class="card-body">
            @php
            // Show DB recommendations if any, otherwise derive from CGPA
            $cgpaVal = $latestCgpa ? (float) $latestCgpa->cumulative_gpa : 0;
            $defaultRecs = $cgpaVal >= 3.0 ? [
                ['icon' => '📚', 'type' => 'Study Resources',
                 'title' => 'Maintain Your Excellence',
                 'msg'   => 'Your performance is excellent. Consider mentoring peers or taking on leadership roles in study groups.',
                 'color' => '#F0FDF4', 'border' => '#BBF7D0'],
                ['icon' => '🏆', 'type' => 'Achievement',
                 'title' => "Dean's List Target",
                 'msg'   => 'You are on track for a strong final year. Keep pushing towards your academic goals.',
                 'color' => '#FDF3E3', 'border' => '#FDE68A'],
            ] : ($cgpaVal >= 2.0 ? [
                ['icon' => '📖', 'type' => 'Academic Support',
                 'title' => 'Visit the Library',
                 'msg'   => 'Regular use of library resources is associated with improved academic performance. Aim for at least 3 study sessions per week.',
                 'color' => '#EFF6FF', 'border' => '#BFDBFE'],
                ['icon' => '👥', 'type' => 'Peer Learning',
                 'title' => 'Join a Study Group',
                 'msg'   => 'Students in study groups perform on average 0.3 GPA points higher. Connect with your coursemates.',
                 'color' => '#FDF3E3', 'border' => '#FDE68A'],
            ] : [
                ['icon' => '🆘', 'type' => 'Urgent Support',
                 'title' => 'Speak With Your Advisor',
                 'msg'   => 'Your current performance suggests you need immediate academic support. Please visit the Academic Support Centre.',
                 'color' => '#FEF2F2', 'border' => '#FECACA'],
                ['icon' => '📞', 'type' => 'Counselling',
                 'title' => 'Book a Counselling Session',
                 'msg'   => 'Academic counselling is available free of charge. A counsellor can help you develop a study plan.',
                 'color' => '#FDF3E3', 'border' => '#FDE68A'],
            ]);
            @endphp

            <div style="display:flex;flex-direction:column;gap:0.9rem;">
                @if($recommendations->isNotEmpty())
                    @foreach($recommendations as $rec)
                    <div style="padding:1rem;border-radius:10px;background:var(--gold-pale);border:1px solid rgba(201,146,42,0.25);">
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.4rem;">
                            <span style="font-size:0.7rem;font-weight:600;color:var(--grey-500);letter-spacing:0.05em;text-transform:uppercase;">
                                {{ ucwords(str_replace('_', ' ', $rec->recommendation_type)) }}
                            </span>
                        </div>
                        <div style="font-size:0.85rem;font-weight:600;color:var(--navy);margin-bottom:0.3rem;">{{ $rec->title }}</div>
                        <div style="font-size:0.8rem;color:var(--grey-600);line-height:1.55;">{{ $rec->message }}</div>
                    </div>
                    @endforeach
                @else
                    @foreach($defaultRecs as $r)
                    <div style="padding:1rem;border-radius:10px;background:{{ $r['color'] }};border:1px solid {{ $r['border'] }};">
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.4rem;">
                            <span style="font-size:1rem;">{{ $r['icon'] }}</span>
                            <span style="font-size:0.7rem;font-weight:600;color:var(--grey-500);letter-spacing:0.05em;text-transform:uppercase;">{{ $r['type'] }}</span>
                        </div>
                        <div style="font-size:0.85rem;font-weight:600;color:var(--navy);margin-bottom:0.3rem;">{{ $r['title'] }}</div>
                        <div style="font-size:0.8rem;color:var(--grey-600);line-height:1.55;">{{ $r['msg'] }}</div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ─── Alerts ──────────────────────────────────────────────────────────── --}}
<div class="card animate-in delay-3">
    <div class="card-header">
        <div class="card-title">My Alerts</div>
        <div class="card-subtitle">Important notices from the system</div>
    </div>
    <div class="card-body">
        @if($recentAlerts->isEmpty())
            <div style="text-align:center;padding:2rem;color:var(--grey-400);font-size:0.85rem;">
                No alerts at this time. You're all caught up! 🎉
            </div>
        @else
            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                @foreach($recentAlerts as $alert)
                <div style="padding:1rem;border-radius:10px;border:1px solid {{ !$alert->is_read ? 'rgba(201,146,42,0.25)' : 'var(--grey-200)' }};display:flex;gap:0.85rem;align-items:flex-start;background:{{ !$alert->is_read ? 'var(--gold-pale)' : 'var(--grey-50)' }};">
                    <div style="flex:1;">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                            <div style="font-size:0.85rem;font-weight:600;color:var(--navy);">{{ $alert->title }}</div>
                            @if(!$alert->is_read)
                                <span class="badge badge-gold" style="flex-shrink:0;margin-left:0.5rem;">New</span>
                            @endif
                        </div>
                        <div style="font-size:0.8rem;color:var(--grey-600);margin-top:0.25rem;line-height:1.55;">
                            {{ $alert->message }}
                        </div>
                        <div style="font-size:0.72rem;color:var(--grey-400);margin-top:0.35rem;">
                            {{ $alert->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if($gpaTrend->isNotEmpty())
    const ctx = document.getElementById('studentGpaChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($gpaTrend->pluck('label')),
            datasets: [
                {
                    label: 'Semester GPA',
                    data: @json($gpaTrend->pluck('sgpa')),
                    borderColor: '#C9922A',
                    backgroundColor: 'rgba(201,146,42,0.08)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#C9922A',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4,
                },
                {
                    label: 'CGPA',
                    data: @json($gpaTrend->pluck('cgpa')),
                    borderColor: '#2563EB',
                    borderWidth: 2,
                    borderDash: [5, 4],
                    pointBackgroundColor: '#2563EB',
                    pointRadius: 3,
                    fill: false,
                    tension: 0.4,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { font: { size: 11 }, color: '#6B7280', boxWidth: 12 }
                },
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
                    ticks: {
                        font: { size: 10 },
                        color: '#9CA3AF',
                        maxRotation: 45,
                        maxTicksLimit: 8
                    }
                }
            }
        }
    });
    @endif
});
</script>
@endpush
