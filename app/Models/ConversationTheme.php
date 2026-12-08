<?php

namespace App\Models;

use App\Support\ChatSkins;
use Illuminate\Database\Eloquent\Model;

class ConversationTheme extends Model
{
    protected $fillable = [
        'user_a_id',
        'user_b_id',
        'background_skin',
        'message_skin',
        'updated_by',
    ];

    /**
     * Normalized pair ids: [min, max] so each conversation has one row regardless of direction.
     */
    public static function pairIds(int $id1, int $id2): array
    {
        return [min($id1, $id2), max($id1, $id2)];
    }

    public static function forPair(int $id1, int $id2): self
    {
        [$a, $b] = static::pairIds($id1, $id2);

        return static::firstOrCreate(
            ['user_a_id' => $a, 'user_b_id' => $b],
            [
                'background_skin' => ChatSkins::DEFAULT_BACKGROUND,
                'message_skin' => ChatSkins::DEFAULT_MESSAGE_SKIN,
            ]
        );
    }

    public function backgroundCss(): string
    {
        return ChatSkins::background($this->background_skin)['css'];
    }

    public function bubbleClass(bool $mine): string
    {
        return ChatSkins::bubbleClass($this->message_skin, $mine);
    }
}
