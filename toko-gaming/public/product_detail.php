<?php
require_once __DIR__ . '/../config/db.php';
session_start();

try {
    $pdo = getPDO();
    // aktifkan exception mode (jika belum di db.php)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    // Jika koneksi DB gagal, tampilkan pesan yang jelas
    die("Gagal koneksi database: " . htmlspecialchars($e->getMessage()));
}

// ambil id produk dari query string dan pastikan integer positif
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die("ID produk tidak valid.");
}

// Ambil data produk
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Query error: " . htmlspecialchars($e->getMessage()));
}

if (!$product) {
    die("Produk tidak ditemukan!");
}

// Update view counter dengan try/catch, tapi jangan ganggu tampilan jika gagal
try {
    $upd = $pdo->prepare("UPDATE products SET views = COALESCE(views,0) + 1 WHERE id = ?");
    $upd->execute([$id]);
    // juga update local $product['views'] supaya langsung tampil di halaman
    $product['views'] = (isset($product['views']) ? (int)$product['views'] : 0) + 1;
} catch (Exception $e) {
    // Catat (jika ingin) atau abaikan, jangan hentikan page
    error_log("Gagal update views: " . $e->getMessage());
    // biarkan product['views'] tetap seperti nilai di DB
    $product['views'] = $product['views'] ?? 0;
}
?>
<style>
  /* === Global Reset === */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', Arial, sans-serif;
}

body {
  background: #f8f9fa;
  color: #333;
  line-height: 1.6;
  min-height: 100vh;
}

/* === Navbar === */
.navbar {
  background: #222;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 8%;
  position: sticky;
  top: 0;
  z-index: 1000;
}

.navbar .logo {
  font-weight: bold;
  color: #fff;
  font-size: 22px;
  text-decoration: none;
}
.navbar .logo-img {
  width: 40px;
  height: 40px;
  margin-right: 10px;
  border-radius: 8px;
  object-fit: cover;
}

.navbar a {
  color: #ddd;
  text-decoration: none;
  margin: 0 12px;
  transition: color 0.2s ease-in-out;
}

.navbar a:hover {
  color: #00c3ff;
}

/* === Product Detail Layout === */
.product-detail {
  display: flex;
  flex-wrap: wrap;
  gap: 30px;
  background: white;
  margin: 40px auto;
  max-width: 1100px;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.detail-image {
  flex: 1 1 40%;
  text-align: center;
}

.detail-image img {
  width: 280px;
  height: auto;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,0,0,0.15);
  transition: transform 0.3s ease;
}

.detail-image img:hover {
  transform: scale(1.05);
}


