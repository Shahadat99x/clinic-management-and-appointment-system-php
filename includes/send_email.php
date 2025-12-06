<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer classes
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';
require_once __DIR__ . '/phpmailer/Exception.php';

function sendBookingEmail($to, $name, $date, $time, $doctor) {
    $mail = new PHPMailer(true);

    try {
        // SMTP server configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'dudegiveyouremil@gmail.com';       // ✅ Your Gmail address
        $mail->Password   = 'dude your password';            // ✅ Your App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email sender and recipient
        $mail->setFrom('dudeyouremail@gmail.com', 'Appointment System');
        $mail->addAddress($to, $name);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = '✅ Appointment Confirmation';
        $mail->Body    = "
            Hi <strong>$name</strong>,<br><br>
            Your appointment with <strong>$doctor</strong> has been booked.<br>
            <strong>Date:</strong> $date<br>
            <strong>Time:</strong> $time<br><br>
            ✅ Thank you for using our appointment system!
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Email Error: " . $mail->ErrorInfo);
        return false;
    }
}
