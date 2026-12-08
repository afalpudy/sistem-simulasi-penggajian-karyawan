<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login Pengguna</h2>

    <?php
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'registrasi_berhasil') {
            echo '<p style="color:green;">Registrasi berhasil. Silakan login.</p>';
        } elseif ($_GET['status'] == 'gagal') {
            echo '<p style="color:red;">Username atau password salah!</p>';
        } elseif ($_GET['status'] == 'logout') {
            echo '<p style="color:green;">Kamu sudah logout.</p>';
        }
    }
    ?>

    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username"><br><br>

        <label>Password</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit" name="login">Login</button>
    </form>

    <p><a href="register.php">Buat akun baru</a></p>
</body>
</html>
