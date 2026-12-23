<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';require_once BASE_PATH.'/app/core/Database.php';
$message='This verification link is invalid or has expired.';$token=(string)($_GET['token']??'');
if(preg_match('/^[a-f0-9]{64}$/',$token)){$pdo=Database::connection($config['database']);$pdo->beginTransaction();$q=$pdo->prepare('SELECT id,user_id FROM email_verification_tokens WHERE token_hash=:h AND expires_at>NOW() LIMIT 1 FOR UPDATE');$q->execute(['h'=>hash('sha256',$token)]);$row=$q->fetch();if($row){$pdo->prepare('UPDATE users SET email_verified_at=NOW() WHERE id=:id')->execute(['id'=>$row['user_id']]);$pdo->prepare('DELETE FROM email_verification_tokens WHERE user_id=:id')->execute(['id'=>$row['user_id']]);$message='Your email is verified. You can now sign in to Instabam.';}$pdo->commit();}
$title='Email verification';require BASE_PATH.'/views/auth/message.php';
