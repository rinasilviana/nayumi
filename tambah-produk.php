<?php
session_start();
include 'config.php'; // pastikan path sesuai

// Cek apakah user login dan role-nya admin
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak'); window.location.href='index.php';</script>";
    exit;
}
$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");


?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Produk - Nayumi Shop</title>
  <link rel="stylesheet" href="css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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
      <h2><span>Tambah</span> Produk</h2>
      <form action="simpan-produk.php" method="POST" enctype="multipart/form-data">
        <div class="input-group">
          <label>Nama Produk:</label>
          <input type="text" name="nama" required>
        </div>

        <div class="input-group">
          <label>Harga (Rp):</label>
          <input type="number" name="harga" required>
        </div>

        <div class="input-group">
          <label>Deskripsi:</label>
          <textarea name="deskripsi"></textarea>
        </div>

        <div class="input-group">
          <label>Gambar:</label>
          <input type="file" name="gambar" accept="image/*" required>
        </div>

        <button type="submit" class="btn">Simpan</button>
      </form>
      <hr style="margin: 40px 0;">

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
