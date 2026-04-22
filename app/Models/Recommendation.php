<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'created_by', 'recommendation_type',
        'title', 'message', 'action_link', 'status', 'actioned_at',
    ];

    protected $casts = [
        'actioned_at' => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Actions ─────────────────────────────────────────────────────────────

    public function markActioned(): void
    {
        $this->update(['status' => 'actioned', 'actioned_at' => now()]);
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    public function getTypeIconAttribute(): string
    {
        return match ($this->recommendation_type) {
            'academic_support' => '📚',
            'counselling'      => '💬',
            'peer_tutoring'    => '👥',
            'study_group'      => '👨‍👩‍👧‍👦',
            'office_hours'     => '🕐',
            'course_retake'    => '🔁',
            default            => '💡',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'warning',
            'actioned'  => 'success',
            'dismissed' => 'secondary',
            default     => 'info',
        };
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
