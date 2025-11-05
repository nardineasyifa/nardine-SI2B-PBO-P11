<?php
include 'koneksi.php';
$db = new database();

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
if ($cari != '') {
    $data_customer = $db->cari_customer($cari);
} else {
    $data_customer = $db->tampil_customer();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Customer</title>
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

<h3>Data Customer</h3>

<a href="tambah_customer.php" class="btn">Tambah Data</a>
<a href="print_customer.php" target="_blank" class="btn">Print Data Customer</a>

<form method="get" class="search-form">
    <input type="text" name="cari" placeholder="Cari Nama Customer" value="<?php echo $cari; ?>">
    <input type="submit" value="Cari">
</form>

<table>
    <tr>
        <th>ID Customer</th>
        <th>NIK Customer</th>
        <th>Nama Customer</th>
        <th>Jenis Kelamin</th>
        <th>Alamat Customer</th>
        <th>Telepon Customer</th>
        <th>Email Customer</th>
        <th>Password Customer</th>
        <th>Action</th>
    </tr>

    <?php foreach ($data_customer as $row) { ?>
    <tr>
        <td><?= $row['id_customer']; ?></td>
        <td><?= $row['nik_customer']; ?></td>
        <td><?= $row['nama_customer']; ?></td>
        <td><?= $row['jenis_kelamin']; ?></td>
        <td><?= $row['alamat_customer']; ?></td>
        <td><?= $row['telepon_customer']; ?></td>
        <td><?= $row['email_customer']; ?></td>
        <td>********</td>
        <td>
            <a href="edit_customer.php?id=<?= $row['id_customer']; ?>">Edit</a> |
            <a href="hapus_customer.php?id=<?= $row['id_customer']; ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

<br>
<form method="get" action="print_customer_satuan.php" target="_blank">
    <input type="text" name="id_customer" placeholder="Masukkan ID Customer">
    <input type="submit" value="Print Data Satuan Customer">
</form>

<br>
<a href="logout.php" class="btn keluar">Keluar Aplikasi</a>

</body>
</html>
