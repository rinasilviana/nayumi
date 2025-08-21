<?php
session_start();
include 'config.php';

// Ambil kategori dari URL
$kategori = $_GET['kategori'] ?? '';

// Proteksi: escape input
$kategori = mysqli_real_escape_string($conn, $kategori);

var_dump($kategori);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Produk Kategori - <?= htmlspecialchars(ucfirst($kategori)) ?> | Nayumi Shop</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<h2 style="text-align:center; margin-top: 30px;">
  Kategori: <span style="color:#e91e63;"><?= htmlspecialchars(ucfirst($kategori)) ?></span>
</h2>

<div class="produk-kategori-container" style="display:flex; flex-wrap:wrap; justify-content:center; gap:30px; padding:40px;">
<?php
// Jalankan query
$query = mysqli_query($conn, "SELECT * FROM produk WHERE kategori = '$kategori' ORDER BY id DESC");

// Cek error query
if (!$query) {
    die("Query error: " . mysqli_error($conn));
}

// Tampilkan produk jika ada
if (mysqli_num_rows($query) > 0) {
  while ($row = mysqli_fetch_assoc($query)) {
    ?>
    <div class="produk-item" style="width: 250px; background: #fff; padding: 16px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align:center;">
      <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>" style="width:100%; height:250px; object-fit:cover; border-radius: 8px;" />
      <h3 style="margin:10px 0;"><?= htmlspecialchars($row['nama']) ?></h3>
      <p style="color: #e91e63;">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
      <a href="https://wa.me/6287831902476?text=Halo%20saya%20mau%20pesan%20<?= urlencode($row['nama']) ?>%20seharga%20Rp%20<?= urlencode(number_format($row['harga'], 0, ',', '.')) ?>" target="_blank" class="btn" style="background-color:#25D366; color:white; padding:10px 16px; display:inline-block; border-radius:6px; margin-top:10px;">
        Pesan via WhatsApp
      </a>
    </div>
    <?php
  }
} else {
  echo "<p style='text-align:center; font-size:18px;'>Belum ada produk untuk kategori ini.yyy</p>";
}
?>
</div>

</body>
</html>

