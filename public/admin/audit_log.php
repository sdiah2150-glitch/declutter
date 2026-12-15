<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('admin'); $pdo=db();
$rows=$pdo->query('SELECT * FROM audit_log ORDER BY waktu DESC, id_log DESC LIMIT 100')->fetchAll();
render_header('Audit Log',$user); ?>
<div class="card table-wrap"><table><thead><tr><th>Waktu</th><th>Tabel</th><th>Aksi</th><th>ID</th><th>Data Lama</th><th>Data Baru</th><th>Oleh</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['waktu']) ?></td><td><?= e($r['nama_tabel']) ?></td><td><?= e($r['aksi']) ?></td><td><?= e((string)$r['id_record']) ?></td><td><?= e($r['data_lama']) ?></td><td><?= e($r['data_baru']) ?></td><td><?= e($r['dilakukan_oleh']) ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7" class="muted">Belum ada log.</td></tr><?php endif; ?></tbody></table></div>
<?php render_footer(); ?>
