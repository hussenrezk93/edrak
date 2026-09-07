<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'teacher_id',
        'course_id',
        'category_id',
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'price',
        'video_url',
        'duration_minutes',
        'access_days',
        'level',
        'thumbnail',
        'is_published',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_minutes' => 'integer',
        'access_days' => 'integer',
        'is_published' => 'boolean',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function title(): string
    {
        return app()->getLocale() === 'ar'
            ? $this->title_ar
            : ($this->title_en ?? $this->title_ar);
    }

    public function description(): string
    {
        $desc = app()->getLocale() === 'ar'
            ? $this->description_ar
            : ($this->description_en ?? $this->description_ar);

        return $desc ?? '';
    }

    public function isOwnedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        if ($user->role === 'admin') {
            return true;
        }

        if ($this->teacher_id === $user->id) {
            return true;
        }

        $directAccess = $this->purchases()
            ->where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->where(function ($q) {
                $q->whereNull('access_expires_at')
                    ->orWhere('access_expires_at', '>', now());
            })
            ->exists();

        if ($directAccess) {
            return true;
        }

        if ($this->course_id) {
            return Purchase::where('user_id', $user->id)
                ->where('course_id', $this->course_id)
                ->where('status', 'confirmed')
                ->where(function ($q) {
                    $q->whereNull('access_expires_at')
                        ->orWhere('access_expires_at', '>', now());
                })
                ->exists();
        }

        return false;
    }
}
