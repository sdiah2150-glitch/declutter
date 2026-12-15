<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('admin'); $pdo=db();
$st=$pdo->query('SELECT * FROM v_statistik_platform')->fetch();
$lap=(int)$pdo->query("SELECT COUNT(*) c FROM laporan_sengketa WHERE status<>'selesai'")->fetch()['c'];
render_header('Dashboard Admin',$user); ?>
<div class="grid g4">
<div class="card"><div class="muted">Total User</div><div class="stat"><?= e((string)$st['total_user']) ?></div></div>
<div class="card"><div class="muted">Total Barang</div><div class="stat"><?= e((string)$st['total_barang']) ?></div></div>
<div class="card"><div class="muted">Transaksi</div><div class="stat"><?= e((string)$st['total_transaksi']) ?></div></div>
<div class="card"><div class="muted">Laporan Aktif</div><div class="stat"><?= $lap ?></div></div>
</div>
<div class="card"><p class="muted">Admin mengelola platform, bukan bertransaksi.</p></div>
<?php render_footer(); ?>
