<section class="review-section">
  <h2>💬 Ulasan Pelanggan</h2>
  <?php
  $rev = $pdo->prepare("SELECT * FROM reviews WHERE product_id = ? ORDER BY created_at DESC");
  $rev->execute([$product['id']]);
  $reviews = $rev->fetchAll();
  ?>

  <?php if ($reviews): ?>
    <?php foreach ($reviews as $r): ?>
      <div class="review-item">
        <strong><?= htmlspecialchars($r['username']) ?></strong>
        <span class="stars"><?= str_repeat("⭐", $r['rating']) ?></span>
        <p><?= htmlspecialchars($r['comment']) ?></p>
        <small><?= $r['created_at'] ?></small>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Belum ada ulasan untuk produk ini.</p>
  <?php endif; ?>

  <?php if (isset($_SESSION['username'])): ?>
  <form method="post" action="add_review.php" class="review-form">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <label>Rating:</label>
    <select name="rating" required>
      <option value="">Pilih...</option>
      <option>1</option><option>2</option><option>3</option><option>4</option><option>5</option>
    </select>
    <textarea name="comment" placeholder="Tulis ulasanmu..." required></textarea>
    <button type="submit">Kirim</button>
  </form>
  <?php endif; ?>
</section>
