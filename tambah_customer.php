<?php
include('koneksi.php');
$db = new database();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Customer</title>
</head>
<body>
<h3>Form Tambah Data Customer</h3>
<?php
$kode_customer = $db->kode_customer();
foreach($kode_customer as $row){
    $kode_max = $row['id_customer'];
}
$pecahdata = explode('T', $kode_max);
$kode_customerbaru = "CST" . str_pad(end($pecahdata) + 1, 3, "0", STR_PAD_LEFT);
?>
<form method="post" action="proses_customer.php?action=add">
<table>
    <tr>
        <td>ID Customer</td>
        <td><input type="text" name="id_customer" value="<?php echo $kode_customerbaru; ?>" readonly/></td>
    </tr>
    <tr>
        <td>NIK Customer</td>
        <td><input type="text" name="nik_customer" required/></td>
    </tr>
    <tr>
        <td>Nama Customer</td>
        <td><input type="text" name="nama_customer" required/></td>
    </tr>
    <tr>
        <td>Jenis Kelamin</td>
        <td>
            <select name="jenis_kelamin">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </td>
    </tr>
    <tr>
        <td>Alamat Customer</td>
        <td><input type="text" name="alamat_customer"/></td>
    </tr>
    <tr>
        <td>Telepon Customer</td>
        <td><input type="text" name="telepon_customer"/></td>
    </tr>
    <tr>
        <td>Email Customer</td>
        <td><input type="email" name="email_customer"/></td>
    </tr>
    <tr>
        <td>Password Customer</td>
        <td><input type="password" name="pass_customer"/></td>
    </tr>
    <tr>
        <td></td>
        <td>
            <input type="submit" name="tombol" value="Simpan">
            <input type="button" value="Kembali" onclick="window.location.href='tampil_customer.php'">
        </td>
    </tr>
</table>
</form>
</body>
</html>
