<?php
declare(strict_types=1);

namespace App\Core;

/** Chargement de la configuration hors dépôt. Jamais d'affichage de valeurs sensibles. */
final class Config
{
    private static ?array $data = null;

    public static function load(?array $override = null): void
    {
        if ($override !== null) {
            self::$data = $override;
            return;
        }
        $candidates = array_filter([
            getenv('PATRIE_CONFIG') ?: null,
            dirname(BASE_PATH) . '/patrieart-config/config.php',
            BASE_PATH . '/config.php',
        ]);
        foreach ($candidates as $file) {
            if (is_file($file)) {
                $cfg = require $file;
                if (is_array($cfg)) {
                    self::$data = $cfg;
                    return;
                }
            }
        }
        // Repli sûr : configuration d'exemple, en mode local, sans secret
        $example = require BASE_PATH . '/config.example.php';
        $example['app']['env'] = 'local';
        $example['mail']['driver'] = 'log';
        self::$data = $example;
    }

    public static function get(string $path, mixed $default = null): mixed
    {
        if (self::$data === null) {
            self::load();
        }
        $value = self::$data;
        foreach (explode('.', $path) as $key) {
            if (!is_array($value) || !array_key_exists($key, $value)) {
                return $default;
            }
            $value = $value[$key];
        }
        return $value;
    }
}
