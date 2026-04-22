@extends('layouts.app')

@section('title', 'Student Prediction — {{ $student->user->name }}')
@section('page-title', 'Student Prediction Detail')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection
@section('content')

{{-- Back button --}}
<div style="margin-bottom:1.25rem;">
    <a href="{{ route('admin.predictions.index') }}"
       style="display:inline-flex;align-items:center;gap:0.4rem;font-size:0.85rem;color:var(--grey-500);text-decoration:none;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        Back to All Predictions
    </a>
</div>

{{-- ─── Student Header ──────────────────────────────────────────────────── --}}
<div style="background:linear-gradient(135deg,#0B1F3A,#122848);border-radius:16px;padding:2rem;margin-bottom:1.5rem;position:relative;overflow:hidden;" class="animate-in">
    <div style="position:absolute;inset:0;background-image:repeating-linear-gradient(45deg,transparent,transparent 20px,rgba(201,146,42,0.04) 20px,rgba(201,146,42,0.04) 21px);"></div>

    <div style="position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:2rem;flex-wrap:wrap;">

        {{-- Student info --}}
        <div style="display:flex;align-items:center;gap:1.25rem;">
            <div style="width:64px;height:64px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:700;color:white;font-family:'Playfair Display',serif;flex-shrink:0;">
                {{ strtoupper(substr($student->user->name, 0, 2)) }}
            </div>
            <div>
                <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:white;margin-bottom:0.25rem;">
                    {{ $student->user->name }}
                </div>
                <div style="font-size:0.85rem;color:rgba(255,255,255,0.6);">
                    {{ $student->index_number }}
                    &nbsp;·&nbsp; {{ $student->programme->full_name ?? 'N/A' }}
                    &nbsp;·&nbsp; Level {{ $student->current_level }}
                </div>
            </div>
        </div>

        {{-- Traffic Light --}}
        @if($prediction)
        @php
            $tlColor  = match($prediction->traffic_light) { 'green' => '#16A34A', 'amber' => '#D97706', 'red' => '#DC2626', default => '#9CA3AF' };
            $tlBg     = match($prediction->traffic_light) { 'green' => 'rgba(22,163,74,0.15)', 'amber' => 'rgba(217,119,6,0.15)', 'red' => 'rgba(220,38,38,0.15)', default => 'rgba(156,163,175,0.15)' };
            $tlLabel  = match($prediction->traffic_light) { 'green' => 'ON TRACK', 'amber' => 'NEEDS ATTENTION', 'red' => 'NEEDS SUPPORT', default => 'UNKNOWN' };
            $tlTextColor = match($prediction->traffic_light) { 'green' => '#4ADE80', 'amber' => '#FCD34D', 'red' => '#FCA5A5', default => '#9CA3AF' };
        @endphp
        <div style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;">
            <div style="width:80px;height:80px;border-radius:50%;background:{{ $tlBg }};border:3px solid {{ $tlColor }};display:flex;align-items:center;justify-content:center;">
                <div style="width:52px;height:52px;border-radius:50%;background:{{ $tlColor }};display:flex;align-items:center;justify-content:center;">
                    @if($prediction->traffic_light === 'green')
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    @elseif($prediction->traffic_light === 'amber')
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    @else
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                    @endif
                </div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:0.75rem;font-weight:700;color:{{ $tlTextColor }};letter-spacing:0.08em;">{{ $tlLabel }}</div>
                <div style="font-size:0.7rem;color:rgba(255,255,255,0.4);">{{ $prediction->confidence_percent }} confidence</div>
            </div>
        </div>
        @endif
    </div>
</div>

@if(!$prediction)
    <div style="text-align:center;padding:3rem;background:var(--grey-50);border-radius:12px;color:var(--grey-400);">
        No prediction available for this student yet. Click <strong>Run Predictions</strong> on the Predictions page.
    </div>
@else

