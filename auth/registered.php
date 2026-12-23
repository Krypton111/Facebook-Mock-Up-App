<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';$title='Check your inbox';$message=isset($_GET['mail'])?'Your account was created, but the verification email could not be sent. Check your SMTP settings before trying again.':'Your account has been created. Check your inbox for the verification link before signing in.';require BASE_PATH.'/views/auth/message.php';
