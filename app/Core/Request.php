<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    public function __construct(
        public string $method,
        public string $path,
        public array $query,
        public array $post,
        public array $server,
    ) {
    }

    public static function fromGlobals(): self
    {
        // Site installé dans un sous-dossier (ex. WAMP : /Patrie-Art/) : on retire ce préfixe du chemin.
        // Base calculée depuis DOCUMENT_ROOT vs racine du projet : fiable sous Apache comme sous
        // le serveur PHP intégré (où SCRIPT_NAME vaut le chemin demandé, pas le point d'entrée).
        $base = '';
        $computed = false;
        $docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
        $appRoot = defined('BASE_PATH') ? realpath(BASE_PATH) : false;
        if ($docRoot && $appRoot) {
            $docRoot = str_replace('\\', '/', $docRoot);
            $appRoot = str_replace('\\', '/', $appRoot);
            if (stripos($appRoot, $docRoot) === 0) {
                $base = rtrim(substr($appRoot, strlen($docRoot)), '/');
                $computed = true;
            }
        }
        if (!$computed) {
            $script = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
            if (str_ends_with($script, '.php')) {
                $dir = str_replace('\\', '/', dirname($script));
                $base = ($dir === '/' || $dir === '.' || $dir === '') ? '' : rtrim($dir, '/');
            }
        }
        Url::setBase($base);
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $uri = rawurldecode($uri);
        if ($base !== '' && (strcasecmp($uri, $base) === 0 || stripos($uri, $base . '/') === 0)) {
            $uri = substr($uri, strlen($base));
        }
        $path = '/' . trim($uri, '/');
        return new self(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'), $path === '' ? '/' : $path, $_GET, $_POST, $_SERVER);
    }

    public function input(string $key, string $default = ''): string
    {
        $v = $this->post[$key] ?? $this->query[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }

    public function ip(): string
    {
        $ip = $this->server['REMOTE_ADDR'] ?? '0.0.0.0';
        if (Config::get('security.trusted_proxy') && !empty($this->server['HTTP_X_FORWARDED_FOR'])) {
            $ip = trim(explode(',', (string) $this->server['HTTP_X_FORWARDED_FOR'])[0]);
        }
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }

    public function isHttps(): bool
    {
        return (!empty($this->server['HTTPS']) && $this->server['HTTPS'] !== 'off')
            || (($this->server['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' && (bool) Config::get('security.trusted_proxy'));
    }
}
