<?php
require 'functions/auth.php';
wajib_login();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Dashboard Pengguna</h2>

    <?php
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'login_berhasil') {
            echo '<p style="color:green;">Login berhasil!</p>';
        }
    }
    ?>

    <p>Selamat datang, <?php echo $_SESSION['nama']; ?></p>
    <p>Username: <?php echo $_SESSION['username']; ?></p>
    <p>Waktu login: <?php echo $_SESSION['waktu_login']; ?></p>

    <a href="profil.php">Profil</a> |
    <a href="cookie_demo.php">Tema (Cookie)</a> |
    <a href="logout.php">Logout</a>
</body>
</html>
