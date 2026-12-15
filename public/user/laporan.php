<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('user'); $pdo=db();
$barang=$pdo->query("SELECT id_barang,nama_barang FROM barang ORDER BY nama_barang")->fetchAll();
if(is_post()){csrf_verify(); try{
  $pdo->prepare("INSERT INTO laporan_sengketa(id_pelapor,id_barang,id_transaksi,alasan,status) VALUES(?,?,?,?, 'baru')")
    ->execute([$user['id_user'], $_POST['id_barang']?:null, $_POST['id_transaksi']?:null, trim($_POST['alasan'])]);
  flash('success','Laporan dikirim ke admin.');
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/user/laporan.php');}
$rows=$pdo->prepare("SELECT * FROM laporan_sengketa WHERE id_pelapor=? ORDER BY id_laporan DESC"); $rows->execute([$user['id_user']]); $rows=$rows->fetchAll();
render_header('Lapor / Sengketa',$user); ?>
<div class="card"><h3>Kirim Laporan</h3><form method="post"><?= csrf_field() ?>
<div class="form-grid">
<div class="form-group"><label>Barang Terkait (opsional)</label><select name="id_barang"><option value="">-- pilih --</option><?php foreach($barang as $b):?><option value="<?= $b['id_barang'] ?>"><?= e($b['nama_barang']) ?></option><?php endforeach;?></select></div>
<div class="form-group"><label>ID Transaksi (opsional)</label><input type="number" name="id_transaksi"></div>
</div>
<div class="form-group"><label>Alasan</label><textarea name="alasan" required></textarea></div>
<button class="btn">Kirim Laporan</button></form></div>
<div class="card"><h3>Riwayat Laporan Saya</h3><div class="table-wrap"><table><thead><tr><th>ID</th><th>Alasan</th><th>Status</th><th>Keputusan</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= $r['id_laporan'] ?></td><td><?= e($r['alasan']) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['keputusan']??'-') ?></td></tr><?php endforeach; if(!$rows):?><tr><td colspan="4" class="muted">Belum ada laporan.</td></tr><?php endif;?></tbody></table></div></div>
<?php render_footer(); ?>
