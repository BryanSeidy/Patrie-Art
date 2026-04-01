<?php

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'artpatrie@gmail.com';
    $mail->Password = 'plok ocud rvhu sswg'; // mot de passe application Gmail
    $mail->setFrom($_POST['email'], 'Patrie Art');
    $mail->addAddress('artpatrie@gmail.com');
    $mail->Subject = 'Nouveau message de ' . $_POST['name'];
    $mail->Body = "Email: {$_POST['email']}\nMessage:\n{$_POST['message']}";
    $mail->send();
    echo 'Message envoyé avec succès.';
} catch (Exception $e) {
    echo 'Erreur: ' . $mail->ErrorInfo;
}