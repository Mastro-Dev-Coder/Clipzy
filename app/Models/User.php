<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'name',
    'username',
    'email',
    'password',
    'avatar_path',
    'cover_path',
    'bio',
    'website_url',
    'social_links',
    'role',
    'liked_videos_public',
    'monetization_requested',
    'monetization_enabled',
    'is_admin',
    'is_banned',
    'available_balance',
    'preferences',
])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'social_links' => 'array',
            'liked_videos_public' => 'boolean',
            'monetization_requested' => 'boolean',
            'monetization_enabled' => 'boolean',
            'is_banned' => 'boolean',
            'available_balance' => 'decimal:4',
            'preferences' => 'array',
            'last_seen_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'username';
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'follows', 'followed_id', 'follower_id')->withTimestamps();
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'follows', 'follower_id', 'followed_id')->withTimestamps();
    }

    public function likedVideos(): BelongsToMany
    {
        return $this->belongsToMany(Video::class, 'video_likes')->withTimestamps();
    }

    public function savedVideos(): BelongsToMany
    {
        return $this->belongsToMany(Video::class, 'video_saves')->withTimestamps();
    }

    public function reposts(): HasMany
    {
        return $this->hasMany(Repost::class);
    }

    public function hiddenVideos(): BelongsToMany
    {
        return $this->belongsToMany(Video::class, 'video_hides')->withTimestamps();
    }

    public function likedComments(): BelongsToMany
    {
        return $this->belongsToMany(Comment::class, 'comment_likes')->withTimestamps();
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(CreatorPayout::class);
    }

    public function earnings(): HasMany
    {
        return $this->hasMany(CreatorEarning::class);
    }

    public function aiGenerations(): HasMany
    {
        return $this->hasMany(AiGeneration::class);
    }

    public function lives(): HasMany
    {
        return $this->hasMany(Live::class);
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'recipient_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function activityNotifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'actor_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function savedSounds(): BelongsToMany
    {
        return $this->belongsToMany(Sound::class, 'sound_saves')->withTimestamps();
    }

    public function isCreator(): bool
    {
        return in_array($this->role, ['creator', 'admin'], true);
    }

    /**
     * Whether the user is considered online (active within the last 3 minutes).
     */
    public function isOnline(): bool
    {
        return $this->last_seen_at !== null
            && $this->last_seen_at->gt(now()->subMinutes(3));
    }

    protected function isAdmin(): Attribute
    {
        return Attribute::get(fn () => $this->role === 'admin');
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->avatar_path ? asset('storage/'.$this->avatar_path) : null);
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->cover_path ? asset('storage/'.$this->cover_path) : null);
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    /**
     * Default notification preferences.
     */
    public static function defaultNotificationPreferences(): array
    {
        return [
            'follow' => true,
            'like' => true,
            'comment' => true,
            'message' => true,
            'repost' => true,
        ];
    }

    /**
     * Whether the user opted in to a given notification type.
     */
    public function wantsNotification(string $type): bool
    {
        $prefs = $this->preferences['notifications'] ?? [];

        return $prefs[$type] ?? (self::defaultNotificationPreferences()[$type] ?? true);
    }
}
