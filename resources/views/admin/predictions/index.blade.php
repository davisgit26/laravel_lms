@extends('layouts.app')

@section('title', 'Predictions — Analytics LMS')
@section('page-title', 'Predictions')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection

@section('content')

<div class="page-header animate-in" style="display:flex;justify-content:space-between;align-items:flex-start;">
    <div>
        <h1 class="page-title">Predictions</h1>
        <p class="page-subtitle">ML-powered next-semester risk predictions for all students.</p>
    </div>

    {{-- Run Batch Button --}}
    <form method="POST" action="{{ route('admin.predictions.batch') }}"
          onsubmit="return confirm('Run predictions for all active students? This may take 30–60 seconds.')">
        @csrf
        <button type="submit"
                style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.7rem 1.25rem;background:{{ $apiStatus['status'] === 'ready' ? 'var(--navy)' : 'var(--grey-300)' }};color:white;border:none;border-radius:10px;font-size:0.875rem;font-weight:500;cursor:{{ $apiStatus['status'] === 'ready' ? 'pointer' : 'not-allowed' }};font-family:'DM Sans',sans-serif;transition:all 0.2s;"
                {{ $apiStatus['status'] !== 'ready' ? 'disabled' : '' }}
                onmouseover="if(!this.disabled)this.style.background='var(--gold)'"
                onmouseout="if(!this.disabled)this.style.background='var(--navy)'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5 3 19 12 5 21 5 3"/></svg>
            Run Predictions
        </button>
    </form>
</div>

{{-- API Status Banner --}}
<div class="animate-in delay-1" style="margin-bottom:1.25rem;padding:1rem 1.25rem;border-radius:12px;border:1px solid;display:flex;align-items:center;gap:0.75rem;
     {{ $apiStatus['status'] === 'ready' ? 'background:#F0FDF4;border-color:#BBF7D0;' : 'background:#FEF2F2;border-color:#FECACA;' }}">
    <div style="width:10px;height:10px;border-radius:50%;background:{{ $apiStatus['status'] === 'ready' ? '#16A34A' : '#DC2626' }};flex-shrink:0;"></div>
    <div>
        @if($apiStatus['status'] === 'ready')
            <span style="font-size:0.85rem;font-weight:600;color:#16A34A;">Python API is running</span>
            <span style="font-size:0.82rem;color:var(--grey-500);margin-left:0.5rem;">
                Best model: <strong>{{ $apiStatus['best_model'] ?? '—' }}</strong>
                · F1: {{ isset($apiStatus['f1_score']) ? number_format($apiStatus['f1_score'] * 100, 1) . '%' : '—' }}
                · AUC: {{ isset($apiStatus['auc_roc']) ? number_format($apiStatus['auc_roc'] * 100, 1) . '%' : '—' }}
            </span>
        @else
            <span style="font-size:0.85rem;font-weight:600;color:#DC2626;">Python API is offline</span>
            <span style="font-size:0.82rem;color:var(--grey-500);margin-left:0.5rem;">
                Start it with: <code style="background:var(--grey-100);padding:0.1rem 0.4rem;border-radius:4px;">python -m main</code>
            </span>
        @endif
    </div>
</div>

{{-- Summary Stats --}}
<div class="stats-grid animate-in delay-1">
    <div class="stat-card accent-gold">
        <div class="stat-icon icon-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-value">{{ number_format($counts['total']) }}</div>
        <div class="stat-label">Total Predictions</div>
    </div>
    <div class="stat-card accent-success">
        <div class="stat-icon icon-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div class="stat-value">{{ number_format($counts['low']) }}</div>
        <div class="stat-label">Low Risk</div>
        <div class="stat-change up" style="color:var(--success);">Green — On Track</div>
    </div>
    <div class="stat-card accent-warning">
        <div class="stat-icon icon-warning">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div class="stat-value">{{ number_format($counts['medium']) }}</div>
        <div class="stat-label">Medium Risk</div>
        <div class="stat-change" style="color:var(--warning);">Amber — Needs Attention</div>
    </div>
    <div class="stat-card accent-danger">
        <div class="stat-icon icon-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
        </div>
        <div class="stat-value">{{ number_format($counts['high']) }}</div>
        <div class="stat-label">High Risk</div>
        <div class="stat-change down" style="color:var(--danger);">Red — Needs Support</div>
    </div>
</div>

