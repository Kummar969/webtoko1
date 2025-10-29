<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

// Compatibility shim:
// beberapa implementasi menyimpan data user di $_SESSION['user'] (array) sementara yang lain di $_SESSION['role'], dsb.
// Jika aplikasi kamu menyet ke $_SESSION['user'] sebelumnya, kita sinkronkan agar halaman admin tidak error.
if (!isset($_SESSION['role']) && isset($_SESSION['user']) && is_array($_SESSION['user'])) {
    if (isset($_SESSION['user']['role'])) {
        $_SESSION['role'] = $_SESSION['user']['role'];
    }
    if (isset($_SESSION['user']['username'])) {
        $_SESSION['username'] = $_SESSION['user']['username'];
    }
}

// pastikan hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../auth/login.php');
  exit;
}

// ambil data produk
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin | Hik Store</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
</head>
<body>
  <div class="admin-container">
    <h1>👑 Panel Admin - Hik Store</h1>

    <!-- ACTION BUTTONS -->
    <div class="admin-actions" style="margin-bottom:16px;">
      <a href="product_add.php" class="btn-add">+ Tambah Produk</a>
      <a href="../auth/logout.php" class="btn-logout">Logout</a>
      <a href="../admin/orders.php" class="btn-orders">Orders</a>

      <!-- tombol pemantauan baru (hanya admin melihat ini) -->
      <a href="../admin/monitor_interaction.php" class="btn-monitor">📊 Interaksi Pelanggan</a>
      <a href="../admin/monitor_active.php" class="btn-monitor">🧑‍💻 User Aktif</a>
    </div>

    <table class="admin-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Gambar</th>
          <th>Nama Produk</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><img src="../assets/img/<?= htmlspecialchars($p['image'] ?: 'no-image.png') ?>" width="80" alt="img-<?= $p['id'] ?>"></td>
          <td><?= htmlspecialchars($p['title']) ?></td>
          <td>Rp<?= number_format($p['price'], 0, ',', '.') ?></td>
          <td><?= htmlspecialchars($p['stock']) ?></td>
          <td>
            <a href="product_edit.php?id=<?= $p['id'] ?>" class="btn-edit">Edit</a>
            <a href="product_delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Yakin hapus produk ini?')" class="btn-delete">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
