<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';
require_once BASE_PATH.'/app/core/Database.php';
require_once BASE_PATH.'/app/helpers/security.php';
require_once BASE_PATH.'/app/services/Mailer.php';
if(current_user())redirect('../index.php');
$errors=[];$old=['username'=>'','display_name'=>'','email'=>''];$debugError='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();foreach($old as $key=>$_)$old[$key]=trim((string)($_POST[$key]??''));$password=(string)($_POST['password']??'');$confirm=(string)($_POST['password_confirmation']??'');
 if(!preg_match('/^[a-zA-Z0-9._]{3,30}$/',$old['username']))$errors[]='Username must be 3–30 characters and use letters, numbers, dots, or underscores.';
 if($old['display_name']===''||mb_strlen($old['display_name'])>80)$errors[]='Enter a display name (maximum 80 characters).';
 if(!filter_var($old['email'],FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid email address.';
 if(strlen($password)<8||!preg_match('/[A-Za-z]/',$password)||!preg_match('/[0-9]/',$password))$errors[]='Password must be at least 8 characters and include a letter and a number.';
 if($password!==$confirm)$errors[]='Password confirmation does not match.';
 if(!$errors){
  $pdo=null;
  try{$pdo=Database::connection($config['database']);$q=$pdo->prepare('SELECT id FROM users WHERE username=:username OR email=:email LIMIT 1');$q->execute(['username'=>$old['username'],'email'=>$old['email']]);
   if($q->fetch())$errors[]='That username or email is already registered.';
   else{$pdo->beginTransaction();$q=$pdo->prepare('INSERT INTO users(username,email,password_hash,display_name) VALUES(:u,:e,:p,:d)');$q->execute(['u'=>$old['username'],'e'=>$old['email'],'p'=>password_hash($password,PASSWORD_DEFAULT),'d'=>$old['display_name']]);$uid=(int)$pdo->lastInsertId();$token=bin2hex(random_bytes(32));$q=$pdo->prepare('INSERT INTO email_verification_tokens(user_id,token_hash,expires_at) VALUES(:u,:h,DATE_ADD(NOW(),INTERVAL 24 HOUR))');$q->execute(['u'=>$uid,'h'=>hash('sha256',$token)]);$pdo->commit();
    $url=rtrim((string)$config['app']['base_url'],'/').'/auth/verify.php?token='.urlencode($token);
    try{Mailer::send($config['mail'],$old['email'],$old['display_name'],'Verify your Instabam email','<p>Welcome to Instabam, '.e($old['display_name']).'!</p><p><a href="'.e($url).'">Verify your email address</a>. This link expires in 24 hours.</p>','Welcome to Instabam! Verify your email: '.$url);redirect('registered.php');}
    catch(Throwable $mailError){error_log('Instabam verification email failed: '.$mailError->getMessage());redirect('registered.php?mail=unavailable');}
   }
  }catch(PDOException $ex){if($pdo instanceof PDO&&$pdo->inTransaction())$pdo->rollBack();error_log('Instabam registration error: '.$ex->getMessage());if(!empty($config['app']['debug']))$debugError=$ex->getMessage();$errors[]='Registration could not be completed. Please try again.';}
 }
}
$title='Create account';require BASE_PATH.'/views/auth/register.php';
