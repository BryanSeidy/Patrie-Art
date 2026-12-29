<?php
declare(strict_types=1);

namespace App\Http;

use App\Core\Config;
use App\Core\Db;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Domain\SiteContent;

final class PageController
{
    private function base(): array
    {
        $founded = (int) Config::get('app.founded', 2011);
        return [
            'founded' => $founded,
            'years' => max(0, (int) date('Y') - $founded),
            'contactInfo' => SiteContent::contactInfo(),
        ];
    }

    private function page(string $tpl, string $title, string $description, string $path, array $extra = []): Response
    {
        return Response::html(View::render($tpl, $this->base() + [
            'title' => $title, 'description' => $description, 'path' => $path,
        ] + $extra));
    }

    public function home(Request $request): Response
    {
        return $this->page('pages/home', 'PATRIE ART | Faire vivre l’âme culturelle du Cameroun',
            'Depuis 2011, PATRIE ART, association culturelle basée à Douala, transmet le patrimoine camerounais par la danse, l’éducation et la création.', '/', [
            'axes' => SiteContent::axes(), 'partners' => SiteContent::partners(), 'indicators' => SiteContent::indicators(),
            'projects' => array_slice(SiteContent::projects(), 0, 3), 'featured' => SiteContent::projects()[0],
            'news' => array_slice(SiteContent::news(), 0, 3),
            'gallery' => [
                ['src' => '/images/Debut.jpg', 'alt' => 'Événement de PATRIE ART en espace public', 'caption' => 'La Nuit du Patrimoine'],
                ['src' => '/images/Spectacle.jpg', 'alt' => 'Spectacle de danse sur scène', 'caption' => 'Sur scène'],
                ['src' => '/images/Ateliers.jpg', 'alt' => 'Atelier artistique de PATRIE ART', 'caption' => 'Les ateliers'],
                ['src' => '/images/conference.jpg', 'alt' => 'Événement de PATRIE ART en espace public', 'caption' => 'Rencontres et débats'],
                ['src' => '/images/Patrimoine.jpg', 'alt' => 'Spectacle de danse ou de musique sur scène', 'caption' => 'Le patrimoine vivant'],
                ['src' => '/images/Sessions%20de%20dance.jpg', 'alt' => 'Danseuse pendant une session de danse', 'caption' => 'Sessions de danse'],
            ],
        ]);
    }

    public function association(Request $request): Response
    {
        return $this->page('pages/association', 'L’association | PATRIE ART',
            'PATRIE ART, association culturelle fondée à Douala en 2011 : identité, mission, vision et valeurs — Intégrité, Partage, Travail.', '/association', [
            'indicators' => SiteContent::indicators(),
        ]);
    }

    public function histoire(Request $request): Response
    {
        return $this->page('pages/histoire', 'Notre histoire | PATRIE ART',
            'De la création en 2011 à l’édition de la Nuit du Patrimoine de mai 2025 : les jalons documentés de PATRIE ART, chacun avec sa source.', '/association/histoire', [
            'history' => SiteContent::history(),
        ]);
    }

    public function equipe(Request $request): Response
    {
        // Aucun nom ni photo publiés sans consentement : page en préparation, non liée dans la navigation.
        return $this->page('pages/equipe', 'Équipe | PATRIE ART', '', '/association/equipe', ['noindex' => true]);
    }

    public function partenaires(Request $request): Response
    {
        return $this->page('pages/partenaires', 'Nos partenaires | PATRIE ART',
            'Partenaires cités dans les documents officiels de PATRIE ART : validation des logos en cours.', '/association/partenaires', [
            'partners' => SiteContent::partners(),
        ]);
    }

    public function actions(Request $request): Response
    {
        return $this->page('pages/actions', 'Nos actions | PATRIE ART',
            'Cinq axes d’action : éducation et transmission, formation artistique, création et diffusion, engagement social, coopération internationale.', '/actions', [
            'axes' => SiteContent::axes(),
        ]);
    }

    public function axe(Request $request, array $p): Response
    {
        $axe = SiteContent::findBySlug(SiteContent::axes(), $p['slug']);
        if ($axe === null) {
            return self::notFound();
        }
        $projects = array_values(array_filter(SiteContent::projects(), fn ($pr) => $pr['axe'] === $axe['slug']));
        return $this->page('pages/axe', $axe['title'] . ' | PATRIE ART', $axe['text'], '/actions/' . $axe['slug'], [
            'axe' => $axe, 'projects' => $projects,
        ]);
    }

