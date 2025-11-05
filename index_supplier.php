<?php
include 'koneksi.php';
$db = new database();

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
if ($cari != '') {
    $data_supplier = $db->cari_supplier($cari);
} else {
    $data_supplier = $db->tampil_supplier();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Supplier</title>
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

<h3>Data Supplier</h3>

<a href="tambah_supplier.php" class="btn">Tambah Data</a>
<a href="print_supplier.php" target="_blank" class="btn">Print Data Supplier</a>

<form method="get" class="search-form">
    <input type="text" name="cari" placeholder="Cari Nama Supplier" value="<?php echo $cari; ?>">
    <input type="submit" value="Cari">
</form>

<table>
    <tr>
        <th>ID Supplier</th>
        <th>Nama Supplier</th>
        <th>Alamat Supplier</th>
        <th>Telepon Supplier</th>
        <th>Email Supplier</th>
        <th>Password Supplier</th>
        <th>Action</th>
    </tr>

    <?php foreach ($data_supplier as $row) { ?>
    <tr>
        <td><?= $row['id_supplier']; ?></td>
        <td><?= $row['nama_supplier']; ?></td>
        <td><?= $row['alamat_supplier']; ?></td>
        <td><?= $row['telepon_supplier']; ?></td>
        <td><?= $row['email_supplier']; ?></td>
        <td>********</td>
        <td>
            <a href="edit_supplier.php?id=<?= $row['id_supplier']; ?>">Edit</a> |
            <a href="hapus_supplier.php?id=<?= $row['id_supplier']; ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

<br>
<form method="get" action="print_supplier_satuan.php" target="_blank">
    <input type="text" name="id_supplier" placeholder="Masukkan ID Supplier">
    <input type="submit" value="Print Data Satuan Supplier">
</form>

<br>
<a href="logout.php" class="btn keluar">Keluar Aplikasi</a>

</body>
</html>
