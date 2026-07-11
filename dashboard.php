<?php
/**
 * dashboard.php
 * Shows quick stats: total products, total news, total gallery images.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$products = read_json('products.json');
$news = read_json('news.json');
$gallery = read_json('gallery.json');

$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';
?>

<div class="stat-grid">
  <div class="clay-card stat-card">
    <p class="value"><?php echo count($products); ?></p>
    <p class="label">Total Products</p>
  </div>
  <div class="clay-card stat-card">
    <p class="value"><?php echo count($news); ?></p>
    <p class="label">Total News</p>
  </div>
  <div class="clay-card stat-card">
    <p class="value"><?php echo count($gallery); ?></p>
    <p class="label">Total Gallery Images</p>
  </div>
</div>

<div class="clay-card">
  <h3 style="margin-top:0;">Selamat Datang, <?php e($_SESSION['admin_username']); ?> 👋</h3>
  <p style="color:#6b6485; font-size:0.9rem; line-height:1.6;">
    Gunakan menu di samping untuk mengelola Products, Gallery, News, dan Settings.
    Semua perubahan disimpan langsung ke file JSON dan otomatis akan tampil di
    website utama karena React membaca file JSON tersebut secara langsung.
  </p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
