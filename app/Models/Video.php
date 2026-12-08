<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'video_path',
        'thumbnail_path',
        'media_type',
        'media_items',
        'original_filename',
        'file_size',
        'duration',
        'width',
        'height',
        'aspect_ratio',
        'orientation',
        'is_reel',
        'sound_id',
        'original_volume',
        'sound_volume',
        'sound_stream_url',
        'visibility',
        'status',
        'is_approved',
        'published_at',
        'views_count',
        'likes_count',
        'comments_count',
        'saves_count',
        'shares_count',
        'monetization_enabled',
        'estimated_earnings',
        'ai_metadata',
    ];

    protected $casts = [
        'is_reel' => 'boolean',
        'is_approved' => 'boolean',
        'published_at' => 'datetime',
        'monetization_enabled' => 'boolean',
        'estimated_earnings' => 'decimal:4',
        'ai_metadata' => 'array',
        'media_items' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sound(): BelongsTo
    {
        return $this->belongsTo(Sound::class);
    }

    public function getSoundNameAttribute(): ?string
    {
        return $this->sound?->title;
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(VideoLike::class);
    }

    public function saves(): HasMany
    {
        return $this->hasMany(VideoSave::class);
    }

    public function reposts(): HasMany
    {
        return $this->hasMany(Repost::class);
    }

    public function hiddenByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'video_hides')->withTimestamps();
    }

    public function likedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'video_likes')->withTimestamps();
    }

    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'video_saves')->withTimestamps();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'video_tag')->withTimestamps();
    }

    public function scopePublished($query)
    {
        return $query
            ->where('status', 'published')
            ->where('is_approved', true);
    }

    public function getVideoUrlAttribute()
    {
        return asset('storage/'.$this->video_path);
    }

    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail_path && Storage::disk('public')->exists($this->thumbnail_path)
            ? asset('storage/'.$this->thumbnail_path)
            : asset('images/default-video-thumb.jpg');
    }
}
