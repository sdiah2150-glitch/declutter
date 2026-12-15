<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('admin'); $pdo=db();
if(is_post()){csrf_verify(); $id=(int)$_POST['id_user']; $aksi=$_POST['aksi']??''; try{
  $pdo->prepare("SET @app_user=?")->execute([$user['username']]);
  if($aksi==='verifikasi') $pdo->prepare("UPDATE users SET status_verifikasi='terverifikasi' WHERE id_user=? AND role='user'")->execute([$id]);
  elseif($aksi==='blokir') $pdo->prepare("UPDATE users SET status_akun='blokir' WHERE id_user=? AND role='user'")->execute([$id]);
  elseif($aksi==='aktifkan') $pdo->prepare("UPDATE users SET status_akun='aktif' WHERE id_user=? AND role='user'")->execute([$id]);
  $pdo->prepare("INSERT INTO audit_log(nama_tabel,aksi,id_record,data_lama,data_baru,dilakukan_oleh) VALUES('users','UPDATE',?,NULL,?,?)")
      ->execute([$id,'aksi='.$aksi,$user['username']]);
  flash('success','Status user diperbarui.');
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/admin/users.php');}
$rows=$pdo->query("SELECT id_user,username,nama_lengkap,nim,role,status_akun,status_verifikasi,created_at FROM users ORDER BY role, id_user DESC")->fetchAll();
render_header('Kelola Pengguna',$user); ?>
<div class="card table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>NIM</th><th>Role</th><th>Akun</th><th>Verifikasi</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr>
<td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['username']) ?></td><td><?= e($r['nim']) ?></td><td><?= e($r['role']) ?></td><td><?= e($r['status_akun']) ?></td><td><?= e($r['status_verifikasi']) ?></td>
<td class="actions"><?php if($r['role']==='user'): ?>
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id_user" value="<?= $r['id_user'] ?>"><input type="hidden" name="aksi" value="verifikasi"><button class="btn btn-sm">Verifikasi</button></form>
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id_user" value="<?= $r['id_user'] ?>"><input type="hidden" name="aksi" value="blokir"><button class="btn btn-sm btn-red">Blokir</button></form>
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id_user" value="<?= $r['id_user'] ?>"><input type="hidden" name="aksi" value="aktifkan"><button class="btn btn-sm btn-gray">Aktifkan</button></form>
<?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php render_footer(); ?>
