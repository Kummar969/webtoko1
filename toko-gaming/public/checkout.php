<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { header('Location: index.php'); exit; }

// Hitung total awal
$total = 0;
foreach ($cart as $it) {
    $price = isset($it['price']) ? (float)$it['price'] : 0;
    $qty = isset($it['quantity']) ? (int)$it['quantity'] : 0;
    $total += $price * $qty;
}

// === Diskon sederhana ===
$discountCode = $_POST['discount_code'] ?? '';
$discountAmount = 0;
$discountPercent = 0;

$validCoupons = [
    'DISKON10' => 10,
    'DISKON20' => 20,
    'HEMAT50'  => 50
];

if (isset($validCoupons[strtoupper($discountCode)])) {
    $discountPercent = $validCoupons[strtoupper($discountCode)];
    $discountAmount = $total * ($discountPercent / 100);
}

$finalTotal = $total - $discountAmount;

// === Checkout Konfirmasi ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_checkout'])) {
    $userId = $_SESSION['user_id'];
    $recipient_name = $_POST['recipient_name'] ?? '';
    $recipient_address = $_POST['recipient_address'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';

    if (empty($recipient_name) || empty($recipient_address) || empty($payment_method)) {
        die('Mohon lengkapi semua data penerima dan metode pembayaran.');
    }

    try {
        $pdo->beginTransaction();

        // Simpan order
        $stmtOrder = $pdo->prepare('INSERT INTO orders (user_id, recipient_name, recipient_address, payment_method, total, status, created_at) 
                                    VALUES (?, ?, ?, ?, ?, "pending", NOW())');
        $stmtOrder->execute([$userId, $recipient_name, $recipient_address, $payment_method, $finalTotal]);
        $orderId = $pdo->lastInsertId();

        // Simpan item
        $stmtItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($cart as $it) {
            $pid = $it['id'] ?? 0;
            $pname = $it['title'] ?? ($it['name'] ?? 'Produk Tidak Dikenal');
            $price = (float)($it['price'] ?? 0);
            $qty = (int)($it['quantity'] ?? 0);
            $subtotal = $price * $qty;
            $stmtItem->execute([$orderId, $pid, $pname, $price, $qty, $subtotal]);
            $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?')->execute([$qty, $pid]);
        }

        $pdo->commit();
        unset($_SESSION['cart']);
        header('Location: receipt.php?id=' . $orderId);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die('Checkout failed: ' . $e->getMessage());
    }
}

if (isset($_SESSION['username'])) {
    $pdo->prepare("INSERT INTO logs (username, action) VALUES (?, ?)")->execute([$_SESSION['username'], 'melakukan checkout']);
}
?>
<style>
  /* === GENERAL === */
body {
  font-family: "Poppins", sans-serif;
  background: #f5f6fa;
  color: #333;
  margin: 0;
  padding: 0;
}

h1 {
  text-align: center;
  background: linear-gradient(135deg, #4c6ef5, #3b5bdb);
  color: #fff;
  padding: 20px 0;
  margin: 0 0 30px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

/* === TABLE === */
table {
  width: 90%;
  margin: 0 auto;
  border-collapse: collapse;
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

th, td {
  border: 1px solid #ddd;
  padding: 12px 15px;
  text-align: center;
}

th {
  background: #e9ecef;
  font-weight: 600;
}

tr:nth-child(even) {
  background: #f9f9f9;
}

strong {
  color: #222;
}

/* === FORM CONTAINER === */
.checkout-form {
  width: 85%;
  max-width: 700px;
  margin: 30px auto;
  background: #fff;
  padding: 25px 30px;
  border-radius: 12px;
  box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

.checkout-form h2 {
  margin-top: 0;
  font-size: 22px;
  color: #364fc7;
  border-bottom: 2px solid #91a7ff;
  padding-bottom: 6px;
  margin-bottom: 20px;
}

/* === INPUT & TEXTAREA === */
input[type="text"], textarea, select {
  width: 100%;
  padding: 10px 12px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 15px;
  outline: none;
  transition: 0.3s;
}

input[type="text"]:focus,
textarea:focus,
select:focus {
  border-color: #4c6ef5;
  box-shadow: 0 0 6px rgba(76,110,245,0.3);
}

/* === BUTTONS === */
button {
  background: linear-gradient(135deg, #4c6ef5, #5f3dc4);
  color: white;
  padding: 10px 20px;
  font-size: 15px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: linear-gradient(135deg, #364fc7, #3b5bdb);
  transform: scale(1.02);
}

/* Kupon button */
.discount-section {
  margin-top: 15px;
  text-align: center;
}

.discount-section input {
  width: 70%;
  display: inline-block;
  margin-right: 10px;
}

/* === BACK LINK === */
p a {
  text-decoration: none;
  color: #4c6ef5;
  font-weight: 600;
}

p a:hover {
  text-decoration: underline;
}

/* === RESPONSIVE === */
@media (max-width: 768px) {
  table {
    width: 100%;
    font-size: 14px;
  }
  .checkout-form {
    width: 95%;
    padding: 20px;
  }
  button {
    width: 100%;
    margin-top: 10px;
  }
}
.konfirm-btn{
  margin-left: 13.4vw;
}
</style>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
  <!-- <link rel="stylesheet" href="../assets/css/checkout.css"> -->
  <title>Checkout</title>
</head>
<body>
  <h1>Checkout</h1>

  <table border="1" cellpadding="6">
    <tr>
      <th>Produk</th>
      <th>Harga</th>
      <th>Jumlah</th>
      <th>Subtotal</th>
    </tr>

    <?php foreach ($cart as $it): 
      $title = htmlspecialchars($it['title'] ?? $it['name'] ?? 'Produk Tidak Dikenal');
      $price = (float)($it['price'] ?? 0);
      $qty = (int)($it['quantity'] ?? 0);
    ?>
    <tr>
      <td><?= $title ?></td>
      <td>Rp <?= number_format($price, 0, ',', '.') ?></td>
      <td><?= $qty ?></td>
      <td>Rp <?= number_format($price * $qty, 0, ',', '.') ?></td>
    </tr>
    <?php endforeach; ?>

    <tr>
      <td colspan="3" style="text-align:left"><strong>Total Awal</strong></td>
      <td><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
    </tr>

    <?php if ($discountAmount > 0): ?>
    <tr>
      <td colspan="3" style="text-align:left; color:green;"><strong>Diskon (<?= $discountPercent ?>%)</strong></td>
      <td style="color:green;">- Rp <?= number_format($discountAmount, 0, ',', '.') ?></td>
    </tr>
    <?php endif; ?>

    <tr>
      <td colspan="3" style="text-align:left"><strong>Total Akhir</strong></td>
      <td><strong>Rp <?= number_format($finalTotal, 0, ',', '.') ?></strong></td>
    </tr>
  </table>

  <form method="post" class="checkout-form">
    <h2>📦 Data Penerima</h2>
    <label>Nama Penerima:</label><br>
    <input type="text" name="recipient_name" required><br><br>

    <label>Alamat Penerima:</label><br>
    <textarea name="recipient_address" rows="3" required></textarea><br><br>

    <label>Metode Pembayaran:</label><br>
    <select name="payment_method" required>
      <option value="">-- Pilih --</option>
      <option value="COD">Bayar di Tempat (COD)</option>
      <option value="Transfer Bank">Transfer Bank</option>
      <option value="E-Wallet">E-Wallet (Dana, OVO, Gopay)</option>
    </select><br><br>

    <div class="discount-section">
      <input type="text" name="discount_code" placeholder="Masukkan kode kupon" value="<?= htmlspecialchars($discountCode) ?>"><br>
      <button type="submit">Gunakan Kupon</button>
    </div><br>

    <button type="submit" name="confirm_checkout" class="konfirm-btn">Konfirmasi & Checkout</button>
    <p><a href="index.php">⬅️ Kembali ke Beranda</a></p>
  </form>
</body>
</html>
