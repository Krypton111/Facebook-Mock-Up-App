<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';require_once BASE_PATH.'/app/core/Database.php';require_once BASE_PATH.'/app/helpers/security.php';
function reply(array $data,int $status=200): never { if(str_contains($_SERVER['HTTP_ACCEPT']??'','application/json')){http_response_code($status);header('Content-Type: application/json; charset=utf-8');echo json_encode($data);exit;} redirect('../feed.php'); }
if($_SERVER['REQUEST_METHOD']!=='POST'){reply(['ok'=>false,'message'=>'Method not allowed.'],405);}verify_csrf();$user=current_user();if(!$user)reply(['ok'=>false,'message'=>'Please sign in again.'],401);
$id=filter_input(INPUT_POST,'post_id',FILTER_VALIDATE_INT);$body=trim((string)($_POST['body']??''));if(!$id||$body===''||mb_strlen($body)>2200)reply(['ok'=>false,'message'=>'Enter a valid comment (up to 2,200 characters).'],422);
$pdo=Database::connection($config['database']);$q=$pdo->prepare('SELECT id FROM posts WHERE id=:id');$q->execute(['id'=>$id]);if(!$q->fetch())reply(['ok'=>false,'message'=>'Post not found.'],404);
$q=$pdo->prepare('INSERT INTO comments(post_id,user_id,body) VALUES(:p,:u,:b)');$q->execute(['p'=>$id,'u'=>(int)$user['id'],'b'=>$body]);
$q=$pdo->prepare('SELECT COUNT(*) FROM comments WHERE post_id=:p');$q->execute(['p'=>$id]);reply(['ok'=>true,'body'=>$body,'username'=>(string)$user['username'],'count'=>(int)$q->fetchColumn()]);
