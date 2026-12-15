<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('admin'); $pdo=db();
$st=$pdo->query('SELECT * FROM v_statistik_platform')->fetch();
$trans=$pdo->query('SELECT * FROM v_riwayat_transaksi ORDER BY id_transaksi DESC LIMIT 50')->fetchAll();
render_header('Monitoring Platform',$user); ?>
<div class="grid g4">
<div class="card"><div class="muted">Total User</div><div class="stat"><?= e((string)$st['total_user']) ?></div></div>
<div class="card"><div class="muted">Total Barang</div><div class="stat"><?= e((string)$st['total_barang']) ?></div></div>
<div class="card"><div class="muted">Transaksi Selesai</div><div class="stat"><?= e((string)$st['transaksi_selesai']) ?></div></div>
<div class="card"><div class="muted">Total Nilai Uang</div><div class="stat" style="font-size:20px">Rp <?= e(number_format((float)$st['total_nilai_uang'],0,',','.')) ?></div></div>
</div>
<div class="card"><h3>Riwayat Transaksi (sumber VIEW)</h3><div class="table-wrap"><table><thead><tr><th>ID</th><th>Tanggal</th><th>Barang</th><th>Penawar</th><th>Tipe</th><th>Total Uang</th><th>Status</th><th>Drop Point</th></tr></thead><tbody>
<?php foreach($trans as $r): ?><tr><td><?= $r['id_transaksi'] ?></td><td><?= e($r['tanggal']) ?></td><td><?= e($r['barang_diminta']) ?></td><td><?= e($r['penawar']) ?></td><td><?= e($r['tipe']) ?></td><td>Rp <?= e(number_format((float)$r['total_uang'],0,',','.')) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['drop_point']??'-') ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php render_footer(); ?>
