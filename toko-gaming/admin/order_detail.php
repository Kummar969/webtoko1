<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../auth/login.php');
  exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { echo "ID order tidak valid"; exit; }

$stmt = $pdo->prepare("
  SELECT o.*, u.username
  FROM orders o
  JOIN users u ON o.user_id = u.id
  WHERE o.id = ?
");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) { echo "Order tidak ditemukan"; exit; }

$stmtItems = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmtItems->execute([$id]);
$items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Pesanan #<?= $id ?></title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-container">
  <h2>🧾 Detail Pesanan #<?= $order['id'] ?></h2>
  <p><strong>Pelanggan:</strong> <?= htmlspecialchars($order['username']) ?></p>
  <p><strong>Tanggal:</strong> <?= $order['created_at'] ?></p>

  <table class="admin-table">
    <thead>
      <tr>
        <th>Nama Produk</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
      <tr>
        <td><?= htmlspecialchars($it['product_name']) ?></td>
        <td><?= $it['quantity'] ?></td>
        <td>Rp<?= number_format($it['price'], 0, ',', '.') ?></td>
        <td>Rp<?= number_format($it['subtotal'], 0, ',', '.') ?></td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="3" style="text-align:right"><strong>Total</strong></td>
        <td><strong>Rp<?= number_format($order['total'], 0, ',', '.') ?></strong></td>
      </tr>
    </tbody>
  </table>

  <a href="orders.php" class="btn-cancel">← Kembali ke Rekap</a>
</div>
</body>
</html>
