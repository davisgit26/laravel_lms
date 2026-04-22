<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    // ─── Role Constants ───────────────────────────────────────────────────────
    // These match the tinyInteger values in the migration
    const ROLE_ADMIN    = 0;
    const ROLE_LECTURER = 1;
    const ROLE_STUDENT  = 2;

    // ─── Mass Assignment ──────────────────────────────────────────────────────
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'profile_photo',
        'is_active',
    ];

    // ─── Hidden from serialization ────────────────────────────────────────────
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ─── Type Casting ─────────────────────────────────────────────────────────
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',    // auto-hashes on set
        'is_active'         => 'boolean',
        'role'              => 'integer',
    ];

    // ─── Role Check Helpers ───────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isLecturer(): bool
    {
        return $this->role === self::ROLE_LECTURER;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    /**
     * Human-readable role name
     * Usage: $user->role_name  → "Admin" / "Lecturer" / "Student"
     */
    public function getRoleNameAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN    => 'Admin',
            self::ROLE_LECTURER => 'Lecturer',
            self::ROLE_STUDENT  => 'Student',
            default             => 'Unknown',
        };
    }

    /**
     * Bootstrap badge color for role display in views
     * Usage: $user->role_badge  → "danger" / "warning" / "primary"
     */
    public function getRoleBadgeAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN    => 'danger',
            self::ROLE_LECTURER => 'warning',
            self::ROLE_STUDENT  => 'primary',
            default             => 'secondary',
        };
    }

    /**
     * Named route for this user's dashboard
     * Usage: redirect()->route($user->dashboard_route)
     */
    public function getDashboardRouteAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN    => 'admin.dashboard',
            self::ROLE_LECTURER => 'lecturer.dashboard',
            self::ROLE_STUDENT  => 'student.dashboard',
            default             => 'login',
        };
    }

    /**
     * Profile photo URL with fallback to generated avatar
     * Usage: <img src="{{ $user->avatar }}">
     */
    public function getAvatarAttribute(): string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }
        // Generate avatar from initials using UI Avatars API
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=0D6EFD&color=fff&size=128";
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    /**
     * A student user has one student profile
     * Contains: index number, programme, CGPA, etc.
     */
    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    /**
     * A lecturer user has one lecturer profile
     * Contains: staff ID, department, rank, etc.
     */
    public function lecturerProfile()
    {
        return $this->hasOne(LecturerProfile::class);
    }

    /**
     * Alerts this user triggered (admin or lecturer sending alerts)
     */
    public function triggeredAlerts()
    {
        return $this->hasMany(Alert::class, 'triggered_by');
    }

    /**
     * Recommendations this user created
     */
    public function createdRecommendations()
    {
        return $this->hasMany(Recommendation::class, 'created_by');
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    /** Get only active users */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Get users by role */
    public function scopeRole($query, int $role)
    {
        return $query->where('role', $role);
    }

    /** Get all admins */
    public function scopeAdmins($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }

    /** Get all lecturers */
    public function scopeLecturers($query)
    {
        return $query->where('role', self::ROLE_LECTURER);
    }

    /** Get all students */
    public function scopeStudents($query)
    {
        return $query->where('role', self::ROLE_STUDENT);
    }
}
