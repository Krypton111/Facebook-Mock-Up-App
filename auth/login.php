<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';require_once BASE_PATH.'/app/core/Database.php';require_once BASE_PATH.'/app/helpers/security.php';
if(current_user())redirect('../dashboard.php');$error='';$email='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password==='')$error='Enter your email and password.';
 else try{$pdo=Database::connection($config['database']);$q=$pdo->prepare('SELECT id,username,email,password_hash,display_name,email_verified_at FROM users WHERE email=:email LIMIT 1');$q->execute(['email'=>$email]);$user=$q->fetch();
  if(!$user||!password_verify($password,$user['password_hash']))$error='The email or password is incorrect.';
  elseif(!$user['email_verified_at'])$error='Please verify your email before signing in.';
  else{session_regenerate_id(true);unset($user['password_hash']);$_SESSION['user']=$user;redirect('../feed.php');}
 }catch(PDOException $ex){error_log('Instabam login error: '.$ex->getMessage());$error='Sign-in is temporarily unavailable. Please try again.';}
}
$title='Sign in';require BASE_PATH.'/views/auth/login.php';
