<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header('Location: ../auth/login.php');
  exit;
}

// Tambah produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
  $stmt = $pdo->prepare('INSERT INTO products (title, price, stock) VALUES (?, ?, ?)');
  $stmt->execute([$_POST['title'], $_POST['price'], $_POST['stock']]);
  header('Location: products.php');
  exit;
}

// Hapus produk
if (isset($_GET['delete'])) {
  $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
  $stmt->execute([$_GET['delete']]);
  header('Location: products.php');
  exit;
}

// Ambil semua produk
$products = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Produk - Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/app.js" defer></script>
</head>
<body>
<header>
  <h1>Kelola Produk</h1>
  <nav>
    <a href="index.php">Dashboard</a> |
    <a href="orders.php">Rekap Pesanan</a> |
    <a href="../auth/logout.php">Logout</a>
  </nav>
</header>

<main>
  <div class="admin-header">
    <h2>Daftar Produk</h2>
    <a href="product_edit.php" class="btn">Tambah Produk</a>
  </div>

  <table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php foreach ($products as $p): ?>
      <tr>
        <td><?=$p['id']?></td>
        <td><?=htmlspecialchars($p['title'])?></td>
        <td>Rp <?=number_format($p['price'],0,',','.')?></td>
        <td><?=$p['stock']?></td>
        <td>
          <a href="product_edit.php?id=<?=$p['id']?>">Edit</a> |
          <a href="#" onclick="confirmDelete('products.php?delete=<?=$p['id']?>')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</main>
</body>
</html>
