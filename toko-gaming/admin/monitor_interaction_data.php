<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

// Pastikan masih admin (session masih aktif)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo "<tr><td colspan='5'>❌ Akses ditolak</td></tr>";
    exit;
}

$stmt = $pdo->query("SELECT * FROM logs ORDER BY created_at DESC");
$interactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($interactions) === 0) {
    echo "<tr><td colspan='5' style='text-align:center;'>Belum ada interaksi pengguna.</td></tr>";
    exit;
}

foreach ($interactions as $i => $log): ?>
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
