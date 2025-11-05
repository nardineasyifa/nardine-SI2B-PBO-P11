<!DOCTYPE html>
<html>
<head>
    <title>Form Login</title>
</head>
<body>
    <h3>Login Aplikasi</h3>
    <form method="post" action="proses_barang.php?action=login">
        <table>
            <tr>
                <td>Username</td>
                <td>:</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td colspan="3"><input type="submit" value="Login"></td>
            </tr>
        </table>
    </form>
</body>
</html>