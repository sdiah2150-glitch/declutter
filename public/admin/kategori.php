<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('admin'); $pdo=db(); $edit=null;
if(is_post()){csrf_verify(); $a=$_POST['action']??''; try{
 if($a==='create') $pdo->prepare('INSERT INTO kategori(nama_kategori) VALUES(?)')->execute([trim($_POST['nama_kategori'])]);
 elseif($a==='update') $pdo->prepare('UPDATE kategori SET nama_kategori=? WHERE id_kategori=?')->execute([trim($_POST['nama_kategori']),(int)$_POST['id_kategori']]);
 elseif($a==='delete') $pdo->prepare('DELETE FROM kategori WHERE id_kategori=?')->execute([(int)$_POST['id_kategori']]);
 flash('success','Berhasil.');
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/admin/kategori.php');}
if(isset($_GET['edit'])){$s=$pdo->prepare('SELECT * FROM kategori WHERE id_kategori=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$rows=$pdo->query('SELECT * FROM kategori ORDER BY id_kategori DESC')->fetchAll();
render_header('Kategori Barang',$user); ?>
<div class="card"><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $edit?'update':'create' ?>"><?php if($edit):?><input type="hidden" name="id_kategori" value="<?= $edit['id_kategori'] ?>"><?php endif; ?>
<div class="form-group"><label>Nama Kategori</label><input name="nama_kategori" required value="<?= e($edit['nama_kategori']??'') ?>"></div><button class="btn">Simpan</button></form></div>
<div class="card table-wrap"><table><thead><tr><th>ID</th><th>Nama</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= $r['id_kategori'] ?></td><td><?= e($r['nama_kategori']) ?></td><td class="actions"><a class="btn btn-sm" href="<?= e(base_url('/admin/kategori.php?edit='.$r['id_kategori'])) ?>">Edit</a><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id_kategori" value="<?= $r['id_kategori'] ?>"><button class="btn btn-sm btn-red">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php render_footer(); ?>
