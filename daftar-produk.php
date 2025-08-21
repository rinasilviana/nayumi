<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak'); window.location.href='index.php';</script>";
    exit;
}

$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Produk - Nayumi Shop</title>
  <link rel="stylesheet" href="css/style.css">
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
      <h2><span>Daftar</span> Produk</h2>
      <table class="produk-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Gambar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while($row = mysqli_fetch_assoc($produk)) { ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td><img src="uploads/<?= $row['gambar'] ?>" width="80"></td>
            <td>
              <a href="edit-produk.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
              <a href="hapus-produk.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </section>
</body>
</html>
