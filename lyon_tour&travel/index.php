<?php
require_once "koneksi.php";

// Query data user (HANYA email)
$query = "SELECT email FROM login";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lyon Tour & Travel</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav>
  <div class="layar-dalam">
    <div class="logo">
      <img src="logo lyon.jpg">
    </div>
    <ul class="menu">
      <li><a href="#home">Home</a></li>
      <li><a href="#gallery">Gallery</a></li>
      <li><a href="#team">Team</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><a href="login.php">Login</a></li>
    </ul>
  </div>
</nav>

<!-- HERO -->
<header id="home">
  <div class="header-overlay"></div>
  <video autoplay muted loop>
    <source src="trenggalek.mp4" type="video/mp4">
  </video>

  <div class="intro">
    <h3>Wujudkan Liburan Impianmu</h3>
    <p>Perjalanan nyaman, harga bersahabat, dan pengalaman terbaik</p>
  </div>
</header>

<!-- GALLERY -->
<section id="gallery">
  <h1 class="title-p">DESTINASI POPULER</h1>
  <div class="populer">
    <a href="#bali" class="card"><img src="bali.jpeg"><div class="judul-produk">Bali</div></a>
    <a href="#bromo" class="card"><img src="gunungbromo.jpeg"><div class="judul-produk">Bromo</div></a>
    <a href="#tretes" class="card"><img src="airterjuntretes.jpeg"><div class="judul-produk">Tretes</div></a>
    <a href="#padar" class="card"><img src="pulaupadar.jpeg"><div class="judul-produk">Pulau Padar</div></a>
    <a href="#cendono" class="card"><img src="gunungcendono.jpeg"><div class="judul-produk">Gunung Cendono</div></a>
    <a href="#danau" class="card"><img src="pulaudanu.jpeg"><div class="judul-produk">Danau</div></a>
  </div>
</section>

<!-- TEAM -->
<section id="team">
  <div class="layar-dalam">
    <h3>Team Lyon Tour & Travel</h3>
    <div class="tim">
      <div><img src="fotoalfin.JPG"><h6>Alfin Nur Hidayatulloh</h6></div>
      <div><img src="dika.jpeg"><h6>Andika Dwi Santoso</h6></div>
      <div><img src="fotosania.jpeg"><h6>Denis Mawar Sania</h6></div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="contact-section">
  <div class="layar-dalam">
    <h2>Hubungi Kami</h2>
    <div class="contact-wrapper">
      <div class="contact-card">
        <img src="logo maps.png">
        <p>Jombang, Jawa Timur</p>
      </div>
      <div class="contact-card">
        <img src="loggo_wa_ijo-removebg-preview.png">
        <a href="https://wa.me/085608815962">085608815962</a>
      </div>
      <div class="contact-card">
        <img src="logo email.png">
        <a href="mailto:lyontourtravel@gmail.com">lyontourtravel@gmail.com</a>
      </div>
    </div>
  </div>
</section>

<!-- ================= DATA USER (ADMIN / TESTING) ================= -->
<section style="padding:40px">
  <h2>Data Akun Terdaftar</h2>

  <table border="1" cellpadding="10">
    <tr>
      <th>Email</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0) : ?>
      <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
          <td><?= htmlspecialchars($row['email']); ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else : ?>
      <tr>
        <td>Tidak ada data.</td>
      </tr>
    <?php endif; ?>
  </table>
</section>

</body>
</html>
