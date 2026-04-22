<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LecturerProfile extends Model
{
    use HasFactory, SoftDeletes;

    // ─── Rank Constants ───────────────────────────────────────────────────────
    // Stored as string — add new ranks here without a migration
    // Follows standard Ghanaian university academic ranking structure
    const RANKS = [
        'Teaching Assistant'  => 'Teaching Assistant',
        'Assistant Lecturer'  => 'Assistant Lecturer',
        'Lecturer'            => 'Lecturer',
        'Senior Lecturer'     => 'Senior Lecturer',
        'Associate Professor' => 'Associate Professor',
        'Professor'           => 'Professor',
    ];

    // ─── Mass Assignment ──────────────────────────────────────────────────────
    protected $fillable = [
        'user_id',
        'department_id',
        'staff_id',
        'rank',
        'specialisation',
        'is_active',
    ];

    // ─── Type Casting ─────────────────────────────────────────────────────────
    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    /**
     * The user account this profile belongs to
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The department this lecturer belongs to
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Courses this lecturer is assigned to teach (via pivot)
     * Filtered to active assignments only by default
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_assignments', 'lecturer_id', 'course_id')
                    ->withPivot('academic_year', 'semester', 'is_active')
                    ->withTimestamps();
    }

    /**
     * Current semester course assignments only
     * Usage: $lecturer->currentCourses
     */
    public function currentCourses()
    {
        return $this->belongsToMany(Course::class, 'course_assignments', 'lecturer_id', 'course_id')
                    ->withPivot('academic_year', 'semester', 'is_active')
                    ->wherePivot('is_active', true)
                    ->withTimestamps();
    }

    /**
     * All students enrolled in this lecturer's current courses
     * Used for the lecturer dashboard at-risk table
     */
    public function students()
    {
        $courseIds = $this->currentCourses()->pluck('courses.id');

        return StudentProfile::whereHas('enrollments', function ($q) use ($courseIds) {
            $q->whereIn('course_id', $courseIds);
        })->where('status', 'active');
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    /**
     * Full display name with rank
     * Usage: $lecturer->display_name → "Dr. Ama Owusu (Senior Lecturer)"
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->user->name . ' (' . $this->rank . ')';
    }

    /**
     * Number of active students across all current courses
     * Usage: $lecturer->student_count → 84
     */
    public function getStudentCountAttribute(): int
    {
        return $this->students()->count();
    }

    /**
     * Number of at-risk students (high risk) across current courses
     */
    public function getAtRiskCountAttribute(): int
    {
        return $this->students()
            ->whereHas('latestPrediction', fn($q) => $q->where('risk_level', 'high'))
            ->count();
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

    public function scopeByRank($query, string $rank)
    {
        return $query->where('rank', $rank);
    }
}
