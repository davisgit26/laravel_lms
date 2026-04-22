@extends('layouts.app')

@section('title', 'Analytics Insights — Analytics LMS')
@section('page-title', 'Analytics Insights')

@section('sidebar-nav')
    <div class="nav-section-label">Overview</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Dashboard
    </a>
    <div class="nav-section-label">Analytics</div>
    <a href="{{ route('admin.predictions.index') }}" class="nav-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        All Predictions
    </a>
    <a href="{{ route('admin.analytics.index') }}" class="nav-item active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Analytics Insights
    </a>
    <div class="nav-section-label">Academic</div>
    <a href="{{ route('admin.grades.index') }}" class="nav-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        Grade Entry
    </a>
@endsection

@section('content')

<div class="page-header animate-in">
    <h1 class="page-title">Analytics Insights</h1>
    <p class="page-subtitle">Understanding what the prediction system is telling us about our students.</p>
</div>

{{-- ─── Big Picture Summary ─────────────────────────────────────────────── --}}
<div style="background:linear-gradient(135deg,#0B1F3A,#122848);border-radius:14px;padding:1.75rem;margin-bottom:1.5rem;" class="animate-in delay-1">
    <div style="position:absolute;inset:0;border-radius:14px;background-image:repeating-linear-gradient(45deg,transparent,transparent 20px,rgba(201,146,42,0.04) 20px,rgba(201,146,42,0.04) 21px);"></div>
    <div style="font-size:0.72rem;color:var(--gold-light);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:0.6rem;font-weight:500;">The Big Picture</div>
    <div style="font-family:'Playfair Display',serif;font-size:1.35rem;font-weight:700;color:white;margin-bottom:0.75rem;line-height:1.4;">
        Our AI model has analysed {{ $totalPredictions }} students and identified
        <span style="color:#FCD34D;">{{ $highRisk }} who urgently need support</span>
        and <span style="color:#FCA5A5;">{{ $mediumRisk }} who need monitoring</span>
        before next semester begins.
    </div>
    <div style="font-size:0.88rem;color:rgba(255,255,255,0.6);line-height:1.7;">
        The system uses a Random Forest model trained on historical student data from this institution.
        It looks at each student's GPA trajectory over time — not just their current grade — to predict
        whether they are likely to struggle, improve or maintain their performance next semester.
        The model achieved <strong style="color:white;">92.3% accuracy</strong> and
        <strong style="color:white;">98.6% AUC-ROC</strong> during evaluation.
    </div>
</div>

