<?php

namespace Aldhi88\StarterKit\Support\Starter;

final class StarterNotificationSound
{
    public const DEFAULT = 'chime';

    /** @return array<string, array{label: string, url: string}> */
    public static function catalog(): array
    {
        $base = request()->getBasePath().'/assets/starter/audio/';

        return [
            'chime' => ['label' => 'Kaca Ganda (default)', 'url' => $base.'kaca-ganda.wav'],
            'bell' => ['label' => 'Sinyal', 'url' => $base.'sinyal.wav'],
            'gentle' => ['label' => 'Bambu', 'url' => $base.'bambu.wav'],
        ];
    }

    public static function normalize(mixed $sound, bool $customAvailable = false): string
    {
        if ($sound === 'custom' && $customAvailable) {
            return 'custom';
        }

        return is_string($sound) && array_key_exists($sound, self::catalog()) ? $sound : self::DEFAULT;
    }

    public static function isOwnedPath(int $loginId, mixed $path): bool
    {
        return is_string($path) && preg_match(
            '~^starter/notification-sounds/'.preg_quote((string) $loginId, '~').'/[a-f0-9-]{36}\.(mp3|wav)$~',
            $path,
        ) === 1;
    }
}
