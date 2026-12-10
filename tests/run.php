<?php
declare(strict_types=1);

// Tests unitaires légers, sans dépendance : php tests/run.php
define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/bootstrap.php';

use App\Core\Config;
use App\Core\Request;
use App\Core\Router;
use App\Core\Response;
use App\Core\Validator;
use App\Core\View;

$fail = 0;
$n = 0;
function check(string $name, bool $ok): void
{
    global $fail, $n;
    $n++;
    if (!$ok) {
        $fail++;
        echo "ÉCHEC : $name\n";
    }
}

Config::load(['app' => ['name' => 'T', 'founded' => 2011], 'security' => ['trusted_proxy' => false]]);
check('Config.get chemin pointé', Config::get('app.founded') === 2011);
check('Config.get valeur par défaut', Config::get('x.y', 'd') === 'd');

$r = new Router();
$r->add('GET', '/', fn () => new Response(200, 'home'));
$r->add('GET', '/projets/{slug}', fn ($rq, $p) => new Response(200, 'p:' . $p['slug']));
$r->add('POST', '/contact', fn () => new Response(200, 'post'));
$mk = fn (string $m, string $p) => new Request($m, $p, [], [], []);
check('Router accueil', $r->dispatch($mk('GET', '/'))?->body === 'home');
check('Router paramètre', $r->dispatch($mk('GET', '/projets/nuit-du-patrimoine'))?->body === 'p:nuit-du-patrimoine');
check('Router 404 → null', $r->dispatch($mk('GET', '/inconnu')) === null);
check('Router 405', $r->dispatch($mk('GET', '/contact'))?->status === 405);
check('Router refuse traversée de chemin', $r->dispatch($mk('GET', '/projets/../x')) === null);

$v = new Validator();
$v->email('e', "a@b.com\r\nBcc: x@y.z");
check('Email : injection d’en-tête refusée', $v->fails());
$v = new Validator();
$v->email('e', 'nom@exemple.com');
$v->required('n', 'Awa', 'Nom');
check('Email et nom valides', !$v->fails());
$v = new Validator();
$v->required('n', str_repeat('a', 200), 'Nom', 120);
check('Longueur maximale', $v->fails());

check('Échappement HTML', View::e('<script>"x"&') === '&lt;script&gt;&quot;x&quot;&amp;');

$req = new Request('GET', '/', [], [], ['REMOTE_ADDR' => '203.0.113.5', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4']);
check('IP : en-tête proxy ignoré par défaut', $req->ip() === '203.0.113.5');

// Sous-dossier (WAMP) : le préfixe est retiré du chemin et ajouté aux liens générés
$_SERVER['SCRIPT_NAME'] = '/Patrie-Art/index.php';
$_SERVER['REQUEST_URI'] = '/Patrie-Art/contact?type=ecole';
$_SERVER['REQUEST_METHOD'] = 'GET';
$sub = Request::fromGlobals();
check('Sous-dossier : chemin logique', $sub->path === '/contact');
check('Sous-dossier : préfixe mémorisé', \App\Core\Url::to('/contact') === '/Patrie-Art/contact');
check('Sous-dossier : redirection préfixée', Response::redirect('/contact/merci')->headers['Location'] === '/Patrie-Art/contact/merci');
check('Redirection externe inchangée', Response::redirect('https://exemple.org/x')->headers['Location'] === 'https://exemple.org/x');
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['REQUEST_URI'] = '/contact';
check('Racine : aucun préfixe', Request::fromGlobals()->path === '/contact' && \App\Core\Url::to('/x') === '/x');

echo $fail === 0 ? "OK : $n vérifications réussies.\n" : "$fail échec(s) sur $n.\n";
exit($fail === 0 ? 0 : 1);
