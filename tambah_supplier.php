<?php
include('koneksi.php');
$db = new database();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Supplier</title>
</head>
<body>
<h3>Form Tambah Data Supplier</h3>
<?php
$kode_supplier = $db->kode_supplier();
foreach($kode_supplier as $row){
    $kode_max = $row['id_supplier'];
}
$pecahdata = explode('P', $kode_max);
$kode_supplierbaru = "SUP" . str_pad(end($pecahdata) + 1, 3, "0", STR_PAD_LEFT);
?>
<form method="post" action="proses_supplier.php?action=add">
<table>
    <tr>
        <td>ID Supplier</td>
        <td><input type="text" name="id_supplier" value="<?php echo $kode_supplierbaru; ?>" readonly/></td>
    </tr>
    <tr>
        <td>Nama Supplier</td>
        <td><input type="text" name="nama_supplier" required/></td>
    </tr>
    <tr>
        <td>Alamat Supplier</td>
        <td><input type="text" name="alamat_supplier"/></td>
    </tr>
    <tr>
        <td>Telepon Supplier</td>
        <td><input type="text" name="telepon_supplier"/></td>
    </tr>
    <tr>
        <td>Email Supplier</td>
        <td><input type="email" name="email_supplier"/></td>
    </tr>
    <tr>
        <td>Password Supplier</td>
        <td><input type="password" name="pass_supplier"/></td>
    </tr>
    <tr>
        <td></td>
        <td>
            <input type="submit" name="tombol" value="Simpan">
            <input type="button" value="Kembali" onclick="window.location.href='tampil_supplier.php'">
        </td>
    </tr>
</table>
</form>
</body>
</html>
