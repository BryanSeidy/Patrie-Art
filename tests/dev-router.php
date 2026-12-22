<?php
// Routeur du serveur PHP intégré : émule le .htaccess (dossiers privés bloqués, fichiers statiques servis,
// tout le reste vers index.php). Usage depuis la racine du dépôt :
//   PATRIE_CONFIG=/chemin/config.php php -S 127.0.0.1:8080 tests/dev-router.php
$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
if (preg_match('#^/(app|database|storage|vendor|docs|tests|legacy|PHPMailer|data)(/|$)#', $path)
    || preg_match('#^/(config\.php|config\.example\.php)$#', $path)) {
    http_response_code(403);
    exit;
}
$file = $root . $path;
if ($path !== '/' && is_file($file) && !str_ends_with($file, '.php')) {
    return false;
}
chdir($root);
require $root . '/index.php';
