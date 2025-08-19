  <?php
      session_start();


$_SESSION['username'] = 'admin';
$_SESSION['role'] = 'admin';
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
  
    <!-- navbar -->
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
    <a href="logout.php" class="btn">Logout</a>
  <?php else : ?>
    <a href="login.php" class="btn">Login Admin</a>
  <?php endif; ?>

      </div>
    </nav>

    <!-- hero -->
    <section class="hero" id="home">
      <main class="content">
        <h1>Mari kunjungi website ini<span> nayumi</span></h1>
        <br />
        <p>Accessories are the exclamation point of an outfit.</p>
        <a href="#" class="cta">Beli sekarang</a>
      </main>
    </section>

    <!-- about -->
    <section id="about" class="about">
      <h2><span>Tentang</span> kami</h2>
      <div class="row">
        <div class="about-image">
          <img src="image/tentang-kami.png" alt="tentang kami" />
        </div>
        <div class="content">
          <h3>kenapa memilih toko kami</h3>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
        </div>
      </div>
    </section>

    <!-- produk -->
    <section id="produk" class="produk">
      <h2><span>Produk</span> kami</h2>
      <p>Daftar produk yang tersedia di Nayumi Shop:</p>
    </section>

    <div class="menu">
      <div class="row">
      <?php
include 'config.php';
$query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>

<div class="menu">
  <div class="row">
    <?php while ($row = mysqli_fetch_assoc($query)) : ?>
      <div class="menu-card">
        <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" width="300" height="300" alt="<?= htmlspecialchars($row['nama']) ?>" />
        <h3 class="menu-card-title"><?= htmlspecialchars($row['nama']) ?></h3>
        <p class="menu-card-price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
      </div>
    <?php endwhile; ?>
  </div>
</div>

      </div>
    </div>

    <!-- tampilkan form tambah produk jika admin -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
    <section class="produk-form">
      <form
        action="simpan-produk.php"
        method="POST"
        enctype="multipart/form-data"
        class="contact-form"
      >
        <h2><span>Tambah</span> Produk</h2>
        <div class="input-group">
          <label>Nama Produk:</label>
          <input type="text" name="nama" required />
        </div>
        <div class="input-group">
          <label>Harga (Rp):</label>
          <input type="number" name="harga" required />
        </div>
        <div class="input-group">
          <label>Deskripsi:</label>
          <textarea name="deskripsi"></textarea>
        </div>
        <div class="input-group">
          <label>Gambar:</label>
          <input type="file" name="gambar" accept="image/*" required />
        </div>
        <button type="submit" class="btn">Simpan</button>
      </form>
    </section>
    <?php endif; ?>

    <!-- contact -->
    <section id="contact" class="contact">
      <h2><span>Contact</span> kami</h2>
      <div class="row">
        <iframe
          src="https://www.google.com/maps/embed?..."
          class="maps"
        ></iframe>
        <form>
          <div class="input-group">
            <i data-feather="user"></i><input type="text" placeholder="nama" />
          </div>
          <div class="input-group">
            <i data-feather="mail"></i><input type="text" placeholder="email" />
          </div>
          <div class="input-group">
            <i data-feather="phone"></i
            ><input type="text" placeholder="no hp" />
          </div>
          <button type="button" class="btn">kirim pesan</button>
        </form>
      </div>
    </section>

    <!-- footer -->
    <footer>
      <div class="sosial">
        <a href="#"><i data-feather="instagram"></i></a>
        <a href="#"><i data-feather="twitter"></i></a>
        <a href="#"><i data-feather="facebook"></i></a>
      </div>
      <div class="links">
        <a href="#home">home</a>
        <a href="#about">Tentang kami</a>
        <a href="#produk">Produk</a>
        <a href="#contact">Kontak</a>
      </div>
      <div class="credit">
        <p>Created by <a href="">Rina Silviana</a>. | &copy; 2025.</p>
      </div>
    </footer>

    <script>
      feather.replace();
    </script>
    <script src="js/script.js"></script>
  </body>
</html>
