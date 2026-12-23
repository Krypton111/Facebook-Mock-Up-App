<?php
declare(strict_types=1);
function csrf_token(): string { if(empty($_SESSION['_csrf']))$_SESSION['_csrf']=bin2hex(random_bytes(32)); return $_SESSION['_csrf']; }
function verify_csrf(): void { $v=$_POST['_csrf']??''; if(!is_string($v)||!hash_equals(csrf_token(),$v)){http_response_code(419);exit('Your session expired. Please go back and try again.');} }
function redirect(string $path): never { header('Location: '.$path); exit; }
function current_user(): ?array { return $_SESSION['user']??null; }
