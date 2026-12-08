<!DOCTYPE html>
<html>
<head>
    <title>Registrasi</title>
</head>
<body>
    <h2>Registrasi Akun</h2>

    <?php
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'kosong') {
            echo '<p style="color:red;">Semua field wajib diisi!</p>';
        } elseif ($_GET['status'] == 'username_pendek') {
            echo '<p style="color:red;">Username minimal 5 karakter!</p>';
        } elseif ($_GET['status'] == 'password_pendek') {
            echo '<p style="color:red;">Password minimal 8 karakter!</p>';
        } elseif ($_GET['status'] == 'duplikat') {
            echo '<p style="color:red;">Username atau email sudah terdaftar!</p>';
        } elseif ($_GET['status'] == 'gagal') {
            echo '<p style="color:red;">Registrasi gagal, coba lagi.</p>';
        }
    }
    ?>

    <form action="proses_register.php" method="POST">
        <label>Nama</label><br>
        <input type="text" name="nama"><br><br>

        <label>Username</label><br>
        <input type="text" name="username"><br><br>

        <label>Email</label><br>
        <input type="email" name="email"><br><br>

        <label>Password</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit" name="daftar">Daftar</button>
    </form>

    <p><a href="login.php">Sudah punya akun? Login</a></p>
</body>
</html>
