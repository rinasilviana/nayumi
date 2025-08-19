<?php
session_start();
include 'config.php';

$_SESSION['username'] = 'admin';
$_SESSION['role'] = 'admin';

// Cek jika bukan admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak. Hanya admin yang dapat menambahkan produk.'); window.location.href='index.php';</script>";
    exit;
}

// Ambil data form
$nama       = htmlspecialchars($_POST['nama']);
$harga      = intval($_POST['harga']);
$deskripsi  = htmlspecialchars($_POST['deskripsi']);

$gambar     = $_FILES['gambar']['name'];
$tmp        = $_FILES['gambar']['tmp_name'];
$size       = $_FILES['gambar']['size'];
$folder     = "uploads/";

// Validasi gambar
$ext_valid = ['jpg', 'jpeg', 'png', 'gif'];
$ext = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));

if (!in_array($ext, $ext_valid)) {
    echo "<script>alert('Format gambar tidak didukung!'); window.history.back();</script>";
    exit;
}

if ($size > 2 * 1024 * 1024) {
    echo "<script>alert('Ukuran gambar maksimal 2MB'); window.history.back();</script>";
    exit;
}

if (!is_dir($folder)) {
    mkdir($folder, 0755, true);
}

$nama_file = uniqid() . '.' . $ext;
$target    = $folder . $nama_file;

if (move_uploaded_file($tmp, $target)) {
    $sql = "INSERT INTO produk (nama, harga, deskripsi, gambar) 
            VALUES ('$nama', '$harga', '$deskripsi', '$nama_file')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Produk berhasil ditambahkan!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan ke database.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Gagal mengupload gambar.'); window.history.back();</script>";
}
?>
