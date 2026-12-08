<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'actor_id',
        'type',
        'notifiable_type',
        'notifiable_id',
        'message',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function displayMessage(): string
    {
        if (preg_match('/^(notifications\.[a-z0-9_]+)\|(\{.*\})$/s', $this->message, $m)) {
            $params = json_decode($m[2], true) ?: [];

            return (string) trans($m[1], $params);
        }

        if (preg_match('/^([a-z0-9_.]+)\|/', $this->message) && \Lang::has(explode('|', $this->message)[0])) {
            [$key] = explode('|', $this->message);

            return (string) trans($key);
        }

        return $this->message;
    }
}
