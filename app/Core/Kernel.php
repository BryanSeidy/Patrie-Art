<?php
declare(strict_types=1);

namespace App\Core;

use App\Http\AdminController;
use App\Http\ContactController;
use App\Http\PageController;

final class Kernel
{
    public static function router(): Router
    {
        $r = new Router();
        $r->add('GET', '/', [new PageController(), 'home']);
        $p = new PageController();
        $r->add('GET', '/association', [$p, 'association']);
        $r->add('GET', '/association/histoire', [$p, 'histoire']);
        $r->add('GET', '/association/equipe', [$p, 'equipe']);
        $r->add('GET', '/association/partenaires', [$p, 'partenaires']);
        $r->add('GET', '/actions', [$p, 'actions']);
        $r->add('GET', '/actions/{slug}', [$p, 'axe']);
        $r->add('GET', '/projets', [$p, 'projets']);
        $r->add('GET', '/projets/{slug}', [$p, 'projet']);
        $r->add('GET', '/evenements', [$p, 'evenements']);
        $r->add('GET', '/evenements/{slug}', [$p, 'evenement']);
        $r->add('GET', '/galerie', [$p, 'galerie']);
        $r->add('GET', '/galerie/{slug}', [$p, 'album']);
        $r->add('GET', '/actualites', [$p, 'actualites']);
        $r->add('GET', '/actualites/{slug}', [$p, 'article']);
        $r->add('GET', '/sengager', [$p, 'sengager']);
        $r->add('GET', '/sengager/{slug}', [$p, 'sengagerDetail']);
        $r->add('GET', '/soutenir', [$p, 'soutenir']);
        $r->add('GET', '/mentions-legales', [$p, 'mentionsLegales']);
        $r->add('GET', '/confidentialite', [$p, 'confidentialite']);
        $r->add('GET', '/plan-du-site', [$p, 'planDuSite']);
        $r->add('GET', '/sitemap.xml', [$p, 'sitemap']);
        // Redirections permanentes des anciennes URL (voir .htaccess pour Apache)
        $r->add('GET', '/about-patrie-art', fn () => Response::redirect('/association', 301));
        $r->add('GET', '/workshops-events', fn () => Response::redirect('/evenements', 301));
        $r->add('GET', '/contact', [new ContactController(), 'show']);
        $r->add('POST', '/contact', [new ContactController(), 'submit']);
        $r->add('GET', '/contact/merci', [new ContactController(), 'thanks']);
        $r->add('GET', '/sante', [new PageController(), 'health']);
        $a = new AdminController();
        $r->add('GET', '/admin', [$a, 'dashboard']);
        $r->add('GET', '/admin/connexion', [$a, 'loginForm']);
        $r->add('POST', '/admin/connexion', [$a, 'login']);
        $r->add('POST', '/admin/deconnexion', [$a, 'logout']);
        $r->add('GET', '/admin/mot-de-passe', [$a, 'passwordForm']);
        $r->add('POST', '/admin/mot-de-passe', [$a, 'passwordChange']);
        $r->add('GET', '/admin/demandes', [$a, 'submissions']);
        $r->add('GET', '/admin/demandes/{id}', [$a, 'submission']);
        $r->add('POST', '/admin/demandes/{id}', [$a, 'updateSubmission']);
        return $r;
    }

    public static function handle(Request $request): Response
    {
        try {
            return self::router()->dispatch($request) ?? PageController::notFound();
        } catch (\Throwable $e) {
            Logger::error('exception', ['type' => $e::class, 'message' => $e->getMessage(), 'file' => basename($e->getFile()), 'line' => $e->getLine()]);
            return PageController::serverError(Config::get('app.debug') === true && Config::get('app.env') === 'local' ? $e->getMessage() : null);
        }
    }

    public static function run(): void
    {
        Config::load();
        $request = Request::fromGlobals();
        Session::start($request->isHttps());
        self::handle($request)->send();
    }
}
