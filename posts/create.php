<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';require_once BASE_PATH.'/app/core/Database.php';require_once BASE_PATH.'/app/helpers/security.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed.');}verify_csrf();$user=current_user();if(!$user)redirect('../auth/login.php');
$caption=trim((string)($_POST['caption']??''));if(mb_strlen($caption)>2200){http_response_code(422);exit('Caption is too long.');}
$file=$_FILES['post_image']??null;if(!$file||$file['error']!==UPLOAD_ERR_OK){http_response_code(422);exit('Choose an image to share.');}
if($file['size']>8*1024*1024){http_response_code(422);exit('Images must be 8 MB or smaller.');}
$finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($file['tmp_name']);$allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];if(!isset($allowed[$mime])||@getimagesize($file['tmp_name'])===false){http_response_code(422);exit('Use a valid JPG, PNG, WEBP, or GIF image.');}
$dir=BASE_PATH.'/public/uploads/posts';if(!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir)){http_response_code(500);exit('Upload folder could not be created.');}
$name=bin2hex(random_bytes(16)).'.'.$allowed[$mime];$target=$dir.'/'.$name;if(!move_uploaded_file($file['tmp_name'],$target)){http_response_code(500);exit('The image could not be saved.');}
try{$pdo=Database::connection($config['database']);$q=$pdo->prepare('INSERT INTO posts(user_id,caption,media_path,media_type) VALUES(:uid,:caption,:path,\'image\')');$q->execute(['uid'=>(int)$user['id'],'caption'=>$caption,'path'=>'public/uploads/posts/'.$name]);}catch(Throwable $e){@unlink($target);error_log('Instabam post creation failed: '.$e->getMessage());http_response_code(500);exit('Your post could not be published. Please try again.');}redirect('../feed.php?posted=1');