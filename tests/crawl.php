<?php
declare(strict_types=1);

// Explorateur de liens : php tests/crawl.php http://127.0.0.1:8080 [/page-de-depart ...]
// Suit les liens internes (a, link, img, script, source/srcset) et signale tout statut >= 400.
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8080', '/');
$queue = array_slice($argv, 2) ?: ['/'];
$seen = [];
$bad = [];
$pages = 0;
$ctx = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 15, 'follow_location' => 0, 'header' => "User-Agent: PatrieArtCrawler\r\n"]]);
while ($queue) {
    $path = array_shift($queue);
    if (isset($seen[$path]) || count($seen) > 800) {
        continue;
    }
    $seen[$path] = true;
    $body = @file_get_contents($base . $path, false, $ctx);
    $status = 0;
    foreach ($http_response_header ?? [] as $h) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $h, $m)) {
            $status = (int) $m[1];
        }
    }
    $isHtml = false;
    foreach ($http_response_header ?? [] as $h) {
        if (stripos($h, 'content-type: text/html') === 0) {
            $isHtml = true;
        }
    }
    if ($status >= 400 || $status === 0) {
        $bad[] = "$status $path";
        continue;
    }
    if (!$isHtml || $body === false) {
        continue;
    }
    $pages++;
    preg_match_all('#(?:href|src)="([^"\#]+)"#', $body, $m1);
    preg_match_all('#srcset="([^"]+)"#', $body, $m2);
    $urls = $m1[1];
    foreach ($m2[1] as $set) {
        foreach (explode(',', $set) as $part) {
            $urls[] = trim(explode(' ', trim($part))[0]);
        }
    }
    foreach (array_unique($urls) as $u) {
        if ($u === '' || preg_match('#^(https?:|mailto:|tel:|data:|javascript:)#i', $u)) {
            continue;
        }
        if ($u[0] !== '/') {
            continue;
        }
        if (preg_match('#/deconnexion$#', $u)) {
            continue;
        }
        $queue[] = $u;
    }
}
echo count($seen) . " URL explorées, $pages pages HTML.\n";
if ($bad) {
    echo "ANOMALIES :\n  " . implode("\n  ", $bad) . "\n";
    exit(1);
}
echo "Aucun lien cassé.\n";
