<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../auth/login.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $desc = trim($_POST['description']);
  $price = floatval($_POST['price']);
  $stock = intval($_POST['stock']);
  $image = null;

  // Upload gambar
  if (!empty($_FILES['image']['name'])) {
    $image = basename($_FILES['image']['name']);
    $target = "../assets/img/" . $image;
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
  }

  // Simpan ke database
  $stmt = $pdo->prepare("INSERT INTO products (title, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
  $stmt->execute([$title, $desc, $price, $stock, $image]);

  // Redirect ke halaman admin setelah berhasil tambah
  header('Location: index.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Produk</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <div class="form-container">
    <h2>Tambah Produk Baru</h2>
    <form method="post" enctype="multipart/form-data">
      <label>Nama Produk:</label>
      <input type="text" name="title" required>

      <label>Deskripsi:</label>
      <textarea name="description" required></textarea>

      <label>Harga:</label>
      <input type="number" step="0.01" name="price" required>

      <label>Stok:</label>
      <input type="number" name="stock" required>

      <label>Gambar Produk:</label>
      <input type="file" name="image" accept="image/*">

      <button type="submit" class="btn-save">Simpan</button>
      <a href="index.php" class="btn-cancel">Batal</a>
    </form>
  </div>
</body>
</html>
