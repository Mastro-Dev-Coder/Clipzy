<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'recipient_id',
        'body',
        'type',
        'media_path',
        'gif_url',
        'sticker_url',
        'reel_id',
        'story_id',
        'reply_to_id',
        'edited_at',
        'hidden_for_sender_at',
        'hidden_for_recipient_at',
        'deleted_for_everyone_at',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'edited_at' => 'datetime',
        'hidden_for_sender_at' => 'datetime',
        'hidden_for_recipient_at' => 'datetime',
        'deleted_for_everyone_at' => 'datetime',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function reel(): BelongsTo
    {
        return $this->belongsTo(Video::class, 'reel_id');
    }

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class, 'story_id');
    }

    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reply_to_id');
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(MessageReaction::class);
    }

    public function scopeBetween($query, $userId1, $userId2)
    {
        return $query->where(function ($q) use ($userId1, $userId2) {
            $q->where('sender_id', $userId1)
                ->where('recipient_id', $userId2);
        })->orWhere(function ($q) use ($userId1, $userId2) {
            $q->where('sender_id', $userId2)
                ->where('recipient_id', $userId1);
        });
    }

    public function scopeVisibleFor(Builder $query, int $userId): Builder
    {
        return $query->where(function (Builder $q) use ($userId) {
            $q->where(function (Builder $sender) use ($userId) {
                $sender->where('sender_id', $userId)->whereNull('hidden_for_sender_at');
            })->orWhere(function (Builder $recipient) use ($userId) {
                $recipient->where('recipient_id', $userId)->whereNull('hidden_for_recipient_at');
            });
        });
    }

    public function isHiddenFor(int $userId): bool
    {
        if ($this->sender_id === $userId) {
            return $this->hidden_for_sender_at !== null;
        }

        if ($this->recipient_id === $userId) {
            return $this->hidden_for_recipient_at !== null;
        }

        return true;
    }

    public function isDeletedForEveryone(): bool
    {
        return $this->deleted_for_everyone_at !== null;
    }

    public function hideFor(int $userId): void
    {
        if ($this->sender_id === $userId) {
            $this->hidden_for_sender_at = now();
        } elseif ($this->recipient_id === $userId) {
            $this->hidden_for_recipient_at = now();
        }

        $this->save();
    }

    public function mediaUrl()
    {
        return $this->media_path ? asset('storage/' . $this->media_path) : null;
    }

    public function isText(): bool
    {
        return $this->type === 'text';
    }

    public function isImage(): bool
    {
        return $this->type === 'image';
    }

    public function isGif(): bool
    {
        return $this->type === 'gif';
    }

    public function isReel(): bool
    {
        return $this->type === 'reel';
    }

    public function isStory(): bool
    {
        return $this->type === 'story';
    }
}
