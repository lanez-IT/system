<?php
require_once __DIR__ . "/vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$googlePassword = "ggwtvmcgqeoyeajn";

$testEmail = "condaraan.allanezguzarem@gmail.com";

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = "smtp.gmail.com";
    $mail->SMTPAuth   = true;
    $mail->Username   = "groupfifteen401@gmail.com";
    $mail->Password   = $googlePassword;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom("groupfifteen401@gmail.com", "ConsultLink Test");
    $mail->addAddress($testEmail);

    $mail->isHTML(true);
    $mail->Subject = "ConsultLink SMTP Test";
    $mail->Body    = "
        <h2>Email Test Successful ✅</h2>
        <p>If you received this email, your SMTP configuration is working.</p>
        <p>Sent at: " . date("Y-m-d H:i:s") . "</p>
    ";

    $mail->send();
    echo "<h3 style='color:green'>Email sent successfully ✅</h3>";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Email failed ❌</h3>";
    echo "<pre>" . htmlspecialchars($mail->ErrorInfo) . "</pre>";
}