<?php
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->query("
        SELECT o.id, u.username, o.total, o.status, o.created_at
        FROM orders o
        JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC
        LIMIT 20
    ");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'data' => $orders
    ], JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal mengambil data pesanan',
        'error' => $e->getMessage()
    ]);
}
