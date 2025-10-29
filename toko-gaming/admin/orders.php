<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

// Pastikan hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../auth/login.php');
  exit;
}

// Hapus order jika ada request
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];

  // Hapus data di order_items dulu (biar tidak orphan)
  $pdo->prepare("DELETE FROM order_items WHERE order_id = ?")->execute([$id]);

  // Baru hapus order-nya
  $pdo->prepare("DELETE FROM orders WHERE id = ?")->execute([$id]);

  header('Location: orders.php?deleted=1');
  exit;
}

// Ambil semua order
$stmt = $pdo->query("
  SELECT o.id, o.total, o.created_at, u.username
  FROM orders o
  JOIN users u ON o.user_id = u.id
  ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Rekap Penjualan | Admin</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
  <style>
    .action-buttons {
      display: flex;
      gap: 10px;
      justify-content: center;
    }
    .btn-delete {
      background-color: #e74c3c;
      color: white;
      border: none;
      padding: 6px 10px;
      border-radius: 5px;
      text-decoration: none;
      transition: 0.3s;
    }
    .btn-delete:hover {
      background-color: #c0392b;
    }
  </style>
  <script>
    function confirmDelete(id) {
      if (confirm('Apakah Anda yakin ingin menghapus pesanan ini?')) {
        window.location = 'orders.php?delete=' + id;
      }
    }
  </script>
</head>
<body>
<div class="admin-container">
  <h1>📦 Rekap Penjualan</h1>
  <a href="index.php" class="btn-cancel">← Kembali ke Panel Admin</a>

  <?php if (isset($_GET['deleted'])): ?>
    <p style="color: green; font-weight: bold;">✅ Pesanan berhasil dihapus.</p>
  <?php endif; ?>

  <table class="admin-table">
    <thead>
      <tr>
        <th>ID Order</th>
        <th>Pelanggan</th>
        <th>Tanggal</th>
        <th>Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
      <tr>
        <td>#<?= $o['id'] ?></td>
        <td><?= htmlspecialchars($o['username']) ?></td>
        <td><?= $o['created_at'] ?></td>
        <td>Rp<?= number_format($o['total'], 0, ',', '.') ?></td>
        <td>
          <div class="action-buttons">
            <a href="order_detail.php?id=<?= $o['id'] ?>" class="btn-edit">Lihat Detail</a>
            <a href="javascript:void(0)" onclick="confirmDelete(<?= $o['id'] ?>)" class="btn-delete">Hapus</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
