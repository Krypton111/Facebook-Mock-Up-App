<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';
require_once BASE_PATH.'/app/core/Database.php';
require_once BASE_PATH.'/app/helpers/security.php';
require_once BASE_PATH.'/app/services/Mailer.php';
$errors=[];$email=trim((string)($_POST['email']??$_GET['email']??''));$sent=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid email address.';
 if(!$errors){
  $pdo=Database::connection($config['database']);
  $q=$pdo->prepare('SELECT id,display_name FROM users WHERE email=:email AND email_verified_at IS NULL LIMIT 1');$q->execute(['email'=>$email]);$user=$q->fetch();
  if(!$user){$errors[]='No unverified account was found for that email address.';}
  else{
   $otp=(string)random_int(100000,999999);
   $pdo->beginTransaction();
   $pdo->prepare('DELETE FROM email_verification_tokens WHERE user_id=:id')->execute(['id'=>$user['id']]);
   $q=$pdo->prepare('INSERT INTO email_verification_tokens(user_id,token_hash,expires_at) VALUES(:id,:hash,DATE_ADD(NOW(),INTERVAL 10 MINUTE))');
   $q->execute(['id'=>$user['id'],'hash'=>hash('sha256',$otp)]);$pdo->commit();
   $name=e((string)$user['display_name']);
   $html='<!doctype html><html><body style="margin:0;padding:0;background:#f3f1e9;font-family:Arial,Helvetica,sans-serif;color:#292b25"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f3f1e9;padding:42px 14px"><tr><td align="center"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background:#fffefa;border:1px solid #e6e1d5"><tr><td style="padding:30px 38px 22px;border-bottom:1px solid #e9e5da"><div style="font-family:Georgia,serif;font-size:31px;letter-spacing:-1.5px;color:#30352a">instabam<span style="color:#a68c55">.</span></div><div style="margin-top:8px;font-size:10px;letter-spacing:3px;text-transform:uppercase;color:#8a897d">A place for your moments</div></td></tr><tr><td style="padding:38px"><div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#7b8068;font-weight:bold">Your Instabam code</div><h1 style="margin:13px 0 14px;font-family:Georgia,serif;font-weight:normal;font-size:32px;line-height:1.2;color:#292b25">Let’s get you verified.</h1><p style="margin:0 0 25px;color:#68695f;font-size:15px;line-height:1.8">Hello '.$name.', here is your new one-time passcode.</p><div style="padding:25px 18px;text-align:center;background:#f6f5ef;border:1px solid #e5e1d5"><div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#858477">Your verification code</div><div style="margin-top:12px;font-family:Georgia,serif;font-size:39px;letter-spacing:9px;font-weight:bold;color:#414936">'.$otp.'</div></div><p style="margin:23px 0 0;color:#77776c;font-size:13px;line-height:1.7">This code expires in <strong style="color:#414936">10 minutes</strong>. Never share it with anyone. If you did not request this code, you can ignore this email.</p></td></tr><tr><td style="padding:20px 38px;border-top:1px solid #e9e5da;color:#99978b;font-size:11px;line-height:1.6">Made for the moments worth keeping.<br>© '.date('Y').' Instabam</td></tr></table></td></tr></table></body></html>';
   try{Mailer::send($config['mail'],$email,(string)$user['display_name'],'Your new Instabam verification code: '.$otp,$html,'Your Instabam verification code is '.$otp.'. It expires in 10 minutes.');redirect('verify.php?email='.urlencode($email));}
   catch(Throwable $ex){error_log('Instabam OTP resend failed: '.$ex->getMessage());$errors[]='We could not send the email. Please check the SMTP configuration and try again.';}
  }
 }
}
$title='Resend verification code';require BASE_PATH.'/views/auth/resend-verification.php';
