<?php
declare(strict_types=1);
require_once __DIR__.'/app/bootstrap.php';
require_once BASE_PATH.'/app/core/Database.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed.');}
$user=current_user();if(!$user)redirect('auth/login.php');verify_csrf();
$target=(int)($_POST['user_id']??0);if($target<1||(int)$user['id']===$target)redirect('feed.php');
$pdo=Database::connection($config['database']);$q=$pdo->prepare("SELECT username,is_private FROM users WHERE id=:id");$q->execute(['id'=>$target]);$person=$q->fetch();if(!$person)redirect('feed.php');
$check=$pdo->prepare("SELECT 1 FROM follows WHERE follower_id=:me AND followed_id=:them");$check->execute(['me'=>$user['id'],'them'=>$target]);
if($check->fetchColumn()){$del=$pdo->prepare("DELETE FROM follows WHERE follower_id=:me AND followed_id=:them");$del->execute(['me'=>$user['id'],'them'=>$target]);}
elseif(!(int)$person['is_private']){$add=$pdo->prepare("INSERT IGNORE INTO follows(follower_id,followed_id) VALUES(:me,:them)");$add->execute(['me'=>$user['id'],'them'=>$target]);}
redirect('profile.php?u='.rawurlencode($person['username']));
