<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoryInteraction extends Model
{
    protected $fillable = [
        'story_slide_id',
        'user_id',
        'item_key',
        'kind',
        'value',
    ];

    protected $casts = [
        'value' => 'json',
    ];

    public function slide(): BelongsTo
    {
        return $this->belongsTo(StorySlide::class, 'story_slide_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
