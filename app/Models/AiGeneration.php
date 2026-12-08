<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiGeneration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'provider',
        'prompt',
        'generated_title',
        'generated_description',
        'generated_hashtags',
        'generated_hook',
        'retention_tips',
        'raw_response',
    ];

    protected function casts(): array
    {
        return [
            'retention_tips' => 'array',
            'raw_response' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
