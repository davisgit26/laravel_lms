<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentProfile extends Model
{
    use HasFactory, SoftDeletes;

    // ─── Status Constants ─────────────────────────────────────────────────────
    const STATUS_ACTIVE     = 'active';
    const STATUS_DEFERRED   = 'deferred';
    const STATUS_WITHDRAWN  = 'withdrawn';
    const STATUS_GRADUATED  = 'graduated';
    const STATUS_SUSPENDED  = 'suspended';

    // ─── Entry Qualification Constants ───────────────────────────────────────
    const ENTRY_QUALIFICATIONS = [
        'WASSCE'  => 'WASSCE (West African Senior School Certificate)',
        'SSSCE'   => 'SSSCE (Senior Secondary School Certificate)',
        'HND'     => 'HND (Higher National Diploma)',
        'Mature'  => 'Mature Entry',
        'A-Level' => 'A-Level',
        'Other'   => 'Other',
    ];

    // ─── Residential Status Constants ────────────────────────────────────────
    const RESIDENTIAL_STATUSES = [
        'on-campus'  => 'On Campus',
        'off-campus' => 'Off Campus',
        'commuter'   => 'Commuter (Day Student)',
    ];

    // ─── Sponsorship Constants ────────────────────────────────────────────────
    const SPONSORSHIP_TYPES = [
        'self-sponsored' => 'Self Sponsored',
        'government'     => 'Government Sponsored',
        'scholarship'    => 'Scholarship',
        'employer'       => 'Employer Sponsored',
    ];

    // ─── Ghana Regions ────────────────────────────────────────────────────────
    const GHANA_REGIONS = [
        'Greater Accra', 'Ashanti',      'Western',    'Eastern',
        'Central',       'Volta',        'Northern',   'Upper East',
        'Upper West',    'Bono',         'Bono East',  'Ahafo',
        'Western North', 'Oti',          'Savannah',   'North East',
    ];

    // ─── Mass Assignment ──────────────────────────────────────────────────────
    protected $fillable = [
        'user_id',
        'programme_id',
        'index_number',
        'current_level',
        'academic_year',
        'enrollment_year',
        'status',
        'entry_qualification',
        'aggregate_score',
        'region_of_origin',
        'residential_status',
        'sponsorship_type',
        'gender',
    ];

    // ─── Type Casting ─────────────────────────────────────────────────────────
    protected $casts = [
        'aggregate_score' => 'decimal:2',
        'current_level'   => 'integer',
        'enrollment_year' => 'integer',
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
     * The programme this student is enrolled in
     * e.g. BSc Computer Science
     */
    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    /**
     * All course enrollments for this student
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    /**
     * All semester-level grade records for this student
     * Ordered chronologically — this is the core temporal data for ML
     */
    public function semesterRecords()
    {
        return $this->hasMany(SemesterRecord::class, 'student_id')
                    ->orderBy('academic_year')
                    ->orderBy('semester');
    }

    /**
     * Semester GPA summaries — one record per semester
     * These are the primary temporal features fed into the ML model
     */
    public function cgpaRecords()
    {
        return $this->hasMany(CgpaRecord::class, 'student_id')
                    ->orderBy('academic_year')
                    ->orderBy('semester');
    }

    /**
     * All ML predictions for this student
     */
    public function predictions()
    {
        return $this->hasMany(Prediction::class, 'student_id')
                    ->latest();
    }

    /**
     * Most recent prediction only
     * Usage: $student->latestPrediction->risk_level
     */
    public function latestPrediction()
    {
        return $this->hasOne(Prediction::class, 'student_id')->latest();
    }

    /**
     * All alerts for this student
     */
    public function alerts()
    {
        return $this->hasMany(Alert::class, 'student_id')->latest();
    }

    /**
     * Unread alerts only
     * Usage: $student->unreadAlerts->count()
     */
    public function unreadAlerts()
    {
        return $this->hasMany(Alert::class, 'student_id')
                    ->where('is_read', false);
    }

    /**
     * All recommendations for this student
     */
    public function recommendations()
    {
        return $this->hasMany(Recommendation::class, 'student_id')->latest();
    }

    /**
     * Pending recommendations only
     */
    public function pendingRecommendations()
    {
        return $this->hasMany(Recommendation::class, 'student_id')
                    ->where('status', 'pending');
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    /**
     * Current cumulative GPA from the most recent CGPA record
     * Usage: $student->current_cgpa → 3.25
     */
    public function getCurrentCgpaAttribute(): ?float
    {
        return $this->cgpaRecords()->latest('id')->value('cumulative_gpa');
    }

    /**
     * Most recent semester GPA only
     * Usage: $student->latest_semester_gpa → 3.10
     */
    public function getLatestSemesterGpaAttribute(): ?float
    {
        return $this->cgpaRecords()->latest('id')->value('semester_gpa');
    }

    /**
     * Academic standing based on current CGPA
     * Follows standard Ghanaian university classification
     * Usage: $student->academic_standing → "Good Standing"
     */
    public function getAcademicStandingAttribute(): string
    {
        $cgpa = $this->current_cgpa;

        if (is_null($cgpa)) return 'No Records Yet';

        return match (true) {
            $cgpa >= 3.5 => "Dean's List",
            $cgpa >= 3.0 => 'First Class',
            $cgpa >= 2.5 => 'Second Class Upper',
            $cgpa >= 2.0 => 'Second Class Lower',
            $cgpa >= 1.5 => 'Probation',
            default      => 'Dismissal Warning',
        };
    }

    /**
     * Bootstrap badge colour for academic standing
     * Usage: <span class="badge bg-{{ $student->standing_color }}">
     */
    public function getStandingColorAttribute(): string
    {
        $cgpa = $this->current_cgpa ?? 0;

        return match (true) {
            $cgpa >= 3.5 => 'success',
            $cgpa >= 3.0 => 'primary',
            $cgpa >= 2.5 => 'info',
            $cgpa >= 2.0 => 'secondary',
            $cgpa >= 1.5 => 'warning',
            default      => 'danger',
        };
    }

    /**
     * Current risk level from latest prediction
     * Usage: $student->risk_level → "high" / "medium" / "low"
     */
    public function getRiskLevelAttribute(): string
    {
        return $this->latestPrediction?->risk_level ?? 'unknown';
    }

    /**
     * Full display name including index number
     * Usage: $student->display_name → "Kwesi Mensah (UG/2022/0101)"
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->user->name . ' (' . $this->index_number . ')';
    }

    /**
     * Level display
     * Usage: $student->level_display → "Level 200"
     */
    public function getLevelDisplayAttribute(): string
    {
        return 'Level ' . $this->current_level;
    }

    /**
     * Number of semesters of data available — used by ML model
     * More semesters = more accurate prediction
     */
    public function getSemesterCountAttribute(): int
    {
        return $this->cgpaRecords()->count();
    }

    /**
     * Whether this student has enough data for a prediction
     * ML model needs at least 1 completed semester
     */
    public function getCanPredictAttribute(): bool
    {
        return $this->semester_count >= 1;
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    /** Active students only */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /** Filter by current level */
    public function scopeAtLevel($query, int $level)
    {
        return $query->where('current_level', $level);
    }

    /** Filter by programme */
    public function scopeInProgramme($query, int $programmeId)
    {
        return $query->where('programme_id', $programmeId);
    }

    /** Students flagged as high risk */
    public function scopeHighRisk($query)
    {
        return $query->whereHas('latestPrediction', fn($q) => $q->where('risk_level', 'high'));
    }

    /** Students with no prediction yet */
    public function scopeUnpredicted($query)
    {
        return $query->whereDoesntHave('predictions');
    }
}