{{-- Model Performance --}}
@if(!empty($modelResults['results']))
<div class="card animate-in delay-2" style="margin-bottom:1.25rem;">
    <div class="card-header">
        <div class="card-title">Model Performance</div>
        <div class="card-subtitle">Last training run results</div>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Model</th>
                <th style="text-align:center;">Accuracy</th>
                <th style="text-align:center;">F1 Score</th>
                <th style="text-align:center;">AUC-ROC</th>
                <th style="text-align:center;">MAE</th>
                <th style="text-align:center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($modelResults['results'] as $r)
            @php $isBest = ($modelResults['best_model']['model'] ?? '') === $r['Model']; @endphp
            <tr>
                <td style="font-weight:{{ $isBest ? '600' : '400' }};color:{{ $isBest ? 'var(--navy)' : 'inherit' }};">
                    {{ $r['Model'] }}
                </td>
                <td style="text-align:center;">{{ number_format($r['Accuracy'] * 100, 2) }}%</td>
                <td style="text-align:center;">{{ number_format($r['F1'] * 100, 2) }}%</td>
                <td style="text-align:center;">{{ number_format($r['AUC_ROC'] * 100, 2) }}%</td>
                <td style="text-align:center;">{{ number_format($r['MAE'], 4) }}</td>
                <td style="text-align:center;">
                    @if($isBest)
                        <span class="badge badge-success">Best Model</span>
                    @else
                        <span class="badge badge-grey">—</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- Predictions Table --}}
<div class="card animate-in delay-3">
    <div class="card-header">
        <div>
            <div class="card-title">Student Predictions</div>
            <div class="card-subtitle">{{ $predictions->total() }} predictions stored</div>
        </div>
    </div>

    @if($predictions->isEmpty())
        <div style="padding:3rem;text-align:center;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--grey-300)" stroke-width="1.5" style="margin:0 auto 1rem;display:block;">
                <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
            </svg>
            <div style="font-size:0.9rem;color:var(--grey-400);margin-bottom:0.5rem;">
                No predictions yet.
            </div>
            <div style="font-size:0.82rem;color:var(--grey-400);">
                Make sure the Python API is running then click <strong>Run Predictions</strong>.
            </div>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Programme</th>
                    <th>For Semester</th>
                    <th style="text-align:center;">Predicted GPA</th>
                    <th style="text-align:center;">Risk</th>
                    <th style="text-align:center;">Confidence</th>
                    <th style="text-align:center;">Traffic Light</th>
                    <th>Model</th>
                </tr>
            </thead>
            <tbody>
                @foreach($predictions as $pred)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.6rem;">
                            <div class="avatar">{{ strtoupper(substr($pred->student->user->name ?? 'NA', 0, 2)) }}</div>
                            <div>
                                <div style="font-weight:500;font-size:0.83rem;">{{ $pred->student->user->name ?? '—' }}</div>
                                <div style="font-size:0.72rem;color:var(--grey-400);">{{ $pred->student->index_number ?? '—' }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:0.78rem;color:var(--grey-500);">
                        {{ $pred->student->programme->full_name ?? '—' }}
                    </td>
                    <td style="font-size:0.82rem;">
                        {{ $pred->predicted_for_academic_year }} Sem {{ $pred->predicted_for_semester }}
                        <div style="font-size:0.72rem;color:var(--grey-400);">Level {{ $pred->predicted_for_level }}</div>
                    </td>
                    <td style="text-align:center;font-weight:700;font-size:0.9rem;color:var(--navy);">
                        {{ number_format($pred->predicted_gpa, 2) }}
                    </td>
                    <td style="text-align:center;">
                        <span class="badge badge-{{ $pred->risk_level === 'high' ? 'danger' : ($pred->risk_level === 'medium' ? 'warning' : 'success') }}">
                            {{ ucfirst($pred->risk_level) }}
                        </span>
                    </td>
                    <td style="text-align:center;font-size:0.82rem;color:var(--grey-600);">
                        {{ number_format($pred->confidence_score * 100, 1) }}%
                    </td>
                    <td style="text-align:center;">
                        @php
                            $tlColor = match($pred->traffic_light) {
                                'green' => '#16A34A',
                                'amber' => '#D97706',
                                'red'   => '#DC2626',
                                default => '#9CA3AF',
                            };
                        @endphp
                        <div style="width:24px;height:24px;border-radius:50%;background:{{ $tlColor }};margin:0 auto;"></div>
                    </td>
                    <td style="font-size:0.78rem;color:var(--grey-500);">
                        {{ $pred->model_used }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($predictions->hasPages())
        <div style="padding:1rem 1.25rem;border-top:1px solid var(--grey-100);display:flex;justify-content:space-between;align-items:center;">
            <div style="font-size:0.8rem;color:var(--grey-400);">
                Page {{ $predictions->currentPage() }} of {{ $predictions->lastPage() }}
            </div>
            <div style="display:flex;gap:0.4rem;">
                @if($predictions->onFirstPage())
                    <span style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-300);">← Prev</span>
                @else
                    <a href="{{ $predictions->previousPageUrl() }}" style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-700);text-decoration:none;">← Prev</a>
                @endif
                @if($predictions->hasMorePages())
                    <a href="{{ $predictions->nextPageUrl() }}" style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-700);text-decoration:none;">Next →</a>
                @else
                    <span style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-300);">Next →</span>
                @endif
            </div>
        </div>
        @endif
    @endif
</div>

@endsection
