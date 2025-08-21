<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak'); window.location.href='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
$produk = mysqli_fetch_assoc($data);

if (!$produk) {
    echo "<script>alert('Produk tidak ditemukan'); window.location.href='daftar-produk.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Edit Produk - Nayumi Shop</title>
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

  <section class="produk-form">
    <div class="form-container">
      <h2><span>Edit</span> Produk</h2>
      <form action="update-produk.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $produk['id'] ?>">
        <div class="input-group">
          <label>Nama Produk:</label>
          <input type="text" name="nama" value="<?= htmlspecialchars($produk['nama']) ?>" required>
        </div>

        <div class="input-group">
          <label>Harga (Rp):</label>
          <input type="number" name="harga" value="<?= $produk['harga'] ?>" required>
        </div>

        <div class="input-group">
          <label>Deskripsi:</label>
          <textarea name="deskripsi"><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
        </div>

        <div class="input-group">
          <label>Gambar (kosongkan jika tidak diubah):</label>
          <input type="file" name="gambar" accept="image/*">
        </div>

        <button type="submit" class="btn">Update</button>
      </form>
    </div>
  </section>
</body>
</html>
