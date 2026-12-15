<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('user'); $pdo=db();
$rows=$pdo->prepare("SELECT t.*,bd.nama_barang barang_diminta,u.nama_lengkap penawar,dp.nama_lokasi FROM transaksi t JOIN penawaran p ON p.id_penawaran=t.id_penawaran JOIN barang bd ON bd.id_barang=p.id_barang_diminta JOIN users u ON u.id_user=p.id_penawar LEFT JOIN drop_point dp ON dp.id_drop_point=t.id_drop_point WHERE p.id_penawar=? OR bd.id_user=? ORDER BY t.id_transaksi DESC");
$rows->execute([$user['id_user'],$user['id_user']]); $rows=$rows->fetchAll();
render_header('Riwayat Transaksi',$user); ?>
<div class="card table-wrap"><table><thead><tr><th>ID</th><th>Tanggal</th><th>Barang</th><th>Penawar</th><th>Drop Point</th><th>Total Uang</th><th>Status</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= $r['id_transaksi'] ?></td><td><?= e($r['tanggal']) ?></td><td><?= e($r['barang_diminta']) ?></td><td><?= e($r['penawar']) ?></td><td><?= e($r['nama_lokasi']??'-') ?></td><td>Rp <?= e(number_format((float)$r['total_uang'],0,',','.')) ?></td><td><?= e($r['status']) ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7" class="muted">Belum ada transaksi.</td></tr><?php endif; ?></tbody></table></div><?php render_footer(); ?>
