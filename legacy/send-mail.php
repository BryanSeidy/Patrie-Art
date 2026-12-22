<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

// Honeypot anti-spam
$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    header('Location: index.php?contact=success#contact');
    exit;
}

$name = trim((string) ($_POST['nom'] ?? ''));
$email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: '';
$subject = trim((string) ($_POST['sujet'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $email === '' || $subject === '' || $message === '') {
    header('Location: index.php?contact=error#contact');
    exit;
}

if (mb_strlen($name) > 120 || mb_strlen($subject) > 180 || mb_strlen($message) > 5000) {
    header('Location: index.php?contact=error#contact');
    exit;
}

// SMTP configuration via environment variables.
$smtpHost = getenv('PATRIE_SMTP_HOST') ?: '';
$smtpPort = (int) (getenv('PATRIE_SMTP_PORT') ?: 587);
$smtpUser = getenv('PATRIE_SMTP_USER') ?: '';
$smtpPass = getenv('PATRIE_SMTP_PASS') ?: '';
$fromEmail = getenv('PATRIE_FROM_EMAIL') ?: $smtpUser;
$fromName = getenv('PATRIE_FROM_NAME') ?: 'Patrie Art';
$toEmail = getenv('PATRIE_TO_EMAIL') ?: 'associationpatrieart@gmail.com';
$secure = getenv('PATRIE_SMTP_SECURE') ?: 'tls';

if ($smtpHost === '' || $smtpUser === '' || $smtpPass === '' || $fromEmail === '') {
    // Configuration manquante: évite toute fuite d'infos techniques côté utilisateur.
    header('Location: index.php?contact=error#contact');
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->Port = $smtpPort;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUser;
    $mail->Password = $smtpPass;

    if (strtolower($secure) === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } else {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    }

    $mail->CharSet = 'UTF-8';
    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($toEmail);
    $mail->addReplyTo($email, $name);

    $mail->Subject = '[Patrie Art] ' . $subject;
    $mail->Body = "Nom: {$name}\nEmail: {$email}\nSujet: {$subject}\n\nMessage:\n{$message}";

    $mail->send();

    header('Location: index.php?contact=success#contact');
    exit;
} catch (Exception $e) {
    header('Location: index.php?contact=error#contact');
    exit;
}
