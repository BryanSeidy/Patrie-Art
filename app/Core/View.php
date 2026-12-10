<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** @param array<string,mixed> $data */
    public static function render(string $template, array $data = [], string $layout = 'layout'): string
    {
        $content = self::capture($template, $data);
        if ($layout === '') {
            return $content;
        }
        return self::capture('partials/' . $layout, $data + ['content' => $content]);
    }

    /** @param array<string,mixed> $data */
    private static function capture(string $template, array $data): string
    {
        $file = BASE_PATH . '/app/Views/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException('Gabarit introuvable : ' . $template);
        }
        $data['b'] = Url::base();
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }
}
