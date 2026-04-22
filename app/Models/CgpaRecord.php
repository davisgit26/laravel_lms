<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CgpaRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'academic_year', 'semester', 'level',
        'semester_gpa', 'cumulative_gpa',
        'credits_attempted', 'credits_earned',
        'courses_passed', 'courses_failed', 'academic_standing',
    ];

    protected $casts = [
        'semester_gpa'      => 'decimal:2',
        'cumulative_gpa'    => 'decimal:2',
        'credits_attempted' => 'integer',
        'credits_earned'    => 'integer',
        'courses_passed'    => 'integer',
        'courses_failed'    => 'integer',
        'semester'          => 'integer',
        'level'             => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    // ─── Core Business Logic ──────────────────────────────────────────────────

    /**
     * Compute and store (or update) the CGPA record for a student semester.
     * Called after every grade entry or update.
     *
     * Usage: CgpaRecord::computeAndStore($studentId, '2023/2024', 1, 200)
     */
    public static function computeAndStore(
        int $studentId,
        string $academicYear,
        int $semester,
        int $level
    ): self {
        // All records for THIS semester
        $semRecords = SemesterRecord::where('student_id', $studentId)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->get();

        // Semester GPA = total weighted grade points / total credit hours
        $semWeighted = $semRecords->sum('weighted_grade_point');
        $semCredits  = $semRecords->sum('credit_hours');
        $semesterGpa = $semCredits > 0 ? round($semWeighted / $semCredits, 2) : 0.00;

        // Cumulative GPA = all records up to and including this semester
        $allRecords = SemesterRecord::where('student_id', $studentId)
            ->where(function ($q) use ($academicYear, $semester) {
                $q->where('academic_year', '<', $academicYear)
                  ->orWhere(function ($q2) use ($academicYear, $semester) {
                      $q2->where('academic_year', $academicYear)
                         ->where('semester', '<=', $semester);
                  });
            })->get();

        $cumWeighted   = $allRecords->sum('weighted_grade_point');
        $cumCredits    = $allRecords->sum('credit_hours');
        $cumulativeGpa = $cumCredits > 0 ? round($cumWeighted / $cumCredits, 2) : 0.00;

        // Counts
        $passed        = $semRecords->filter(fn($r) => $r->passed)->count();
        $failed        = $semRecords->filter(fn($r) => !$r->passed)->count();
        $creditsEarned = $semRecords->filter(fn($r) => $r->passed)->sum('credit_hours');

        // Academic standing from cumulative GPA
        $standing = match (true) {
            $cumulativeGpa >= 3.5 => "Dean's List",
            $cumulativeGpa >= 3.0 => 'First Class',
            $cumulativeGpa >= 2.5 => 'Second Class Upper',
            $cumulativeGpa >= 2.0 => 'Second Class Lower',
            $cumulativeGpa >= 1.5 => 'Probation',
            default               => 'Dismissal Warning',
        };

        return self::updateOrCreate(
            [
                'student_id'    => $studentId,
                'academic_year' => $academicYear,
                'semester'      => $semester,
            ],
            [
                'level'             => $level,
                'semester_gpa'      => $semesterGpa,
                'cumulative_gpa'    => $cumulativeGpa,
                'credits_attempted' => $semCredits,
                'credits_earned'    => $creditsEarned,
                'courses_passed'    => $passed,
                'courses_failed'    => $failed,
                'academic_standing' => $standing,
            ]
        );
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    public function getStandingColorAttribute(): string
    {
        return match ($this->academic_standing) {
            "Dean's List"         => 'success',
            'First Class'         => 'primary',
            'Second Class Upper'  => 'info',
            'Second Class Lower'  => 'secondary',
            'Probation'           => 'warning',
            default               => 'danger',
        };
    }

    /**
     * Label for chart display
     * Usage: $record->chart_label → "Sem 1 (2023/2024)"
     */
    public function getChartLabelAttribute(): string
    {
        return "Sem {$this->semester} ({$this->academic_year})";
    }
}
