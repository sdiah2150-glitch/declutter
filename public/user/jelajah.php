<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/layout.php';
$user=require_role('user'); $pdo=db();
$barangSaya=$pdo->prepare("SELECT id_barang,nama_barang FROM barang WHERE id_user=? AND status='tersedia' ORDER BY nama_barang"); $barangSaya->execute([$user['id_user']]); $barangSaya=$barangSaya->fetchAll();
if(is_post()){csrf_verify(); try{
  $pdo->prepare("SET @app_user=?")->execute([$user['username']]);
  $tipe=$_POST['tipe']; $ditawarkan = !empty($_POST['id_barang_ditawarkan']) ? (int)$_POST['id_barang_ditawarkan'] : null;
  $nilai = (float)($_POST['nilai_tambah_uang']??0);
  if($tipe==='barter'){ $nilai=0; }
  if($tipe==='beli'){ $ditawarkan=null; }
  $stmt=$pdo->prepare("CALL sp_buat_penawaran(?,?,?,?,?,?)");
  $stmt->execute([(int)$_POST['id_barang_diminta'],$ditawarkan,$user['id_user'],$tipe,$nilai,trim($_POST['catatan']??'')]);
  while($stmt->nextRowset()){} $stmt->closeCursor();
  flash('success','Penawaran berhasil dibuat.');
}catch(Throwable $e){flash('error',$e->getMessage());} redirect('/user/jelajah.php');}
$q = trim((string)($_GET['q'] ?? ''));
$rows=$pdo->query("SELECT * FROM v_barang_tersedia ORDER BY id_barang DESC")->fetchAll();
if($q!==''){
  $rows=array_values(array_filter($rows, fn($r)=> stripos($r['nama_barang'].' '.$r['nama_kategori'].' '.$r['pemilik'].' '.$r['deskripsi'], $q)!==false));
}
render_header('Jelajah Barang',$user); ?>
<div class="market-hero">
  <div>
    <h2 style="margin:0 0 6px">Temukan Barang, Kurangi Barang Tak Terpakai</h2>
    <p class="muted" style="margin:0">Bisa barter, barter + tambah uang, atau beli langsung.</p>
  </div>
  <form method="get" class="search-bar">
    <input name="q" placeholder="Cari barang, kategori, atau pemilik..." value="<?= e($q) ?>">
    <button class="btn" type="submit">Cari</button>
  </form>
</div>

<div class="product-grid">
<?php foreach($rows as $r): if(($r['pemilik']??'')===$user['nama_lengkap']) continue; ?>
  <div class="product-card">
    <div class="product-img-wrap">
      <img class="product-img" src="<?= e(foto_url($r['foto'] ?? null)) ?>" alt="<?= e($r['nama_barang']) ?>">
      <span class="product-badge"><?= e($r['nama_kondisi']) ?></span>
    </div>
    <div class="product-body">
      <div class="product-cat"><?= e($r['nama_kategori']) ?> · <?= e($r['nama_usia']) ?></div>
      <div class="product-name"><?= e($r['nama_barang']) ?></div>
      <div class="product-price">Rp <?= e(number_format((float)$r['harga'],0,',','.')) ?></div>
      <div class="muted" style="font-size:12px">Estimasi: Rp <?= e(number_format((float)$r['estimasi_nilai'],0,',','.')) ?></div>
      <div class="product-owner">Pemilik: <?= e($r['pemilik']) ?></div>
      <?php if(!empty($r['deskripsi'])): ?><div class="muted" style="font-size:12px;margin-top:4px"><?= e(mb_strimwidth((string)$r['deskripsi'],0,70,'...')) ?></div><?php endif; ?>
      <details class="offer-box"><summary class="btn btn-sm" style="width:100%;text-align:center;margin-top:10px">Tawar / Beli</summary>
        <form method="post" style="margin-top:10px"><?= csrf_field() ?><input type="hidden" name="id_barang_diminta" value="<?= $r['id_barang'] ?>">
          <div class="form-group"><label>Tipe</label><select name="tipe"><option value="barter">Barter</option><option value="barter_tambah_uang">Barter + Tambah Uang</option><option value="beli">Beli dengan Uang</option></select></div>
          <div class="form-group"><label>Barang Saya (untuk barter)</label><select name="id_barang_ditawarkan"><option value="">-- pilih barang saya --</option><?php foreach($barangSaya as $bs): ?><option value="<?= $bs['id_barang'] ?>"><?= e($bs['nama_barang']) ?></option><?php endforeach; ?></select></div>
          <div class="form-group"><label>Nilai Tambah Uang / Harga Beli</label><input type="number" step="0.01" name="nilai_tambah_uang" value="0"></div>
          <div class="form-group"><label>Catatan</label><input name="catatan" placeholder="Pesan untuk pemilik..."></div>
          <button class="btn" style="width:100%">Kirim Penawaran</button>
        </form>
      </details>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php if(!$rows): ?><div class="card muted">Belum ada barang tersedia.</div><?php endif; ?>
<?php render_footer(); ?>
