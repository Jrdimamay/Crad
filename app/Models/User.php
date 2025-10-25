<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    // Role constants
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_STAFF = 'staff';
    public const ROLE_DEPT_HEAD = 'dept_head';
    public const ROLE_COORDINATOR = 'coordinator';
    public const ROLE_SENIOR_HIGH = 'senior_high';
    public const ROLE_COLLEGE = 'college';
    public const ROLE_TEACHER = 'teacher';

    public function getRoleFormattedAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->role));
    }

    protected $fillable = [
        'num',
        'last_name',
        'name',
        'middle_name',
        'gender',
        'year',
        'section',
        'email',
        'password',
        'contact',
        'role',
        'two_factor_code',
        'two_factor_expires_at',
        'password_reset_code',        // ✅ Add this
    'password_reset_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_code',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'two_factor_expires_at' => 'datetime',
        'password_reset_expires_at' => 'datetime',
    ];

    // Two-Factor Authentication
    public function generateTwoFactorCode()
    {
        $this->two_factor_code = rand(100000, 999999);
        $this->two_factor_expires_at = now()->addMinutes(5);
        $this->save();
    }

    public function resetTwoFactorCode()
    {
        $this->two_factor_code = null;
        $this->two_factor_expires_at = null;
        $this->save();
    }
public function generatePasswordResetCode()
{
    $this->password_reset_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $this->password_reset_expires_at = now()->addMinutes(10);
    $this->save();
}

// Clear reset code after successful reset
public function resetPasswordResetCode()
{
    $this->password_reset_code = null;
    $this->password_reset_expires_at = null;
    $this->save();
}
    // Roles
    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'super_admin'  => 'Super Admin',
            'senior_high'  => 'Senior High',
            'dept_head'    => 'Department Head',
            'coordinator'  => 'Coordinator',
            'college'      => 'College',
            'teacher'      => 'Teacher',
            'admin'        => 'Admin',
            'staff'        => 'Staff',
            default        => ucfirst(str_replace('_', ' ', $this->role)),
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    protected $appends = ['full_name'];

    public function getFullNameAttribute()
    {
        return trim("{$this->name} {$this->middle_name} {$this->last_name}");
    }

    public function appointments()
    {
        return $this->hasMany(\App\Models\Appointment::class, 'student_id');
    }
    public function payment()
{
    return $this->hasOne(Payment::class, 'student_email', 'email');
}
}
