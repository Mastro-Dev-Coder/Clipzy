<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StorySlide extends Model
{
    protected $fillable = [
        'story_id',
        'position',
        'media_type',
        'media_path',
        'thumbnail_path',
        'duration',
        'filter',
        'effect',
        'background',
        'overlay',
    ];

    protected $casts = [
        'overlay' => 'array',
        'duration' => 'float',
    ];

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(StoryLike::class);
    }

    public function getMediaUrlAttribute(): ?string
    {
        return $this->media_path
            ? asset('storage/'.$this->media_path)
            : null;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path
            ? asset('storage/'.$this->thumbnail_path)
            : null;
    }
}
