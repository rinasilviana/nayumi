<?php
session_start();
include 'config.php';

echo 'Role: ' . ($_SESSION['role'] ?? 'tidak ada');
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Nayumi Shop</title>
  <link rel="stylesheet" href="css/style.css" />
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <a href="#" class="navbar-logo">nayumi <span>shop</span>.</a>
  <div class="navbar-nav">
    <a href="#home">Home</a>
    <a href="#about">Tentang kami</a>
    <a href="#produk">Produk</a>
    <a href="#contact">Kontak</a>
  </div>
  <div class="navbar-extra">
    <a href="#" id="search"><i data-feather="search"></i></a>
    <a href="#" id="shopping-cart"><i data-feather="shopping-cart"></i></a>
    <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
  <a href="logout.php" class="btn-admin">
    <i data-feather="log-out"></i> Logout
  </a>
<?php else : ?>
  <a href="login.php" class="btn-admin">
    <i data-feather="user"></i> Login Admin
  </a>
<?php endif; ?>

  </div>
</nav>

<!-- Hero Section -->
  <section class="hero" id="home">
  <main class="content">
    <h1>Explore the world of <span>Nayumi</span></h1>
    <p>Your style deserves the perfect finishing touch — only at Nayumi.</p>
    <a href="#produk" class="cta">Shop Now</a>
  </main>
</section>



<!-- About Section -->
<section id="about" class="about">
  <h2><span>Tentang</span> kami</h2>
  <div class="row">
    <div class="about-image">
      <img src="image/tentang-kami.png" alt="tentang kami" />
    </div>
    <div class="content">
     <h3><i data-feather="star"></i> Kenapa memilih toko kami</h3>
    <p><span style="color:#bf324e; font-weight:bold;">Nayumi Shop</span>menghadirkan berbagai aksesoris pilihan yang stylish, terjangkau, dan berkualitas tinggi—sempurna untuk melengkapi penampilanmu setiap hari.
Temukan koleksi terbaru kami yang dirancang khusus untuk menunjang gaya unikmu, dari yang simpel hingga yang paling trendi.
Mau tampil kece tanpa bikin kantong bolong? Di Nayumi Shop, semua bisa kamu dapetin dengan harga bersahabat dan kualitas terbaik!</p>

    </div>
  </div>
</section>

<!-- Produk Section -->
<section id="produk" class="produk" style="padding: 20px 0; text-align: center;">
  <h2 style="font-size: 28px; margin-bottom: 8px;">
    <span style="color: #e91e63;">Produk</span> Kami
  </h2>
  <p style="font-size: 16px; margin: 0 text-align center;">
    Temukan koleksi aksesoris terbaik dari Nayumi Shop – stylish, terjangkau, dan siap lengkapi gayamu!
  </p>
</section>

<div class="menu">
  <div class="row">
    <?php
    $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($query)) :
    ?>
      <div class="menu-card">
        <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" width="300" height="300" alt="<?= htmlspecialchars($row['nama']) ?>" />
        <h3 class="menu-card-title"><?= htmlspecialchars($row['nama']) ?></h3>
        <p class="menu-card-price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Tombol Tambah Produk (hanya untuk admin) -->
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
  <div style="text-align: center; margin: 40px 0;">
    <a href="tambah-produk.php" class="tambah-produk-btn">➕ Tambah Produk Baru</a>
  </div>
<?php endif; ?>


<!-- Contact Section -->
<section id="contact" class="contact" style="padding: 40px 20px; text-align: center;">
  <h2><span>Contact</span> Kami</h2>
  
  <!-- Row: Map & Form -->
  <div class="row" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 40px; margin-top: 20px;">
    
    <!-- Map -->
    <div class="contact-map">
     <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15828.270035890033!2d108.2496147!3d-7.346316399999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f593206dcce1d%3A0x927de97e8b731a14!2sDAPUR%20USTADZ!5e0!3m2!1sen!2sid!4v1755689316454!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <!-- Form -->
    <form class="contact-form" style="max-width: 400px; width: 100%;">
      <div class="input-group" style="margin-bottom: 15px;">
        <i data-feather="user"></i>
        <input type="text" placeholder="Nama" style="width: 100%; padding: 10px;"/>
      </div>
      <div class="input-group" style="margin-bottom: 15px;">
        <i data-feather="mail"></i>
        <input type="text" placeholder="Email" style="width: 100%; padding: 10px;" />
      </div>
      <div class="input-group" style="margin-bottom: 15px;">
        <i data-feather="phone"></i>
        <input type="text" placeholder="No HP" style="width: 100%; padding: 10px;" />
      </div>
      <button type="button" class="btn" style="padding: 10px 20px; background-color: #e91e63; color: white; border: none; border-radius: 5px;">Kirim Pesan</button>
    </form>
  </div>

  <!-- Social Media -->
  <div class="social-contact">
  <h3>Atau hubungi kami lewat:</h3>
  <div class="social-icons">
    <a href="https://wa.me/6281234567890" target="_blank" title="WhatsApp">
      <img src="https://img.icons8.com/color/48/000000/whatsapp--v1.png" alt="WhatsApp">
    </a>
    <a href="https://instagram.com/usernamekamu" target="_blank" title="Instagram">
      <img src="https://img.icons8.com/fluency/48/000000/instagram-new.png" alt="Instagram">
    </a>
    <a href="https://www.tiktok.com/@usernamekamu" target="_blank" title="TikTok">
      <img src="https://img.icons8.com/fluency/48/000000/tiktok.png" alt="TikTok">
    </a>
  </div>
</div>

</section>


<!-- Footer -->
<footer>
  <div class="sosial">
    <a href="#"><i data-feather="instagram"></i></a>
    <a href="#"><i data-feather="twitter"></i></a>
    <a href="#"><i data-feather="facebook"></i></a>
  </div>
  <div class="links">
    <a href="#home">Home</a>
    <a href="#about">Tentang Kami</a>
    <a href="#produk">Produk</a>
    <a href="#contact">Kontak</a>
  </div>
  <div class="credit">
    <p>Created by <a href="#">Rina Silviana</a> | &copy; 2025.</p>
  </div>
</footer>

<script>
  feather.replace();
</script>
<script src="js/script.js"></script>
</body>
</html>
