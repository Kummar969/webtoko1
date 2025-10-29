<?php
function getPDO() {
  $host = 'localhost';
  $db   = 'toko_gaming'; // ganti sesuai nama database kamu
  $user = 'root';
  $pass = ''; // kalau pakai password di XAMPP, isi di sini
  $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

  try {
    $pdo = new PDO($dsn, $user, $pass, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
  } catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
  }
}
?>