{{-- ─── What the Model is Saying ───────────────────────────────────────── --}}
<div class="card animate-in delay-1" style="margin-bottom:1.25rem;">
    <div class="card-header">
        <div>
            <div class="card-title">What the Model is Saying</div>
            <div class="card-subtitle">Plain English summary of this student's prediction</div>
        </div>
        <span class="badge badge-info">{{ $prediction->model_used }}</span>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.25rem;">

            {{-- Predicted GPA --}}
            <div style="padding:1.25rem;background:var(--grey-50);border-radius:12px;border:1px solid var(--grey-200);text-align:center;">
                <div style="font-size:0.75rem;color:var(--grey-500);letter-spacing:0.05em;text-transform:uppercase;margin-bottom:0.5rem;">Predicted Next Semester GPA</div>
                <div style="font-size:2.5rem;font-weight:700;color:var(--navy);font-family:'Playfair Display',serif;line-height:1;">
                    {{ number_format($prediction->predicted_gpa, 2) }}
                </div>
                <div style="font-size:0.78rem;color:var(--grey-400);margin-top:0.4rem;">out of 4.00</div>
                <div style="margin-top:0.75rem;">
                    @php
                        $predictedStanding = match(true) {
                            $prediction->predicted_gpa >= 3.5 => ["Dean's List", 'success'],
                            $prediction->predicted_gpa >= 3.0 => ['First Class', 'info'],
                            $prediction->predicted_gpa >= 2.5 => ['Second Class Upper', 'info'],
                            $prediction->predicted_gpa >= 2.0 => ['Second Class Lower', 'warning'],
                            $prediction->predicted_gpa >= 1.5 => ['Probation', 'warning'],
                            default                           => ['Dismissal Warning', 'danger'],
                        };
                    @endphp
                    <span class="badge badge-{{ $predictedStanding[1] }}">{{ $predictedStanding[0] }}</span>
                </div>
            </div>

            {{-- Risk Level --}}
            <div style="padding:1.25rem;background:var(--grey-50);border-radius:12px;border:1px solid var(--grey-200);text-align:center;">
                <div style="font-size:0.75rem;color:var(--grey-500);letter-spacing:0.05em;text-transform:uppercase;margin-bottom:0.5rem;">Risk Level</div>
                <div style="font-size:1.75rem;font-weight:700;color:{{ $prediction->traffic_light === 'red' ? 'var(--danger)' : ($prediction->traffic_light === 'amber' ? 'var(--warning)' : 'var(--success)') }};font-family:'Playfair Display',serif;line-height:1.2;">
                    {{ ucfirst($prediction->risk_level) }}
                </div>
                <div style="font-size:0.78rem;color:var(--grey-400);margin-top:0.4rem;line-height:1.5;">
                    @if($prediction->risk_level === 'high')
                        This student is at serious risk of academic failure or dropout next semester.
                    @elseif($prediction->risk_level === 'medium')
                        This student may struggle next semester without some support.
                    @else
                        This student is expected to perform well next semester.
                    @endif
                </div>
            </div>

            {{-- Confidence --}}
            <div style="padding:1.25rem;background:var(--grey-50);border-radius:12px;border:1px solid var(--grey-200);text-align:center;">
                <div style="font-size:0.75rem;color:var(--grey-500);letter-spacing:0.05em;text-transform:uppercase;margin-bottom:0.5rem;">Model Confidence</div>
                <div style="font-size:2.5rem;font-weight:700;color:var(--navy);font-family:'Playfair Display',serif;line-height:1;">
                    {{ $prediction->confidence_percent }}
                </div>
                <div style="font-size:0.78rem;color:var(--grey-400);margin-top:0.4rem;line-height:1.5;">
                    @if($prediction->confidence_score >= 0.9)
                        The model is very confident in this prediction.
                    @elseif($prediction->confidence_score >= 0.7)
                        The model is reasonably confident in this prediction.
                    @else
                        This prediction has some uncertainty — monitor closely.
                    @endif
                </div>
            </div>
        </div>

        {{-- Plain English Message --}}
        <div style="margin-top:1.25rem;padding:1.25rem;background:{{ $prediction->traffic_light === 'red' ? '#FEF2F2' : ($prediction->traffic_light === 'amber' ? '#FFFBEB' : '#F0FDF4') }};border-radius:12px;border:1px solid {{ $prediction->traffic_light === 'red' ? '#FECACA' : ($prediction->traffic_light === 'amber' ? '#FDE68A' : '#BBF7D0') }};">
            <div style="font-size:0.72rem;font-weight:600;color:var(--grey-500);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:0.5rem;">Message for the Student</div>
            <div style="font-size:0.95rem;color:var(--grey-800);line-height:1.65;">
                {{ $prediction->student_message }}
            </div>
        </div>

        {{-- Prediction metadata --}}
        <div style="margin-top:1rem;display:flex;gap:1.5rem;font-size:0.78rem;color:var(--grey-400);">
            <span>Predicted for: <strong style="color:var(--grey-700);">{{ $prediction->predicted_for_academic_year }} Semester {{ $prediction->predicted_for_semester }}</strong></span>
            <span>Based on: <strong style="color:var(--grey-700);">{{ $prediction->semesters_of_data_used }} semester{{ $prediction->semesters_of_data_used > 1 ? 's' : '' }} of data</strong></span>
            <span>Generated: <strong style="color:var(--grey-700);">{{ $prediction->created_at->diffForHumans() }}</strong></span>
        </div>
    </div>
