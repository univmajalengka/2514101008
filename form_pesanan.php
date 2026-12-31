<?php
require 'koneksi.php'; require 'fungsi.php';
$nama=trim($_POST['nama']??''); $telepon=trim($_POST['telepon']??''); $paket_id=(int)($_POST['paket_id']??0); $tanggal=$_POST['tanggal_pesan']??''; $hari=(int)($_POST['jumlah_hari']??0); $peserta=(int)($_POST['jumlah_peserta']??0); $penginapan=isset($_POST['penginapan'])?1:0; $transportasi=isset($_POST['transportasi'])?1:0; $makanan=isset($_POST['makanan'])?1:0;
if(!$nama||!$telepon||!$paket_id||!$tanggal||$hari<1||$peserta<1){ die('Data pemesanan belum lengkap atau tidak valid. <a href="pemesanan.php">Kembali</a>'); }
$cek=$pdo->prepare('SELECT id FROM paket_wisata WHERE id=? AND aktif=1'); $cek->execute([$paket_id]); if(!$cek->fetch()){die('Paket wisata tidak ditemukan. <a href="index.php">Kembali</a>');}
$harga=hitungHarga($penginapan,$transportasi,$makanan); if($harga<=0){die('Pilih minimal satu layanan perjalanan. <a href="pemesanan.php">Kembali</a>');} $total=$hari*$peserta*$harga;
$stmt=$pdo->prepare('INSERT INTO pemesanan(nama,telepon,paket_id,tanggal_pesan,jumlah_hari,penginapan,transportasi,makanan,jumlah_peserta,harga_paket,total_tagihan) VALUES(?,?,?,?,?,?,?,?,?,?,?)'); $stmt->execute([$nama,$telepon,$paket_id,$tanggal,$hari,$penginapan,$transportasi,$makanan,$peserta,$harga,$total]); header('Location: pesanan_berhasil.php?id='.$pdo->lastInsertId()); exit;
?>
