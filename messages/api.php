<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';
require_once BASE_PATH.'/app/core/Database.php';
header('Content-Type: application/json; charset=utf-8');
$user=current_user(); if(!$user){http_response_code(401);echo json_encode(['error'=>'Please sign in again.']);exit;}
$pdo=Database::connection($config['database']);$me=(int)$user['id'];
if($_SERVER['REQUEST_METHOD']==='GET'){
 $cid=(int)($_GET['conversation_id']??0);$after=(int)($_GET['after']??0);
 $check=$pdo->prepare("SELECT 1 FROM conversation_members WHERE conversation_id=:c AND user_id=:me");$check->execute(['c'=>$cid,'me'=>$me]);if(!$check->fetchColumn()){http_response_code(403);echo json_encode(['error'=>'Conversation not found.']);exit;}
 $q=$pdo->prepare("SELECT m.id,m.sender_id,m.body,m.created_at,u.display_name FROM messages m JOIN users u ON u.id=m.sender_id WHERE m.conversation_id=:c AND m.id>:after ORDER BY m.id ASC LIMIT 100");$q->execute(['c'=>$cid,'after'=>$after]);$rows=$q->fetchAll();
 $read=$pdo->prepare("UPDATE conversation_members SET last_read_at=NOW() WHERE conversation_id=:c AND user_id=:me");$read->execute(['c'=>$cid,'me'=>$me]);
 echo json_encode(['messages'=>$rows]);exit;
}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['error'=>'Method not allowed.']);exit;}
verify_csrf();$body=trim((string)($_POST['body']??''));$cid=(int)($_POST['conversation_id']??0);$recipient=(int)($_POST['recipient_id']??0);
if($body===''||mb_strlen($body)>3000){http_response_code(422);echo json_encode(['error'=>'Messages must contain 1 to 3000 characters.']);exit;}
if($cid>0){$check=$pdo->prepare("SELECT COUNT(*) FROM conversation_members WHERE conversation_id=:c AND user_id IN (:me,:other)");$check->execute(['c'=>$cid,'me'=>$me,'other'=>$recipient]);if((int)$check->fetchColumn()!==2){http_response_code(403);echo json_encode(['error'=>'You cannot send to this conversation.']);exit;}}
else{
 if($recipient<1||$recipient===$me){http_response_code(422);echo json_encode(['error'=>'Choose a valid recipient.']);exit;}
 $check=$pdo->prepare("SELECT id FROM users WHERE id=:id");$check->execute(['id'=>$recipient]);if(!$check->fetchColumn()){http_response_code(404);echo json_encode(['error'=>'Recipient not found.']);exit;}
 $pdo->beginTransaction();
 try{$find=$pdo->prepare("SELECT c.id FROM conversations c JOIN conversation_members a ON a.conversation_id=c.id AND a.user_id=:me JOIN conversation_members b ON b.conversation_id=c.id AND b.user_id=:other WHERE (SELECT COUNT(*) FROM conversation_members x WHERE x.conversation_id=c.id)=2 ORDER BY c.id DESC LIMIT 1");$find->execute(['me'=>$me,'other'=>$recipient]);$cid=(int)($find->fetchColumn()?:0);
 if(!$cid){$pdo->exec("INSERT INTO conversations () VALUES ()");$cid=(int)$pdo->lastInsertId();$member=$pdo->prepare("INSERT INTO conversation_members (conversation_id,user_id) VALUES (:c,:u)");$member->execute(['c'=>$cid,'u'=>$me]);$member->execute(['c'=>$cid,'u'=>$recipient]);}
 $pdo->commit();}catch(Throwable $e){$pdo->rollBack();http_response_code(500);echo json_encode(['error'=>'Could not start the conversation.']);exit;}
}
$insert=$pdo->prepare("INSERT INTO messages (conversation_id,sender_id,body) VALUES (:c,:me,:body)");$insert->execute(['c'=>$cid,'me'=>$me,'body'=>$body]);$id=(int)$pdo->lastInsertId();
$update=$pdo->prepare("UPDATE conversations SET updated_at=NOW() WHERE id=:c");$update->execute(['c'=>$cid]);
$notify=$pdo->prepare("INSERT INTO notifications (recipient_id,actor_id,type,entity_id) SELECT user_id,:me,'message',:cid FROM conversation_members WHERE conversation_id=:cid2 AND user_id<>:me2");$notify->execute(['me'=>$me,'cid'=>$cid,'cid2'=>$cid,'me2'=>$me]);
echo json_encode(['conversation_id'=>$cid,'message'=>['id'=>$id,'sender_id'=>$me,'body'=>$body,'created_at'=>date('Y-m-d H:i:s'),'display_name'=>(string)$user['display_name']]]);
