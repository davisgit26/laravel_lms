<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faculty extends Model
{
    use HasFactory, SoftDeletes;

    // ─── Mass Assignment ──────────────────────────────────────────────────────
    protected $fillable = [
        'name',
        'code',
        'dean_name',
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
     * A faculty has many departments
     * e.g. Faculty of Science → Dept of CS, Dept of Maths
     */
    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    /**
     * A faculty has many programmes through its departments
     * e.g. Faculty of Science → BSc Computer Science, BSc Mathematics
     */
    public function programmes()
    {
        return $this->hasManyThrough(Programme::class, Department::class);
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    /**
     * Total number of active students across all programmes in this faculty
     * Usage: $faculty->student_count
     */
    public function getStudentCountAttribute(): int
    {
        return StudentProfile::whereHas('programme', function ($q) {
            $q->whereHas('department', fn($d) => $d->where('faculty_id', $this->id));
        })->where('status', 'active')->count();
    }

    /**
     * Total number of active departments in this faculty
     */
    public function getActiveDepartmentCountAttribute(): int
    {
        return $this->departments()->where('is_active', true)->count();
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
