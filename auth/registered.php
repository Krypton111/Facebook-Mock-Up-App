<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';
$title='Check your inbox';
$message=isset($_GET['mail'])?'Your account was created, but the verification email could not be sent. Please check your SMTP settings and try again.':'Your account has been created. Enter the six-digit code sent to your email to finish verification.';
require BASE_PATH.'/views/auth/message.php';
