<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

// pastikan keranjang ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// === Aksi Tambah ke Keranjang ===
if ($action === 'add' && $id > 0) {
    $stmt = $pdo->prepare("SELECT id, title, price, image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'id' => $product['id'],
                'name' => $product['title'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }
    }
    header("Location: cart.php");
    exit;
}

// === Aksi Kurangi Jumlah ===
if ($action === 'minus' && $id > 0) {
    if (isset($_SESSION['cart'][$id])) {
        if ($_SESSION['cart'][$id]['quantity'] > 1) {
            $_SESSION['cart'][$id]['quantity']--;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
    header("Location: cart.php");
    exit;
}

// === Aksi Hapus ===
if ($action === 'remove' && $id > 0) {
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// === Data keranjang untuk ditampilkan ===
$cart = $_SESSION['cart'];
$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
  <title>Keranjang Belanja</title>
  <link rel="stylesheet" href="../assets/css/cart.css">
</head>
<body>
<div class="cart-container">
  <h1>🛒 Keranjang Belanja</h1>

<?php if (empty($cart)): ?>
  <p class="empty-cart">Keranjang Anda kosong 😢</p>
  <p><a href="index.php" class="btn-back">Kembali ke Beranda</a></p>
<?php else: ?>
  <table class="cart-table">
    <tr>
      <th>Gambar</th>
      <th>Nama Produk</th>
      <th>Harga</th>
      <th>Jumlah</th>
      <!-- <th>Subtotal</th> -->
      <th>Aksi</th>
    </tr>
    <?php foreach ($cart as $item): 
      $subtotal = $item['price'] * $item['quantity'];
      $total += $subtotal;
    ?>
    <tr>
      <td class="title_cart_publik"><img src="../assets/img/<?= htmlspecialchars($item['image'] ?: 'no-image.png') ?>" width="80"></td>
      <td><?= htmlspecialchars($item['name']) ?></td>
      <td>Rp<?= number_format($item['price'], 0, ',', '.') ?></td>

      <!-- 🔢 Tombol tambah/kurang -->
      <td class="quantity-cell">
        <a href="cart.php?action=minus&id=<?= $item['id'] ?>" class="btn-qty">−</a>
        <span class="qty"><?= $item['quantity'] ?></span>
        <a href="cart.php?action=add&id=<?= $item['id'] ?>" class="btn-qty">+</a>
      </td>

      <td><a href="cart.php?action=remove&id=<?= $item['id'] ?>" class="btn-remove">Hapus</a></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <h3 class="total">Total: Rp<?= number_format($total, 0, ',', '.') ?></h3>

  <div class="checkout-links">
    <a href="index.php" class="btn-back">← Tambah Produk Lagi</a>
    <a href="checkout.php" class="btn-checkout">Lanjut ke Checkout →</a>
  </div>
<?php endif; ?>
</div>
</body>
</html>
