<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'reportable_type',
        'reportable_id',
        'reason',
        'message',
        'status',
        'admin_message',
        'admin_id',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->whereIn('status', ['reviewed', 'action_taken', 'dismissed']);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('reportable_type', $type);
    }

    public function reasonLabel(): string
    {
        return match ($this->reason) {
            'spam' => __('admin.reason_spam'),
            'inappropriate' => __('admin.reason_inappropriate'),
            'harassment' => __('admin.reason_harassment'),
            'hate_speech' => __('admin.reason_hate_speech'),
            'violence' => __('admin.reason_violence'),
            'copyright' => __('admin.reason_copyright'),
            'nudity' => __('admin.reason_nudity'),
            'misinformation' => __('admin.reason_misinformation'),
            'self_harm' => __('admin.reason_self_harm'),
            'other' => __('admin.reason_other'),
            default => ucfirst($this->reason),
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-500/15 text-amber-400',
            'reviewed' => 'bg-blue-500/15 text-blue-400',
            'action_taken' => 'bg-green-500/15 text-green-400',
            'dismissed' => 'bg-zinc-500/15 text-zinc-400',
            default => 'bg-zinc-500/15 text-zinc-400',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => __('admin.status_pending'),
            'reviewed' => __('admin.status_reviewed'),
            'action_taken' => __('admin.status_action_taken'),
            'dismissed' => __('admin.status_dismissed'),
            default => ucfirst($this->status),
        };
    }
}
