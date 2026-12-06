<?php
declare(strict_types=1);

// Usage : php database/migrate.php   (en ligne de commande uniquement)
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/bootstrap.php';

use App\Core\Config;
use App\Core\Db;

Config::load();
$pdo = Db::pdo();
$pdo->exec('CREATE TABLE IF NOT EXISTS schema_migrations (version VARCHAR(80) PRIMARY KEY, applied_at DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
$done = $pdo->query('SELECT version FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN);

$files = glob(BASE_PATH . '/database/migrations/*.sql') ?: [];
sort($files);
$applied = 0;
foreach ($files as $file) {
    $version = basename($file, '.sql');
    if (in_array($version, $done, true)) {
        continue;
    }
    $sql = preg_replace('/^\s*--.*$/m', '', (string) file_get_contents($file));
    echo "Application de {$version}…\n";
    foreach (array_filter(array_map('trim', explode(";\n", (string) $sql))) as $stmt) {
        $pdo->exec($stmt);   // MySQL valide chaque instruction DDL implicitement : pas de transaction possible
    }
    $pdo->prepare('INSERT INTO schema_migrations (version, applied_at) VALUES (?, NOW())')->execute([$version]);
    $applied++;
}
echo $applied === 0 ? "Base déjà à jour.\n" : "$applied migration(s) appliquée(s).\n";
