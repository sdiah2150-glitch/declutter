# Sistem Decluttering Barang

Project XAMPP + PHP native + MySQL untuk decluttering barang dengan opsi:
- **Barter** barang
- **Barter + tambah uang**
- **Beli dengan uang**

Tampilan **Jelajah Barang** memakai grid kartu ala marketplace (foto, harga, badge kondisi, pencarian, tombol tawar/beli). User bisa **upload 1 foto barang** (JPG/PNG/WebP, maks 2MB) saat posting/edit barang; file disimpan di `public/uploads/` dan nama file dicatat di kolom `barang.foto`.

## Role (2 role)
- **user**: posting barang, cari barang, ajukan penawaran, terima/tolak penawaran, pilih drop point, lihat transaksi, kirim laporan/sengketa.
- **admin**: kelola user (verifikasi/blokir/aktifkan), moderasi barang, kelola kategori & faktor nilai (kondisi/usia), kelola drop point, tangani laporan/sengketa, pantau statistik, lihat audit log. Admin tidak bertransaksi.

## Database
11 tabel: `users`, `kategori`, `faktor_kondisi`, `faktor_usia`, `drop_point`, `barang`, `penawaran`, `transaksi`, `pembayaran`, `laporan_sengketa`, `audit_log`.

Objek DB:
- 3 VIEW: `v_barang_tersedia`, `v_riwayat_transaksi`, `v_statistik_platform`
- 3 TRIGGER: `trg_barang_after_update`, `trg_penawaran_after_update`, `trg_transaksi_after_insert`
- 2 STORED PROCEDURE: `sp_buat_penawaran`, `sp_proses_penawaran`

## Cara jalan
1. Import `database/declutter.sql` ke MySQL (phpMyAdmin / root).
2. Pastikan `.env` sesuai (default XAMPP root tanpa password).
3. Buka `http://localhost/declutter/public/`

## Akun demo
- Admin: `admin` / `password123`
- User: `budi` / `password123`
- User: `sari` / `password123`
