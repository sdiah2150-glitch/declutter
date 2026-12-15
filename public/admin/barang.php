<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('admin'); $pdo=db();
if(is_post()){csrf_verify(); $id=(int)$_POST['id_barang']; $aksi=$_POST['aksi']??''; try{
  $pdo->prepare("SET @app_user=?")->execute([$user['username']]);
  $status = $aksi==='sembunyikan' ? 'disembunyikan' : 'tersedia';
  $pdo->prepare("UPDATE barang SET status=? WHERE id_barang=?")->execute([$status,$id]);
  flash('success','Status barang diperbarui.');
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/admin/barang.php');}
$rows=$pdo->query("SELECT b.*,u.nama_lengkap,k.nama_kategori FROM barang b JOIN users u ON u.id_user=b.id_user JOIN kategori k ON k.id_kategori=b.id_kategori ORDER BY b.id_barang DESC")->fetchAll();
render_header('Moderasi Barang',$user); ?>
<div class="card table-wrap"><table><thead><tr><th>Foto</th><th>Barang</th><th>Pemilik</th><th>Kategori</th><th>Harga</th><th>Estimasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr>
<td><img src="<?= e(foto_url($r['foto'])) ?>" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #e5e7eb;background:#f3f4f6"></td>
<td><?= e($r['nama_barang']) ?><div class="muted"><?= e($r['deskripsi']) ?></div></td><td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['nama_kategori']) ?></td>
<td>Rp <?= e(number_format((float)$r['harga'],0,',','.')) ?></td><td>Rp <?= e(number_format((float)$r['estimasi_nilai'],0,',','.')) ?></td><td><?= e($r['status']) ?></td>
<td class="actions">
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id_barang" value="<?= $r['id_barang'] ?>"><input type="hidden" name="aksi" value="sembunyikan"><button class="btn btn-sm btn-red">Sembunyikan</button></form>
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id_barang" value="<?= $r['id_barang'] ?>"><input type="hidden" name="aksi" value="tampilkan"><button class="btn btn-sm btn-gray">Tampilkan</button></form>
</td></tr><?php endforeach; ?></tbody></table></div><?php render_footer(); ?>
