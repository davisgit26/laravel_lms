@extends('layouts.app')

@section('title', 'Manage Users — Analytics LMS')
@section('page-title', 'User Management')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection
@section('content')

<div class="page-header animate-in" style="display:flex;justify-content:space-between;align-items:flex-start;">
    <div>
        <h1 class="page-title">User Accounts</h1>
        <p class="page-subtitle">Manage students, lecturers and administrators.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.7rem 1.25rem;background:var(--navy);color:white;border-radius:10px;text-decoration:none;font-size:0.875rem;font-weight:500;transition:all 0.2s;" onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='var(--navy)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add New User
    </a>
</div>

{{-- ─── Filter Tabs ─────────────────────────────────────────────────────── --}}
<div style="display:flex;gap:0.5rem;margin-bottom:1.25rem;flex-wrap:wrap;" class="animate-in delay-1">
    @php
        $currentRole = request('role');
        $tabs = [
            ['label' => 'All',       'value' => '',  'count' => $counts['all']],
            ['label' => 'Admins',    'value' => '0', 'count' => $counts['admin']],
            ['label' => 'Lecturers', 'value' => '1', 'count' => $counts['lecturer']],
            ['label' => 'Students',  'value' => '2', 'count' => $counts['student']],
        ];
    @endphp

    @foreach($tabs as $tab)
        @php
            $isActive = $currentRole === $tab['value'] || ($tab['value'] === '' && $currentRole === null);
        @endphp
        <a href="{{ route('admin.users.index', array_merge(request()->except('page'), ['role' => $tab['value']])) }}"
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

{{-- ─── Search ───────────────────────────────────────────────────────────── --}}
<div class="card animate-in delay-1" style="margin-bottom:1.25rem;">
    <div class="card-body" style="padding:1rem;">
        <form method="GET" action="{{ route('admin.users.index') }}" style="display:flex;gap:0.75rem;align-items:center;">
            @if(request('role'))
                <input type="hidden" name="role" value="{{ request('role') }}">
            @endif
            <div style="position:relative;flex:1;">
                <svg style="position:absolute;left:0.75rem;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--grey-400);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by name or email..."
                       style="width:100%;padding:0.65rem 1rem 0.65rem 2.25rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.85rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                       onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
            </div>
            <button type="submit" style="padding:0.65rem 1.25rem;background:var(--navy);color:white;border:none;border-radius:8px;font-size:0.85rem;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;">
                Search
            </button>
            @if(request('search'))
                <a href="{{ route('admin.users.index', request()->except('search', 'page')) }}"
                   style="padding:0.65rem 1rem;color:var(--grey-500);text-decoration:none;font-size:0.85rem;">
                    Clear
                </a>
            @endif
        </form>
    </div>
</div>

{{-- ─── Users Table ─────────────────────────────────────────────────────── --}}
<div class="card animate-in delay-2">
    <div class="card-header">
        <div>
            <div class="card-title">
                {{ $users->total() }} {{ $users->total() === 1 ? 'User' : 'Users' }} Found
            </div>
            <div class="card-subtitle">
                Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}
            </div>
        </div>
    </div>

    @if($users->isEmpty())
        <div style="padding:3rem;text-align:center;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--grey-300)" stroke-width="1.5" style="margin:0 auto 1rem;display:block;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            <div style="font-size:0.9rem;color:var(--grey-400);">No users found matching your search.</div>
            <a href="{{ route('admin.users.create') }}" style="display:inline-block;margin-top:1rem;color:var(--gold);font-size:0.85rem;font-weight:500;text-decoration:none;">
                + Add the first user
            </a>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Profile Info</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    {{-- User --}}
                    <td>
                        <div style="display:flex;align-items:center;gap:0.65rem;">
                            <div class="avatar {{ $user->role === 0 ? 'avatar-gold' : '' }}">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <div style="font-weight:500;font-size:0.85rem;color:var(--grey-900);">
                                    {{ $user->name }}
                                </div>
                                <div style="font-size:0.73rem;color:var(--grey-400);">
                                    {{ $user->email }}
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Role badge --}}
                    <td>
                        <span class="badge badge-{{ $user->role_badge }}">
                            {{ $user->role_name }}
                        </span>
                    </td>

                    {{-- Profile info --}}
                    <td style="font-size:0.8rem;color:var(--grey-500);">
                        @if($user->isStudent() && $user->studentProfile)
                            <div>{{ $user->studentProfile->index_number }}</div>
                            <div style="color:var(--grey-400);">
                                {{ $user->studentProfile->programme->full_name ?? '—' }}
                                · Level {{ $user->studentProfile->current_level }}
                            </div>
                        @elseif($user->isLecturer() && $user->lecturerProfile)
                            <div>{{ $user->lecturerProfile->staff_id }}</div>
                            <div style="color:var(--grey-400);">
                                {{ $user->lecturerProfile->rank }}
                                · {{ $user->lecturerProfile->department->name ?? '—' }}
                            </div>
                        @else
                            <span style="color:var(--grey-300);">—</span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($user->is_active)
                            <span class="badge badge-success">
                                <span class="badge-dot" style="background:currentColor;"></span>
                                Active
                            </span>
                        @else
                            <span class="badge badge-grey">
                                <span class="badge-dot" style="background:currentColor;"></span>
                                Inactive
                            </span>
                        @endif
                    </td>

                    {{-- Joined --}}
                    <td style="font-size:0.8rem;color:var(--grey-400);">
                        {{ $user->created_at->format('d M Y') }}
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div style="display:flex;align-items:center;gap:0.5rem;">
                            {{-- Toggle active --}}
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                                      onsubmit="return confirm('{{ $user->is_active ? 'Deactivate' : 'Activate' }} {{ $user->name }}?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            style="padding:0.3rem 0.65rem;border-radius:6px;border:1px solid;font-size:0.75rem;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.15s;
                                                   {{ $user->is_active
                                                       ? 'border-color:var(--danger);color:var(--danger);background:var(--danger-pale);'
                                                       : 'border-color:var(--success);color:var(--success);background:var(--success-pale);' }}">
                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            @else
                                <span style="font-size:0.75rem;color:var(--grey-300);">You</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($users->hasPages())
            <div style="padding:1rem 1.25rem;border-top:1px solid var(--grey-100);display:flex;justify-content:space-between;align-items:center;">
                <div style="font-size:0.8rem;color:var(--grey-400);">
                    Page {{ $users->currentPage() }} of {{ $users->lastPage() }}
                </div>
                <div style="display:flex;gap:0.4rem;">
                    @if($users->onFirstPage())
                        <span style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-300);">← Prev</span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-700);text-decoration:none;">← Prev</a>
                    @endif

                    @if($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-700);text-decoration:none;">Next →</a>
                    @else
                        <span style="padding:0.4rem 0.75rem;border-radius:6px;border:1px solid var(--grey-200);font-size:0.8rem;color:var(--grey-300);">Next →</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>

@endsection
