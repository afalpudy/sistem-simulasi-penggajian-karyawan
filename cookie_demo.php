<?php
// proses buat / hapus cookie
if (isset($_GET['aksi'])) {
    if ($_GET['aksi'] == 'gelap') {
        setcookie('tema', 'gelap', time() + 3600, '/');
    } elseif ($_GET['aksi'] == 'terang') {
        setcookie('tema', 'terang', time() + 3600, '/');
    } elseif ($_GET['aksi'] == 'hapus') {
        setcookie('tema', '', time() - 3600, '/');
    }
    // redirect supaya cookie terbaru langsung terbaca
    header('Location: cookie_demo.php');
    exit;
}

// baca cookie, kalau belum ada pakai terang
$tema = 'terang';
if (isset($_COOKIE['tema'])) {
    $tema = $_COOKIE['tema'];
}

if ($tema == 'gelap') {
    $warna_bg = 'black';
    $warna_teks = 'white';
} else {
    $warna_bg = 'white';
    $warna_teks = 'black';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cookie Tema</title>
</head>
<body style="background-color: <?php echo $warna_bg; ?>; color: <?php echo $warna_teks; ?>;">
    <h2>Preferensi Tema (Cookie)</h2>

    <p>Tema sekarang: <?php echo $tema; ?></p>

    <a href="?aksi=gelap">Tema Gelap</a> |
    <a href="?aksi=terang">Tema Terang</a> |
    <a href="?aksi=hapus">Hapus Cookie</a>
</body>
</html>
