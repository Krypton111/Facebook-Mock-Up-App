<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    public static function send(array $settings, string $to, string $name, string $subject, string $html, string $plain): void
    {
        require_once BASE_PATH . '/vendor/autoload.php';

        foreach (['host', 'port', 'username', 'password', 'from_email', 'from_name'] as $key) {
            if (!isset($settings[$key]) || trim((string) $settings[$key]) === '') {
                throw new RuntimeException('Missing SMTP setting: ' . $key);
            }
        }

        if (!filter_var((string) $settings['from_email'], FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('The SMTP from_email setting is not a valid email address.');
        }

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = trim((string) $settings['host']);
        $mail->SMTPAuth = true;
        $mail->Username = trim((string) $settings['username']);
        // Google App Passwords are sometimes copied with spaces; remove them.
        $mail->Password = preg_replace('/\s+/', '', (string) $settings['password']);
        $mail->Port = (int) $settings['port'];
        $mail->Timeout = 20;
        $mail->SMTPKeepAlive = false;
        $mail->CharSet = PHPMailer::CHARSET_UTF8;

        $encryption = strtolower(trim((string) ($settings['encryption'] ?? '')));
        if ($encryption === '') {
            $encryption = $mail->Port === 465 ? 'ssl' : 'tls';
        }

        if ($encryption === 'ssl' || $encryption === 'smtps') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($encryption === 'tls' || $encryption === 'starttls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            throw new RuntimeException('SMTP encryption must be set to ssl or tls.');
        }

        // Keep detailed SMTP diagnostics in the Apache/PHP error log, never in the page.
        $mail->SMTPDebug = (int) ($settings['debug'] ?? 0);
        $mail->Debugoutput = static function (string $message, int $level): void {
            error_log('Instabam SMTP [' . $level . ']: ' . trim($message));
        };

        $mail->setFrom(trim((string) $settings['from_email']), (string) $settings['from_name']);
        $mail->addAddress($to, $name);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $html;
        $mail->AltBody = $plain;
        $mail->send();
    }
}
