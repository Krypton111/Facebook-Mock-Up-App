<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';require_once BASE_PATH.'/app/core/Database.php';require_once BASE_PATH.'/app/helpers/security.php';
function reply(array $data,int $status=200): never { if(str_contains($_SERVER['HTTP_ACCEPT']??'','application/json')){http_response_code($status);header('Content-Type: application/json; charset=utf-8');echo json_encode($data);exit;} redirect('../feed.php'); }
if($_SERVER['REQUEST_METHOD']!=='POST'){reply(['ok'=>false,'message'=>'Method not allowed.'],405);}verify_csrf();$user=current_user();if(!$user)reply(['ok'=>false,'message'=>'Please sign in again.'],401);
$id=filter_input(INPUT_POST,'post_id',FILTER_VALIDATE_INT);if(!$id)reply(['ok'=>false,'message'=>'Invalid post.'],400);
$pdo=Database::connection($config['database']);$q=$pdo->prepare('SELECT id FROM posts WHERE id=:id');$q->execute(['id'=>$id]);if(!$q->fetch())reply(['ok'=>false,'message'=>'Post not found.'],404);
$q=$pdo->prepare('SELECT 1 FROM saved_posts WHERE user_id=:u AND post_id=:p');$q->execute(['u'=>(int)$user['id'],'p'=>$id]);$saved=(bool)$q->fetchColumn();
if($saved){$pdo->prepare('DELETE FROM saved_posts WHERE user_id=:u AND post_id=:p')->execute(['u'=>(int)$user['id'],'p'=>$id]);$saved=false;}else{$pdo->prepare('INSERT IGNORE INTO saved_posts(user_id,post_id) VALUES(:u,:p)')->execute(['u'=>(int)$user['id'],'p'=>$id]);$saved=true;}
reply(['ok'=>true,'saved'=>$saved]);
