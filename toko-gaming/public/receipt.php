<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

$orderId = $_GET['id'] ?? 0;
if (!$orderId) { die("ID pesanan tidak ditemukan."); }

$stmt = $pdo->prepare("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) { die("Pesanan tidak ditemukan."); }

$stmtItems = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmtItems->execute([$orderId]);
$items = $stmtItems->fetchAll();

$statusSteps = ['Packing', 'Menunggu Kurir', 'Dalam Pengiriman', 'Penyortiran', 'Selesai'];
$currentStep = array_search($order['status'], $statusSteps);
if ($currentStep === false) $currentStep = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Nota Pesanan #<?= htmlspecialchars($order['id']) ?></title>
  <link rel="icon" type="png" href="../assets/img/Icon1_Hik.png">
  <style>
    body {
      font-family: 'Segoe UI', Arial;
      background:#f7f9fb;
      margin: 0;
      padding: 20px;
      color: #333;
    }
    .container {
      max-width: 800px;
      background: white;
      margin: auto;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    h1 { text-align:center; color:#222; }
    table {
      width:100%;
      border-collapse: collapse;
      margin-top:20px;
    }
    th, td {
      border:1px solid #ddd;
      padding:10px;
      text-align:center;
    }
    th { background:#f0f0f0; }
    .info {
      margin-top:20px;
      background:#f9fafc;
      padding:15px;
      border-radius:8px;
    }
    .info p { margin:5px 0; }
    .progress-container {
      margin-top: 30px;
    }
    .progress-bar {
      display: flex;
      justify-content: space-between;
      position: relative;
      margin: 20px 0;
    }
    .progress-bar::before {
      content: "";
      position: absolute;
      top: 50%;
      left: 0;
      right: 0;
      height: 4px;
      background: #ddd;
      z-index: 0;
      transform: translateY(-50%);
    }
    .step {
      z-index: 1;
      text-align:center;
      flex:1;
      position:relative;
    }
    .circle {
      width: 25px;
      height: 25px;
      border-radius: 50%;
      margin: auto;
      background:#ddd;
      color:white;
      line-height:25px;
      font-size:12px;
    }
    .active .circle { background:#007bff; }
    .active p { color:#007bff; font-weight:bold; }
    .btn-print, .btn-back {
      margin-top:20px;
      padding:10px 20px;
      border:none;
      border-radius:6px;
      cursor:pointer;
    }
    .btn-print {
      background:#28a745;
      color:white;
    }
    .btn-back {
      background:#007bff;
      color:white;
    }
    .btn-print:hover { background:#218838; }
    .btn-back:hover { background:#0056b3; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Nota Pesanan #<?= htmlspecialchars($order['id']) ?></h1>

    <div class="info">
      <p><strong>Pelanggan:</strong> <?= htmlspecialchars($order['username']) ?></p>
      <p><strong>Nama Penerima:</strong> <?= htmlspecialchars($order['recipient_name']) ?></p>
      <p><strong>Alamat Penerima:</strong> <?= nl2br(htmlspecialchars($order['recipient_address'])) ?></p>
      <p><strong>Metode Pengiriman:</strong> <?= htmlspecialchars($order['shipping_method']) ?></p>
      <p><strong>Total Pembayaran:</strong> Rp <?= number_format($order['total'], 0, ',', '.') ?></p>
      <p><strong>Status Saat Ini:</strong> <?= htmlspecialchars($order['status']) ?></p>
      <p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars($order['created_at']) ?></p>
    </div>

    <table>
      <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
      <?php foreach ($items as $it): ?>
      <tr>
        <td><?= htmlspecialchars($it['product_name']) ?></td>
        <td>Rp <?= number_format($it['price'], 0, ',', '.') ?></td>
        <td><?= (int)$it['quantity'] ?></td>
        <td>Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
      </tr>
      <?php endforeach; ?>
    </table>

    <div class="progress-container">
      <h3>🚚 Status Pengiriman</h3>
      <div class="progress-bar">
        <?php foreach ($statusSteps as $i => $step): ?>
          <div class="step <?= $i <= $currentStep ? 'active' : '' ?>">
            <div class="circle"><?= $i+1 ?></div>
            <p><?= $step ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <button class="btn-print" onclick="window.print()">🧾 Cetak Nota</button>
    <button class="btn-back" onclick="window.location.href='index.php'">⬅️ Kembali ke Beranda</button>
  </div>
</body>
</html>
