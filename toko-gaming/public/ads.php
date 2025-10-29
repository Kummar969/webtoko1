<?php
session_start();

// Pastikan hanya pelanggan yang bisa masuk ke halaman ini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Selamat Datang di Hik Store</title>
  <link rel="stylesheet" href="../assets/css/ads.css">
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
</head>
<body>
  <div class="ads-container">
    <div class="ads-card" id="adsCard">
      <h1>🎉 Selamat Datang di <span>Hik Store</span>!</h1>
      <p class="tagline">Temukan produk terbaik dengan harga terbaik 🔥</p>
      
      <div class="promo-banner">
        <h2>💥 Promo Spesial Minggu Ini!</h2>
        <p>Dapatkan <strong>diskon hingga 30%</strong> untuk semua produk pilihan!</p>
      </div>

      <div class="buttons">
        <button class="btn-primary" id="enterButton">Masuk ke Toko 🛍️</button>
      </div>
    </div>

    <!-- Produk Baru -->
    <div class="new-products" id="newProducts">
      <h2>🆕 Produk Terbaru</h2>
      <div class="product-list">
        <div class="product-card">
          <img src="../assets/img/produk32.jpg" alt="Produk 1">
          <h3>Jaket Bomber Pria</h3>
          <p>Rp 250.000</p>
        </div>
        <div class="product-card">
          <img src="../assets/img/produk31,jpg.jpg" alt="Produk 2">
          <h3>Sepatu Sneaker</h3>
          <p>Rp821.316</p>
        </div>
        <div class="product-card">
          <img src="../assets/img/produk-33.jpg" alt="Produk 3">
          <h3>Kemeja Kasual</h3>
          <p>Rp 180.000</p>
        </div>
      </div>
        <a href="index.php" class="btn-shop">Lihat Semua Produk →</a>
        <!-- <a href="https://wa.me/6281234567890" class="btn-shop-reverse">Hubungi Kami 📞</a> -->
    </div>
  </div>

  <script>
    const btn = document.getElementById('enterButton');
    const card = document.getElementById('adsCard');
    const products = document.getElementById('newProducts');

    btn.addEventListener('click', () => {
      // Tambahkan animasi naik
      card.classList.add('move-up');

      // Setelah animasi selesai (1 detik), tampilkan produk
      setTimeout(() => {
        card.style.display = 'none';
        products.classList.add('show');
      }, 1000);
    });
  window.addEventListener('load', () => {
    setTimeout(() => {
      document.querySelector('.btn-shop').classList.add('show-btn');
    }, 1000); // muncul setelah 1 detik
  });

  </script>
</body>
</html>
