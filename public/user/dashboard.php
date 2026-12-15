<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('user'); $pdo=db();
$stmt=$pdo->prepare("SELECT COUNT(*) c FROM barang WHERE id_user=?"); $stmt->execute([$user['id_user']]); $barang=(int)$stmt->fetch()['c'];
$stmt=$pdo->prepare("SELECT COUNT(*) c FROM penawaran WHERE id_penawar=?"); $stmt->execute([$user['id_user']]); $penawaran=(int)$stmt->fetch()['c'];
$stmt=$pdo->prepare("SELECT COUNT(*) c FROM penawaran p JOIN barang b ON b.id_barang=p.id_barang_diminta WHERE b.id_user=? AND p.status='pending'"); $stmt->execute([$user['id_user']]); $masuk=(int)$stmt->fetch()['c'];
render_header('Dashboard User',$user); ?>
<div class="grid g3">
<div class="card"><div class="muted">Barang Saya</div><div class="stat"><?= $barang ?></div></div>
<div class="card"><div class="muted">Penawaran Saya</div><div class="stat"><?= $penawaran ?></div></div>
<div class="card"><div class="muted">Penawaran Masuk (Pending)</div><div class="stat"><?= $masuk ?></div></div>
</div>
<div class="card"><div class="actions"><a class="btn" href="<?= e(base_url('/user/barang_saya.php')) ?>">Posting Barang</a><a class="btn" href="<?= e(base_url('/user/jelajah.php')) ?>">Jelajah Barang</a></div></div>
<?php render_footer(); ?>
