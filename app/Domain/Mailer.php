<?php
declare(strict_types=1);

namespace App\Domain;

use App\Core\Config;
use App\Core\Logger;
use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

/** Envoi d'emails. Retourne toujours un résultat explicite : jamais de faux succès. */
final class Mailer
{
    /** @return array{ok:bool,error:?string} */
    public function send(string $to, string $subject, string $body, ?string $replyTo = null, ?string $replyName = null): array
    {
        $subject = trim(preg_replace('/[\r\n]+/', ' ', $subject) ?? '');
        $driver = (string) Config::get('mail.driver', 'log');

        if ($driver === 'log') {
            $dir = BASE_PATH . '/storage/mail';
            if (!is_dir($dir) && !@mkdir($dir, 0750, true) && !is_dir($dir)) {
                return ['ok' => false, 'error' => 'dossier_mail_inaccessible'];
            }
            $file = $dir . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.txt';
            $ok = @file_put_contents($file, "To: $to\nSubject: $subject\nReply-To: " . ($replyTo ?? '') . "\n\n$body\n") !== false;
            return ['ok' => $ok, 'error' => $ok ? null : 'ecriture_impossible'];
        }

        foreach (['Exception', 'PHPMailer', 'SMTP'] as $f) {
            require_once BASE_PATH . '/PHPMailer/src/' . $f . '.php';
        }
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = (string) Config::get('mail.host');
            $mail->Port = (int) Config::get('mail.port', 465);
            $mail->SMTPAuth = true;
            $mail->Username = (string) Config::get('mail.user');
            $mail->Password = (string) Config::get('mail.pass');
            $mail->SMTPSecure = Config::get('mail.secure') === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
            $mail->Timeout = 15;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom((string) Config::get('mail.from'), (string) Config::get('mail.from_name', 'PATRIE ART'));
            $mail->addAddress($to);
            if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                $mail->addReplyTo($replyTo, $replyName ?? '');
            }
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->isHTML(false);
            $mail->send();
            return ['ok' => true, 'error' => null];
        } catch (MailException $e) {
            Logger::error('mail_echec', ['destinataire' => $to, 'erreur' => $mail->ErrorInfo]);
            return ['ok' => false, 'error' => 'smtp'];
        }
    }
}
