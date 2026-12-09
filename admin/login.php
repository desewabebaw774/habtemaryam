<?php
declare(strict_types=1);require_once __DIR__.'/../includes/bootstrap.php';
if(!empty($_SESSION['admin_id'])){header('Location: index.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf($_POST['csrf_token']??''))$error='Invalid form token.';
 else{$u=trim((string)($_POST['username']??''));$p=(string)($_POST['password']??'');$st=db()->prepare('SELECT id,username,password_hash FROM admins WHERE username=? LIMIT 1');$st->execute([$u]);$a=$st->fetch();
 if($a&&password_verify($p,$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=(int)$a['id'];$_SESSION['admin_username']=$a['username'];header('Location: index.php');exit;}usleep(350000);$error='Incorrect username or password.';}
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="admin.css"></head><body class="admin-body"><main class="auth-card"><h1>Portfolio Admin</h1><p>Sign in to manage projects and messages.</p><?php if(isset($_GET['created'])):?><div class="alert success">Admin account created. Sign in.</div><?php endif;?><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="admin-btn">Sign in</button></form><p><a class="admin-link" href="../index.php">← View portfolio</a></p></main></body></html>
