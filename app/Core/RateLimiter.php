<?php
declare(strict_types=1);

namespace App\Core;

/** Limiteur simple en base ; en cas d'indisponibilité de la base, on ne bloque pas (journalisé). */
final class RateLimiter
{
    public static function tooMany(string $key, int $max, int $windowSeconds): bool
    {
        try {
            $pdo = Db::pdo();
            $hash = hash('sha256', $key);
            $now = time();
            $pdo->prepare('DELETE FROM rate_limits WHERE window_start < ?')->execute([$now - $windowSeconds]);
            $st = $pdo->prepare('SELECT hits FROM rate_limits WHERE key_hash = ? AND window_start >= ?');
            $st->execute([$hash, $now - $windowSeconds]);
            $row = $st->fetch();
            if ($row && (int) $row['hits'] >= $max) {
                return true;
            }
            if ($row) {
                $pdo->prepare('UPDATE rate_limits SET hits = hits + 1 WHERE key_hash = ?')->execute([$hash]);
            } else {
                $pdo->prepare('INSERT INTO rate_limits (key_hash, window_start, hits) VALUES (?, ?, 1) ON DUPLICATE KEY UPDATE hits = hits + 1')->execute([$hash, $now]);
            }
            return false;
        } catch (\Throwable $e) {
            Logger::error('rate_limiter_indisponible', ['erreur' => $e->getMessage()]);
            return false;
        }
    }
}
