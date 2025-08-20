<?php
session_start();
include 'config.php'; // pastikan path sesuai

// Cek apakah user login dan role-nya admin
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak'); window.location.href='index.php';</script>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Produk - Nayumi Shop</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <nav class="navbar">
    <a href="index.php" class="navbar-logo">nayumi <span>shop</span>.</a>
    <div class="navbar-nav">
      <a href="index.php">Home</a>
      <a href="tambah-produk.php">Tambah Produk</a>
      <a href="logout.php">Logout</a>
    </div>
  </nav>

  <section class="produk-form" style="padding: 50px;">
    <h2><span>Tambah</span> Produk</h2>
    <form action="simpan-produk.php" method="POST" enctype="multipart/form-data">
      <div class="input-group">
        <label>Nama Produk:</label><br>
        <input type="text" name="nama" required><br><br>
      </div>

      <div class="input-group">
        <label>Harga (Rp):</label><br>
        <input type="number" name="harga" required><br><br>
      </div>

      <div class="input-group">
        <label>Deskripsi:</label><br>
        <textarea name="deskripsi"></textarea><br><br>
      </div>

      <div class="input-group">
        <label>Gambar:</label><br>
        <input type="file" name="gambar" accept="image/*" required><br><br>
      </div>

      <button type="submit" class="btn">Simpan</button>
    </form>
  </section>
</body>
</html>
