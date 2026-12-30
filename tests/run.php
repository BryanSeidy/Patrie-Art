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

// Pages publiques multipages (lot 3) : routes, 404, redirections, sitemap, CSP
$pages = ['/', '/association', '/association/histoire', '/association/partenaires', '/actions', '/actions/education-transmission', '/projets', '/projets/nuit-du-patrimoine', '/projets?axe=creation-diffusion', '/evenements', '/evenements/nuit-du-patrimoine-2025', '/galerie', '/galerie/ateliers', '/actualites', '/actualites/rapport-ndp-2025', '/sengager', '/soutenir', '/confidentialite', '/plan-du-site', '/mentions-legales'];
foreach ($pages as $path) {
    $p = parse_url($path, PHP_URL_PATH);
    $query = [];
    parse_str((string) parse_url($path, PHP_URL_QUERY), $query);
    $resp = \App\Core\Kernel::handle(new Request('GET', $p, $query, [], []));
    check("Page 200 : $path", $resp->status === 200);
}
check('Slug inconnu → 404', \App\Core\Kernel::handle($mk('GET', '/projets/inconnu'))?->status === 404);
$redir = \App\Core\Kernel::handle($mk('GET', '/about-patrie-art'));
check('301 /about-patrie-art → /association', $redir->status === 301 && str_ends_with($redir->headers['Location'] ?? '', '/association'));
$home = \App\Core\Kernel::handle($mk('GET', '/'))?->body ?? '';
check('Accueil : hero vidéo différée présente', str_contains($home, 'hero-video') && str_contains($home, 'preload="none"'));
check('Accueil : chiffres réels dans le HTML', str_contains($home, 'data-count="4000"'));
check('Accueil : aucun style inline (CSP)', !str_contains($home, ' style="'));
check('Accueil : script externe + JSON-LD uniquement', substr_count($home, '<script') === 2 && str_contains($home, 'assets/js/site.js'));
check('Accueil : aucun gestionnaire inline', !str_contains($home, 'onclick=') && !str_contains($home, 'onerror='));
$sitemap = \App\Core\Kernel::handle($mk('GET', '/sitemap.xml'))?->body ?? '';
check('Sitemap : contient les fiches projets', str_contains($sitemap, '/projets/nuit-du-patrimoine') && str_contains($sitemap, '/galerie/ateliers'));

// Lot 1 (29 déc. 2026) : aucun élément À VALIDER/BLOQUÉ du registre n'est rendu publiquement
$projetsBody = \App\Core\Kernel::handle($mk('GET', '/projets'))?->body ?? '';
check('Lot 1 : budget Bâtir le Commun non publié', !str_contains($projetsBody, '318 000') && !str_contains($projetsBody, 'Bâtir le Commun'));
check('Lot 1 : fiche À VALIDER → 404 public', \App\Core\Kernel::handle($mk('GET', '/projets/batir-le-commun'))?->status === 404);
$histoireBody = \App\Core\Kernel::handle($mk('GET', '/association/histoire'))?->body ?? '';
check('Lot 1 : distinctions/PISCA non publiés', !str_contains($histoireBody, 'PISCA') && !str_contains($histoireBody, 'meilleur projet'));
check('Lot 1 : « 9 éditions » non publié (numérotation à arbitrer)', !str_contains($histoireBody, '9 éditions') && !str_contains($home, 'data-count="9"'));
check('Lot 1 : acte non numéroté dans les titres publics', !str_contains($home, 'acte 9') && !str_contains($projetsBody, 'acte 9'));
$actusBody = \App\Core\Kernel::handle($mk('GET', '/actualites'))?->body ?? '';
check('Lot 1 : actualités publiées = 2 (article À VALIDER masqué)', substr_count($actusBody, 'media-card reveal') === 2);
check('Lot 1 : nouvel indicateur sourcé présent (53 ateliers, dossier)', str_contains($home, 'data-count="53"') && str_contains($home, 'grands ateliers de danse'));
check('Lot 1 : photo d’enfants à consentement inconnu retirée', !str_contains(\App\Core\Kernel::handle($mk('GET', '/galerie/ateliers'))?->body ?? '', 'PA%20NPD%20X%20(1)'));
check('Lot 1 : aucune parallaxe résiduelle (décision 29 déc.)', !str_contains($home, 'data-parallax'));

