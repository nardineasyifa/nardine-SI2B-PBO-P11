<?php
include('koneksi.php');
$sdb = new database();
$id_customer = $_GET['id_customer'];
$data_edit_customer = $sdb->tampil_edit_customer($id_customer);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Customer</title>
</head>
<body>
<h3>Form Edit Data Customer</h3>
<hr/>
<form method="post" action="proses_customer.php?action=edit&id_customer=<?php echo $id_customer; ?>">
<?php foreach($data_edit_customer as $d){ ?>
<table>
    <tr>
        <td>ID Customer</td>
        <td>:</td>
        <td>
            <input type="hidden" name="id_customer" value="<?php echo $d['id_customer']; ?>">
            <input type="text" value="<?php echo $d['id_customer']; ?>" readonly>
        </td>
    </tr>
    <tr>
        <td>NIK Customer</td>
        <td>:</td>
        <td><input type="text" name="nik_customer" value="<?php echo $d['nik_customer']; ?>"></td>
    </tr>
    <tr>
        <td>Nama Customer</td>
        <td>:</td>
        <td><input type="text" name="nama_customer" value="<?php echo $d['nama_customer']; ?>"></td>
    </tr>
    <tr>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>
            <select name="jenis_kelamin">
                <option value="Laki-laki" <?php if($d['jenis_kelamin']=="Laki-laki") echo "selected"; ?>>Laki-laki</option>
                <option value="Perempuan" <?php if($d['jenis_kelamin']=="Perempuan") echo "selected"; ?>>Perempuan</option>
            </select>
        </td>
    </tr>
    <tr>
        <td>Alamat Customer</td>
        <td>:</td>
        <td><input type="text" name="alamat_customer" value="<?php echo $d['alamat_customer']; ?>"></td>
    </tr>
    <tr>
        <td>Telepon Customer</td>
        <td>:</td>
        <td><input type="text" name="telepon_customer" value="<?php echo $d['telepon_customer']; ?>"></td>
    </tr>
    <tr>
        <td>Email Customer</td>
        <td>:</td>
        <td><input type="email" name="email_customer" value="<?php echo $d['email_customer']; ?>"></td>
    </tr>
    <tr>
        <td>Password Customer</td>
        <td>:</td>
        <td><input type="password" name="pass_customer" value="<?php echo $d['pass_customer']; ?>"></td>
    </tr>
    <tr>
        <td></td><td></td>
        <td>
            <input type="submit" name="tombol" value="Ubah">
            <a href="tampil_customer.php"><input type="button" value="Kembali"></a>
        </td>
    </tr>
</table>
<?php } ?>
</form>
</body>
</html>
