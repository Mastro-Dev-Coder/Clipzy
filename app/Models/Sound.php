<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sound extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'creator_name',
        'audio_path',
        'preview_path',
        'duration',
        'uses_count',
        'is_trending',
    ];

    protected $appends = [
        'audio_url',
        'preview_url',
    ];

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }

    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'sound_saves')->withTimestamps();
    }

    public function getAudioUrlAttribute(): ?string
    {
        return $this->audio_path ? asset('storage/' . $this->audio_path) : null;
    }

    public function getPreviewUrlAttribute(): ?string
    {
        if ($this->preview_path) {
            return asset('storage/' . $this->preview_path);
        }

        return $this->audio_url;
    }

    public function scopeTrending($query)
    {
        return $query->where('is_trending', true);
    }

    public function scopeWithAudio($query)
    {
        return $query->whereNotNull('audio_path');
    }
}
