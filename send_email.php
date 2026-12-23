
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer and configuration
require 'vendor/autoload.php';
require 'config.php';

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

// Get form data
$recipient = trim($_POST['recipient'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate input
if (
    !filter_var($recipient, FILTER_VALIDATE_EMAIL) ||
    empty($subject) ||
    empty($message)
) {
    exit("Please provide valid email details.");
}

// Create PHPMailer instance
$mail = new PHPMailer(true);

try {

    // SMTP Configuration
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = SMTP_PORT;

    // Sender and recipient
    $mail->setFrom(SMTP_USERNAME, 'PHPMailer Project');
    $mail->addAddress($recipient);

    // Email content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = nl2br(htmlspecialchars($message));
    $mail->AltBody = $message;

    // Send email
    $mail->send();

    echo "<h2>Email sent successfully!</h2>";
    echo "<p>Your email has been sent to: "
        . htmlspecialchars($recipient) . "</p>";
    echo '<a href="index.php">Send another email</a>';

} catch (Exception $e) {

    echo "<h2>Email could not be sent.</h2>";
    echo "<p>Please check your SMTP configuration.</p>";

    // Show technical error during local development
    echo "<pre>" . htmlspecialchars($mail->ErrorInfo) . "</pre>";

    echo '<a href="index.php">Go back</a>';
}
?>
