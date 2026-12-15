<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('admin'); $pdo=db(); $edit=null;
if(is_post()){csrf_verify(); $a=$_POST['action']??''; try{
 if($a==='create') $pdo->prepare('INSERT INTO drop_point(nama_lokasi,alamat,jam_operasional,status) VALUES(?,?,?,?)')->execute([trim($_POST['nama_lokasi']),trim($_POST['alamat']),trim($_POST['jam_operasional']),$_POST['status']]);
 elseif($a==='update') $pdo->prepare('UPDATE drop_point SET nama_lokasi=?,alamat=?,jam_operasional=?,status=? WHERE id_drop_point=?')->execute([trim($_POST['nama_lokasi']),trim($_POST['alamat']),trim($_POST['jam_operasional']),$_POST['status'],(int)$_POST['id_drop_point']]);
 elseif($a==='delete') $pdo->prepare('DELETE FROM drop_point WHERE id_drop_point=?')->execute([(int)$_POST['id_drop_point']]);
 flash('success','Berhasil.');
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/admin/drop_point.php');}
if(isset($_GET['edit'])){$s=$pdo->prepare('SELECT * FROM drop_point WHERE id_drop_point=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$rows=$pdo->query('SELECT * FROM drop_point ORDER BY id_drop_point DESC')->fetchAll();
render_header('Kelola Drop Point',$user); ?>
<div class="card"><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $edit?'update':'create' ?>"><?php if($edit):?><input type="hidden" name="id_drop_point" value="<?= $edit['id_drop_point'] ?>"><?php endif; ?>
<div class="form-grid">
<div class="form-group"><label>Nama Lokasi</label><input name="nama_lokasi" required value="<?= e($edit['nama_lokasi']??'') ?>"></div>
<div class="form-group"><label>Jam Operasional</label><input name="jam_operasional" required value="<?= e($edit['jam_operasional']??'') ?>"></div>
<div class="form-group"><label>Alamat</label><input name="alamat" required value="<?= e($edit['alamat']??'') ?>"></div>
<div class="form-group"><label>Status</label><select name="status"><?php foreach(['aktif','nonaktif'] as $s):?><option value="<?= $s ?>" <?= ($edit&&$edit['status']===$s)?'selected':'' ?>><?= $s ?></option><?php endforeach;?></select></div>
</div><button class="btn">Simpan</button></form></div>
<div class="card table-wrap"><table><thead><tr><th>Lokasi</th><th>Alamat</th><th>Jam</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['nama_lokasi']) ?></td><td><?= e($r['alamat']) ?></td><td><?= e($r['jam_operasional']) ?></td><td><?= e($r['status']) ?></td><td class="actions"><a class="btn btn-sm" href="<?= e(base_url('/admin/drop_point.php?edit='.$r['id_drop_point'])) ?>">Edit</a><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id_drop_point" value="<?= $r['id_drop_point'] ?>"><button class="btn btn-sm btn-red">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php render_footer(); ?>
