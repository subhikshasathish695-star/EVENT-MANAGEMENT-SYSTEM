<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendSignupMail($toEmail, $toName) {

    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'yourgmail@gmail.com';   // CHANGE THIS
        $mail->Password   = 'your_app_password';     // CHANGE THIS
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email details
        $mail->setFrom('yourgmail@gmail.com', 'Event Management');
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = 'Signup Successful';
        $mail->Body    = "
            <h3>Welcome $toName 👋</h3>
            <p>Your signup was successful.</p>
            <p>Thank you for registering with our Event Management System.</p>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}
