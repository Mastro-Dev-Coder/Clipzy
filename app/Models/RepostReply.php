<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepostReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'repost_id',
        'user_id',
        'body',
    ];

    public function repost(): BelongsTo
    {
        return $this->belongsTo(Repost::class, 'repost_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
