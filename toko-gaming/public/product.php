<?php
require_once __DIR__.'/../config/db.php';
session_start();
$pdo = getPDO();
$id = intval($_GET['id'] ?? 0);
$product = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$product->execute([$id]);
$p = $product->fetch();
if(!$p){ echo 'Produk tidak ditemukan'; exit; }


if($_SERVER['REQUEST_METHOD'] === 'POST'){
// tambah ke cart
$qty = max(1,intval($_POST['qty']));
$cart = $_SESSION['cart'] ?? [];
if(isset($cart[$id])) $cart[$id]['qty'] += $qty; else $cart[$id] = ['id'=>$id,'title'=>$p['title'],'price'=>$p['price'],'qty'=>$qty];
$_SESSION['cart'] = $cart;
header('Location: cart.php'); exit;
}
?>

<!doctype html>
<html>
<head><meta charset="utf-8"><title><?=htmlspecialchars($p['title'])?></title></head>
<body>
<h2><?=htmlspecialchars($p['title'])?></h2>
<p><?=htmlspecialchars($p['description'])?></p>
<p>Rp <?=number_format($p['price'],0,',','.')?></p>
<p>Stok: <?=$p['stock']?></p>
<form method="post">
<label>Jumlah: <input name="qty" type="number" value="1" min="1" max="<?=$p['stock']?>"></label>
<button type="submit">Tambah ke Keranjang</button>
</form>
<p><a href="index.php">Kembali</a></p>
</body>
</html>