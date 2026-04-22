<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'course_id',
        'academic_year', 'semester', 'level', 'status',
    ];

    protected $casts = [
        'semester' => 'integer',
        'level'    => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'enrolled');
    }

    public function scopeForSemester($query, string $academicYear, int $semester)
    {
        return $query->where('academic_year', $academicYear)
                     ->where('semester', $semester);
    }

    public function scopeForStudent($query, int $studentId)
    {
        return $query->where('student_id', $studentId);
    }
}
