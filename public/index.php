<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/auth.php';
if(current_user()) redirect(role_home(current_user()['role']));
$err=null;
if(is_post()){ csrf_verify(); $u=trim((string)($_POST['username']??'')); $p=(string)($_POST['password']??'');
  if($u===''||$p==='') $err='Username dan password wajib diisi.';
  elseif(login_user($u,$p)) redirect(role_home($_SESSION['user']['role']));
  else $err='Login gagal / akun diblokir.'; }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - Declutter</title><link rel="stylesheet" href="<?= e(base_url('/assets/css/style.css')) ?>"></head>
<body><div class="login-wrap"><div class="login-card">
<h2 style="margin:0;color:#2f7a5f">Declutter</h2><p class="muted">Barter barang, tambah uang, atau beli.</p>
<?php if($m=flash('error')):?><div class="alert err"><?= e($m) ?></div><?php endif; ?>
<?php if($m=flash('success')):?><div class="alert ok"><?= e($m) ?></div><?php endif; ?>
<?php if($err):?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<div class="form-group"><label>Username</label><input name="username" required></div>
<div class="form-group"><label>Password</label><input type="password" name="password" required></div>
<button class="btn" style="width:100%" type="submit">Login</button></form>
<p class="muted" style="margin-top:14px">Demo: <code>admin/password123</code> (admin), <code>budi/password123</code> (user)</p>
</div></div></body></html>
