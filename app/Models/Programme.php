<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Programme extends Model
{
    use HasFactory, SoftDeletes;

    // ─── Degree Types ─────────────────────────────────────────────────────────
    // Stored as a string in the DB — add new types here without a migration
    // Usage in validation: Rule::in(array_keys(Programme::DEGREE_TYPES))
    // Usage in Blade: @foreach(Programme::DEGREE_TYPES as $code => $label)
    const DEGREE_TYPES = [
        'BSc'    => 'Bachelor of Science',
        'BA'     => 'Bachelor of Arts',
        'BEd'    => 'Bachelor of Education',
        'BEng'   => 'Bachelor of Engineering',
        'BCom'   => 'Bachelor of Commerce',
        'LLB'    => 'Bachelor of Laws',
        'MBChB'  => 'Medicine & Surgery',
        'BPharm' => 'Bachelor of Pharmacy',
        'BNSc'   => 'Bachelor of Nursing Science',
        'BBA'    => 'Bachelor of Business Administration',
    ];

    // ─── Mass Assignment ──────────────────────────────────────────────────────
    protected $fillable = [
        'department_id',
        'name',
        'code',
        'degree_type',
        'duration_years',
        'is_active',
    ];

    // ─── Type Casting ─────────────────────────────────────────────────────────
    protected $casts = [
        'is_active'      => 'boolean',
        'duration_years' => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    /**
     * A programme belongs to a department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Convenience: get the faculty through department
     * Usage: $programme->faculty->name
     */
    public function faculty()
    {
        return $this->hasOneThrough(
            Faculty::class,
            Department::class,
            'id',            // departments.id
            'id',            // faculties.id
            'department_id', // programmes.department_id
            'faculty_id'     // departments.faculty_id
        );
    }

    /**
     * A programme has many courses via the programme_courses pivot table
     * Courses are structured by level (100-400) and semester (1/2)
     * Usage: $programme->courses()->attach($courseId, ['level' => 100, 'semester' => 1])
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'programme_courses')
                    ->withPivot('level', 'semester', 'is_core')
                    ->withTimestamps();
    }

    /**
     * A programme has many enrolled students
     */
    public function students()
    {
        return $this->hasMany(StudentProfile::class);
    }

    /**
     * Active students only
     */
    public function activeStudents()
    {
        return $this->hasMany(StudentProfile::class)->where('status', 'active');
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    /**
     * Full degree name
     * Usage: $programme->full_name → "BSc Computer Science"
     */
    public function getFullNameAttribute(): string
    {
        return $this->degree_type . ' ' . $this->name;
    }

    /**
     * Full label for the degree type
     * Usage: $programme->degree_type_label → "Bachelor of Science"
     */
    public function getDegreeTypeLabelAttribute(): string
    {
        return self::DEGREE_TYPES[$this->degree_type] ?? $this->degree_type;
    }

    /**
     * Full breadcrumb path
     * Usage: $programme->breadcrumb → "Faculty of Science › Dept of CS › BSc Computer Science"
     */
    public function getBreadcrumbAttribute(): string
    {
        $dept = $this->department;
        return $dept->faculty->name . ' › ' . $dept->name . ' › ' . $this->full_name;
    }

    /**
     * Count of active students in this programme
     */
    public function getActiveStudentCountAttribute(): int
    {
        return $this->students()->where('status', 'active')->count();
    }

    /**
     * Count of at-risk students (high risk prediction) in this programme
     */
    public function getAtRiskCountAttribute(): int
    {
        return $this->students()
            ->where('status', 'active')
            ->whereHas('predictions', fn($q) => $q->where('risk_level', 'high'))
            ->count();
    }

    /**
     * Levels available based on duration
     * e.g. 4-year programme → [100, 200, 300, 400]
     */
    public function getLevelsAttribute(): array
    {
        return match ($this->duration_years) {
            3       => [100, 200, 300],
            4       => [100, 200, 300, 400],
            default => [100, 200, 300, 400],
        };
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
}
