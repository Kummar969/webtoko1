<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// Ambil data interaksi pelanggan dari tabel logs
$stmt = $pdo->query("SELECT * FROM logs ORDER BY created_at DESC");
$interactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monitor Interaksi Pelanggan</title>
<link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
<link rel="stylesheet" href="../assets/css/monitor_interaction.css">
</head>
<body>

<header>📊 Monitor Interaksi Pelanggan</header>

<div class="container">
    <h2>Aktivitas Pengguna di Website</h2>

    <?php if (count($interactions) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Aksi</th>
                <th>Waktu</th>
                <th>Hapus</th>
                <div style="text-align:center; margin-top: -30px; margin-bottom: 20px;">
                    <a href="index.php" class="btn-back">← Kembali ke Dashboard</a>
                </div>
                <div class="toolbar" style="text-align:center; margin-top: -10px; margin-bottom: 20px;">
                <button id="btn-refresh" class="btn-refresh">🔄 Refresh Data</button>
                </div>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($interactions as $i => $log): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($log['username']) ?></td>
                <td><?= htmlspecialchars($log['action']) ?></td>
                <td><?= htmlspecialchars($log['created_at']) ?></td>
                <td class="action">
                    <form method="post" action="delete_log.php" onsubmit="return confirm('Yakin ingin menghapus log ini?')">
                        <input type="hidden" name="id" value="<?= $log['id'] ?>">
                        <button type="submit" class="btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="empty">Belum ada interaksi pengguna.</p>
    <?php endif; ?>

</div>
<script>
document.getElementById('btn-refresh').addEventListener('click', function() {
    fetch('monitor_interaction_data.php')
      .then(res => res.text())
      .then(html => {
          document.querySelector('tbody').innerHTML = html;
      })
      .catch(err => alert('Gagal memuat data: ' + err));
});
</script>

</body>
</html>
