<?php
require 'config/koneksi.php';
require 'functions/auth.php';

if (!isset($_POST['login'])) {
    header('Location: login.php');
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

// cari user berdasarkan username
$sql = "SELECT id, nama, username, password FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// kalau user ada dan password cocok
if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['waktu_login'] = date('d-m-Y H:i:s');

    header('Location: dashboard.php?status=login_berhasil');
    exit;
}

// kalau salah
header('Location: login.php?status=gagal');
exit;
?>
