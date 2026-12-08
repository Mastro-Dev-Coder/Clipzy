<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Repost extends Model
{
    use HasFactory;

    protected $table = 'video_reposts';

    protected $fillable = [
        'video_id',
        'user_id',
        'likes_count',
    ];

    protected $casts = [
        'likes_count' => 'integer',
    ];

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'repost_likes')->withTimestamps();
    }

    public function replies(): HasMany
    {
        return $this->hasMany(RepostReply::class)->latest();
    }
}
