<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Monitor Pengguna Aktif</title>
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
  <link rel="stylesheet" href="../assets/css/monitor_active.css">
</head>
<body>

<h2>🧑‍💻 Pengguna yang Sedang Aktif</h2>

<?php
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

$stmt = $pdo->query("SELECT username, role, last_login FROM users WHERE is_active = 1");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$users) {
    echo "<p>Tidak ada user yang sedang login saat ini.</p>";
} else {
    echo "<table class='table'>";
    echo "<tr><th>Username</th><th>Role</th><th>Terakhir Login</th></tr>";
    foreach ($users as $u) {
        echo "<tr>
                <td>{$u['username']}</td>
                <td>{$u['role']}</td>
                <td>{$u['last_login']}</td>
              </tr>";
    }
    echo "</table>";
}
?>

<a href="index.php" class="btn-back">← Kembali ke Dashboard</a>

</body>
</html>
