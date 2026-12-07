<?php
declare(strict_types=1);

// Usage : php database/create-admin.php "Nom Prénom" email@exemple.com [admin|editor|contributor]
// Génère un mot de passe provisoire, l'affiche UNE fois (changement obligatoire à la première connexion).
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/bootstrap.php';

use App\Core\Config;
use App\Core\Db;

[$script, $name, $email, $role] = array_pad($argv, 4, null);
$role ??= 'admin';
if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role, ['admin', 'editor', 'contributor'], true)) {
    fwrite(STDERR, "Usage : php database/create-admin.php \"Nom Prénom\" email@exemple.com [admin|editor|contributor]\n");
    exit(1);
}
Config::load();
$alphabet = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789';
$pw = '';
for ($i = 0; $i < 16; $i++) {
    $pw .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}
$pdo = Db::pdo();
$st = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
$st->execute([mb_strtolower($email)]);
if ((int) $st->fetchColumn() > 0) {
    fwrite(STDERR, "Un compte existe déjà avec cet email.\n");
    exit(1);
}
$pdo->prepare('INSERT INTO users (name, email, password_hash, must_change_password, role, active, created_at) VALUES (?,?,?,1,?,1,NOW())')
    ->execute([$name, mb_strtolower($email), password_hash($pw, PASSWORD_DEFAULT), $role]);
echo "Compte créé : $email ($role)\nMot de passe provisoire : $pw\nÀ communiquer en privé ; il devra être changé à la première connexion.\n";
