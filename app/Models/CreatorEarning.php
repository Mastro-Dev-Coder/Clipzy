<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreatorEarning extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'video_id',
        'earning_date',
        'valid_views',
        'rpm',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'earning_date' => 'date',
            'rpm' => 'decimal:4',
            'amount' => 'decimal:4',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }
}
