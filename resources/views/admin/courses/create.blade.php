@extends('layouts.app')

@section('title', 'Add Course — Analytics LMS')
@section('page-title', 'Add Course')

@section('sidebar-nav')
    @include('admin.partials.sidebar')
@endsection
@section('content')

{{-- Page header --}}
<div class="page-header animate-in" style="display:flex;align-items:center;gap:1rem;">
    <a href="{{ route('admin.courses.index') }}"
       style="width:36px;height:36px;border-radius:8px;border:1px solid var(--grey-200);display:flex;align-items:center;justify-content:center;color:var(--grey-500);text-decoration:none;flex-shrink:0;transition:all 0.15s;"
       onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
       onmouseout="this.style.borderColor='var(--grey-200)';this.style.color='var(--grey-500)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </a>
    <div>
        <h1 class="page-title">Add New Course</h1>
        <p class="page-subtitle">Create a course and assign it to programmes.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.courses.store') }}" id="courseForm">
    @csrf

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;align-items:start;">

        {{-- ─── Left: Core Course Details ──────────────────────────────── --}}
        <div style="display:flex;flex-direction:column;gap:1.25rem;">

            <div class="card animate-in delay-1">
                <div class="card-header">
                    <div class="card-title">Course Details</div>
                    <div class="card-subtitle">Basic information about the course</div>
                </div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:1rem;">

                    {{-- Course Code --}}
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                            Course Code <span style="color:var(--danger);">*</span>
                        </label>
                        <input type="text" name="code" value="{{ old('code') }}"
                               placeholder="e.g. CS 211"
                               style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('code') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);text-transform:uppercase;"
                               onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                        @error('code')
                            <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Course Name --}}
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                            Course Name <span style="color:var(--danger);">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               placeholder="e.g. Algorithms and Complexity"
                               style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid {{ $errors->has('name') ? 'var(--danger)' : 'var(--grey-200)' }};border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);"
                               onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                        @error('name')
                            <p style="font-size:0.75rem;color:var(--danger);margin-top:0.3rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Department --}}
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                            Owning Department <span style="color:var(--danger);">*</span>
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
                        <p style="font-size:0.72rem;color:var(--grey-400);margin-top:0.25rem;">
                            The department responsible for teaching this course.
                        </p>
                    </div>

                    {{-- Credit Hours + Course Type --}}
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Credit Hours <span style="color:var(--danger);">*</span>
                            </label>
                            <select name="credit_hours"
                                    style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                    onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                @foreach([1,2,3,4,5,6] as $ch)
                                    <option value="{{ $ch }}" {{ old('credit_hours', 3) == $ch ? 'selected' : '' }}>
                                        {{ $ch }} {{ $ch === 1 ? 'credit' : 'credits' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                                Course Type <span style="color:var(--danger);">*</span>
                            </label>
                            <select name="course_type"
                                    style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;"
                                    onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">
                                @foreach(\App\Models\Course::COURSE_TYPES as $key => $label)
                                    <option value="{{ $key }}" {{ old('course_type', 'core') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;color:var(--grey-700);margin-bottom:0.4rem;">
                            Description <span style="font-weight:400;color:var(--grey-400);">(optional)</span>
                        </label>
                        <textarea name="description" rows="3"
                                  placeholder="Brief description of course content..."
                                  style="width:100%;padding:0.7rem 0.9rem;border:1.5px solid var(--grey-200);border-radius:8px;font-size:0.875rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);resize:vertical;"
                                  onfocus="this.style.borderColor='var(--gold)'" onblur="this.style.borderColor='var(--grey-200)'">{{ old('description') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        {{-- ─── Right: Programme Assignments ───────────────────────────── --}}
        <div class="card animate-in delay-2">
            <div class="card-header">
                <div class="card-title">Programme Assignments</div>
                <div class="card-subtitle">Which programmes offer this course, at what level and semester</div>
            </div>
            <div class="card-body">

                <div style="margin-bottom:1rem;padding:0.75rem;background:var(--gold-pale);border-radius:8px;border:1px solid rgba(201,146,42,0.2);">
                    <p style="font-size:0.78rem;color:var(--grey-600);line-height:1.5;">
                        A course can appear in multiple programmes. For example, <strong>MATH 111</strong> can be
                        Level 100 Sem 1 in BSc CS and also Level 100 Sem 1 in BSc Physics.
                    </p>
                </div>

                <div id="programmeAssignments" style="display:flex;flex-direction:column;gap:0.75rem;">
                    {{-- Rows added by JS --}}
                </div>

                <button type="button" id="addProgramme"
                        style="width:100%;margin-top:0.75rem;padding:0.65rem;border:1.5px dashed var(--grey-300);border-radius:8px;background:none;color:var(--grey-500);font-size:0.82rem;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all 0.15s;display:flex;align-items:center;justify-content:center;gap:0.4rem;"
                        onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold)'"
                        onmouseout="this.style.borderColor='var(--grey-300)';this.style.color='var(--grey-500)'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Programme Assignment
                </button>

            </div>
        </div>

    </div>

    {{-- Submit --}}
    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;justify-content:flex-end;" class="animate-in delay-3">
        <a href="{{ route('admin.courses.index') }}"
           style="padding:0.75rem 1.5rem;border:1.5px solid var(--grey-200);border-radius:10px;font-size:0.875rem;font-weight:500;color:var(--grey-700);text-decoration:none;">
            Cancel
        </a>
        <button type="submit"
                style="padding:0.75rem 2rem;background:var(--navy);color:white;border:none;border-radius:10px;font-size:0.875rem;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s;display:flex;align-items:center;gap:0.5rem;"
                onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='var(--navy)'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            Save Course
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script>
// Programme assignment data from Laravel
const programmes = @json($programmes->map(fn($p) => ['id' => $p->id, 'name' => $p->full_name]));

let rowIndex = 0;

function addProgrammeRow(data = {}) {
    const container = document.getElementById('programmeAssignments');
    const idx       = rowIndex++;

    const row = document.createElement('div');
    row.style.cssText = 'padding:0.9rem;background:var(--grey-50);border-radius:8px;border:1px solid var(--grey-200);position:relative;';

    // Programme select options
    const opts = programmes.map(p =>
        `<option value="${p.id}" ${data.id == p.id ? 'selected' : ''}>${p.name}</option>`
    ).join('');

    row.innerHTML = `
        <button type="button" onclick="this.parentElement.remove()"
                style="position:absolute;top:0.5rem;right:0.5rem;background:none;border:none;cursor:pointer;color:var(--grey-300);font-size:1rem;line-height:1;"
                onmouseover="this.style.color='var(--danger)'" onmouseout="this.style.color='var(--grey-300)'">✕</button>

        <div style="display:grid;grid-template-columns:1fr 80px 80px 90px;gap:0.5rem;align-items:end;">
            <div>
                <label style="display:block;font-size:0.72rem;font-weight:600;color:var(--grey-600);margin-bottom:0.3rem;">Programme</label>
                <select name="programmes[${idx}][id]"
                        style="width:100%;padding:0.55rem 0.7rem;border:1.5px solid var(--grey-200);border-radius:6px;font-size:0.82rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;">
                    <option value="">— Select —</option>
                    ${opts}
                </select>
            </div>
            <div>
                <label style="display:block;font-size:0.72rem;font-weight:600;color:var(--grey-600);margin-bottom:0.3rem;">Level</label>
                <select name="programmes[${idx}][level]"
                        style="width:100%;padding:0.55rem 0.7rem;border:1.5px solid var(--grey-200);border-radius:6px;font-size:0.82rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;">
                    ${[100,200,300,400].map(l => `<option value="${l}" ${data.level==l?'selected':''}>${l}</option>`).join('')}
                </select>
            </div>
            <div>
                <label style="display:block;font-size:0.72rem;font-weight:600;color:var(--grey-600);margin-bottom:0.3rem;">Semester</label>
                <select name="programmes[${idx}][semester]"
                        style="width:100%;padding:0.55rem 0.7rem;border:1.5px solid var(--grey-200);border-radius:6px;font-size:0.82rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;">
                    <option value="1" ${data.semester==1?'selected':''}>Sem 1</option>
                    <option value="2" ${data.semester==2?'selected':''}>Sem 2</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:0.72rem;font-weight:600;color:var(--grey-600);margin-bottom:0.3rem;">Is Core?</label>
                <select name="programmes[${idx}][is_core]"
                        style="width:100%;padding:0.55rem 0.7rem;border:1.5px solid var(--grey-200);border-radius:6px;font-size:0.82rem;font-family:'DM Sans',sans-serif;outline:none;color:var(--navy);background:white;">
                    <option value="1" ${data.is_core!==false?'selected':''}>Core</option>
                    <option value="0" ${data.is_core===false?'selected':''}>Elective</option>
                </select>
            </div>
        </div>
    `;

    container.appendChild(row);
}

document.getElementById('addProgramme').addEventListener('click', () => addProgrammeRow());

// Add one empty row on load
addProgrammeRow();
</script>
@endpush
