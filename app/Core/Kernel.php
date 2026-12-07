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
