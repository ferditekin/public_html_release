<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Path to your Composer autoload.php file
require 'phpmailer/vendor/autoload.php'; 

//password: 'ushh qxkr dkgq mwea'

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                       // Set the Gmail SMTP server
    $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
    $mail->Username   = 'ferditekin@gmail.com';                 // Your Gmail address
    $mail->Password   = 'ushh qxkr dkgq mwea';                  // Your 16-character App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption
    $mail->Port       = 587;                                    // TCP port to connect to (use 465 for PHPMailer::ENCRYPTION_SMTPS)

    // Recipients
    $mail->setFrom('ferditekin@gmail.com', 'Ferdi Tekin');
    $mail->addAddress('ferditekin@gmail.com', 'Ferdi Tekin'); // Add a recipient

    // Content
    $mail->isHTML(true);                                        // Set email format to HTML
    $mail->Subject = 'Testing PHPMailer with Gmail';
    $mail->Body    = 'This is the HTML message body <b>in bold!</b>';
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent successfully.';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>