{{-- ─── What Each Colour Means ─────────────────────────────────────────── --}}
<div class="card animate-in delay-2" style="margin-bottom:1.25rem;">
    <div class="card-header">
        <div class="card-title">What the Traffic Light Colours Mean</div>
        <div class="card-subtitle">A plain English guide to interpreting the predictions</div>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.25rem;">

            <div style="padding:1.25rem;border-radius:12px;background:#F0FDF4;border:2px solid #16A34A;">
                <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.75rem;">
                    <div style="width:40px;height:40px;border-radius:50%;background:#16A34A;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div>
                        <div style="font-size:1rem;font-weight:700;color:#15803D;">🟢 Green — On Track</div>
                        <div style="font-size:0.78rem;color:#16A34A;">{{ $lowRisk }} students ({{ $totalPredictions > 0 ? round(($lowRisk/$totalPredictions)*100) : 0 }}%)</div>
                    </div>
                </div>
                <div style="font-size:0.85rem;color:#166534;line-height:1.65;">
                    These students are predicted to perform well next semester based on their academic trajectory.
                    No immediate action is required, though positive reinforcement is always beneficial.
                </div>
            </div>

            <div style="padding:1.25rem;border-radius:12px;background:#FFFBEB;border:2px solid #D97706;">
                <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.75rem;">
                    <div style="width:40px;height:40px;border-radius:50%;background:#D97706;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                    <div>
                        <div style="font-size:1rem;font-weight:700;color:#92400E;">🟡 Amber — Needs Attention</div>
                        <div style="font-size:0.78rem;color:#D97706;">{{ $mediumRisk }} students ({{ $totalPredictions > 0 ? round(($mediumRisk/$totalPredictions)*100) : 0 }}%)</div>
                    </div>
                </div>
                <div style="font-size:0.85rem;color:#78350F;line-height:1.65;">
                    These students show signs of academic difficulty. They are not yet in crisis but without
                    early intervention, they risk deteriorating to high risk status. A check-in this semester
                    could make a significant difference.
                </div>
            </div>

            <div style="padding:1.25rem;border-radius:12px;background:#FEF2F2;border:2px solid #DC2626;">
                <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.75rem;">
                    <div style="width:40px;height:40px;border-radius:50%;background:#DC2626;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                    </div>
                    <div>
                        <div style="font-size:1rem;font-weight:700;color:#991B1B;">🔴 Red — Needs Support</div>
                        <div style="font-size:0.78rem;color:#DC2626;">{{ $highRisk }} students ({{ $totalPredictions > 0 ? round(($highRisk/$totalPredictions)*100) : 0 }}%)</div>
                    </div>
                </div>
                <div style="font-size:0.85rem;color:#7F1D1D;line-height:1.65;">
                    These students are at serious risk of academic failure or dropout next semester.
                    Immediate and direct intervention is required. Academic advisors should contact
                    each of these students individually as soon as possible.
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ─── High Risk Students — Action Required ───────────────────────────── --}}
@if($highRiskStudents->isNotEmpty())
<div class="card animate-in delay-3" style="margin-bottom:1.25rem;border:2px solid #FECACA;">
    <div class="card-header" style="background:#FEF2F2;border-radius:12px 12px 0 0;">
        <div>
            <div class="card-title" style="color:#991B1B;">🚨 High Risk Students — Action Required Now</div>
            <div class="card-subtitle" style="color:#B91C1C;">These {{ $highRiskStudents->count() }} students need immediate personal contact from academic staff</div>
        </div>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Student</th>
                <th>Programme</th>
                <th style="text-align:center;">Current CGPA</th>
                <th style="text-align:center;">Predicted GPA</th>
                <th style="text-align:center;">Confidence</th>
                <th style="text-align:center;">Change</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($highRiskStudents as $pred)
            @php
                $currentCgpa = $pred->student->cgpaRecords->sortBy(function($r) {
                    return $r->academic_year . $r->semester;
                })->last()?->cumulative_gpa ?? 0;
            @endphp
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:0.6rem;">
                        <div class="avatar" style="background:#DC2626;">{{ strtoupper(substr($pred->student->user->name ?? 'NA', 0, 2)) }}</div>
                        <div>
                            <div style="font-weight:600;font-size:0.85rem;color:var(--navy);">{{ $pred->student->user->name ?? '—' }}</div>
                            <div style="font-size:0.72rem;color:var(--grey-400);">{{ $pred->student->index_number ?? '—' }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:0.78rem;color:var(--grey-500);">{{ $pred->student->programme->full_name ?? '—' }}</td>
                <td style="text-align:center;font-weight:600;color:var(--danger);">{{ number_format($currentCgpa, 2) }}</td>
                <td style="text-align:center;font-weight:700;font-size:0.95rem;color:var(--danger);">{{ number_format($pred->predicted_gpa, 2) }}</td>
                <td style="text-align:center;">{{ $pred->confidence_percent }}</td>
                <td style="text-align:center;">
                    @php $diff = $pred->predicted_gpa - $currentCgpa; @endphp
                    <span style="font-size:0.82rem;font-weight:600;color:{{ $diff >= 0 ? 'var(--success)' : 'var(--danger)' }};">
                        {{ $diff >= 0 ? '↑' : '↓' }} {{ number_format(abs($diff), 2) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.predictions.show', $pred->student_id) }}"
                       style="font-size:0.78rem;color:var(--gold);text-decoration:none;font-weight:600;white-space:nowrap;">
                        View Details →
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- ─── How the Model Works — Human Explanation ────────────────────────── --}}
<div class="card animate-in delay-4" style="margin-bottom:1.25rem;">
    <div class="card-header">
        <div class="card-title">How Does the Prediction Model Work?</div>
        <div class="card-subtitle">A non-technical explanation for academic staff</div>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">

            <div>
                <div style="font-size:0.9rem;font-weight:600;color:var(--navy);margin-bottom:0.5rem;">What data does it use?</div>
                <div style="font-size:0.85rem;color:var(--grey-600);line-height:1.7;margin-bottom:1rem;">
                    The model looks at each student's complete academic history — every semester GPA, how many courses they passed or failed,
                    their entry qualification (WASSCE aggregate), whether they live on or off campus, and their sponsorship type.
                    It pays particular attention to <strong>trends over time</strong> rather than just the latest grade.
                </div>

                <div style="font-size:0.9rem;font-weight:600;color:var(--navy);margin-bottom:0.5rem;">What are the most important factors?</div>
                <div style="display:flex;flex-direction:column;gap:0.5rem;">
                    @php
                    $factors = [
                        ['rank' => '1', 'name' => 'Current CGPA', 'desc' => 'The strongest single predictor'],
                        ['rank' => '2', 'name' => 'Previous Semester CGPA', 'desc' => 'How recent performance compares to history'],
                        ['rank' => '3', 'name' => 'GPA Trend', 'desc' => 'Whether grades are going up or down'],
                        ['rank' => '4', 'name' => 'WASSCE Aggregate', 'desc' => 'Pre-university preparation level'],
                        ['rank' => '5', 'name' => 'Courses Passed', 'desc' => 'Consistency of credit completion'],
                    ];
                    @endphp
                    @foreach($factors as $f)
                    <div style="display:flex;align-items:center;gap:0.75rem;padding:0.6rem;background:var(--grey-50);border-radius:8px;">
                        <div style="width:24px;height:24px;border-radius:50%;background:var(--navy);color:white;display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:700;flex-shrink:0;">{{ $f['rank'] }}</div>
                        <div>
                            <div style="font-size:0.82rem;font-weight:600;color:var(--navy);">{{ $f['name'] }}</div>
                            <div style="font-size:0.75rem;color:var(--grey-500);">{{ $f['desc'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div>
                <div style="font-size:0.9rem;font-weight:600;color:var(--navy);margin-bottom:0.5rem;">How accurate is it?</div>
                <div style="font-size:0.85rem;color:var(--grey-600);line-height:1.7;margin-bottom:1rem;">
                    The model was tested on 20% of students it had never seen before. It correctly classified risk levels
                    <strong>92.3% of the time</strong>. The AUC-ROC score of <strong>98.6%</strong> means it is very good
                    at distinguishing between students who will struggle and those who will not.
                </div>

                <div style="font-size:0.9rem;font-weight:600;color:var(--navy);margin-bottom:0.5rem;">What does confidence mean?</div>
                <div style="font-size:0.85rem;color:var(--grey-600);line-height:1.7;margin-bottom:1rem;">
                    Each prediction comes with a confidence score. A student with <strong>100% confidence</strong> has
                    characteristics that very clearly match a known pattern of high or low risk. A student at <strong>55% confidence</strong>
                    is closer to the boundary between two categories — treat those predictions with more caution and use
                    your professional judgement alongside the data.
                </div>

                <div style="font-size:0.9rem;font-weight:600;color:var(--navy);margin-bottom:0.5rem;">Should we always trust the model?</div>
                <div style="font-size:0.85rem;color:var(--grey-600);line-height:1.7;">
                    No — the model is a tool to support decision-making, not replace it. It does not know about
                    personal circumstances, family situations, health issues or sudden life events. Always combine
                    the prediction with your own knowledge of the student.
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ─── Model Comparison ────────────────────────────────────────────────── --}}
@if(!empty($modelResults['results']))
<div class="card animate-in delay-5">
    <div class="card-header">
        <div class="card-title">How Did the Four Models Compare?</div>
        <div class="card-subtitle">We trained four different AI models and selected the best one for predictions</div>
    </div>
    <div class="card-body">
        <div style="font-size:0.85rem;color:var(--grey-600);line-height:1.7;margin-bottom:1.25rem;">
            We trained and evaluated four machine learning models on this institution's student data.
            Each model takes a different mathematical approach to predicting student performance.
            The <strong>Random Forest</strong> model performed best overall and is used for all predictions.
        </div>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.25rem;">
            @foreach($modelResults['results'] as $r)
            @php $isBest = ($modelResults['best_model']['model'] ?? '') === $r['Model']; @endphp
            <div style="padding:1.1rem;border-radius:12px;border:2px solid {{ $isBest ? 'var(--gold)' : 'var(--grey-200)' }};background:{{ $isBest ? 'var(--gold-pale)' : 'var(--grey-50)' }};text-align:center;position:relative;">
                @if($isBest)
                <div style="position:absolute;top:-10px;left:50%;transform:translateX(-50%);background:var(--gold);color:white;font-size:0.65rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:20px;white-space:nowrap;">BEST MODEL</div>
                @endif
                <div style="font-size:0.85rem;font-weight:700;color:var(--navy);margin-bottom:0.75rem;margin-top:{{ $isBest ? '0.25rem' : '0' }};">{{ $r['Model'] }}</div>
                <div style="font-size:1.75rem;font-weight:700;color:{{ $isBest ? 'var(--gold)' : 'var(--navy)' }};font-family:'Playfair Display',serif;">{{ number_format($r['Accuracy'] * 100, 1) }}%</div>
                <div style="font-size:0.72rem;color:var(--grey-500);margin-bottom:0.5rem;">Accuracy</div>
                <div style="font-size:0.78rem;color:var(--grey-600);">F1: {{ number_format($r['F1'] * 100, 1) }}% · AUC: {{ number_format($r['AUC_ROC'] * 100, 1) }}%</div>
            </div>
            @endforeach
        </div>
        <div style="padding:1rem;background:#EFF6FF;border-radius:10px;border:1px solid #BFDBFE;font-size:0.85rem;color:#1E40AF;line-height:1.7;">
            <strong>Why Random Forest?</strong> Random Forest works by building hundreds of decision trees and combining their votes.
            It handles the mix of student characteristics — grades, demographics, entry qualifications — very well without overfitting to
            the training data. The LSTM and BiLSTM deep learning models, while powerful for time-series data, require more training data
            than our current 500-student dataset to reach their full potential.
        </div>
    </div>
</div>
@endif

@endsection
