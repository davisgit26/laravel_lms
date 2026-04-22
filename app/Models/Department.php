<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    // ─── Mass Assignment ──────────────────────────────────────────────────────
    protected $fillable = [
        'faculty_id',
        'name',
        'code',
        'head_name',
        'email',
        'phone',
        'is_active',
    ];

    // ─── Type Casting ─────────────────────────────────────────────────────────
    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    /**
     * A department belongs to a faculty
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * A department has many programmes
     * e.g. Dept of CS → BSc CS, BSc IT
     */
    public function programmes()
    {
        return $this->hasMany(Programme::class);
    }

    /**
     * A department has many lecturers
     */
    public function lecturers()
    {
        return $this->hasMany(LecturerProfile::class);
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    /**
     * Full breadcrumb display name
     * Usage: $department->full_name → "Faculty of Science > Department of Computer Science"
     */
    public function getFullNameAttribute(): string
    {
        return $this->faculty->name . ' › ' . $this->name;
    }

    /**
     * Count of active students across all programmes in this department
     */
    public function getStudentCountAttribute(): int
    {
        return StudentProfile::whereHas('programme', function ($q) {
            $q->where('department_id', $this->id);
        })->where('status', 'active')->count();
    }

    /**
     * Count of active programmes in this department
     */
    public function getActiveProgrammeCountAttribute(): int
    {
        return $this->programmes()->where('is_active', true)->count();
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInFaculty($query, int $facultyId)
    {
        return $query->where('faculty_id', $facultyId);
    }
}
