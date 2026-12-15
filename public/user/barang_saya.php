<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('user'); $pdo=db(); $edit=null;
$kategori=$pdo->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetchAll();
$kondisi=$pdo->query('SELECT * FROM faktor_kondisi ORDER BY bobot DESC')->fetchAll();
$usia=$pdo->query('SELECT * FROM faktor_usia ORDER BY bobot DESC')->fetchAll();
function hitung_estimasi(PDO $pdo,$harga,$id_kondisi,$id_usia): float { $bk=(float)$pdo->query("SELECT bobot FROM faktor_kondisi WHERE id_kondisi=".(int)$id_kondisi)->fetchColumn(); $bu=(float)$pdo->query("SELECT bobot FROM faktor_usia WHERE id_usia=".(int)$id_usia)->fetchColumn(); return round(((float)$harga)*$bk*$bu,2); }
if(is_post()){csrf_verify(); $a=$_POST['action']??''; try{
  $pdo->prepare("SET @app_user=?")->execute([$user['username']]);
  if($a==='create'){
    $harga=(float)$_POST['harga']; $estimasi=hitung_estimasi($pdo,$harga,$_POST['id_kondisi'],$_POST['id_usia']);
    $foto=upload_foto('foto');
    $pdo->prepare('INSERT INTO barang(id_user,id_kategori,id_kondisi,id_usia,nama_barang,deskripsi,foto,harga,estimasi_nilai,status) VALUES(?,?,?,?,?,?,?,?,?,\'tersedia\')')
      ->execute([$user['id_user'],(int)$_POST['id_kategori'],(int)$_POST['id_kondisi'],(int)$_POST['id_usia'],trim($_POST['nama_barang']),trim($_POST['deskripsi']),$foto,$harga,$estimasi]);
    flash('success','Barang ditambahkan.');
  } elseif($a==='update'){
    $id=(int)$_POST['id_barang'];
    $old=$pdo->prepare('SELECT foto FROM barang WHERE id_barang=? AND id_user=?'); $old->execute([$id,$user['id_user']]); $oldFoto=$old->fetchColumn() ?: null;
    $harga=(float)$_POST['harga']; $estimasi=hitung_estimasi($pdo,$harga,$_POST['id_kondisi'],$_POST['id_usia']);
    $foto=upload_foto('foto', $oldFoto);
    $pdo->prepare('UPDATE barang SET id_kategori=?,id_kondisi=?,id_usia=?,nama_barang=?,deskripsi=?,foto=?,harga=?,estimasi_nilai=? WHERE id_barang=? AND id_user=?')
      ->execute([(int)$_POST['id_kategori'],(int)$_POST['id_kondisi'],(int)$_POST['id_usia'],trim($_POST['nama_barang']),trim($_POST['deskripsi']),$foto,$harga,$estimasi,$id,$user['id_user']]);
    flash('success','Barang diperbarui.');
  } elseif($a==='delete'){
    $id=(int)$_POST['id_barang'];
    $old=$pdo->prepare('SELECT foto FROM barang WHERE id_barang=? AND id_user=?'); $old->execute([$id,$user['id_user']]); $oldFoto=$old->fetchColumn() ?: null;
    $pdo->prepare('DELETE FROM barang WHERE id_barang=? AND id_user=?')->execute([$id,$user['id_user']]);
    delete_foto($oldFoto);
    flash('success','Barang dihapus.');
  }
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/user/barang_saya.php');}
if(isset($_GET['edit'])){$s=$pdo->prepare('SELECT * FROM barang WHERE id_barang=? AND id_user=?');$s->execute([(int)$_GET['edit'],$user['id_user']]);$edit=$s->fetch();}
$rows=$pdo->prepare('SELECT b.*,k.nama_kategori,fc.nama_kondisi,fu.nama_usia FROM barang b JOIN kategori k ON k.id_kategori=b.id_kategori JOIN faktor_kondisi fc ON fc.id_kondisi=b.id_kondisi JOIN faktor_usia fu ON fu.id_usia=b.id_usia WHERE b.id_user=? ORDER BY b.id_barang DESC'); $rows->execute([$user['id_user']]); $rows=$rows->fetchAll();
render_header('Barang Saya',$user); ?>
<div class="card"><h3 style="margin-top:0"><?= $edit?'Edit':'Posting' ?> Barang</h3>
<form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $edit?'update':'create' ?>"><?php if($edit):?><input type="hidden" name="id_barang" value="<?= $edit['id_barang'] ?>"><?php endif; ?>
<div class="form-grid">
<div class="form-group"><label>Nama Barang</label><input name="nama_barang" required value="<?= e($edit['nama_barang']??'') ?>"></div>
<div class="form-group"><label>Kategori</label><select name="id_kategori"><?php foreach($kategori as $k):?><option value="<?= $k['id_kategori'] ?>" <?= ($edit&&$edit['id_kategori']==$k['id_kategori'])?'selected':'' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Kondisi</label><select name="id_kondisi"><?php foreach($kondisi as $k):?><option value="<?= $k['id_kondisi'] ?>" <?= ($edit&&$edit['id_kondisi']==$k['id_kondisi'])?'selected':'' ?>><?= e($k['nama_kondisi']) ?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Usia</label><select name="id_usia"><?php foreach($usia as $u):?><option value="<?= $u['id_usia'] ?>" <?= ($edit&&$edit['id_usia']==$u['id_usia'])?'selected':'' ?>><?= e($u['nama_usia']) ?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Harga (Rp)</label><input type="number" step="0.01" name="harga" required value="<?= e((string)($edit['harga']??0)) ?>"></div>
<div class="form-group"><label>Foto Barang (JPG/PNG/WebP, maks 2MB)</label><input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
<?php if(!empty($edit['foto'])): ?><div style="margin-top:8px"><img src="<?= e(foto_url($edit['foto'])) ?>" alt="foto" style="width:90px;height:90px;object-fit:cover;border-radius:8px;border:1px solid #e5e7eb"></div><?php endif; ?></div>
</div>
<div class="form-group"><label>Deskripsi</label><textarea name="deskripsi"><?= e($edit['deskripsi']??'') ?></textarea></div>
<p class="muted">Estimasi nilai dihitung otomatis: harga x bobot kondisi x bobot usia.</p>
<button class="btn">Simpan</button> <?php if($edit): ?><a class="btn btn-gray" href="<?= e(base_url('/user/barang_saya.php')) ?>">Batal</a><?php endif; ?>
</form></div>

<div class="card"><h3 style="margin-top:0">Daftar Barang Saya</h3>
<div class="table-wrap"><table><thead><tr><th>Foto</th><th>Barang</th><th>Kategori</th><th>Kondisi/Usia</th><th>Harga</th><th>Estimasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr>
<td><img src="<?= e(foto_url($r['foto'])) ?>" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:8px;border:1px solid #e5e7eb;background:#f3f4f6"></td>
<td><strong><?= e($r['nama_barang']) ?></strong><div class="muted"><?= e($r['deskripsi']) ?></div></td>
<td><?= e($r['nama_kategori']) ?></td><td><?= e($r['nama_kondisi'].' / '.$r['nama_usia']) ?></td>
<td>Rp <?= e(number_format((float)$r['harga'],0,',','.')) ?></td><td>Rp <?= e(number_format((float)$r['estimasi_nilai'],0,',','.')) ?></td>
<td><span class="badge"><?= e($r['status']) ?></span></td>
<td class="actions"><a class="btn btn-sm" href="<?= e(base_url('/user/barang_saya.php?edit='.$r['id_barang'])) ?>">Edit</a>
<form method="post" style="display:inline" onsubmit="return confirm('Hapus barang ini?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id_barang" value="<?= $r['id_barang'] ?>"><button class="btn btn-sm btn-red">Hapus</button></form></td>
</tr><?php endforeach; if(!$rows): ?><tr><td colspan="8" class="muted">Belum ada barang.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
