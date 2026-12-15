<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('user'); $pdo=db();
$drop=$pdo->query("SELECT id_drop_point,nama_lokasi FROM drop_point WHERE status='aktif'")->fetchAll();
if(is_post()){csrf_verify(); try{
  $pdo->prepare("SET @app_user=?")->execute([$user['username']]);
  $stmt=$pdo->prepare("CALL sp_proses_penawaran(?,?,?)");
  $stmt->execute([(int)$_POST['id_penawaran'], $_POST['keputusan'], !empty($_POST['id_drop_point'])?(int)$_POST['id_drop_point']:null]);
  while($stmt->nextRowset()){} $stmt->closeCursor();
  flash('success','Penawaran diproses.');
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/user/penawaran.php');}
$masuk=$pdo->prepare("SELECT p.*,bd.nama_barang barang_diminta,bt.nama_barang barang_ditawarkan,u.nama_lengkap penawar FROM penawaran p JOIN barang bd ON bd.id_barang=p.id_barang_diminta LEFT JOIN barang bt ON bt.id_barang=p.id_barang_ditawarkan JOIN users u ON u.id_user=p.id_penawar WHERE bd.id_user=? ORDER BY p.id_penawaran DESC");
$masuk->execute([$user['id_user']]); $masuk=$masuk->fetchAll();
$keluar=$pdo->prepare("SELECT p.*,bd.nama_barang barang_diminta,bt.nama_barang barang_ditawarkan FROM penawaran p JOIN barang bd ON bd.id_barang=p.id_barang_diminta LEFT JOIN barang bt ON bt.id_barang=p.id_barang_ditawarkan WHERE p.id_penawar=? ORDER BY p.id_penawaran DESC");
$keluar->execute([$user['id_user']]); $keluar=$keluar->fetchAll();
render_header('Penawaran',$user); ?>
<div class="card"><h3>Penawaran Masuk</h3><div class="table-wrap"><table><thead><tr><th>Barang Diminta</th><th>Penawar</th><th>Tipe</th><th>Barang Ditawarkan</th><th>Tambah Uang</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($masuk as $r): ?><tr><td><?= e($r['barang_diminta']) ?></td><td><?= e($r['penawar']) ?></td><td><?= e($r['tipe']) ?></td><td><?= e($r['barang_ditawarkan']??'-') ?></td><td>Rp <?= e(number_format((float)$r['nilai_tambah_uang'],0,',','.')) ?></td><td><?= e($r['status']) ?></td>
<td><?php if($r['status']==='pending'): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="id_penawaran" value="<?= $r['id_penawaran'] ?>"><select name="id_drop_point"><?php foreach($drop as $d):?><option value="<?= $d['id_drop_point'] ?>"><?= e($d['nama_lokasi']) ?></option><?php endforeach;?></select><div class="actions" style="margin-top:6px"><button class="btn btn-sm" name="keputusan" value="terima">Terima</button><button class="btn btn-sm btn-red" name="keputusan" value="tolak">Tolak</button></div></form><?php else: ?>-<?php endif; ?></td></tr><?php endforeach; if(!$masuk):?><tr><td colspan="7" class="muted">Tidak ada.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="card"><h3>Penawaran Saya (Keluar)</h3><div class="table-wrap"><table><thead><tr><th>Barang Diminta</th><th>Tipe</th><th>Barang Ditawarkan</th><th>Tambah Uang</th><th>Status</th></tr></thead><tbody>
<?php foreach($keluar as $r): ?><tr><td><?= e($r['barang_diminta']) ?></td><td><?= e($r['tipe']) ?></td><td><?= e($r['barang_ditawarkan']??'-') ?></td><td>Rp <?= e(number_format((float)$r['nilai_tambah_uang'],0,',','.')) ?></td><td><?= e($r['status']) ?></td></tr><?php endforeach; if(!$keluar):?><tr><td colspan="5" class="muted">Belum ada.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
