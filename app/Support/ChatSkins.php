<?php

namespace App\Support;

final class ChatSkins
{
    public const DEFAULT_BACKGROUND = 'default';

    public const DEFAULT_MESSAGE_SKIN = 'default';

    /**
     * Available chat background skins: key => [name, css].
     */
    public static function backgrounds(): array
    {
        return [
            'default' => ['name' => 'Default', 'css' => '#161618'],
            'ocean' => ['name' => 'Oceano', 'css' => 'radial-gradient(circle at 20% 15%, rgba(56,189,248,0.22) 0%, transparent 45%), linear-gradient(135deg,#0b1026 0%,#0c4a6e 55%,#0891b2 130%)'],
            'sunset' => ['name' => 'Tramonto', 'css' => 'radial-gradient(circle at 75% 20%, rgba(255,184,77,0.25) 0%, transparent 45%), linear-gradient(135deg,#2a0a33 0%,#8a1c4f 55%,#ff6a00 150%)'],
            'forest' => ['name' => 'Foresta', 'css' => 'radial-gradient(circle at 30% 10%, rgba(134,239,172,0.18) 0%, transparent 45%), linear-gradient(135deg,#06160e 0%,#14532d 60%,#16a34a 150%)'],
            'royal' => ['name' => 'Reale', 'css' => 'radial-gradient(circle at 80% 15%, rgba(216,180,254,0.22) 0%, transparent 45%), linear-gradient(135deg,#180b2e 0%,#4c1d95 60%,#c026d3 150%)'],
            'coal' => ['name' => 'Carbonio', 'css' => 'radial-gradient(circle at 30% 20%, #2b2b2e 0%, #101012 65%)'],
            'rose' => ['name' => 'Rosa', 'css' => 'radial-gradient(circle at 70% 20%, rgba(253,164,175,0.22) 0%, transparent 45%), linear-gradient(135deg,#33081f 0%,#70103f 55%,#fb7185 150%)'],
            'aurora' => ['name' => 'Aurora', 'css' => 'radial-gradient(ellipse at 50% -10%, rgba(52,211,153,0.35) 0%, transparent 55%), radial-gradient(ellipse at 90% 90%, rgba(129,140,248,0.25) 0%, transparent 50%), linear-gradient(160deg,#04222a 0%,#0f3d4e 55%,#312e81 140%)'],
            'nebula' => ['name' => 'Nebulosa', 'css' => 'radial-gradient(circle at 25% 25%, rgba(168,85,247,0.30) 0%, transparent 45%), radial-gradient(circle at 80% 70%, rgba(59,130,246,0.22) 0%, transparent 45%), linear-gradient(160deg,#0b0616 0%,#1e1145 60%,#0b1026 100%)'],
            'candy' => ['name' => 'Candy', 'css' => 'radial-gradient(circle at 20% 20%, rgba(244,114,182,0.30) 0%, transparent 45%), radial-gradient(circle at 85% 80%, rgba(168,85,247,0.28) 0%, transparent 45%), linear-gradient(150deg,#2b0f2e 0%,#7c1d6f 55%,#e05bb1 150%)'],
            'emerald' => ['name' => 'Smeraldo', 'css' => 'radial-gradient(circle at 70% 15%, rgba(52,211,153,0.20) 0%, transparent 45%), linear-gradient(135deg,#04121a 0%,#064e3b 60%,#0d9488 140%)'],
            'slate' => ['name' => 'Acciaio', 'css' => 'radial-gradient(circle at 80% 20%, rgba(148,163,184,0.16) 0%, transparent 45%), linear-gradient(160deg,#0f172a 0%,#1e293b 55%,#334155 130%)'],
            'gold' => ['name' => 'Oro', 'css' => 'radial-gradient(circle at 75% 20%, rgba(253,224,71,0.18) 0%, transparent 45%), linear-gradient(140deg,#1c1208 0%,#713f12 55%,#f59e0b 150%)'],
            'berry' => ['name' => 'Bacche', 'css' => 'radial-gradient(circle at 25% 15%, rgba(254,205,211,0.16) 0%, transparent 45%), linear-gradient(140deg,#30001a 0%,#70103f 55%,#be185d 140%)'],
        ];
    }

    /**
     * Available message bubble skins: key => [name, ownClass, otherClass].
     */
    public static function messageSkins(): array
    {
        return [
            'default' => ['name' => 'Default', 'own' => '', 'other' => ''],
            'glass' => ['name' => 'Vetro', 'own' => 'msg-own-glass', 'other' => 'msg-other-glass'],
            'classic' => ['name' => 'Classico', 'own' => 'msg-own-classic', 'other' => 'msg-other-classic'],
            'messenger' => ['name' => 'Messenger', 'own' => 'msg-own-messenger', 'other' => 'msg-other-messenger'],
            'neon' => ['name' => 'Neon', 'own' => 'msg-own-neon', 'other' => 'msg-other-neon'],
            'midnight' => ['name' => 'Mezzanotte', 'own' => 'msg-own-midnight', 'other' => 'msg-other-midnight'],
            'cat' => ['name' => 'Gatto', 'own' => 'msg-own-cat', 'other' => 'msg-other-cat'],
            'dog' => ['name' => 'Cane', 'own' => 'msg-own-dog', 'other' => 'msg-other-dog'],
            'panda' => ['name' => 'Panda', 'own' => 'msg-own-panda', 'other' => 'msg-other-panda'],
            'fox' => ['name' => 'Volpe', 'own' => 'msg-own-fox', 'other' => 'msg-other-fox'],
            'bunny' => ['name' => 'Coniglio', 'own' => 'msg-own-bunny', 'other' => 'msg-other-bunny'],
            'sparkle' => ['name' => 'Scintille', 'own' => 'msg-own-sparkle', 'other' => 'msg-other-sparkle'],
            'bubbles' => ['name' => 'Bollicine', 'own' => 'msg-own-bubbles', 'other' => 'msg-other-bubbles'],
            'rainbow' => ['name' => 'Arcobaleno', 'own' => 'msg-own-rainbow', 'other' => 'msg-other-rainbow'],
            'fire' => ['name' => 'Fuoco', 'own' => 'msg-own-fire', 'other' => 'msg-other-fire'],
        ];
    }

    public static function background(string $key): array
    {
        return self::backgrounds()[$key] ?? self::backgrounds()[self::DEFAULT_BACKGROUND];
    }

    public static function messageSkin(string $key): array
    {
        return self::messageSkins()[$key] ?? self::messageSkins()[self::DEFAULT_MESSAGE_SKIN];
    }

    public static function bubbleClass(string $skinKey, bool $mine): string
    {
        if ($skinKey === self::DEFAULT_MESSAGE_SKIN) {
            return '';
        }

        $skin = self::messageSkin($skinKey);

        return $mine ? $skin['own'] : $skin['other'];
    }
}
