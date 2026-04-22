<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    // ─── Course Type Constants ────────────────────────────────────────────────
    const COURSE_TYPES = [
        'core'     => 'Core (Compulsory)',
        'elective' => 'Elective (Optional)',
        'required' => 'Required (Non-Credit)',
    ];

    // ─── Mass Assignment ──────────────────────────────────────────────────────
    protected $fillable = [
        'department_id',
        'code',
        'name',
        'credit_hours',
        'course_type',
        'description',
        'is_active',
    ];

    // ─── Type Casting ─────────────────────────────────────────────────────────
    protected $casts = [
        'credit_hours' => 'integer',
        'is_active'    => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    /**
     * The department that owns/teaches this course
     * e.g. MATH 111 belongs to Dept of Mathematics
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Programmes that include this course (via pivot)
     * A course can appear in many programmes at different levels/semesters
     */
    public function programmes()
    {
        return $this->belongsToMany(Programme::class, 'programme_courses')
                    ->withPivot('level', 'semester', 'is_core')
                    ->withTimestamps();
    }

    /**
     * Lecturers assigned to teach this course
     */
    public function lecturers()
    {
        return $this->belongsToMany(LecturerProfile::class, 'course_assignments', 'course_id', 'lecturer_id')
                    ->withPivot('academic_year', 'semester', 'is_active')
                    ->withTimestamps();
    }

    /**
     * Students enrolled in this course
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * All semester grade records for this course
     * Used for analytics — e.g. average score in CS 111 across all students
     */
    public function semesterRecords()
    {
        return $this->hasMany(SemesterRecord::class);
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    /**
     * Full course label
     * Usage: $course->full_name → "CS 111 — Introduction to Computing"
     */
    public function getFullNameAttribute(): string
    {
        return $this->code . ' — ' . $this->name;
    }

    /**
     * Average total score across all semester records for this course
     * Usage: $course->average_score → 68.4
     */
    public function getAverageScoreAttribute(): ?float
    {
        $avg = $this->semesterRecords()->avg('total_score');
        return $avg ? round($avg, 2) : null;
    }

    /**
     * Pass rate for this course (percentage of students who passed)
     * Usage: $course->pass_rate → 84.2
     */
    public function getPassRateAttribute(): ?float
    {
        $total  = $this->semesterRecords()->count();
        if ($total === 0) return null;
        $passed = $this->semesterRecords()->where('grade', '!=', 'F')
                       ->whereNotIn('grade', ['IC', 'WD'])->count();
        return round(($passed / $total) * 100, 1);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInDepartment($query, int $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeCore($query)
    {
        return $query->where('course_type', 'core');
    }
}