</div>

{{-- ─── GPA Journey ─────────────────────────────────────────────────────── --}}
<div class="grid-2-1" style="margin-bottom:1.25rem;">

    <div class="card animate-in delay-2">
        <div class="card-header">
            <div>
                <div class="card-title">Academic Journey</div>
                <div class="card-subtitle">How this student has performed each semester</div>
            </div>
        </div>
        <div class="card-body">
            @if($cgpaHistory->isEmpty())
                <div style="text-align:center;padding:2rem;color:var(--grey-400);">No grade history available.</div>
            @else
                <canvas id="journeyChart" height="120"></canvas>

                {{-- Trend summary --}}
                @php
                    $firstGpa = (float) $cgpaHistory->first()->cumulative_gpa;
                    $lastGpa  = (float) $cgpaHistory->last()->cumulative_gpa;
                    $trend    = $lastGpa - $firstGpa;
                @endphp
                <div style="margin-top:1.25rem;padding:1rem;background:var(--grey-50);border-radius:10px;display:flex;align-items:center;gap:0.75rem;">
                    <div style="width:36px;height:36px;border-radius:50%;background:{{ $trend >= 0 ? '#F0FDF4' : '#FEF2F2' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="{{ $trend >= 0 ? '#16A34A' : '#DC2626' }}" stroke-width="2.5">
                            @if($trend >= 0)
                                <polyline points="18 15 12 9 6 15"/>
                            @else
                                <polyline points="6 9 12 15 18 9"/>
                            @endif
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:600;color:var(--navy);">
                            Overall {{ $trend >= 0 ? 'Improvement' : 'Decline' }} of {{ number_format(abs($trend), 2) }} GPA points
                        </div>
                        <div style="font-size:0.78rem;color:var(--grey-500);">
                            From {{ number_format($firstGpa, 2) }} in first semester to {{ number_format($lastGpa, 2) }} in latest semester
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Key factors panel --}}
    <div class="card animate-in delay-3">
        <div class="card-header">
            <div class="card-title">Key Factors</div>
            <div class="card-subtitle">What influenced this prediction</div>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:0.9rem;">

                @php
                    $latestCgpa = $cgpaHistory->last();
                    $prevCgpa   = $cgpaHistory->count() > 1 ? $cgpaHistory->nth(1)->last() : null;
                    $factors = [];

                    if ($latestCgpa) {
                        $factors[] = [
                            'label' => 'Current CGPA',
                            'value' => number_format($latestCgpa->cumulative_gpa, 2),
                            'note'  => 'The strongest predictor of next-semester performance',
                            'icon'  => '📊',
                            'color' => $latestCgpa->cumulative_gpa >= 2.5 ? '#F0FDF4' : '#FEF2F2',
                            'border'=> $latestCgpa->cumulative_gpa >= 2.5 ? '#BBF7D0' : '#FECACA',
                        ];
                    }

                    if ($latestCgpa && $prevCgpa) {
                        $diff = (float)$latestCgpa->cumulative_gpa - (float)$prevCgpa->cumulative_gpa;
                        $factors[] = [
                            'label' => 'Recent Trend',
                            'value' => ($diff >= 0 ? '+' : '') . number_format($diff, 2) . ' GPA',
                            'note'  => $diff >= 0 ? 'Performance is improving — positive signal' : 'Performance is declining — requires attention',
                            'icon'  => $diff >= 0 ? '📈' : '📉',
                            'color' => $diff >= 0 ? '#F0FDF4' : '#FEF2F2',
                            'border'=> $diff >= 0 ? '#BBF7D0' : '#FECACA',
                        ];
                    }

                    if ($latestCgpa) {
                        $factors[] = [
                            'label' => 'Courses Passed vs Failed',
                            'value' => $latestCgpa->courses_passed . ' passed / ' . $latestCgpa->courses_failed . ' failed',
                            'note'  => 'Last semester course completion rate',
                            'icon'  => '📚',
                            'color' => $latestCgpa->courses_failed == 0 ? '#F0FDF4' : '#FFFBEB',
                            'border'=> $latestCgpa->courses_failed == 0 ? '#BBF7D0' : '#FDE68A',
                        ];

                        $factors[] = [
                            'label' => 'Entry Qualification',
                            'value' => $student->aggregate_score . ' aggregate (' . $student->entry_qualification . ')',
                            'note'  => 'Pre-university performance — a strong long-term predictor',
                            'icon'  => '🎓',
                            'color' => '#EFF6FF',
                            'border'=> '#BFDBFE',
                        ];
                    }
                @endphp

                @foreach($factors as $f)
                <div style="padding:0.85rem;border-radius:10px;background:{{ $f['color'] }};border:1px solid {{ $f['border'] }};">
                    <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.25rem;">
                        <span style="font-size:1rem;">{{ $f['icon'] }}</span>
                        <span style="font-size:0.72rem;font-weight:600;color:var(--grey-500);text-transform:uppercase;letter-spacing:0.05em;">{{ $f['label'] }}</span>
                    </div>
                    <div style="font-size:0.9rem;font-weight:600;color:var(--navy);margin-bottom:0.2rem;">{{ $f['value'] }}</div>
                    <div style="font-size:0.78rem;color:var(--grey-600);line-height:1.5;">{{ $f['note'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ─── Semester by Semester History ───────────────────────────────────── --}}
<div class="card animate-in delay-4" style="margin-bottom:1.25rem;">
    <div class="card-header">
        <div class="card-title">Semester by Semester History</div>
        <div class="card-subtitle">Detailed academic record — what the model learned from</div>
    </div>
    @if($cgpaHistory->isEmpty())
        <div style="padding:2rem;text-align:center;color:var(--grey-400);">No semester history available.</div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Academic Year</th>
                    <th>Semester</th>
                    <th>Level</th>
                    <th style="text-align:center;">Semester GPA</th>
                    <th style="text-align:center;">Cumulative GPA</th>
                    <th style="text-align:center;">Passed</th>
                    <th style="text-align:center;">Failed</th>
                    <th>Standing</th>
                    <th style="text-align:center;">Trend</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cgpaHistory as $i => $h)
                @php
                    $prev      = $i > 0 ? $cgpaHistory[$i - 1] : null;
                    $semTrend  = $prev ? (float)$h->semester_gpa - (float)$prev->semester_gpa : null;
                    $badgeColor = match(true) {
                        (float)$h->cumulative_gpa >= 3.5 => 'badge-success',
                        (float)$h->cumulative_gpa >= 2.5 => 'badge-info',
                        (float)$h->cumulative_gpa >= 2.0 => 'badge-warning',
                        (float)$h->cumulative_gpa >= 1.5 => 'badge-warning',
                        default                          => 'badge-danger',
                    };
                @endphp
                <tr>
                    <td style="font-weight:500;">{{ $h->academic_year }}</td>
                    <td>Semester {{ $h->semester }}</td>
                    <td><span class="badge badge-gold">Level {{ $h->level }}</span></td>
                    <td style="text-align:center;font-weight:600;color:var(--navy);">
                        {{ number_format($h->semester_gpa, 2) }}
                    </td>
                    <td style="text-align:center;font-weight:700;font-size:0.95rem;color:var(--navy);">
                        {{ number_format($h->cumulative_gpa, 2) }}
                    </td>
                    <td style="text-align:center;color:var(--success);font-weight:600;">{{ $h->courses_passed }}</td>
                    <td style="text-align:center;color:{{ $h->courses_failed > 0 ? 'var(--danger)' : 'var(--grey-400)' }};font-weight:600;">
                        {{ $h->courses_failed }}
                    </td>
                    <td><span class="badge {{ $badgeColor }}">{{ $h->academic_standing }}</span></td>
                    <td style="text-align:center;">
                        @if($semTrend !== null)
                            <span style="font-size:0.82rem;font-weight:600;color:{{ $semTrend >= 0 ? 'var(--success)' : 'var(--danger)' }};">
                                {{ $semTrend >= 0 ? '↑' : '↓' }} {{ number_format(abs($semTrend), 2) }}
                            </span>
                        @else
                            <span style="color:var(--grey-300);">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- ─── What Should Happen Next ─────────────────────────────────────────── --}}
