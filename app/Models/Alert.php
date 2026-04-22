<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'triggered_by', 'alert_type',
        'title', 'message', 'severity', 'is_read', 'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    public function triggeredBy()
    {
        return $this->belongsTo(User::class, 'triggered_by');
    }

    // ─── Actions ─────────────────────────────────────────────────────────────

    public function markAsRead(): void
    {
        $this->update(['is_read' => true, 'read_at' => now()]);
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    public function getSeverityColorAttribute(): string
    {
        return match ($this->severity) {
            'info'     => 'info',
            'warning'  => 'warning',
            'critical' => 'danger',
            default    => 'secondary',
        };
    }

    public function getSeverityIconAttribute(): string
    {
        return match ($this->severity) {
            'info'     => 'bi-info-circle',
            'warning'  => 'bi-exclamation-triangle',
            'critical' => 'bi-x-circle',
            default    => 'bi-bell',
        };
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeCritical($query)
    {
        return $query->where('severity', 'critical');
    }
}
