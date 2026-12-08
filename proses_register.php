<?php
require 'config/koneksi.php';

if (!isset($_POST['daftar'])) {
    header('Location: register.php');
    exit;
}

$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// cek kosong
if (empty($nama) || empty($username) || empty($email) || empty($password)) {
    header('Location: register.php?status=kosong');
    exit;
}

// cek panjang username dan password
if (strlen($username) < 5) {
    header('Location: register.php?status=username_pendek');
    exit;
}

if (strlen($password) < 8) {
    header('Location: register.php?status=password_pendek');
    exit;
}

// cek username / email sudah dipakai atau belum
$sql = "SELECT id FROM users WHERE username = ? OR email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $username, $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    header('Location: register.php?status=duplikat');
    exit;
}

// hash password lalu simpan
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (nama, username, email, password) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $email, $hash);

if (mysqli_stmt_execute($stmt)) {
    header('Location: login.php?status=registrasi_berhasil');
} else {
    header('Location: register.php?status=gagal');
}
exit;
?>