    public function projets(Request $request): Response
    {
        $axeFilter = (string) $request->input('axe', '');
        $axes = SiteContent::axes();
        $valid = $axeFilter === '' || SiteContent::findBySlug($axes, $axeFilter) !== null;
        $projects = $valid && $axeFilter !== ''
            ? array_values(array_filter(SiteContent::projects(), fn ($pr) => $pr['axe'] === $axeFilter))
            : SiteContent::projects();
        return $this->page('pages/projets', 'Nos projets | PATRIE ART',
            'Nuit du Patrimoine, Notre Culture à l’École, ateliers de danse : les projets documentés de PATRIE ART, avec leurs sources.', '/projets', [
            'projects' => $projects, 'axes' => $axes, 'axeFilter' => $valid ? $axeFilter : '',
        ]);
    }

    public function projet(Request $request, array $p): Response
    {
        $project = SiteContent::findBySlug(SiteContent::projects(), $p['slug']);
        if ($project === null) {
            return self::notFound();
        }
        $related = array_values(array_filter(SiteContent::projects(), fn ($pr) => $pr['slug'] !== $p['slug'] && $pr['axe'] === $project['axe']));
        return $this->page('pages/projet', $project['title'] . ' | PATRIE ART', $project['excerpt'], '/projets/' . $p['slug'], [
            'project' => $project, 'related' => array_slice($related, 0, 2), 'ogImage' => $project['image'],
        ]);
    }

    public function evenements(Request $request): Response
    {
        return $this->page('pages/evenements', 'Événements | PATRIE ART',
            'Événements à venir et archives de PATRIE ART : Nuit du Patrimoine (mai 2025) et projets annoncés.', '/evenements', [
            'events' => SiteContent::events(),
        ]);
    }

    public function evenement(Request $request, array $p): Response
    {
        $event = SiteContent::findBySlug(SiteContent::events(), $p['slug']);
        if ($event === null) {
            return self::notFound();
        }
        return $this->page('pages/evenement', $event['title'] . ' | PATRIE ART', $event['excerpt'], '/evenements/' . $p['slug'], [
            'event' => $event, 'ogImage' => $event['image'],
        ]);
    }

    public function galerie(Request $request): Response
    {
        return $this->page('pages/galerie', 'Galerie photos | PATRIE ART',
            'Les photographies de PATRIE ART : Nuit du Patrimoine, scènes et spectacles, ateliers et affiches d’archives.', '/galerie', [
            'albums' => SiteContent::albums(),
        ]);
    }

    public function album(Request $request, array $p): Response
    {
        $album = SiteContent::findBySlug(SiteContent::albums(), $p['slug']);
        if ($album === null) {
            return self::notFound();
        }
        return $this->page('pages/album', $album['title'] . ' | Galerie PATRIE ART', $album['intro'], '/galerie/' . $p['slug'], [
            'album' => $album, 'ogImage' => $album['cover'],
        ]);
    }

    public function actualites(Request $request): Response
    {
        return $this->page('pages/actualites', 'Actualités | PATRIE ART',
            'La vie de l’association : rapports, projets et annonces de PATRIE ART.', '/actualites', [
            'news' => SiteContent::news(),
        ]);
    }

    public function article(Request $request, array $p): Response
    {
        $article = SiteContent::findBySlug(SiteContent::news(), $p['slug']);
        if ($article === null) {
            return self::notFound();
        }
        return $this->page('pages/article', $article['title'] . ' | PATRIE ART', $article['lead'], '/actualites/' . $p['slug'], [
            'article' => $article, 'ogImage' => $article['image'],
        ]);
    }

    public function sengager(Request $request): Response
    {
        return $this->page('pages/sengager', 'S’engager | PATRIE ART',
            'Participer à un atelier, devenir bénévole, proposer une candidature d’artiste, un partenariat ou une intervention en école.', '/sengager');
    }

    /** Parcours dédiés (lot 8) : pages courtes qui pré-remplissent le formulaire unique existant. */
    public function sengagerDetail(Request $request, array $p): Response
    {
        $journeys = SiteContent::journeys();
        $slug = $p['slug'];
        if (!isset($journeys[$slug])) {
            return self::notFound();
        }
        $journey = $journeys[$slug];
        return $this->page('pages/sengager-detail', $journey['title'] . ' | PATRIE ART', $journey['lead'], '/sengager/' . $slug, [
            'journey' => $journey, 'ogImage' => $journey['image'],
        ]);
    }

