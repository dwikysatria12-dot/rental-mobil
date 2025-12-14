<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Sesuaikan path ke autoload atau PHPMailer
require 'vendor/autoload.php'; // Jika pakai Composer
// require 'src/PHPMailer.php'; // Jika manual

function kirimEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.mailtrap.io';
        $mail->SMTPAuth   = true;
        $mail->Username   = '0ee78757a919bb';
        $mail->Password   = 'cdde5ff0694af6';
        $mail->Port       = 587;

        $mail->setFrom('noreply@wikayrental.com', 'wikay Rental');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
    } catch (Exception $e) {
        error_log("Gagal kirim email: {$mail->ErrorInfo}");
    }
}
?>
