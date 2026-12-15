<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('admin'); $pdo=db();
if(is_post()){csrf_verify(); $t=$_POST['tabel']; $a=$_POST['action']??''; try{
 if($t==='kondisi'){
  if($a==='create') $pdo->prepare('INSERT INTO faktor_kondisi(nama_kondisi,bobot) VALUES(?,?)')->execute([trim($_POST['nama']),$_POST['bobot']]);
  if($a==='delete') $pdo->prepare('DELETE FROM faktor_kondisi WHERE id_kondisi=?')->execute([(int)$_POST['id']]);
 } else {
  if($a==='create') $pdo->prepare('INSERT INTO faktor_usia(nama_usia,bobot) VALUES(?,?)')->execute([trim($_POST['nama']),$_POST['bobot']]);
  if($a==='delete') $pdo->prepare('DELETE FROM faktor_usia WHERE id_usia=?')->execute([(int)$_POST['id']]);
 }
 flash('success','Berhasil.');
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/admin/faktor.php');}
$k=$pdo->query('SELECT * FROM faktor_kondisi ORDER BY bobot DESC')->fetchAll();
$u=$pdo->query('SELECT * FROM faktor_usia ORDER BY bobot DESC')->fetchAll();
render_header('Faktor Estimasi Nilai',$user); ?>
<div class="grid" style="grid-template-columns:1fr 1fr;gap:16px">
<div class="card"><h3>Faktor Kondisi</h3>
<form method="post" class="form-grid"><?= csrf_field() ?><input type="hidden" name="tabel" value="kondisi"><input type="hidden" name="action" value="create">
<div class="form-group"><label>Nama</label><input name="nama" required></div><div class="form-group"><label>Bobot</label><input name="bobot" type="number" step="0.01" required></div>
<div><button class="btn">Tambah</button></div></form>
<div class="table-wrap"><table><thead><tr><th>Nama</th><th>Bobot</th><th></th></tr></thead><tbody><?php foreach($k as $r): ?><tr><td><?= e($r['nama_kondisi']) ?></td><td><?= e($r['bobot']) ?></td><td><form method="post"><?= csrf_field() ?><input type="hidden" name="tabel" value="kondisi"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id_kondisi'] ?>"><button class="btn btn-sm btn-red">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
<div class="card"><h3>Faktor Usia</h3>
<form method="post" class="form-grid"><?= csrf_field() ?><input type="hidden" name="tabel" value="usia"><input type="hidden" name="action" value="create">
<div class="form-group"><label>Nama</label><input name="nama" required></div><div class="form-group"><label>Bobot</label><input name="bobot" type="number" step="0.01" required></div>
<div><button class="btn">Tambah</button></div></form>
<div class="table-wrap"><table><thead><tr><th>Nama</th><th>Bobot</th><th></th></tr></thead><tbody><?php foreach($u as $r): ?><tr><td><?= e($r['nama_usia']) ?></td><td><?= e($r['bobot']) ?></td><td><form method="post"><?= csrf_field() ?><input type="hidden" name="tabel" value="usia"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id_usia'] ?>"><button class="btn btn-sm btn-red">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
</div><?php render_footer(); ?>
