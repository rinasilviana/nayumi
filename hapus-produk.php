<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak'); window.location.href='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$data = mysqli_query($conn, "SELECT gambar FROM produk WHERE id = $id");
$produk = mysqli_fetch_assoc($data);

if ($produk && file_exists("uploads/" . $produk['gambar'])) {
    unlink("uploads/" . $produk['gambar']);
}

mysqli_query($conn, "DELETE FROM produk WHERE id = $id");

echo "<script>alert('Produk berhasil dihapus'); window.location.href='daftar-produk.php';</script>";
?>
