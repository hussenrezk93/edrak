<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'teacher_id',
        'category_id',
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'price',
        'original_price',
        'thumbnail',
        'is_published',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'is_published' => 'boolean',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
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

    public function discount(): int
    {
        if (!$this->original_price || $this->original_price <= $this->price) {
            return 0;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }
}
