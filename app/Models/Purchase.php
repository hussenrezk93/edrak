<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    protected $fillable = [
        'user_id',
        'lesson_id',
        'course_id',
        'amount',
        'payment_method',
        'payment_reference',
        'status',
        'access_expires_at',
        'admin_notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'access_expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function isActive(): bool
    {
        if ($this->status !== 'confirmed') {
            return false;
        }

        if (is_null($this->access_expires_at)) {
            return true;
        }

        return $this->access_expires_at->isFuture();
    }

    public function itemTitle(): string
    {
        if ($this->lesson) {
            return $this->lesson->title();
        }

        if ($this->course) {
            return $this->course->title();
        }

        return '—';
    }

    public function itemTypeAr(): string
    {
        if ($this->lesson) {
            return 'درس';
        }

        if ($this->course) {
            return 'كورس';
        }

        return 'محتوى';
    }

    public function statusLabelAr(): string
    {
        return match ($this->status) {
            'confirmed' => 'مؤكد',
            'pending' => 'قيد المراجعة',
            'failed' => 'مرفوض',
            'refunded' => 'تم الاسترداد',
            default => $this->status ?? '—',
        };
    }

    public function paymentMethodLabelAr(): string
    {
        return match ($this->payment_method) {
            'vodafone_cash' => 'فودافون كاش',
            'instapay' => 'InstaPay',
            'bank_transfer' => 'تحويل بنكي',
            'manual' => 'دفع يدوي',
            'demo' => 'تجريبي',
            default => $this->payment_method ?? '—',
        };
    }
}
