<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'lecturer_id', 'course_id',
        'academic_year', 'semester', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'semester'  => 'integer',
    ];

    public function lecturer()
    {
        return $this->belongsTo(LecturerProfile::class, 'lecturer_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForSemester($query, string $academicYear, int $semester)
    {
        return $query->where('academic_year', $academicYear)
                     ->where('semester', $semester);
    }
}
