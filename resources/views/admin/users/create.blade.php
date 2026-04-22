@extends('layouts.app')

@section('title', 'Add New User — Analytics LMS')
@section('page-title', 'Add New User')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection
@section('content')

{{-- Page header with back link --}}
<div class="page-header animate-in" style="display:flex;align-items:center;gap:1rem;">
    <a href="{{ route('admin.users.index') }}"
       style="width:36px;height:36px;border-radius:8px;border:1px solid var(--grey-200);display:flex;align-items:center;justify-content:center;color:var(--grey-500);text-decoration:none;flex-shrink:0;transition:all 0.15s;"
       onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
       onmouseout="this.style.borderColor='var(--grey-200)';this.style.color='var(--grey-500)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </a>
    <div>
        <h1 class="page-title">Add New User</h1>
        <p class="page-subtitle">Create a student, lecturer or admin account.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.users.store') }}" id="createUserForm">
    @csrf

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;align-items:start;">

        {{-- ─── Left Column ──────────────────────────────────────────────── --}}
        <div style="display:flex;flex-direction:column;gap:1.25rem;">

            {{-- Role Selector --}}
            <div class="card animate-in delay-1">
                <div class="card-header">
                    <div class="card-title">Account Type</div>
                    <div class="card-subtitle">Select the role for this user</div>
                </div>
                <div class="card-body">
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:0.75rem;">
                        @php
                        $roles = [
                            ['value' => '2', 'label' => 'Student',  'icon' => 'M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z', 'desc' => 'Enrolled student'],
                            ['value' => '1', 'label' => 'Lecturer', 'icon' => 'M19 21l-7-5-7 5V5a2 2 0 012-2h10a2 2 0 012 2z', 'desc' => 'Academic staff'],
                            ['value' => '0', 'label' => 'Admin',    'icon' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z', 'desc' => 'Registry staff'],
                        ];
                        @endphp

                        @foreach($roles as $r)
                        <label style="cursor:pointer;">
                            <input type="radio" name="role" value="{{ $r['value'] }}"
                                   {{ old('role', '2') === $r['value'] ? 'checked' : '' }}
                                   style="display:none;" class="role-radio">
                            <div class="role-card" data-role="{{ $r['value'] }}"
                                 style="padding:1rem;border-radius:10px;border:2px solid var(--grey-200);text-align:center;transition:all 0.15s;
                                        {{ old('role', '2') === $r['value'] ? 'border-color:var(--gold);background:var(--gold-pale);' : '' }}">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                     style="margin:0 auto 0.5rem;display:block;{{ old('role', '2') === $r['value'] ? 'color:var(--gold)' : 'color:var(--grey-400)' }}"
                                     class="role-icon">
                                    <path d="{{ $r['icon'] }}"/>
                                </svg>
                                <div style="font-size:0.82rem;font-weight:600;color:var(--navy);">{{ $r['label'] }}</div>
                                <div style="font-size:0.7rem;color:var(--grey-400);margin-top:0.15rem;">{{ $r['desc'] }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('role')
                        <p style="font-size:0.78rem;color:var(--danger);margin-top:0.5rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Basic Account Info --}}
            <div class="card animate-in delay-2">
                <div class="card-header">
                    <div class="card-title">Account Details</div>
                    <div class="card-subtitle">Login credentials for this user</div>
                </div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:1rem;">

                    {{-- Name --}}
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                            Full Name <span style="color:var(--danger);">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               placeholder="e.g. Kwesi Mensah"
                               style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('name') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                               onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                        @error('name')
                            <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                            Email Address <span style="color:var(--danger);">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="e.g. kwesi@st.university.edu.gh"
                               style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('email') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                               onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                        @error('email')
                            <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                            Phone Number
                        </label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               placeholder="e.g. +233 24 000 0000"
                               style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                               onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                    </div>

                    {{-- Password — only shown for admin accounts --}}
                    <div id="passwordSection" style="{{ old('role', '2') !== '0' ? 'display:none;' : '' }}">
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Password <span style="color:var(--danger);">*</span>
                            </label>
                            <input type="password" name="password"
                                   placeholder="Minimum 8 characters"
                                   style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('password') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                                   onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                            @error('password')
                                <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Confirm Password <span style="color:var(--danger);">*</span>
                            </label>
                            <input type="password" name="password_confirmation"
                                   placeholder="Repeat the password"
                                   style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                                   onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                        </div>
                    </div>

                    {{-- Default password notice — shown for student and lecturer --}}
                    <div id="defaultPasswordNotice" style="{{ old('role', '2') === '0' ? 'display:none;' : '' }}">
                        <div style="padding:0.875rem 1rem;background:var(--gold-pale);border:1px solid rgba(201,146,42,0.3);border-radius:8px;display:flex;gap:0.65rem;align-items:flex-start;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <div>
                                <div style="font-size:0.8rem;font-weight:600;color:var(--gold);" id="defaultPasswordLabel">
                                    Default password will be set to their index number
                                </div>
                                <div style="font-size:0.77rem;color:var(--grey-600);margin-top:0.2rem;line-height:1.5;">
                                    The user will log in with their index number as their password. They should change it immediately after first login.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ─── Right Column: Dynamic Profile Fields ─────────────────────── --}}
        <div>

            {{-- Student Profile Fields --}}
            <div id="studentFields" style="{{ old('role', '2') !== '2' ? 'display:none;' : '' }}">
                <div class="card animate-in delay-2">
                    <div class="card-header">
                        <div class="card-title">Student Profile</div>
                        <div class="card-subtitle">Academic and personal details</div>
                    </div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:1rem;">

                        {{-- Index Number --}}
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Index Number <span style="color:var(--danger);">*</span>
                            </label>
                            <input type="text" name="index_number" value="{{ old('index_number') }}"
                                   placeholder="e.g. UG/2024/0001"
                                   style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('index_number') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                                   onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                            @error('index_number')
                                <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Programme --}}
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Programme <span style="color:var(--danger);">*</span>
                            </label>
                            <select name="programme_id"
                                    style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('programme_id') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                    onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                <option value="">— Select Programme —</option>
                                @foreach($programmes as $programme)
                                    <option value="{{ $programme->id }}" {{ old('programme_id') == $programme->id ? 'selected' : '' }}>
                                        {{ $programme->full_name }} ({{ $programme->department->faculty->code ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('programme_id')
                                <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Level & Academic Year --}}
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                            <div>
                                <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                    Level <span style="color:var(--danger);">*</span>
                                </label>
                                <select name="current_level"
                                        style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                        onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                    @foreach([100, 200, 300, 400] as $level)
                                        <option value="{{ $level }}" {{ old('current_level', 100) == $level ? 'selected' : '' }}>
                                            Level {{ $level }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                    Academic Year <span style="color:var(--danger);">*</span>
                                </label>
                                <input type="text" name="academic_year" value="{{ old('academic_year', '2024/2025') }}"
                                       placeholder="2024/2025"
                                       style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                                       onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                            </div>
                        </div>

                        {{-- Enrollment Year & Entry Qualification --}}
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                            <div>
                                <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                    Enrollment Year <span style="color:var(--danger);">*</span>
                                </label>
                                <input type="number" name="enrollment_year" value="{{ old('enrollment_year', date('Y')) }}"
                                       min="2000" max="2099"
                                       style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                                       onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                            </div>
                            <div>
                                <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                    Entry Qualification <span style="color:var(--danger);">*</span>
                                </label>
                                <select name="entry_qualification"
                                        style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                        onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                    @foreach(\App\Models\StudentProfile::ENTRY_QUALIFICATIONS as $key => $label)
                                        <option value="{{ $key }}" {{ old('entry_qualification', 'WASSCE') === $key ? 'selected' : '' }}>
                                            {{ $key }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Aggregate Score --}}
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Aggregate / Entry Score
                                <span style="font-weight:400;color:var(--grey-400);">(WASSCE: lower is better, min 6)</span>
                            </label>
                            <input type="number" name="aggregate_score" value="{{ old('aggregate_score') }}"
                                   step="0.01" min="0" max="100" placeholder="e.g. 12"
                                   style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                                   onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                        </div>

                        {{-- Gender & Region --}}
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                            <div>
                                <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">Gender</label>
                                <select name="gender"
                                        style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                        onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                    <option value="">— Select —</option>
                                    <option value="male"   {{ old('gender') === 'male'   ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other"  {{ old('gender') === 'other'  ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div>
                                <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">Region of Origin</label>
                                <select name="region_of_origin"
                                        style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                        onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                    <option value="">— Select Region —</option>
                                    @foreach(\App\Models\StudentProfile::GHANA_REGIONS as $region)
                                        <option value="{{ $region }}" {{ old('region_of_origin') === $region ? 'selected' : '' }}>
                                            {{ $region }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Residential & Sponsorship --}}
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                            <div>
                                <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                    Residential Status <span style="color:var(--danger);">*</span>
                                </label>
                                <select name="residential_status"
                                        style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                        onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                    @foreach(\App\Models\StudentProfile::RESIDENTIAL_STATUSES as $key => $label)
                                        <option value="{{ $key }}" {{ old('residential_status', 'off-campus') === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                    Sponsorship <span style="color:var(--danger);">*</span>
                                </label>
                                <select name="sponsorship_type"
                                        style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                        onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                    @foreach(\App\Models\StudentProfile::SPONSORSHIP_TYPES as $key => $label)
                                        <option value="{{ $key }}" {{ old('sponsorship_type', 'self-sponsored') === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Lecturer Profile Fields --}}
            <div id="lecturerFields" style="{{ old('role') !== '1' ? 'display:none;' : '' }}">
                <div class="card animate-in delay-2">
                    <div class="card-header">
                        <div class="card-title">Lecturer Profile</div>
                        <div class="card-subtitle">Staff and department details</div>
                    </div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:1rem;">

                        {{-- Staff ID --}}
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Staff ID <span style="color:var(--danger);">*</span>
                            </label>
                            <input type="text" name="staff_id" value="{{ old('staff_id') }}"
                                   placeholder="e.g. UG-STAFF-0042"
                                   style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('staff_id') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                                   onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                            @error('staff_id')
                                <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Department --}}
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Department <span style="color:var(--danger);">*</span>
                            </label>
                            <select name="department_id"
                                    style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('department_id') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                    onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                <option value="">— Select Department —</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }} ({{ $dept->faculty->code ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Rank --}}
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Academic Rank <span style="color:var(--danger);">*</span>
                            </label>
                            <select name="rank"
                                    style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                    onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                @foreach(\App\Models\LecturerProfile::RANKS as $key => $label)
                                    <option value="{{ $key }}" {{ old('rank', 'Lecturer') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Specialisation --}}
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Specialisation
                            </label>
                            <input type="text" name="specialisation" value="{{ old('specialisation') }}"
                                   placeholder="e.g. Machine Learning and Data Mining"
                                   style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                                   onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                        </div>

                    </div>
                </div>
            </div>

            {{-- Admin — no extra profile fields needed --}}
            <div id="adminFields" style="{{ old('role') !== '0' ? 'display:none;' : '' }}">
                <div class="card animate-in delay-2">
                    <div class="card-body" style="text-align:center;padding:2rem;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5" style="margin:0 auto 0.75rem;display:block;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        <div style="font-size:0.875rem;font-weight:500;color:var(--navy);">Admin Account</div>
                        <div style="font-size:0.8rem;color:var(--grey-400);margin-top:0.3rem;">
                            Admin accounts only require the base account details. No additional profile is needed.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Submit --}}
    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;justify-content:flex-end;" class="animate-in delay-3">
        <a href="{{ route('admin.users.index') }}"
           style="padding:0.75rem 1.5rem;border:1.5px solid var(--grey-200);border-radius:10px;font-size:0.875rem;font-weight:500;color:var(--grey-700);text-decoration:none;transition:all 0.15s;"
           onmouseover="this.style.borderColor='var(--grey-400)'" onmouseout="this.style.borderColor='var(--grey-200)'">
            Cancel
        </a>
        <button type="submit"
                style="padding:0.75rem 2rem;background:var(--navy);color:white;border:none;border-radius:10px;font-size:0.875rem;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s;display:flex;align-items:center;gap:0.5rem;"
                onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='var(--navy)'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            Create Account
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios      = document.querySelectorAll('.role-radio');
    const roleCards   = document.querySelectorAll('.role-card');
    const studentDiv  = document.getElementById('studentFields');
    const lecturerDiv = document.getElementById('lecturerFields');
    const adminDiv    = document.getElementById('adminFields');

    function switchRole(value) {
        // Show/hide profile sections
        studentDiv.style.display  = value === '2' ? 'block' : 'none';
        lecturerDiv.style.display = value === '1' ? 'block' : 'none';
        adminDiv.style.display    = value === '0' ? 'block' : 'none';

        // Show password fields for admin, show notice for student/lecturer
        const passwordSection = document.getElementById('passwordSection');
        const defaultPasswordNotice = document.getElementById('defaultPasswordNotice');
        const defaultPasswordLabel  = document.getElementById('defaultPasswordLabel');

        if (value === '0') {
            passwordSection.style.display        = 'block';
            defaultPasswordNotice.style.display  = 'none';
        } else {
            passwordSection.style.display        = 'none';
            defaultPasswordNotice.style.display  = 'block';
            defaultPasswordLabel.textContent = value === '2'
                ? 'Default password will be set to their index number'
                : 'Default password will be set to their staff ID';
        }

        // Update card styling
        roleCards.forEach(card => {
            const isSelected = card.dataset.role === value;
            card.style.borderColor  = isSelected ? 'var(--gold)' : 'var(--grey-200)';
            card.style.background   = isSelected ? 'var(--gold-pale)' : 'white';
            const icon = card.querySelector('.role-icon');
            if (icon) icon.style.color = isSelected ? 'var(--gold)' : 'var(--grey-400)';
        });
    }

    // Handle radio change
    radios.forEach(radio => {
        radio.addEventListener('change', () => switchRole(radio.value));
    });

    // Handle clicking the card itself
    roleCards.forEach(card => {
        card.addEventListener('click', () => {
            const value = card.dataset.role;
            const radio = document.querySelector(`.role-radio[value="${value}"]`);
            if (radio) {
                radio.checked = true;
                switchRole(value);
            }
        });
    });
});
</script>
@endpush
