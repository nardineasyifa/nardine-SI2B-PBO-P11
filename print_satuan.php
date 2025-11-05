<?php
include('koneksi.php');
$db = new database();

$kd_barang = $_GET['kd_barang'];
$data = $db->get_barang_by_kode($kd_barang);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Detail Data Barang</title>
</head>
<body onload="window.print()">
    <h2>Laporan Detail Data Barang : <?php echo $data['nama_barang']; ?></h2>
    <hr>
    <p>Kode Barang : <?php echo $data['kd_barang']; ?></p>
    <p>Nama Barang : <?php echo $data['nama_barang']; ?></p>
    <p>Stok : <?php echo $data['stok']; ?></p>
    <p>Harga Beli : <?php echo $data['harga_beli']; ?></p>
    <p>Harga Jual : <?php echo $data['harga_jual']; ?></p>
    <p>Keuntungan : <?php echo $data['harga_jual'] - $data['harga_beli']; ?></p>
    <hr>
    <p><i>Dicetak otomatis oleh sistem CRUD OOP PHP</i></p>
</body>
</html>
