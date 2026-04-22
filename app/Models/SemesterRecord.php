<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SemesterRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'course_id', 'academic_year',
        'semester', 'level', 'continuous_assessment',
        'exam_score', 'total_score', 'grade', 'grade_point',
        'credit_hours', 'weighted_grade_point', 'is_repeat',
    ];

    protected $casts = [
        'continuous_assessment' => 'decimal:2',
        'exam_score'            => 'decimal:2',
        'total_score'           => 'decimal:2',
        'grade_point'           => 'decimal:1',
        'weighted_grade_point'  => 'decimal:2',
        'is_repeat'             => 'boolean',
        'semester'              => 'integer',
        'level'                 => 'integer',
        'credit_hours'          => 'integer',
    ];

    // ─── Ghanaian Grade Scale ─────────────────────────────────────────────────
    const GRADE_SCALE = [
        'A'  => ['min' => 80, 'max' => 100, 'point' => 4.0],
        'B+' => ['min' => 75, 'max' => 79,  'point' => 3.5],
        'B'  => ['min' => 70, 'max' => 74,  'point' => 3.0],
        'C+' => ['min' => 65, 'max' => 69,  'point' => 2.5],
        'C'  => ['min' => 60, 'max' => 64,  'point' => 2.0],
        'D+' => ['min' => 55, 'max' => 59,  'point' => 1.5],
        'D'  => ['min' => 50, 'max' => 54,  'point' => 1.0],
        'F'  => ['min' => 0,  'max' => 49,  'point' => 0.0],
    ];

    /**
     * Compute grade and grade point from a total score
     * Usage: SemesterRecord::computeGrade(72.5) → ['grade' => 'B', 'grade_point' => 3.0]
     */
    public static function computeGrade(float $totalScore): array
    {
        foreach (self::GRADE_SCALE as $grade => $range) {
            if ($totalScore >= $range['min'] && $totalScore <= $range['max']) {
                return ['grade' => $grade, 'grade_point' => $range['point']];
            }
        }
        return ['grade' => 'F', 'grade_point' => 0.0];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    /**
     * Whether the student passed this course
     */
    public function getPassedAttribute(): bool
    {
        return !in_array($this->grade, ['F', 'IC', 'WD', null]);
    }

    /**
     * Bootstrap badge colour for this grade
     * Usage: <span class="badge badge-{{ $record->grade_badge_color }}">
     */
    public function getGradeBadgeColorAttribute(): string
    {
        return match ($this->grade) {
            'A'         => 'success',
            'B+', 'B'   => 'primary',
            'C+', 'C'   => 'info',
            'D+', 'D'   => 'warning',
            default     => 'danger',
        };
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeForSemester($query, string $academicYear, int $semester)
    {
        return $query->where('academic_year', $academicYear)
                     ->where('semester', $semester);
    }

    public function scopePassed($query)
    {
        return $query->whereNotIn('grade', ['F', 'IC', 'WD'])
                     ->whereNotNull('grade');
    }

    public function scopeFailed($query)
    {
        return $query->where('grade', 'F');
    }
}
