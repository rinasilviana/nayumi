<?php
session_start();
include 'config.php';

// Cek jika bukan admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak. Hanya admin yang dapat menambahkan produk.'); window.location.href='index.php';</script>";
    exit;
}

// Validasi metode request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>alert('Metode tidak valid.'); window.location.href='index.php';</script>";
    exit;
}

// Ambil dan filter data dari form
$nama       = htmlspecialchars(trim($_POST['nama']));
$harga      = intval($_POST['harga']);
$deskripsi  = htmlspecialchars(trim($_POST['deskripsi']));

// Validasi data dasar
if ($harga <= 0) {
    echo "<script>alert('Harga tidak valid.'); window.history.back();</script>";
    exit;
}

// Handle upload gambar
$gambar     = $_FILES['gambar']['name'];
$tmp        = $_FILES['gambar']['tmp_name'];
$size       = $_FILES['gambar']['size'];
$folder     = "uploads/";

// Validasi gambar
$ext_valid = ['jpg', 'jpeg', 'png', 'gif'];
$ext = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));

if (!in_array($ext, $ext_valid)) {
    echo "<script>alert('Format gambar tidak didukung! Hanya jpg/jpeg/png/gif.'); window.history.back();</script>";
    exit;
}

if ($size > 2 * 1024 * 1024) { // 2MB
    echo "<script>alert('Ukuran gambar maksimal 2MB'); window.history.back();</script>";
    exit;
}

// Pastikan folder upload tersedia
if (!is_dir($folder)) {
    mkdir($folder, 0755, true);
}

// Nama file baru agar unik
$nama_file = uniqid('img_') . '.' . $ext;
$target    = $folder . $nama_file;

// Proses upload file
if (move_uploaded_file($tmp, $target)) {
    // Simpan ke database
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
