<?php
include('koneksi.php');
$sdb = new database();
$id_supplier = $_GET['id_supplier'];
$data_edit_supplier = $sdb->tampil_edit_supplier($id_supplier);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Supplier</title>
</head>
<body>
<h3>Form Edit Data Supplier</h3>
<hr/>
<form method="post" action="proses_supplier.php?action=edit&id_supplier=<?php echo $id_supplier; ?>">
<?php foreach($data_edit_supplier as $d){ ?>
<table>
    <tr>
        <td>ID Supplier</td>
        <td>:</td>
        <td>
            <input type="hidden" name="id_supplier" value="<?php echo $d['id_supplier']; ?>">
            <input type="text" value="<?php echo $d['id_supplier']; ?>" readonly>
        </td>
    </tr>
    <tr>
        <td>Nama Supplier</td>
        <td>:</td>
        <td><input type="text" name="nama_supplier" value="<?php echo $d['nama_supplier']; ?>"></td>
    </tr>
    <tr>
        <td>Alamat Supplier</td>
        <td>:</td>
        <td><input type="text" name="alamat_supplier" value="<?php echo $d['alamat_supplier']; ?>"></td>
    </tr>
    <tr>
        <td>Telepon Supplier</td>
        <td>:</td>
        <td><input type="text" name="telepon_supplier" value="<?php echo $d['telepon_supplier']; ?>"></td>
    </tr>
    <tr>
        <td>Email Supplier</td>
        <td>:</td>
        <td><input type="email" name="email_supplier" value="<?php echo $d['email_supplier']; ?>"></td>
    </tr>
    <tr>
        <td>Password Supplier</td>
        <td>:</td>
        <td><input type="password" name="pass_supplier" value="<?php echo $d['pass_supplier']; ?>"></td>
    </tr>
    <tr>
        <td></td><td></td>
        <td>
            <input type="submit" name="tombol" value="Ubah">
            <a href="tampil_supplier.php"><input type="button" value="Kembali"></a>
        </td>
    </tr>
</table>
<?php } ?>
</form>
</body>
</html>