.detail-info {
  flex: 1 1 55%;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.detail-info h1 {
  font-size: 28px;
  margin-bottom: 10px;
  color: #222;
}

.detail-desc {
  color: #555;
  margin: 15px 0;
  font-size: 15px;
}

.detail-price {
  font-size: 24px;
  color: #e63946;
  font-weight: bold;
  margin-top: 10px;
}

.detail-stock {
  margin: 10px 0;
  font-size: 16px;
  color: #007b5e;
}

/* === Button Styles === */
.btn-container {
  display: flex;
  gap: 10px;
  margin-top: 20px;
}

.btn-cart-add,
.btn-buy-now,
.btn-fav {
  border: none;
  padding: 12px 18px;
  border-radius: 8px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.25s;
}

.btn-cart-add {
  background: #007bff;
  color: white;
}

.btn-cart-add:hover {
  background: #005ecb;
}

.btn-buy-now {
  background: #ff8800;
  color: white;
}

.btn-buy-now:hover {
  background: #e67000;
}

.btn-fav {
  background: #dc3545;
  color: white;
  margin-top: 10px;
}

.btn-fav:hover {
  background: #b02a37;
}

/* === Review Section === */
.review-section {
  max-width: 1000px;
  margin: 50px auto;
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.review-section h2 {
  font-size: 22px;
  margin-bottom: 15px;
  border-bottom: 2px solid #eee;
  padding-bottom: 5px;
}

.review-item {
  border-bottom: 1px solid #eee;
  padding: 12px 0;
}

.review-item strong {
  color: #333;
}

.review-item p {
  margin-top: 4px;
  color: #444;
}

.review-item small {
  color: #888;
}

.stars {
  color: #ffbb00;
  margin-left: 8px;
}

.review-form {
  margin-top: 20px;
  display: flex;
  flex-direction: column;
}

.review-form select,
.review-form textarea {
  margin-bottom: 10px;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 15px;
}

.review-form button {
  background: #28a745;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
}

.review-form button:hover {
  background: #1f8536;
}

/* === Spesifikasi Section === */
.spec-section {
  max-width: 1000px;
  margin: 40px auto;
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.btn-toggle {
  background: #6c757d;
  color: white;
  padding: 10px 16px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-weight: 500;
  transition: background 0.2s ease;
}

.btn-toggle:hover {
  background: #555;
}

/* === Order Section === */
.order-section {
  max-width: 1000px;
  margin: 30px auto;
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.order-section label {
  font-weight: bold;
}

.order-section input {
  width: 80px;
  margin-left: 10px;
  padding: 6px;
  border-radius: 6px;
  border: 1px solid #ccc;
  text-align: center;
}

/* === Breadcrumb & Views === */
.breadcrumb {
  max-width: 1000px;
  margin: 20px auto;
  color: #666;
  font-size: 14px;
}

.breadcrumb a {
  color: #007bff;
  text-decoration: none;
}

.breadcrumb a:hover {
  text-decoration: underline;
}

.views {
  max-width: 1000px;
  margin: 20px auto;
  font-size: 14px;
  color: #777;
}

/* === Responsive === */
@media (max-width: 768px) {
  .product-detail {
    flex-direction: column;
    text-align: center;
  }

  .detail-info {
    align-items: center;
  }

  .btn-container {
    flex-direction: column;
  }

  .navbar {
    flex-direction: column;
    text-align: center;
  }
}
/* === Action Buttons (Favorite + Back) === */
.action-buttons {
  text-align: center;
  margin: 40px auto 20px;
}

.btn-fav {
  background: #dc3545;
  color: white;
  border: none;
  padding: 12px 22px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.25s ease;
}

.btn-fav:hover {
  background: #b02a37;
  transform: scale(1.05);
}

.btn-back {
  display: inline-block;
  margin-top: 10px;
  background: #6c757d;
  color: white;
  /* padding: 115px 115px; */
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.25s ease;
}

.btn-back:hover {
  background: #5a6268;
  transform: scale(1.05);
}
/* === Grid Tombol Aksi 2x2 === */
.action-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 15px;
  max-width: 500px;
  /* margin: 40px auto; */
  margin-top: -20px auto;
  margin-bottom: 40px auto;
  margin-right: 40px auto;
  margin-left: 40px auto;
  text-align: center;
}

/* Tombol umum */
.action-grid button,
.action-grid a {
  display: block;
  padding: 12px;
  border-radius: 8px;
  text-decoration: none;
  color: white;
  font-weight: 600;
  font-size: 15px;
  text-align: center;
  transition: 0.25s ease;
}

/* Tombol spesifik */
.btn-cart-add { background: #3498db; }
.btn-cart-add:hover { background: #2980b9; }

.btn-buy-now { background: #27ae60; }
.btn-buy-now:hover { background: #1e8449; }

.btn-fav { background: #dc3545; }
.btn-fav:hover { background: #b02a37; }

.btn-back { background: #6c757d; }
.btn-back:hover { background: #5a6268; }

/* Responsive */
@media (max-width: 600px) {
  .action-grid {
    grid-template-columns: 1fr;
  }
}
/* === Grid Tombol Aksi 2x2 === */
.action-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 15px;
  max-width: 520px;
  margin: 40px auto;
  text-align: center;
}

/* Tombol umum */
.action-grid button,
.action-grid a {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 55px; /* Semua tombol tinggi sama */
  width: 100%;
  border-radius: 8px;
  text-decoration: none;
  color: #fff;
  font-weight: 600;
  font-size: 15px;
  text-align: center;
  border: none;
  transition: all 0.25s ease;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Tombol warna spesifik */
.btn-cart-add { background: #3498db; }
.btn-cart-add:hover { background: #2980b9; transform: translateY(-2px); }

.btn-buy-now { background: #27ae60; }
.btn-buy-now:hover { background: #1e8449; transform: translateY(-2px); }

.btn-fav { background: #dc3545; }
.btn-fav:hover { background: #b02a37; transform: translateY(-2px); }

.btn-back { background: #6c757d; }
.btn-back:hover { background: #5a6268; transform: translateY(-2px); }

/* Hover efek glow halus */
.action-grid button:hover,
.action-grid a:hover {
  box-shadow: 0 0 12px rgba(255,255,255,0.3);
}

/* Responsif (HP / tablet) */
@media (max-width: 600px) {
  .action-grid {
    grid-template-columns: 1fr;
  }
  .action-grid button,
  .action-grid a {
    height: 50px;
  }
}
img{
  margin-bottom: -12px;
}
</style>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($product['title']) ?> | Hik Store</title>
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
  <link rel="stylesheet" href="/assets/css/product_detail.css">
</head>
<body>

<nav class="navbar">
  <div class="nav-left">
    <a href="index.php" class="logo">
    <img src="../assets/img/Icon1_Hik.png" alt="Hik Store Logo" class="logo-img">Hik Store</a>
  </div>
  <div class="nav-center">
    <a href="index.php">Beranda</a>
    <a href="index.php#produk">Produk</a>
    <a href="about.php">About</a>
  </div>
</nav>

<div class="breadcrumb" style="margin-top:14px;">
  <!-- <a href="index.php">Beranda</a> > -->
  <a href="index.php#produk">Produk</a> >
  <span><?= htmlspecialchars($product['title']) ?></span>
</div>

<div class="product-detail">
  <div class="detail-image">
    <img src="../assets/img/<?= htmlspecialchars($product['image'] ?: 'no-image.png') ?>" alt="<?= htmlspecialchars($product['title']) ?>">
  </div>

  <div class="detail-info">
    <h1><?= htmlspecialchars($product['title']) ?></h1>
    <p class="detail-desc"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
    <p class="detail-price">💰 Rp<?= number_format($product['price'], 0, ',', '.') ?></p>
    <p class="detail-stock">📦 Stok: <?= htmlspecialchars($product['stock']) ?></p>

<div class="action-grid">
  <form action="cart_action.php" method="get">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <button type="submit" class="btn-cart-add">🛒 Tambah ke Keranjang</button>
  </form>

  <form action="checkout.php" method="get">
    <input type="hidden" name="direct_id" value="<?= $product['id'] ?>">
    <button type="submit" class="btn-buy-now">⚡ Beli Sekarang</button>
  </form>

  <a href="index.php" class="btn-back">⬅️ Kembali</a>

  <!-- <form action="wishlist_action.php" method="post">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <button type="submit" class="btn-fav">❤️ Tambah ke Favorit</button>
  </form> -->

</div>

  </div>
</div>

<!-- Review Section (tetap seperti yang kamu masukkan) -->
<!-- <section class="review-section">
  <h2>💬 Ulasan Pelanggan</h2>
  <?php
  // Ambil ulasan
  try {
    $rev = $pdo->prepare("SELECT * FROM reviews WHERE product_id = ? ORDER BY created_at DESC");
    $rev->execute([$product['id']]);
    $reviews = $rev->fetchAll();
  } catch (Exception $e) {
    $reviews = [];
  }
  ?>

  <?php if ($reviews): ?>
    <?php foreach ($reviews as $r): ?>
      <div class="review-item">
        <strong><?= htmlspecialchars($r['username']) ?></strong>
        <span class="stars"><?= str_repeat("⭐", (int)$r['rating']) ?></span>
        <p><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
        <small><?= htmlspecialchars($r['created_at']) ?></small>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Belum ada ulasan untuk produk ini.</p>
  <?php endif; ?>

  <?php if (isset($_SESSION['username'])): ?>
  <form method="post" action="add_review.php" class="review-form">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <label>Rating:</label>
    <select name="rating" required>
      <option value="">Pilih...</option>
      <option>1</option><option>2</option><option>3</option><option>4</option><option>5</option>
    </select>
    <textarea name="comment" placeholder="Tulis ulasanmu..." required></textarea>
    <button type="submit">Kirim</button>
  </form>
  <?php else: ?>
    <p><em>Silakan <a href="../auth/login.php">login</a> untuk memberikan ulasan.</em></p>
  <?php endif; ?>
</section> -->

<!-- spesifikasi, ongkir, views, breadcrumb -->




<div class="spec-section" style="margin-top:16px;">
  <button class="btn-toggle" onclick="toggleSpec()">📋 Spesifikasi Lengkap</button>
  <div id="specDetail" class="hidden">
    <p><?= nl2br(htmlspecialchars($product['description'] ?? 'Belum ada detail tambahan.')) ?></p>
  </div>
</div>

<script>
function toggleSpec(){
  const el = document.getElementById('specDetail');
  el.classList.toggle('hidden');
}
</script>

<div class="order-section" style="margin-top:12px;">
  <label>Jumlah:</label>
  <input type="number" id="qtyInput" name="qty" min="1" max="<?= (int)$product['stock'] ?>" value="1" required>
  <p>🚚 Estimasi Ongkir: <span id="ongkir">Rp10.000</span></p>
</div>
<script>
document.getElementById('qtyInput').addEventListener('input', e=>{
  let qty = parseInt(e.target.value) || 1;
  document.getElementById('ongkir').textContent = 'Rp' + (10000 * qty).toLocaleString('id-ID');
});
</script>

<p class="views">👁️ Dilihat <?= (int)$product['views'] ?> kali</p>

</body>
</html>
