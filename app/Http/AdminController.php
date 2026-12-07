<?php
declare(strict_types=1);

namespace App\Http;

use App\Core\Csrf;
use App\Core\Db;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Domain\AuditLog;
use App\Domain\Auth;

final class AdminController
{
    private const STATUSES = [
        'received' => 'Reçue', 'notified' => 'Équipe prévenue', 'mail_failed' => 'Notification échouée',
        'in_progress' => 'En cours', 'answered' => 'Répondue', 'archived' => 'Archivée',
    ];
    private const SET_STATUSES = ['in_progress', 'answered', 'archived'];

    // ---- Connexion / déconnexion ------------------------------------------------
    public function loginForm(Request $request): Response
    {
        if (Auth::user() !== null) {
            return Response::redirect('/admin');
        }
        return $this->page('admin/login', ['title' => 'Connexion', 'error' => null, 'email' => ''], 'guest');
    }

    public function login(Request $request): Response
    {
        $email = $request->input('email');
        if (!Csrf::verify($request->input('_csrf'))) {
            return $this->page('admin/login', ['title' => 'Connexion', 'error' => 'Votre session a expiré. Réessayez.', 'email' => $email], 'guest', 419);
        }
        $r = Auth::attempt($email, (string) ($request->post['password'] ?? ''), $request->ip());
        if (!$r['ok']) {
            $msg = $r['error'] === 'locked'
                ? 'Trop d’essais. Patientez 15 minutes avant de réessayer.'
                : 'Email ou mot de passe incorrect.';
            return $this->page('admin/login', ['title' => 'Connexion', 'error' => $msg, 'email' => $email], 'guest', $r['error'] === 'locked' ? 429 : 401);
        }
        Auth::resetCache();
        return Response::redirect($r['must_change'] ? '/admin/mot-de-passe' : '/admin');
    }

    public function logout(Request $request): Response
    {
        if (Csrf::verify($request->input('_csrf')) && ($u = Auth::user())) {
            AuditLog::write('user', (string) $u['id'], 'logout', 'user', (string) $u['id'], [], $request->ip());
        }
        Auth::logout();
        return Response::redirect('/admin/connexion');
    }

    // ---- Mot de passe -------------------------------------------------------------
    public function passwordForm(Request $request): Response
    {
        if (($g = $this->guard('contributor', true)) !== null) {
            return $g;
        }
        return $this->page('admin/password', ['title' => 'Mot de passe', 'errors' => [], 'forced' => (int) Auth::user()['must_change_password'] === 1]);
    }

    public function passwordChange(Request $request): Response
    {
        if (($g = $this->guard('contributor', true)) !== null) {
            return $g;
        }
        $u = Auth::user();
        $errors = [];
        if (!Csrf::verify($request->input('_csrf'))) {
            $errors['form'] = 'Session expirée, réessayez.';
        } else {
            $cur = (string) ($request->post['current'] ?? '');
            $new = (string) ($request->post['new'] ?? '');
            $rep = (string) ($request->post['repeat'] ?? '');
            if (!Auth::verifyPassword((int) $u['id'], $cur)) {
                $errors['current'] = 'Le mot de passe actuel est incorrect.';
            }
            if (mb_strlen($new) < 12) {
                $errors['new'] = 'Utilisez au moins 12 caractères (une phrase facile à retenir convient très bien).';
            } elseif ($new === $cur) {
                $errors['new'] = 'Choisissez un mot de passe différent de l’actuel.';
            }
            if ($new !== $rep) {
                $errors['repeat'] = 'Les deux mots de passe ne sont pas identiques.';
            }
        }
        if ($errors) {
            return $this->page('admin/password', ['title' => 'Mot de passe', 'errors' => $errors, 'forced' => (int) $u['must_change_password'] === 1], 'admin', 422);
        }
        Auth::changePassword((int) $u['id'], (string) $request->post['new']);
        session_regenerate_id(true);
        Auth::resetCache();
        AuditLog::write('user', (string) $u['id'], 'password_changed', 'user', (string) $u['id'], [], $request->ip());
        return Response::redirect('/admin');
    }

    // ---- Tableau de bord et demandes ----------------------------------------------
    public function dashboard(Request $request): Response
    {
        if (($g = $this->guard('contributor')) !== null) {
            return $g;
        }
        $counts = [];
        if (Auth::can('editor')) {
            foreach (Db::pdo()->query('SELECT status, COUNT(*) n FROM submissions GROUP BY status')->fetchAll() as $r) {
                $counts[$r['status']] = (int) $r['n'];
            }
        }
        return $this->page('admin/dashboard', ['title' => 'Tableau de bord', 'counts' => $counts, 'statuses' => self::STATUSES]);
    }