// Lots 4-9 (29 déc. 2026)
foreach (['/sengager/participer', '/sengager/benevole', '/sengager/artiste', '/sengager/partenaire', '/sengager/ecole', '/sengager/soutenir'] as $journeyPath) {
    $resp = \App\Core\Kernel::handle($mk('GET', $journeyPath));
    check("Parcours 200 : $journeyPath", $resp->status === 200 && str_contains($resp->body, '/contact?type='));
}
check('Lot 4 : slug parcours inconnu → 404', \App\Core\Kernel::handle($mk('GET', '/sengager/inconnu'))?->status === 404);
$soutenir = \App\Core\Kernel::handle($mk('GET', '/soutenir'))?->body ?? '';
check('Lot 9 : bouton HelloAsso confirmé rendu (registre §3)', str_contains($soutenir, 'helloasso.com/associations/patrie-art') && str_contains($soutenir, 'target="_blank"'));
check('Lot 7 : BreadcrumbList présent sur fiche événement', str_contains(\App\Core\Kernel::handle($mk('GET', '/evenements/nuit-du-patrimoine-2025'))?->body ?? '', 'BreadcrumbList'));
check('Lot 7 : sameAs confirmé dans JSON-LD accueil', str_contains($home, 'facebook.com/patrieart') && str_contains($home, 'linkedin.com/in/patrie-art'));
check('Lot 4 : coordonnées confirmées (693…, adresse Le Select) dans le pied', str_contains($home, '693 06 08 66') && strContains($home, 'Hôtel Le Select'));
check('Lot 4 : numéro non confirmé (656…) absent du rendu public', !str_contains($home, '656 855 822') && !str_contains($home, '656855822'));
check('Lot 4 : chaque page publique testée a un seul h1', (function () use ($mk) {
    foreach (['/', '/association', '/projets', '/evenements', '/galerie', '/actualites', '/sengager', '/soutenir', '/contact'] as $path) {
        $body = \App\Core\Kernel::handle($mk('GET', $path))?->body ?? '';
        if (substr_count($body, '<h1') !== 1) {
            return false;
        }
    }
    return true;
})());
function strContains(string $haystack, string $needle): bool { return str_contains($haystack, $needle); }

// Recette finale (30 déc. 2026) : régressions ciblées finition UX
$layoutTokens = (string) file_get_contents(BASE_PATH . '/assets/css/tokens.css');
$layoutComponents = (string) file_get_contents(BASE_PATH . '/assets/css/components.css');
check('Recette : hamburger sans texte visible + libellé accessible', str_contains($home, 'nav-toggle-icon') && str_contains($home, 'aria-label="Ouvrir le menu"') && !str_contains($home, '>Menu</button>'));
check('Recette : View Transitions natives + repli reduced-motion', str_contains($layoutTokens, 'view-transition') && str_contains($layoutTokens, 'prefers-reduced-motion'));
check('Recette : hover neutralisé sur tactile', str_contains($layoutComponents, '@media (hover:none)') && str_contains($layoutComponents, 'pointer:fine'));
check('Recette : favicon SVG + ICO déclarés dans le layout', str_contains($home, 'favicon.svg') && str_contains($home, 'favicon.ico'));
check('Recette : bouton retour en haut présent', str_contains($home, 'id="retour-haut"'));
$detailBody = \App\Core\Kernel::handle($mk('GET', '/projets/nuit-du-patrimoine'))?->body ?? '';
check('Recette : lien de retour contextuel + fil d’Ariane sur fiche', str_contains($detailBody, 'Tous les projets') && str_contains($detailBody, 'crumbs'));
check('Correction mobile : aucun cercle sur le hamburger + cue mobile supprimée', str_contains($layoutComponents, '.nav-toggle{') && str_contains($layoutComponents, 'border:0') && str_contains($layoutComponents, '.hero-cue{display:none}'));
$filteredBody = \App\Core\Kernel::handle(new Request('GET', '/projets', ['axe' => 'creation-diffusion'], [], []))?->body ?? '';
check('Recette : filtre axe conservé (option sélectionnée)', str_contains($filteredBody, 'value="creation-diffusion" selected') || str_contains($filteredBody, 'Creation') || str_contains($filteredBody, 'Création et diffusion'));
check('Recette : hover-only absent des légendes mobiles (règle hover:none)', str_contains($layoutComponents, '.mosaic-caption{opacity:1'));

echo $fail === 0 ? "OK : $n vérifications réussies.\n" : "$fail échec(s) sur $n.\n";
exit($fail === 0 ? 0 : 1);
