// ====== Toko Gaming — app.js ======

// Fungsi tambah ke cart (dipakai di halaman index.php)
function addToCart(id) {
  fetch('../api/products.php?action=add&id=' + id)
    .then(r => r.json())
    .then(d => {
      if (d.success) {
        alert('✅ Produk berhasil ditambahkan ke keranjang!');
      } else {
        alert('❌ Gagal menambahkan: ' + d.message);
      }
    })
    .catch(err => alert('Terjadi kesalahan: ' + err));
}

// Untuk admin: realtime refresh order (polling setiap 5 detik)
function startOrderPolling() {
  const container = document.getElementById('orders-container');
  if (!container) return;

  async function poll() {
    try {
      const res = await fetch('../api/orders_poll.php');
      const html = await res.text();
      container.innerHTML = html;
    } catch (e) {
      console.error('Polling gagal', e);
    } finally {
      setTimeout(poll, 5000);
    }
  }
  poll();
}

// Fungsi konfirmasi hapus produk (admin)
function confirmDelete(url) {
  if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
    window.location.href = url;
  }
}

// Animasi kecil di tombol
document.querySelectorAll('button, .btn').forEach(btn => {
  btn.addEventListener('mouseenter', () => {
    btn.style.transform = 'scale(1.05)';
  });
  btn.addEventListener('mouseleave', () => {
    btn.style.transform = 'scale(1)';
  });
});
