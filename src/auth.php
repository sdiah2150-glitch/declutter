<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/config/database.php';
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): array { $u=current_user(); if(!$u){ flash('error','Silakan login.'); redirect('/index.php'); } return $u; }
function require_role(string ...$roles): array { $u=require_login(); if(!in_array($u['role']??'', $roles, true)){ http_response_code(403); exit('403 Akses ditolak'); } if(($u['status_akun']??'')==='blokir'){ session_destroy(); session_start(); flash('error','Akun diblokir.'); redirect('/index.php'); } return $u; }
function login_user(string $username, string $password): bool {
  $s=db()->prepare('SELECT id_user,username,password_hash,nama_lengkap,role,status_akun FROM users WHERE username=? LIMIT 1');
  $s->execute([$username]); $u=$s->fetch();
  if(!$u || !password_verify($password,$u['password_hash'])) return false;
  if($u['status_akun']==='blokir') return false;
  session_regenerate_id(true);
  $_SESSION['user']=['id_user'=>(int)$u['id_user'],'username'=>$u['username'],'nama_lengkap'=>$u['nama_lengkap'],'role'=>$u['role'],'status_akun'=>$u['status_akun']];
  return true;
}
function logout_user(): void { $_SESSION=[]; session_destroy(); }
function role_home(string $role): string { return $role==='admin' ? '/admin/dashboard.php' : '/user/dashboard.php'; }
