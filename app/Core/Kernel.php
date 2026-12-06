<?php
declare(strict_types=1);

namespace App\Core;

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
