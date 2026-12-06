<?php
declare(strict_types=1);

namespace App\Http;

use App\Core\Config;
use App\Core\Csrf;
use App\Core\Db;
use App\Core\Logger;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Core\View;
use App\Domain\Mailer;

final class ContactController
{
    /** Types de demande : clé => libellé. Le destinataire vient de la configuration. */
    public const TYPES = [
        'general' => 'Une question générale',
        'inscription' => 'M’inscrire à un atelier ou un événement',
        'partenariat' => 'Proposer un partenariat ou un soutien',
        'ecole' => 'Demander une intervention dans une école',
        'artiste' => 'Candidature d’artiste ou de compagnie',
        'benevolat' => 'Devenir bénévole',
        'presse' => 'Contact presse',
    ];

    public function show(Request $request): Response
    {
        $type = $request->input('type', 'general');
        return $this->page(['type' => array_key_exists($type, self::TYPES) ? $type : 'general', 'values' => [], 'errors' => [], 'failure' => null]);
    }

    public function submit(Request $request): Response
    {
        // Piège anti-robot : champ invisible rempli = on répond sans rien traiter.
        if ($request->input('website') !== '') {
            return Response::redirect('/contact/merci');
        }
        $values = [
            'type' => $request->input('type', 'general'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'subject' => $request->input('subject'),
            'message' => $request->input('message'),
            'consent' => $request->input('consent'),
        ];

        if (!Csrf::verify($request->input('_csrf'))) {
            return $this->page(['type' => 'general', 'values' => $values, 'errors' => [], 'failure' => 'Votre session a expiré. Rechargez la page puis renvoyez le formulaire.'], 419);
        }

        $limit = (array) Config::get('security.rate_limit_contact', ['max' => 5, 'window' => 3600]);
        if (RateLimiter::tooMany('contact:' . $request->ip(), (int) $limit['max'], (int) $limit['window'])) {
            return $this->page(['type' => $values['type'], 'values' => $values, 'errors' => [], 'failure' => 'Vous avez envoyé plusieurs messages en peu de temps. Merci de réessayer dans une heure, ou d’écrire directement à contact@patrieart.com.'], 429);
        }

        $v = new Validator();
        $v->in('type', $values['type'], array_keys(self::TYPES), 'un type de demande');
        $v->required('name', $values['name'], 'Votre nom', 120);
        $v->email('email', $values['email']);
        $v->required('subject', $values['subject'], 'L’objet', 160);
        $v->required('message', $values['message'], 'Votre message', 5000);
        $v->minLength('message', $values['message'], 10, 'Votre message est un peu court : dites-nous en quelques mots de quoi il s’agit.');
        if ($values['consent'] !== '1') {
            $v->error('consent', 'Cochez cette case pour que nous puissions vous répondre : vos données ne servent qu’à cela.');
        }
        if ($v->fails()) {
            return $this->page(['type' => $values['type'], 'values' => $values, 'errors' => $v->errors(), 'failure' => null], 422);
        }

        $id = $this->store($values, $request);
        $to = (string) (Config::get('mail.recipients.' . $values['type']) ?: Config::get('mail.recipients.general', 'contact@patrieart.com'));
        $label = self::TYPES[$values['type']];
        $body = "Nouvelle demande via patrieart.com\n\nType : $label\nNom : {$values['name']}\nEmail : {$values['email']}\nObjet : {$values['subject']}\n\nMessage :\n{$values['message']}\n";

        $mailer = new Mailer();
        $notified = $mailer->send($to, '[Site PATRIE ART] ' . $values['subject'], $body, $values['email'], $values['name']);
        if (!$notified['ok']) {
            $this->markStatus($id, 'mail_failed');
            return $this->page(['type' => $values['type'], 'values' => $values, 'errors' => [], 'failure' => 'Votre message n’a pas pu être transmis à l’équipe. Rien n’a été envoyé : vous pouvez réessayer dans un instant ou écrire à contact@patrieart.com.'], 502);
        }
        $this->markStatus($id, 'notified');

        // Accusé de réception : un échec ici n'annule pas la demande, il est journalisé.
        $ack = "Bonjour {$values['name']},\n\nNous avons bien reçu votre message (« {$values['subject']} ») et l’équipe de PATRIE ART vous répondra par email.\n\nCeci est un accusé de réception automatique : merci de ne pas y répondre.\n\nPATRIE ART · Douala, Cameroun\n";
        $acked = $mailer->send($values['email'], 'Nous avons bien reçu votre message', $ack);
        if (!$acked['ok']) {
            Logger::error('accuse_reception_echec', ['submission' => $id]);
        }
        return Response::redirect('/contact/merci');
    }

    public function thanks(Request $request): Response
    {
        return Response::html(View::render('pages/contact_thanks', ['title' => 'Message envoyé | PATRIE ART', 'description' => '', 'path' => '/contact/merci', 'noindex' => true]));
    }

    /** @param array<string,mixed> $data */
    private function page(array $data, int $status = 200): Response
    {
        $data += [
            'title' => 'Contact | PATRIE ART',
            'description' => 'Écrivez à PATRIE ART : questions, inscriptions aux ateliers, partenariats, candidatures d’artistes, bénévolat.',
            'path' => '/contact',
            'types' => self::TYPES,
            'csrf' => Csrf::token(),
        ];
        return Response::html(View::render('pages/contact', $data), $status);
    }

    /** @param array<string,string> $v */
    private function store(array $v, Request $request): ?int
    {
        try {
            $pdo = Db::pdo();
            $pdo->prepare('INSERT INTO submissions (form_type, name, email, subject, message, status, ip_hash, created_at) VALUES (?,?,?,?,?,?,?,NOW())')
                ->execute([$v['type'], $v['name'], $v['email'], $v['subject'], $v['message'], 'received', hash('sha256', $request->ip() . '|patrieart')]);
            return (int) $pdo->lastInsertId();
        } catch (\Throwable $e) {
            Logger::error('submission_non_enregistree', ['erreur' => $e->getMessage()]);
            return null;
        }
    }

    private function markStatus(?int $id, string $status): void
    {
        if ($id === null) {
            return;
        }
        try {
            Db::pdo()->prepare('UPDATE submissions SET status = ? WHERE id = ?')->execute([$status, $id]);
        } catch (\Throwable $e) {
            Logger::error('submission_statut_non_mis_a_jour', ['id' => $id]);
        }
    }
}
