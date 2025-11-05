<?php
include 'koneksi.php';
$db = new database();
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($cari != '') {
    $data_barang = $db->cari_barang($cari);
} else {
    $data_barang = $db->tampil_data();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
    <a href="index.php">Beranda</a>
    <a href="index_barang.php">Data Barang</a>
    <a href="index_customer.php">Data Customer</a>
    <a href="index_supplier.php">Data Supplier</a>
    <a href="logout.php">Logout</a>
</div>

<h3>Data Barang</h3>

<a href="tambah_data.php" class="btn">Tambah Data</a>
<a href="cetak.php" target="_blank" class="btn">Print Data Barang</a>

<form method="get" class="search-form">
    <input type="text" name="cari" placeholder="Cari Nama Barang" value="<?php echo $cari; ?>">
    <input type="submit" value="Cari">
</form>

<table>
    <tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Stok</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Action</th>
    </tr>

    <?php 
    $no = 1;
    foreach ($data_barang as $row) { ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['kd_barang']; ?></td>
        <td><?= $row['nama_barang']; ?></td>
        <td><?= $row['stok']; ?></td>
        <td><?= $row['harga_beli']; ?></td>
        <td><?= $row['harga_jual']; ?></td>
        <td>
            <a href="edit_data.php?id_barang=<?= $row['id_barang']; ?>">Edit</a> |
            <a href="proses_barang.php?action=delete&id_barang=<?= $row['id_barang']; ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

<br>
<form method="get" action="print_satuan.php" target="_blank">
    <input type="text" name="kd_barang" placeholder="Masukkan Kode Barang">
    <input type="submit" value="Print Satuan Barang">
</form>

<br>
<a href="logout.php" class="btn keluar">Keluar Aplikasi</a>

</body>
</html>
