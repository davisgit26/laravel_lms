<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'predicted_for_academic_year',
        'predicted_for_semester',
        'predicted_for_level',
        'predicted_gpa',
        'risk_level',
        'confidence_score',
        'traffic_light',
        'student_message',
        'model_used',
        'feature_importances',
        'semesters_of_data_used',
    ];

    protected $casts = [
        'predicted_gpa'          => 'decimal:2',
        'confidence_score'       => 'decimal:4',
        'feature_importances'    => 'array',
        'predicted_for_semester' => 'integer',
        'predicted_for_level'    => 'integer',
        'semesters_of_data_used' => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Generate the simplified student-facing message from risk level
     */
    public static function generateStudentMessage(string $riskLevel): string
    {
        return match ($riskLevel) {
            'low'    => 'You are on track for a strong semester. Keep up the good work and maintain your study habits.',
            'medium' => 'Your performance shows some areas that need attention. Consider visiting your lecturer during office hours.',
            'high'   => 'You may need additional academic support next semester. Please speak with your academic advisor as soon as possible.',
            default  => 'Your performance data is being reviewed. Check back soon for your personalised report.',
        };
    }

    /**
     * Derive traffic light colour from risk level
     */
    public static function riskToTrafficLight(string $riskLevel): string
    {
        return match ($riskLevel) {
            'low'    => 'green',
            'medium' => 'amber',
            'high'   => 'red',
            default  => 'amber',
        };
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    public function getRiskBadgeColorAttribute(): string
    {
        return match ($this->risk_level) {
            'low'    => 'success',
            'medium' => 'warning',
            'high'   => 'danger',
            default  => 'secondary',
        };
    }

    public function getConfidencePercentAttribute(): string
    {
        return round($this->confidence_score * 100, 1) . '%';
    }
}
