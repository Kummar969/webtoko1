<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../auth/login.php');
  exit;
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
  echo "Produk tidak ditemukan.";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $desc = $_POST['description'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];

  // cek jika upload gambar baru
  $image = $product['image'];
  if (!empty($_FILES['image']['name'])) {
    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../assets/img/" . $image);
  }

  $stmt = $pdo->prepare("UPDATE products SET title=?, description=?, price=?, stock=?, image=? WHERE id=?");
  $stmt->execute([$title, $desc, $price, $stock, $image, $id]);
  header('Location: index.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Produk</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
</head>
<body>
  <div class="form-container">
    <h2>Edit Produk</h2>
    <form method="post" enctype="multipart/form-data">
      <label>Nama Produk:</label>
      <input type="text" name="title" value="<?= htmlspecialchars($product['title']) ?>" required>

      <label>Deskripsi:</label>
      <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>

      <label>Harga:</label>
      <input type="number" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

      <label>Stok:</label>
      <input type="number" name="stock" value="<?= htmlspecialchars($product['stock']) ?>" required>

      <label>Gambar Sekarang:</label><br>
      <img src="../assets/img/<?= htmlspecialchars($product['image'] ?: 'no-image.png') ?>" width="120"><br><br>
      <label>Ubah Gambar (opsional):</label>
      <input type="file" name="image" accept="image/*">

      <button type="submit" class="btn-save">Perbarui</button>
      <a href="index.php" class="btn-cancel">Batal</a>
    </form>
  </div>
</body>
</html>
