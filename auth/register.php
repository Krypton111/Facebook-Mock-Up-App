<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';
require_once BASE_PATH.'/app/core/Database.php';
require_once BASE_PATH.'/app/helpers/security.php';
require_once BASE_PATH.'/app/services/Mailer.php';
if(current_user())redirect('../dashboard.php');
$errors=[];$old=['username'=>'','display_name'=>'','email'=>''];$debugError='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 foreach($old as $key=>$_)$old[$key]=trim((string)($_POST[$key]??''));
 $password=(string)($_POST['password']??'');$confirm=(string)($_POST['password_confirmation']??'');
 if(!preg_match('/^[a-zA-Z0-9._]{3,30}$/',$old['username']))$errors[]='Username must be 3–30 characters and use letters, numbers, dots, or underscores.';
 if($old['display_name']===''||mb_strlen($old['display_name'])>80)$errors[]='Enter a display name (maximum 80 characters).';
 if(!filter_var($old['email'],FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid email address.';
 if(strlen($password)<8||!preg_match('/[A-Za-z]/',$password)||!preg_match('/[0-9]/',$password))$errors[]='Password must be at least 8 characters and include a letter and a number.';
 if($password!==$confirm)$errors[]='Password confirmation does not match.';
 if(!$errors){
  $pdo=null;
  try{
   $pdo=Database::connection($config['database']);
   // Check each field separately so users receive a clear, useful message.
   // The users table also has UNIQUE indexes, which protect against simultaneous registrations.
   $q=$pdo->prepare('SELECT id FROM users WHERE username=:username LIMIT 1');
   $q->execute(['username'=>$old['username']]);
   $usernameTaken=(bool)$q->fetch();
   $q=$pdo->prepare('SELECT id FROM users WHERE email=:email LIMIT 1');
   $q->execute(['email'=>$old['email']]);
   $emailTaken=(bool)$q->fetch();
   if($usernameTaken)$errors[]='That username is already taken. Please choose another one.';
   if($emailTaken)$errors[]='That email address is already registered. Please use another email or sign in.';
   if(!$usernameTaken&&!$emailTaken){
    $pdo->beginTransaction();
    $q=$pdo->prepare('INSERT INTO users(username,email,password_hash,display_name) VALUES(:u,:e,:p,:d)');
    $q->execute(['u'=>$old['username'],'e'=>$old['email'],'p'=>password_hash($password,PASSWORD_DEFAULT),'d'=>$old['display_name']]);
    $uid=(int)$pdo->lastInsertId();
    $otp=(string)random_int(100000,999999);
    $q=$pdo->prepare('INSERT INTO email_verification_tokens(user_id,token_hash,expires_at) VALUES(:u,:h,DATE_ADD(NOW(),INTERVAL 10 MINUTE))');
    $q->execute(['u'=>$uid,'h'=>hash('sha256',$otp)]);
    $pdo->commit();
    $safeName=e($old['display_name']);
    $html='<!doctype html><html><body style="margin:0;padding:0;background:#f3f1e9;font-family:Arial,Helvetica,sans-serif;color:#292b25"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f3f1e9;padding:42px 14px"><tr><td align="center"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background:#fffefa;border:1px solid #e6e1d5"><tr><td style="padding:30px 38px 22px;border-bottom:1px solid #e9e5da"><div style="font-family:Georgia,serif;font-size:31px;letter-spacing:-1.5px;color:#30352a">instabam<span style="color:#a68c55">.</span></div><div style="margin-top:8px;font-size:10px;letter-spacing:3px;text-transform:uppercase;color:#8a897d">A place for your moments</div></td></tr><tr><td style="padding:38px"><div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#7b8068;font-weight:bold">Welcome to Instabam</div><h1 style="margin:13px 0 14px;font-family:Georgia,serif;font-weight:normal;font-size:32px;line-height:1.2;color:#292b25">One little step, then you’re in.</h1><p style="margin:0 0 25px;color:#68695f;font-size:15px;line-height:1.8">Hello '.$safeName.',<br>We’re delighted you’re here. Enter this one-time passcode in Instabam to verify your email address.</p><div style="padding:25px 18px;text-align:center;background:#f6f5ef;border:1px solid #e5e1d5"><div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#858477">Your verification code</div><div style="margin-top:12px;font-family:Georgia,serif;font-size:39px;letter-spacing:9px;font-weight:bold;color:#414936">'.$otp.'</div></div><p style="margin:23px 0 0;color:#77776c;font-size:13px;line-height:1.7">This code expires in <strong style="color:#414936">10 minutes</strong>. For your security, never share it with anyone. If you didn’t create an Instabam account, you can safely ignore this email.</p></td></tr><tr><td style="padding:20px 38px;border-top:1px solid #e9e5da;color:#99978b;font-size:11px;line-height:1.6">Made for the moments worth keeping.<br>© '.date('Y').' Instabam</td></tr></table></td></tr></table></body></html>';
    try{
     Mailer::send($config['mail'],$old['email'],$old['display_name'],'Your Instabam verification code: '.$otp,$html,'Hello '.$old['display_name'].', your Instabam verification code is '.$otp.'. It expires in 10 minutes.');
     redirect('verify.php?email='.urlencode($old['email']));
    }catch(Throwable $mailError){error_log('Instabam verification email failed: '.$mailError->getMessage());redirect('registered.php?mail=unavailable');}
   }
  }catch(PDOException $ex){
   if($pdo instanceof PDO&&$pdo->inTransaction())$pdo->rollBack();
   error_log('Instabam registration error: '.$ex->getMessage());
   if((string)$ex->getCode()==='23000'){
    $detail=strtolower($ex->getMessage());
    if(str_contains($detail,'username'))$errors[]='That username is already taken. Please choose another one.';
    elseif(str_contains($detail,'email'))$errors[]='That email address is already registered. Please use another email or sign in.';
    else $errors[]='Those account details are already in use. Please check your username and email.';
   }else{
    if(!empty($config['app']['debug']))$debugError=$ex->getMessage();
    $errors[]='Registration could not be completed. Please try again.';
   }
  }
 }
}
$title='Create account';require BASE_PATH.'/views/auth/register.php';
