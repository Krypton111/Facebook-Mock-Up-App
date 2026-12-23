<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';
require_once BASE_PATH.'/app/core/Database.php';
require_once BASE_PATH.'/app/helpers/security.php';
if(current_user())redirect('../index.php');
$errors=[];$message='Enter the six-digit code we sent to your email address.';$email=trim((string)($_GET['email']??$_POST['email']??''));
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$email=trim((string)($_POST['email']??''));$otp=trim((string)($_POST['otp']??''));
 if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Enter the email address you used to register.';
 if(!preg_match('/^[0-9]{6}$/',$otp))$errors[]='Enter all six digits of your verification code.';
 if(!$errors){
  $pdo=Database::connection($config['database']);
  $q=$pdo->prepare('SELECT id FROM users WHERE email=:email AND email_verified_at IS NULL LIMIT 1');$q->execute(['email'=>$email]);$user=$q->fetch();
  if(!$user)$errors[]='No unverified account was found for that email address.';
  else{
   $q=$pdo->prepare('SELECT id FROM email_verification_tokens WHERE user_id=:uid AND token_hash=:hash AND expires_at>NOW() ORDER BY id DESC LIMIT 1');
   $q->execute(['uid'=>$user['id'],'hash'=>hash('sha256',$otp)]);$token=$q->fetch();
   if(!$token)$errors[]='That code is incorrect or has expired. Please register again or request a new code.';
   else{$pdo->beginTransaction();$pdo->prepare('UPDATE users SET email_verified_at=NOW() WHERE id=:id')->execute(['id'=>$user['id']]);$pdo->prepare('DELETE FROM email_verification_tokens WHERE user_id=:id')->execute(['id'=>$user['id']]);$pdo->commit();$title='Email verified';$message='Your email address is verified. Welcome to Instabam! You can now sign in.';require BASE_PATH.'/views/auth/message.php';exit;}
  }
 }
}
$title='Verify your email';require BASE_PATH.'/views/auth/verify.php';
