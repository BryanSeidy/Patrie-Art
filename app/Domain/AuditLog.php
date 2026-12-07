<?php
declare(strict_types=1);

namespace App\Domain;

use App\Core\Db;
use App\Core\Logger;

final class AuditLog
{
    /** @param array<string,mixed> $details Ne jamais y mettre de mot de passe ni de contenu de message. */
    public static function write(string $actorType, ?string $actorId, string $action, ?string $objectType = null, ?string $objectId = null, array $details = [], ?string $ip = null): void
    {
        try {
            Db::pdo()->prepare('INSERT INTO audit_log (actor_type, actor_id, action, object_type, object_id, details, ip_hash, created_at) VALUES (?,?,?,?,?,?,?,NOW())')
                ->execute([$actorType, $actorId, $action, $objectType, $objectId, $details ? json_encode($details, JSON_UNESCAPED_UNICODE) : null, $ip ? hash('sha256', $ip . '|patrieart') : null]);
        } catch (\Throwable $e) {
            Logger::error('audit_non_ecrit', ['action' => $action]);
        }
    }
}
