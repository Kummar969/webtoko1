<?php
require_once __DIR__ . '/config/db.php';
$pdo = getPDO();

$stmt = $pdo->query("SELECT NOW()");
echo "✅ Koneksi sukses: " . $stmt->fetchColumn();
