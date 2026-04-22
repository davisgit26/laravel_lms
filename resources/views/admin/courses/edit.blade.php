@extends('layouts.app')

@section('title', 'Edit Course — Analytics LMS')
@section('page-title', 'Edit Course')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection
@section('content')

<div class="page-header animate-in" style="display:flex;align-items:center;gap:1rem;">
    <a href="{{ route('admin.courses.index') }}"
       style="width:36px;height:36px;border-radius:8px;border:1px solid var(--grey-200);display:flex;align-items:center;justify-content:center;color:var(--grey-500);text-decoration:none;flex-shrink:0;transition:all 0.15s;"
       onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
       onmouseout="this.style.borderColor='var(--grey-200)';this.style.color='var(--grey-500)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </a>
    <div>
        <h1 class="page-title">Edit — {{ $course->code }}</h1>
        <p class="page-subtitle">{{ $course->name }}</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.courses.update', $course) }}">
    @csrf
    @method('PUT')

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;align-items:start;">

        <div class="card animate-in delay-1">
            <div class="card-header">
                <div class="card-title">Course Details</div>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:1rem;">

                {{-- Code --}}
                <div>
                    <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                        Course Code <span style="color:var(--danger);">*</span>
                    </label>
                    <input type="text" name="code" value="{{ old('code', $course->code) }}"
                           style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('code') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);text-transform:uppercase;"
                           onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                    @error('code') <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p> @enderror
                </div>

                {{-- Name --}}
                <div>
                    <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                        Course Name <span style="color:var(--danger);">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $course->name) }}"
                           style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('name') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                           onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                    @error('name') <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p> @enderror
                </div>

                {{-- Department --}}
                <div>
                    <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                        Owning Department <span style="color:var(--danger);">*</span>
                    </label>
                    <select name="department_id"
                            style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                            onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $course->department_id) == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }} ({{ $dept->faculty->code ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Credit Hours + Type --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">Credit Hours</label>
                        <select name="credit_hours"
                                style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                            @foreach([1,2,3,4,5,6] as $ch)
                                <option value="{{ $ch }}" {{ old('credit_hours', $course->credit_hours) == $ch ? 'selected' : '' }}>
                                    {{ $ch }} {{ $ch === 1 ? 'credit' : 'credits' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">Course Type</label>
                        <select name="course_type"
                                style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                            @foreach(\App\Models\Course::COURSE_TYPES as $key => $label)
                                <option value="{{ $key }}" {{ old('course_type', $course->course_type) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">Description</label>
                    <textarea name="description" rows="3"
                              style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);resize:vertical;"
                              onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">{{ old('description', $course->description) }}</textarea>
                </div>

                {{-- Active toggle --}}
                <div style="display:flex;align-items:center;gap:0.75rem;padding:0.75rem;background:var(--grey-50);border-radius:8px;border:1px solid var(--grey-200);">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" id="isActive"
                           {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                           style="width:16px;height:16px;accent-color:var(--gold);">
                    <label for="isActive" style="font-size:0.83rem;font-weight:500;color:var(--grey-700);cursor:pointer;">
                        Course is active and available for enrollment
                    </label>
                </div>

            </div>
        </div>

        {{-- Current Programme Assignments --}}
        <div class="card animate-in delay-2">
            <div class="card-header">
                <div class="card-title">Current Programme Assignments</div>
                <div class="card-subtitle">Programmes this course is linked to</div>
            </div>
            <div class="card-body">
                @if($course->programmes->isEmpty())
                    <p style="font-size:0.83rem;color:var(--grey-400);text-align:center;padding:1.5rem 0;">
                        No programme assignments yet.
                    </p>
                @else
                    <div style="display:flex;flex-direction:column;gap:0.6rem;">
                        @foreach($course->programmes as $prog)
                        <div style="padding:0.75rem;background:var(--grey-50);border-radius:8px;border:1px solid var(--grey-200);display:flex;justify-content:space-between;align-items:center;">
                            <div>
                                <div style="font-size:0.83rem;font-weight:500;color:var(--navy);">
                                    {{ $prog->full_name }}
                                </div>
                                <div style="font-size:0.73rem;color:var(--grey-400);margin-top:0.15rem;">
                                    Level {{ $prog->pivot->level }} · Semester {{ $prog->pivot->semester }}
                                </div>
                            </div>
                            <span class="badge {{ $prog->pivot->is_core ? 'badge-info' : 'badge-gold' }}">
                                {{ $prog->pivot->is_core ? 'Core' : 'Elective' }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                @endif

                <div style="margin-top:1rem;padding:0.75rem;background:var(--gold-pale);border-radius:8px;border:1px solid rgba(201,146,42,0.2);">
                    <p style="font-size:0.77rem;color:var(--grey-600);">
                        To change programme assignments, use the <strong>Courses</strong> section in Programme Management.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;justify-content:flex-end;" class="animate-in delay-3">
        <a href="{{ route('admin.courses.index') }}"
           style="padding:0.75rem 1.5rem;border:1.5px solid var(--grey-200);border-radius:10px;font-size:0.875rem;font-weight:500;color:var(--grey-700);text-decoration:none;">
            Cancel
        </a>
        <button type="submit"
                style="padding:0.75rem 2rem;background:var(--navy);color:white;border:none;border-radius:10px;font-size:0.875rem;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s;display:flex;align-items:center;gap:0.5rem;"
                onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='var(--navy)'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            Save Changes
        </button>
    </div>

</form>

@endsection
