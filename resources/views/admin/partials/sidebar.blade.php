
<div class="nav-section-label">Overview</div>
<a href="{{ route('admin.dashboard') }}"
   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    Dashboard
</a>

<div class="nav-section-label">Academic</div>
<a href="{{ route('admin.courses.index') }}"
   class="nav-item {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
    Courses
</a>
<a href="{{ route('admin.enrollments.index') }}"
   class="nav-item {{ request()->routeIs('admin.enrollments.*') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
    Enrollments
</a>
<a href="{{ route('admin.grades.index') }}"
   class="nav-item {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
    Grade Entry
</a>

<div class="nav-section-label">People</div>
<a href="{{ route('admin.users.index') }}"
   class="nav-item {{ request()->routeIs('admin.users.index') && !request()->has('role') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    All Users
</a>
<a href="{{ route('admin.users.index', ['role' => 2]) }}"
   class="nav-item {{ request()->routeIs('admin.users.index') && request('role') == 2 ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
    Students
</a>
<a href="{{ route('admin.users.index', ['role' => 1]) }}"
   class="nav-item {{ request()->routeIs('admin.users.index') && request('role') == 1 ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
    Lecturers
</a>
<a href="{{ route('admin.users.create') }}"
   class="nav-item {{ request()->routeIs('admin.users.create') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add New User
</a>

<div class="nav-section-label">Analytics</div>
<a href="{{ route('admin.predictions.index') }}"
   class="nav-item {{ request()->routeIs('admin.predictions.*') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
    Predictions
    @php $atRisk = \App\Models\Prediction::where('risk_level', 'high')->count(); @endphp
    @if($atRisk > 0)
        <span class="nav-badge">{{ $atRisk }}</span>
    @endif
</a>
<a href="{{ route('admin.analytics.index') }}"
   class="nav-item {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    Analytics Insights
</a>
