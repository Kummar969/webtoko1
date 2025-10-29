<?php
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'pelanggan'; // default pelanggan

    if ($username && $password) {
        // Cek apakah username sudah ada
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $error = "Username sudah digunakan.";
        } else {
            // Insert user baru dengan role
            $role = 'customer'; // default role
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, md5($password), $role]);
            $success = "Akun berhasil dibuat! Silakan login.";
        }
    } else {
        $error = "Harap isi semua kolom.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Akun</title>
<link rel="stylesheet" href="../assets/css/login.css">
<link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
</head>
<body>

<div class="login-container">
  <h2>Daftar Akun Baru</h2>

  <?php if($error): ?><p class="error-msg"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <?php if($success): ?><p class="success-msg"><?= htmlspecialchars($success) ?></p><?php endif; ?>

  <form method="post" class="login-form">
    <div class="input-group">
      <label>Username</label>
      <input type="text" name="username" required placeholder="Masukkan username">
    </div>

    <div class="input-group">
      <label>Password</label>
      <input type="password" name="password" required placeholder="Masukkan password">
    </div>  

    <button type="submit" class="btn-login">Daftar</button>
  </form>

  <p class="footer-text">Sudah punya akun? <a href="login.php">Login di sini</a></p>
</div>

</body>
</html>
