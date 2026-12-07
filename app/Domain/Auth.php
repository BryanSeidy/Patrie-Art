<?php
declare(strict_types=1);

namespace App\Domain;

use App\Core\Db;

/** Authentification de l'administration : sessions, limitation des essais, rôles. */
final class Auth
{
    private const ROLE_RANK = ['contributor' => 1, 'editor' => 2, 'admin' => 3];
    private const IDLE_SECONDS = 7200;
    private const MAX_FAIL_EMAIL = 5;
    private const MAX_FAIL_IP = 20;
    private const WINDOW_SECONDS = 900;
    /** Empreinte factice : le temps de réponse ne révèle pas si un compte existe. */
    private const DUMMY_HASH = '$2y$10$EGiHli4yljq87hFkTA5RTeHIGBpRCzmES0ElY2t4jakHBlY5XuyTq';

    private static ?array $user = null;

    /** @return array{ok:bool,error:?string,must_change:bool} */
    public static function attempt(string $email, string $password, string $ip): array
    {
        $email = mb_strtolower(trim($email));
        $emailHash = hash('sha256', $email);
        $ipHash = hash('sha256', $ip . '|patrieart');
        $pdo = Db::pdo();

        // Comparaison faite par la base elle-même : évite tout décalage de fuseau horaire PHP/MySQL.
        $st = $pdo->prepare('SELECT SUM(email_hash = ?) AS by_email, SUM(ip_hash = ?) AS by_ip FROM login_attempts WHERE success = 0 AND created_at >= (NOW() - INTERVAL ' . self::WINDOW_SECONDS . ' SECOND) AND (email_hash = ? OR ip_hash = ?)');
        $st->execute([$emailHash, $ipHash, $emailHash, $ipHash]);
        $c = $st->fetch();
        if ((int) ($c['by_email'] ?? 0) >= self::MAX_FAIL_EMAIL || (int) ($c['by_ip'] ?? 0) >= self::MAX_FAIL_IP) {
            return ['ok' => false, 'error' => 'locked', 'must_change' => false];
        }

        $st = $pdo->prepare('SELECT id, password_hash, must_change_password, active FROM users WHERE email = ?');
        $st->execute([$email]);
        $row = $st->fetch() ?: null;
        $valid = password_verify($password, $row['password_hash'] ?? self::DUMMY_HASH) && $row !== null && (int) $row['active'] === 1;

        $pdo->prepare('INSERT INTO login_attempts (email_hash, ip_hash, success, created_at) VALUES (?,?,?,NOW())')->execute([$emailHash, $ipHash, $valid ? 1 : 0]);
        if (!$valid) {
            AuditLog::write('system', null, 'login_failed', 'user', null, [], $ip);
            return ['ok' => false, 'error' => 'invalid', 'must_change' => false];
        }

        session_regenerate_id(true);
        $_SESSION['uid'] = (int) $row['id'];
        $_SESSION['seen'] = time();
        $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$row['id']]);
        if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
            $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $row['id']]);
        }
        AuditLog::write('user', (string) $row['id'], 'login', 'user', (string) $row['id'], [], $ip);
        return ['ok' => true, 'error' => null, 'must_change' => (int) $row['must_change_password'] === 1];
    }

    public static function user(): ?array
    {
        if (self::$user !== null) {
            return self::$user;
        }
        if (empty($_SESSION['uid'])) {
            return null;
        }
        if (time() - (int) ($_SESSION['seen'] ?? 0) > self::IDLE_SECONDS) {
            self::logout();
            return null;
        }
        $st = Db::pdo()->prepare('SELECT id, name, email, role, must_change_password FROM users WHERE id = ? AND active = 1');
        $st->execute([$_SESSION['uid']]);
        $u = $st->fetch() ?: null;
        if ($u === null) {
            self::logout();
            return null;
        }
        $_SESSION['seen'] = time();
        return self::$user = $u;
    }

    public static function can(string $minRole): bool
    {
        $u = self::user();
        return $u !== null && (self::ROLE_RANK[$u['role']] ?? 0) >= (self::ROLE_RANK[$minRole] ?? 99);
    }

    public static function logout(): void
    {
        self::$user = null;
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function resetCache(): void
    {
        self::$user = null;
    }

    public static function changePassword(int $userId, string $new): void
    {
        Db::pdo()->prepare('UPDATE users SET password_hash = ?, must_change_password = 0, password_changed_at = NOW() WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), $userId]);
    }

    public static function verifyPassword(int $userId, string $password): bool
    {
        $st = Db::pdo()->prepare('SELECT password_hash FROM users WHERE id = ?');
        $st->execute([$userId]);
        $h = $st->fetchColumn();
        return is_string($h) && password_verify($password, $h);
    }
}
