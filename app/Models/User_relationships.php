<?php

// ─────────────────────────────────────────────────────────
// ADD THESE to your existing app/Models/User.php
// inside the User class body:
// ─────────────────────────────────────────────────────────

use Illuminate\Database\Eloquent\Relations\HasMany;

// Add 'role' to $fillable:
// protected $fillable = ['name', 'email', 'password', 'role'];

// ── Relationships ────────────────────────────────────────

public function courses(): HasMany
{
    return $this->hasMany(\App\Models\Course::class, 'teacher_id');
}

public function lessons(): HasMany
{
    return $this->hasMany(\App\Models\Lesson::class, 'teacher_id');
}

public function purchases(): HasMany
{
    return $this->hasMany(\App\Models\Purchase::class);
}

// ── Role Helpers ─────────────────────────────────────────

public function isStudent(): bool
{
    return $this->role === 'student';
}

public function isTeacher(): bool
{
    return $this->role === 'teacher';
}

public function isAdmin(): bool
{
    return $this->role === 'admin';
}
