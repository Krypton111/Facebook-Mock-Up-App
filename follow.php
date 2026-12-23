<?php
declare(strict_types=1);
require_once __DIR__.'/app/bootstrap.php';
require_once BASE_PATH.'/app/core/Database.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed.');}
$user=current_user();if(!$user)redirect('auth/login.php');verify_csrf();
$me=(int)$user['id'];$target=(int)($_POST['user_id']??0);$action=(string)($_POST['action']??'toggle');
if($target<1||$me===$target)redirect('feed.php');
$pdo=Database::connection($config['database']);
$q=$pdo->prepare("SELECT username,is_private FROM users WHERE id=:id");$q->execute(['id'=>$target]);$person=$q->fetch();if(!$person)redirect('feed.php');
$back='profile.php?u='.rawurlencode($person['username']);
if($action==='accept'||$action==='decline'){
  $owner=$pdo->prepare("SELECT is_private FROM users WHERE id=:id");$owner->execute(['id'=>$me]);
  $request=$pdo->prepare("SELECT 1 FROM follow_requests WHERE requester_id=:requester AND target_id=:target");
  $request->execute(['requester'=>$target,'target'=>$me]);
  if(!$request->fetchColumn())redirect($back);
  if($action==='accept'){
    $pdo->beginTransaction();
    $pdo->prepare("INSERT IGNORE INTO follows(follower_id,followed_id) VALUES(:requester,:target)")->execute(['requester'=>$target,'target'=>$me]);
    $pdo->prepare("DELETE FROM follow_requests WHERE requester_id=:requester AND target_id=:target")->execute(['requester'=>$target,'target'=>$me]);
    $pdo->commit();
  }else{$pdo->prepare("DELETE FROM follow_requests WHERE requester_id=:requester AND target_id=:target")->execute(['requester'=>$target,'target'=>$me]);}
  redirect('profile.php');
}
$check=$pdo->prepare("SELECT 1 FROM follows WHERE follower_id=:me AND followed_id=:them");$check->execute(['me'=>$me,'them'=>$target]);
if($check->fetchColumn()){
  $pdo->prepare("DELETE FROM follows WHERE follower_id=:me AND followed_id=:them")->execute(['me'=>$me,'them'=>$target]);
}else{
  if((int)$person['is_private']){
    $pending=$pdo->prepare("SELECT 1 FROM follow_requests WHERE requester_id=:me AND target_id=:them");$pending->execute(['me'=>$me,'them'=>$target]);
    if($pending->fetchColumn()){$pdo->prepare("DELETE FROM follow_requests WHERE requester_id=:me AND target_id=:them")->execute(['me'=>$me,'them'=>$target]);redirect($back);}

    $pdo->prepare("INSERT IGNORE INTO follow_requests(requester_id,target_id) VALUES(:me,:them)")->execute(['me'=>$me,'them'=>$target]);
  }else{
    $pdo->prepare("INSERT IGNORE INTO follows(follower_id,followed_id) VALUES(:me,:them)")->execute(['me'=>$me,'them'=>$target]);
  }
}
redirect($back);