    public function soutenir(Request $request): Response
    {
        // Registre §3 (PUBLIÉ, porteur 29 déc. 2026) : HelloAsso est le lien officiel.
        // La clé de configuration reste prioritaire si une instance la renseigne.
        $helloAsso = trim((string) Config::get('donate.helloasso_url', ''));
        if ($helloAsso === '' || !str_starts_with($helloAsso, 'https://')) {
            $helloAsso = SiteContent::contactInfo()['helloasso'];
        }
        return $this->page('pages/soutenir', 'Nous soutenir | PATRIE ART',
            'Soutenir les actions culturelles de PATRIE ART : dons via HelloAsso et déclaration de soutien.', '/soutenir', [
            'helloAsso' => $helloAsso,
        ]);
    }

    public function mentionsLegales(Request $request): Response
    {
        return $this->page('pages/mentions-legales', 'Mentions légales | PATRIE ART',
            'Éditeur, statut et coordonnées officielles de PATRIE ART, association culturelle fondée à Douala en 2011.', '/mentions-legales', ['incomplete' => true]);
    }

    public function confidentialite(Request $request): Response
    {
        return $this->page('pages/confidentialite', 'Politique de confidentialité | PATRIE ART',
            'Comment PATRIE ART traite les données transmises via ses formulaires : finalités, durées, droits.', '/confidentialite');
    }

    public function planDuSite(Request $request): Response
    {
        $links = [];
        foreach (self::publicPaths() as $href) {
            $links[] = $href;
        }
        return $this->page('pages/plan-du-site', 'Plan du site | PATRIE ART',
            'Toutes les pages publiques de PATRIE ART : association, actions, projets, événements, galerie, actualités.', '/plan-du-site', ['planLinks' => $links]);
    }

    /** Chemins publics indexés, source unique du sitemap et du plan du site. @return array<int,string> */
    public static function publicPaths(): array
    {
        $paths = ['/', '/association', '/association/histoire', '/association/partenaires', '/actions', '/projets', '/evenements', '/galerie', '/actualites', '/sengager', '/sengager/participer', '/sengager/benevole', '/sengager/artiste', '/sengager/partenaire', '/sengager/ecole', '/sengager/soutenir', '/soutenir', '/contact', '/mentions-legales', '/confidentialite', '/plan-du-site'];
        foreach (SiteContent::axes() as $a) { $paths[] = '/actions/' . $a['slug']; }
        foreach (SiteContent::projects() as $project) { $paths[] = '/projets/' . $project['slug']; }
        foreach (SiteContent::events() as $event) { $paths[] = '/evenements/' . $event['slug']; }
        foreach (SiteContent::albums() as $album) { $paths[] = '/galerie/' . $album['slug']; }
        foreach (SiteContent::news() as $article) { $paths[] = '/actualites/' . $article['slug']; }
        return array_values(array_unique($paths));
    }

    public function sitemap(Request $request): Response
    {
        $site = rtrim((string) Config::get('app.url', ''), '/');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach (self::publicPaths() as $path) {
            $xml .= '  <url><loc>' . htmlspecialchars($site . $path, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc></url>' . "\n";
        }
        $xml .= '</urlset>' . "\n";
        return new Response(200, $xml, ['Content-Type' => 'application/xml; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']);
    }

    public function health(Request $request): Response
    {
        $db = 'non_configuree';
        try {
            Db::pdo()->query('SELECT 1');
            $db = 'ok';
        } catch (\Throwable) {
            $db = 'indisponible';
        }
        return new Response(200, json_encode(['statut' => 'ok', 'base' => $db]), ['Content-Type' => 'application/json', 'Cache-Control' => 'no-store']);
    }

    public static function notFound(): Response
    {
        return Response::html(View::render('errors/404', ['title' => 'Page introuvable | PATRIE ART', 'description' => '', 'path' => '', 'noindex' => true]), 404);
    }

    public static function serverError(?string $detail = null): Response
    {
        return Response::html(View::render('errors/500', ['title' => 'Erreur | PATRIE ART', 'description' => '', 'path' => '', 'noindex' => true, 'detail' => $detail]), 500);
    }
}
