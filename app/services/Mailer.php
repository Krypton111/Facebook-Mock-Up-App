<?php
declare(strict_types=1);
use PHPMailer\PHPMailer\PHPMailer;
final class Mailer {
 public static function send(array $s,string $to,string $name,string $subject,string $html,string $plain): void {
  require_once BASE_PATH.'/vendor/autoload.php';$m=new PHPMailer(true);$m->isSMTP();$m->Host=(string)$s['host'];$m->SMTPAuth=true;$m->Username=(string)$s['username'];$m->Password=(string)$s['password'];$m->SMTPSecure=PHPMailer::ENCRYPTION_SMTPS;$m->Port=(int)$s['port'];$m->CharSet='UTF-8';$m->setFrom((string)$s['from_email'],(string)$s['from_name']);$m->addAddress($to,$name);$m->isHTML(true);$m->Subject=$subject;$m->Body=$html;$m->AltBody=$plain;$m->send();
 }
}
