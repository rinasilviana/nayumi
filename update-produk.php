<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak'); window.location.href='index.php';</script>";
    exit;
}

$id = intval($_POST['id']);
$nama = htmlspecialchars(trim($_POST['nama']));
$harga = intval($_POST['harga']);
$deskripsi = htmlspecialchars(trim($_POST['deskripsi']));

$query = "SELECT gambar FROM produk WHERE id = $id";
$old = mysqli_fetch_assoc(mysqli_query($conn, $query));
$gambar_baru = $old['gambar'];

// Jika ada gambar baru
if ($_FILES['gambar']['name']) {
    $file = $_FILES['gambar'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed) || $file['size'] > 2 * 1024 * 1024) {
        echo "<script>alert('Gambar tidak valid.'); window.history.back();</script>";
        exit;
    }

    // Upload baru
    $new_name = uniqid('img_') . '.' . $ext;
    move_uploaded_file($file['tmp_name'], "uploads/$new_name");

    // Hapus gambar lama
    if (file_exists("uploads/" . $old['gambar'])) {
        unlink("uploads/" . $old['gambar']);
    }

    $gambar_baru = $new_name;
}

// Update DB
$update = mysqli_query($conn, "UPDATE produk SET
    nama = '$nama',
    harga = '$harga',
    deskripsi = '$deskripsi',
    gambar = '$gambar_baru'
    WHERE id = $id
");

if ($update) {
    echo "<script>alert('Produk berhasil diperbarui'); window.location.href='daftar-produk.php';</script>";
} else {
    echo "<script>alert('Gagal update produk'); window.history.back();</script>";
}
?>
