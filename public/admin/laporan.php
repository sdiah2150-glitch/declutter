<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('admin'); $pdo=db();
if(is_post()){csrf_verify(); $id=(int)$_POST['id_laporan']; try{
  $pdo->prepare("UPDATE laporan_sengketa SET status=?, keputusan=? WHERE id_laporan=?")->execute([$_POST['status'], trim($_POST['keputusan']), $id]);
  $pdo->prepare("INSERT INTO audit_log(nama_tabel,aksi,id_record,data_lama,data_baru,dilakukan_oleh) VALUES('laporan_sengketa','UPDATE',?,NULL,?,?)")
      ->execute([$id,'status='.$_POST['status'].'; keputusan='.$_POST['keputusan'],$user['username']]);
  flash('success','Laporan diperbarui.');
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/admin/laporan.php');}
$rows=$pdo->query("SELECT l.*,u.nama_lengkap pelapor,b.nama_barang FROM laporan_sengketa l JOIN users u ON u.id_user=l.id_pelapor LEFT JOIN barang b ON b.id_barang=l.id_barang ORDER BY l.id_laporan DESC")->fetchAll();
render_header('Laporan & Sengketa',$user); ?>
<?php foreach($rows as $r): ?><div class="card">
  <strong>#<?= $r['id_laporan'] ?> - <?= e($r['pelapor']) ?></strong> <span class="badge"><?= e($r['status']) ?></span>
  <div class="muted">Barang: <?= e($r['nama_barang'] ?? '-') ?> | Transaksi: <?= e((string)($r['id_transaksi'] ?? '-')) ?></div>
  <p><?= e($r['alasan']) ?></p>
  <form method="post" class="form-grid"><?= csrf_field() ?><input type="hidden" name="id_laporan" value="<?= $r['id_laporan'] ?>">
    <div class="form-group"><label>Status</label><select name="status"><?php foreach(['baru','diproses','selesai'] as $s):?><option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach;?></select></div>
    <div class="form-group"><label>Keputusan/Tindakan</label><input name="keputusan" value="<?= e($r['keputusan']??'') ?>" placeholder="Peringatan / hapus barang / blokir akun..."></div>
    <div><button class="btn">Simpan Keputusan</button></div>
  </form>
</div><?php endforeach; if(!$rows): ?><div class="card muted">Belum ada laporan.</div><?php endif; ?>
<?php render_footer(); ?>
