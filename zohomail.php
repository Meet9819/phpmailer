<?php
// Import PHPMailer classes into the global namespace (new PHPMailer versions require namespaces)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require_once 'PHPMailer-master/PHPMailer-master/src/Exception.php';
require_once 'PHPMailer-master/PHPMailer-master/src/PHPMailer.php';
require_once 'PHPMailer-master/PHPMailer-master/src/SMTP.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$mail = new PHPMailer(true); // Pass 'true' to enable exceptions

$mail->SMTPDebug = 2; // Set debug level
$mail->Debugoutput = function ($str, $level) { echo nl2br($str); }; // Updated for PHP 8+

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.zoho.com'; // Your SMTP host
    $mail->SMTPAuth = true; // Enable SMTP authentication
    $mail->Username = 'order.support@smileybeauty.in'; // SMTP username
    $mail->Password = '47224XBfGWyu'; // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Encryption (use constant for new version)
    $mail->Port = 465; // Port number for SSL

    // Set sender email and name
    $mail->setFrom('order.support@smileybeauty.in', 'BPM Tech Solutions');
    // Add recipient
    $mail->addAddress('meetshahmca@gmail.com', 'Customer Name');

    // Email content
    $mail->isHTML(true); // Set email format to HTML
    $mail->Subject = 'Test Subject';
    $mail->Body    = '<h1>This is HTML email body</h1>';
    $mail->AltBody = 'This is plain text email body';

    // Send mail
    if ($mail->send()) {
        echo 'Message has been sent successfully!';
    }
} catch (Exception $e) {
    // Catch exceptions for better error messages
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>