<div class="card animate-in delay-5">
    <div class="card-header">
        <div class="card-title">Recommended Actions</div>
        <div class="card-subtitle">What academic staff should do based on this prediction</div>
    </div>
    <div class="card-body">
        @php
        $actions = match($prediction->risk_level) {
            'high' => [
                ['icon' => '🚨', 'urgency' => 'Immediate', 'title' => 'Contact the Student Directly',
                 'desc' => 'Reach out to ' . explode(' ', $student->user->name)[0] . ' within 48 hours. Do not wait for them to come to you. A phone call is more effective than an email for high-risk students.',
                 'color' => '#FEF2F2', 'border' => '#FECACA'],
                ['icon' => '👨‍🏫', 'urgency' => 'This Week', 'title' => 'Arrange Academic Counselling',
                 'desc' => 'Book a one-to-one meeting with an academic advisor. Review the student\'s study plan, attendance record and any personal challenges they may be facing.',
                 'color' => '#FEF2F2', 'border' => '#FECACA'],
                ['icon' => '📋', 'urgency' => 'This Week', 'title' => 'Review Attendance and Engagement',
                 'desc' => 'Check attendance records for the current semester. Low engagement is often a warning sign before academic performance drops further.',
                 'color' => '#FFFBEB', 'border' => '#FDE68A'],
                ['icon' => '🏥', 'urgency' => 'If Needed', 'title' => 'Refer to Student Support Services',
                 'desc' => 'If personal, financial or mental health issues are contributing, refer the student to the appropriate support service on campus.',
                 'color' => '#FFFBEB', 'border' => '#FDE68A'],
            ],
            'medium' => [
                ['icon' => '💬', 'urgency' => 'This Week', 'title' => 'Send an Encouraging Check-In',
                 'desc' => 'Send ' . explode(' ', $student->user->name)[0] . ' a brief, positive email acknowledging their effort and inviting them to office hours if they need support.',
                 'color' => '#FFFBEB', 'border' => '#FDE68A'],
                ['icon' => '📚', 'urgency' => 'This Semester', 'title' => 'Recommend Additional Study Resources',
                 'desc' => 'Point the student to supplementary reading, tutoring sessions or peer study groups. Early intervention at this stage can prevent a decline to high risk.',
                 'color' => '#EFF6FF', 'border' => '#BFDBFE'],
                ['icon' => '📊', 'urgency' => 'Monitor', 'title' => 'Track Progress at Mid-Semester',
                 'desc' => 'Check in again after mid-semester assessments. If CA scores are declining, escalate to immediate intervention.',
                 'color' => '#EFF6FF', 'border' => '#BFDBFE'],
            ],
            default => [
                ['icon' => '🏆', 'urgency' => 'Positive', 'title' => 'Acknowledge the Student\'s Progress',
                 'desc' => explode(' ', $student->user->name)[0] . ' is performing well. A brief acknowledgement can reinforce positive behaviour and motivation.',
                 'color' => '#F0FDF4', 'border' => '#BBF7D0'],
                ['icon' => '⭐', 'urgency' => 'Optional', 'title' => 'Consider for Leadership Opportunities',
                 'desc' => 'High-performing students often benefit from peer mentoring roles, department representative positions or research assistant opportunities.',
                 'color' => '#F0FDF4', 'border' => '#BBF7D0'],
            ],
        };
        @endphp

        <div style="display:flex;flex-direction:column;gap:0.9rem;">
            @foreach($actions as $a)
            <div style="padding:1.1rem;border-radius:12px;background:{{ $a['color'] }};border:1px solid {{ $a['border'] }};display:flex;gap:1rem;align-items:flex-start;">
                <span style="font-size:1.4rem;flex-shrink:0;margin-top:0.1rem;">{{ $a['icon'] }}</span>
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.35rem;">
                        <div style="font-size:0.88rem;font-weight:600;color:var(--navy);">{{ $a['title'] }}</div>
                        <span class="badge badge-{{ $a['urgency'] === 'Immediate' ? 'danger' : ($a['urgency'] === 'This Week' ? 'warning' : ($a['urgency'] === 'Positive' ? 'success' : 'info')) }}"
                              style="font-size:0.65rem;">{{ $a['urgency'] }}</span>
                    </div>
                    <div style="font-size:0.82rem;color:var(--grey-600);line-height:1.6;">{{ $a['desc'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endif

@endsection

@push('scripts')
<script>
@if($cgpaHistory->isNotEmpty())
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('journeyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($cgpaHistory->map(fn($h) => 'Sem ' . $h->semester . ' ' . $h->academic_year)),
            datasets: [
                {
                    label: 'Semester GPA',
                    data: @json($cgpaHistory->pluck('semester_gpa')->map(fn($v) => (float)$v)),
                    borderColor: '#C9922A',
                    backgroundColor: 'rgba(201,146,42,0.08)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#C9922A',
                    pointRadius: 5,
                    fill: true,
                    tension: 0.4,
                },
                {
                    label: 'Cumulative GPA',
                    data: @json($cgpaHistory->pluck('cumulative_gpa')->map(fn($v) => (float)$v)),
                    borderColor: '#2563EB',
                    borderWidth: 2,
                    borderDash: [5,4],
                    pointBackgroundColor: '#2563EB',
                    pointRadius: 4,
                    fill: false,
                    tension: 0.4,
                },
                {
                    label: 'Predicted Next Sem GPA',
                    data: [...Array(@json($cgpaHistory->count()) - 1).fill(null),
                           @json($cgpaHistory->last() ? (float)$cgpaHistory->last()->cumulative_gpa : 0),
                           {{ $prediction ? $prediction->predicted_gpa : 'null' }}],
                    borderColor: '{{ $prediction ? ($prediction->traffic_light === "red" ? "#DC2626" : ($prediction->traffic_light === "amber" ? "#D97706" : "#16A34A")) : "#9CA3AF" }}',
                    borderWidth: 2,
                    borderDash: [8, 4],
                    pointBackgroundColor: '{{ $prediction ? ($prediction->traffic_light === "red" ? "#DC2626" : ($prediction->traffic_light === "amber" ? "#D97706" : "#16A34A")) : "#9CA3AF" }}',
                    pointRadius: [0,0,0,0,0,0,5,7],
                    pointStyle: [...Array(@json($cgpaHistory->count())).fill('circle'), 'star'],
                    fill: false,
                    tension: 0,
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
                    padding: 10, cornerRadius: 8,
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
                    ticks: { font: { size: 10 }, color: '#9CA3AF', maxRotation: 30 }
                }
            }
        }
    });
});
@endif
</script>
@endpush
