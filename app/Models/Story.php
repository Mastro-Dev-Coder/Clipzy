<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Story extends Model
{
    protected $fillable = [
        'user_id',
        'visibility',
        'expires_at',
        'sound_id',
        'sound_title',
        'sound_stream_url',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function slides(): HasMany
    {
        return $this->hasMany(StorySlide::class)->orderBy('position');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where(fn (Builder $builder) => $builder
            ->where(function (Builder $withExpiry): void {
                $withExpiry->whereNotNull('expires_at')->where('expires_at', '>', now());
            })
            ->orWhere(function (Builder $legacy): void {
                $legacy->whereNull('expires_at')->where('created_at', '>', now()->subHours(24));
            }));
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null
            ? $this->expires_at->isPast()
            : ($this->created_at !== null && $this->created_at->lt(now()->subHours(24)));
    }
}