    public function submissions(Request $request): Response
    {
        if (($g = $this->guard('editor')) !== null) {
            return $g;
        }
        $status = $request->input('statut');
        $params = [];
        $sql = 'SELECT id, form_type, name, email, subject, status, created_at FROM submissions';
        if ($status !== '' && isset(self::STATUSES[$status])) {
            $sql .= ' WHERE status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY created_at DESC, id DESC LIMIT 100';
        $st = Db::pdo()->prepare($sql);
        $st->execute($params);
        return $this->page('admin/submissions', ['title' => 'Demandes reçues', 'rows' => $st->fetchAll(), 'statuses' => self::STATUSES, 'filter' => $status, 'types' => ContactController::TYPES]);
    }

    public function submission(Request $request, array $p): Response
    {
        if (($g = $this->guard('editor')) !== null) {
            return $g;
        }
        $row = $this->findSubmission((int) $p['id']);
        if ($row === null) {
            return PageController::notFound();
        }
        $users = Db::pdo()->query('SELECT id, name FROM users WHERE active = 1 ORDER BY name')->fetchAll();
        return $this->page('admin/submission', ['title' => 'Demande n° ' . $row['id'], 'row' => $row, 'statuses' => self::STATUSES, 'setStatuses' => self::SET_STATUSES, 'users' => $users, 'types' => ContactController::TYPES, 'saved' => $request->input('ok') === '1']);
    }

    public function updateSubmission(Request $request, array $p): Response
    {
        if (($g = $this->guard('editor')) !== null) {
            return $g;
        }
        if (!Csrf::verify($request->input('_csrf'))) {
            return new Response(419, 'Session expirée', ['Content-Type' => 'text/plain; charset=UTF-8']);
        }
        $row = $this->findSubmission((int) $p['id']);
        if ($row === null) {
            return PageController::notFound();
        }
        $status = $request->input('status');
        $assigned = (int) $request->input('assigned_to', '0');
        if (!in_array($status, self::SET_STATUSES, true)) {
            $status = $row['status'];
        }
        $pdo = Db::pdo();
        if ($assigned > 0) {
            $c = $pdo->prepare('SELECT COUNT(*) FROM users WHERE id = ? AND active = 1');
            $c->execute([$assigned]);
            if ((int) $c->fetchColumn() === 0) {
                $assigned = 0;
            }
        }
        $pdo->prepare('UPDATE submissions SET status = ?, assigned_to = ? WHERE id = ?')->execute([$status, $assigned > 0 ? $assigned : null, $row['id']]);
        $u = Auth::user();
        AuditLog::write('user', (string) $u['id'], 'submission_updated', 'submission', (string) $row['id'], ['status' => [$row['status'], $status], 'assigned_to' => $assigned ?: null], $request->ip());
        return Response::redirect('/admin/demandes/' . $row['id'] . '?ok=1');
    }

    // ---- Outils ----------------------------------------------------------------------
    /** Retourne une réponse de refus ou null si l'accès est autorisé. */
    private function guard(string $minRole, bool $allowForcedChange = false): ?Response
    {
        $u = Auth::user();
        if ($u === null) {
            return Response::redirect('/admin/connexion');
        }
        if (!$allowForcedChange && (int) $u['must_change_password'] === 1) {
            return Response::redirect('/admin/mot-de-passe');
        }
        if (!Auth::can($minRole)) {
            return Response::html(View::render('admin/forbidden', ['title' => 'Accès refusé', 'user' => $u, 'noindex' => true, 'path' => ''], 'admin_layout'), 403);
        }
        return null;
    }

    /** @return array<string,mixed>|null */
    private function findSubmission(int $id): ?array
    {
        $st = Db::pdo()->prepare('SELECT s.*, u.name AS assigned_name FROM submissions s LEFT JOIN users u ON u.id = s.assigned_to WHERE s.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** @param array<string,mixed> $data */
    private function page(string $template, array $data, string $layout = 'admin', int $status = 200): Response
    {
        $data += ['user' => Auth::user(), 'csrf' => Csrf::token(), 'noindex' => true, 'path' => '', 'description' => ''];
        $data['title'] = $data['title'] . ' | Administration PATRIE ART';
        return new Response($status, View::render($template, $data, $layout === 'guest' ? 'admin_guest' : 'admin_layout'), ['Content-Type' => 'text/html; charset=UTF-8', 'Cache-Control' => 'no-store', 'X-Robots-Tag' => 'noindex, nofollow']);
    }
}
