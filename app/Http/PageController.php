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
    public function home(Request $request): Response
    {
        $founded = (int) Config::get('app.founded', 2011);
        return Response::html(View::render('pages/home', [
            'title' => 'PATRIE ART | Faire vivre l’âme culturelle du Cameroun',
            'description' => 'Depuis 2011, PATRIE ART, association culturelle basée à Douala, transmet le patrimoine camerounais par la danse, l’éducation et la création.',
            'path' => '/',
            'years' => max(0, (int) date('Y') - $founded),
            'founded' => $founded,
            'axes' => SiteContent::axes(),
            'partners' => SiteContent::partners(),
            'indicators' => SiteContent::indicators(),
        ]));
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
