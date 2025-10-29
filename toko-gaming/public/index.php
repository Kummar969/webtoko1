<?php
require_once __DIR__ . '/../config/db.php';
session_start();
$pdo = getPDO();

// Cek status login
$user_role = $_SESSION['role'] ?? null; // 'admin' atau 'customer'
$username  = $_SESSION['username'] ?? '';

// Ambil produk
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
  <title>Hik Store | Home</title>
  <link rel="stylesheet" href="../assets/css/style1.css">
</head>
<body>

<<!-- 🌐 Navbar -->
<nav class="navbar">
  <div class="nav-left">
    <a href="index.php" class="logo">
      <img src="../assets/img/Icon1_Hik.png" alt="Hik Store Logo" class="logo-img">
      Hik Store
    </a>
  </div>

  <div class="nav-center">
    <a href="index.php#produk">Produk</a>
    <a href="about.php">About</a>
  </div>

  <div class="nav-right">
    <?php if ($user_role): ?>
      <span class="user-role">
        <?= $user_role === 'admin' ? '👑 Admin' : '👤 Pelanggan' ?>
      </span>
      <a href="../auth/logout.php" class="btn-logout">Logout</a>
    <?php else: ?>
      <a href="../auth/login.php" class="btn-login">Login</a>
      <a href="../auth/register.php" class="btn-register">Daftar</a>
    <?php endif; ?>
  </div>
</nav>

<!-- 🏠 Produk -->
<div id="produk" class="product-grid">
  <?php foreach ($products as $p): ?>
    <div class="product-card">
      <a href="product_detail.php?id=<?= $p['id'] ?>" class="product-link">
        <div class="image-container">
          <img class="image_product" src="../assets/img/<?= htmlspecialchars($p['image'] ?: 'no-image.png') ?>" alt="<?= htmlspecialchars($p['title']) ?>">
        </div>
      </a>

      <div class="product-info">
        <h3 class="title"><?= htmlspecialchars($p['title']) ?></h3>
        <p class="description"><?= htmlspecialchars($p['description']) ?></p>
      </div>
      
      <div class="price-stock">
        <strong class="price">Rp<?= number_format($p['price'], 0, ',', '.') ?></strong>
        <p class="stock">Stok: <?= htmlspecialchars($p['stock']) ?></p>
      </div>

      <div class="btn-container">
        <!-- Tombol Tambah ke Keranjang -->
        <form action="cart_action.php" method="get" class="cart-form">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button type="submit" class="btn-cart-add">+ Keranjang</button>
        </form>

        <!-- Tombol Beli Sekarang (langsung checkout) -->
        <!-- <form action="checkout_now.php" method="post" class="checkout-form">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button type="submit" class="btn-buy-now">Beli Sekarang</button>
        </form> -->
      </div>
    </div>
  <?php endforeach; ?>
</div>

<a href="cart.php" class="btn-cart-page">🛒 Lihat Keranjang</a>

</body>
</html>
