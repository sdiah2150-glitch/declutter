<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
function render_header(string $title, ?array $user=null): void { $user=$user??current_user(); $role=$user['role']??''; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> - Declutter</title>
<link rel="stylesheet" href="<?= e(base_url('/assets/css/style.css')) ?>"></head><body>
<div class="app"><aside class="sidebar">
  <div class="brand"><div class="brand-title">Declutter</div><div class="brand-sub">Barter & Decluttering</div></div>
  <?php if($user): ?><div class="user-box"><div><?= e($user['nama_lengkap']) ?></div><small><?= e(strtoupper($role)) ?></small></div>
  <nav class="nav">
    <?php if($role==='admin'): ?>
      <a href="<?= e(base_url('/admin/dashboard.php')) ?>">Dashboard</a>
      <a href="<?= e(base_url('/admin/users.php')) ?>">Kelola Pengguna</a>
      <a href="<?= e(base_url('/admin/barang.php')) ?>">Moderasi Barang</a>
      <a href="<?= e(base_url('/admin/kategori.php')) ?>">Kategori</a>
      <a href="<?= e(base_url('/admin/faktor.php')) ?>">Faktor Nilai</a>
      <a href="<?= e(base_url('/admin/drop_point.php')) ?>">Drop Point</a>
      <a href="<?= e(base_url('/admin/laporan.php')) ?>">Laporan/Sengketa</a>
      <a href="<?= e(base_url('/admin/monitoring.php')) ?>">Monitoring</a>
      <a href="<?= e(base_url('/admin/audit_log.php')) ?>">Audit Log</a>
    <?php else: ?>
      <a href="<?= e(base_url('/user/dashboard.php')) ?>">Dashboard</a>
      <a href="<?= e(base_url('/user/barang_saya.php')) ?>">Barang Saya</a>
      <a href="<?= e(base_url('/user/jelajah.php')) ?>">Jelajah Barang</a>
      <a href="<?= e(base_url('/user/penawaran.php')) ?>">Penawaran Saya</a>
      <a href="<?= e(base_url('/user/transaksi.php')) ?>">Transaksi</a>
      <a href="<?= e(base_url('/user/laporan.php')) ?>">Lapor/Sengketa</a>
    <?php endif; ?>
    <a class="logout" href="<?= e(base_url('/logout.php')) ?>">Logout</a>
  </nav><?php endif; ?>
</aside><main class="main"><div class="topbar"><h1><?= e($title) ?></h1></div><div class="content">
<?php foreach(['success'=>'ok','error'=>'err','info'=>'info'] as $k=>$c): if($m=flash($k)): ?><div class="alert <?= $c ?>"><?= e($m) ?></div><?php endif; endforeach; }
function render_footer(): void { echo '</div></main></div></body></html>'; }
