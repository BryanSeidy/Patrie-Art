<?php
declare(strict_types=1);

namespace App\Core;

/** Préfixe de dossier du site (vide à la racine d'un domaine, « /Patrie-Art » sur un WAMP en sous-dossier). */
final class Url
{
    private static string $base = '';

    public static function setBase(string $base): void
    {
        self::$base = $base;
    }

    public static function base(): string
    {
        return self::$base;
    }

    public static function to(string $path): string
    {
        return self::$base . $path;
    }
}
