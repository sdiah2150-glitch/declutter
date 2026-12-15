<?php
declare(strict_types=1);
require_once __DIR__ . '/config/env.php';
if(session_status()!==PHP_SESSION_ACTIVE) session_start();
function e(?string $v): string { return htmlspecialchars($v??'', ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function base_url(string $path=''): string { $b=rtrim(env('APP_BASE_URL','/declutter/public'),'/'); $path='/'.ltrim($path,'/'); return $b.($path==='/'?'':$path); }
function redirect(string $path): never { header('Location: '.base_url($path)); exit; }
function flash(string $k, ?string $m=null): ?string { if($m!==null){$_SESSION['flash'][$k]=$m; return null;} $v=$_SESSION['flash'][$k]??null; unset($_SESSION['flash'][$k]); return is_string($v)?$v:null; }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function csrf_verify(): void { $t=$_POST['csrf']??''; $s=$_SESSION['csrf']??''; if(!is_string($t)||!is_string($s)||$t===''||!hash_equals($s,$t)){ http_response_code(403); exit('CSRF tidak valid'); } }
function is_post(): bool { return ($_SERVER['REQUEST_METHOD']??'GET')==='POST'; }
function uploads_dir(): string { return dirname(__DIR__) . '/public/uploads'; }
function upload_foto(string $field, ?string $old=null): ?string {
  $f = $_FILES[$field] ?? null;
  if(!$f || !is_array($f) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return $old;
  if(($f['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) throw new RuntimeException('Upload foto gagal.');
  if(($f['size'] ?? 0) > 2 * 1024 * 1024) throw new RuntimeException('Ukuran foto maksimal 2MB.');
  $tmp = (string)$f['tmp_name'];
  $info = @getimagesize($tmp);
  $mime = $info['mime'] ?? '';
  $ext = match($mime){ 'image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp', default=>null };
  if($ext===null) throw new RuntimeException('Format foto harus JPG, PNG, atau WebP.');
  if(!is_dir(uploads_dir())) mkdir(uploads_dir(), 0777, true);
  $name = 'barang_' . bin2hex(random_bytes(6)) . '_' . time() . '.' . $ext;
  if(!move_uploaded_file($tmp, uploads_dir() . '/' . $name)) throw new RuntimeException('Gagal menyimpan foto.');
  if($old){
    $oldPath = uploads_dir() . '/' . basename($old);
    if(is_file($oldPath)) @unlink($oldPath);
  }
  return $name;
}
function delete_foto(?string $name): void {
  if(!$name) return;
  $p = uploads_dir() . '/' . basename($name);
  if(is_file($p)) @unlink($p);
}
function foto_url(?string $name): string {
  if(!$name) return base_url('/assets/no-image.svg');
  return base_url('/uploads/' . rawurlencode($name));
}
