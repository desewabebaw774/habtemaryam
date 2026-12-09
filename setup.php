<?php
declare(strict_types=1);
require_once __DIR__.'/includes/bootstrap.php';
$count=(int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if($count>0){http_response_code(403);exit('Admin already exists. Delete setup.php and sign in at admin/login.php.');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf($_POST['csrf_token']??'')) $error='Invalid token. Refresh and retry.';
 else{
  $username=trim((string)($_POST['username']??''));$password=(string)($_POST['password']??'');
  if(!preg_match('/^[A-Za-z0-9_.-]{4,60}$/',$username)) $error='Username: 4–60 letters, numbers, dot, underscore or dash.';
  elseif(strlen($password)<12) $error='Password must contain at least 12 characters.';
  else{$st=db()->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$st->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);header('Location: admin/login.php?created=1');exit;}
 }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Portfolio Setup</title><link rel="stylesheet" href="admin/admin.css"></head><body class="admin-body"><main class="auth-card"><h1>Create administrator</h1><p>Choose a private username and strong password.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Username<input name="username" required minlength="4" maxlength="60"></label><label>Password (12+ characters)<input type="password" name="password" required minlength="12"></label><button class="admin-btn">Create account</button></form></main></body></html>
