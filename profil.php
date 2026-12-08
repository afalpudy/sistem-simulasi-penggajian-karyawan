<?php
require 'functions/auth.php';
wajib_login();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil</title>
</head>
<body>
    <h2>Profil Pengguna</h2>

    <p>Nama: <?php echo $_SESSION['nama']; ?></p>
    <p>Username: <?php echo $_SESSION['username']; ?></p>
    <p>Waktu login: <?php echo $_SESSION['waktu_login']; ?></p>

    <a href="dashboard.php">Kembali</a>
</body>
</html>
