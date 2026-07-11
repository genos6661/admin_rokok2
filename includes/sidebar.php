<?php
$current = basename($_SERVER['SCRIPT_NAME']);
$menu = [
    'dashboard.php' => ['label' => 'Dashboard', 'icon' => '&#9673;'],
    'products.php'  => ['label' => 'Products', 'icon' => '&#9635;'],
    'gallery.php'   => ['label' => 'Gallery', 'icon' => '&#9711;'],
    'news.php'      => ['label' => 'News', 'icon' => '&#9998;'],
    'settings.php'  => ['label' => 'Settings', 'icon' => '&#9881;'],
];
?>
<aside class="admin-sidebar">
  <div class="admin-logo">
    <span class="admin-logo-badge">NK</span>
    <span>Admin Panel</span>
  </div>
  <nav class="admin-nav">
    <?php foreach ($menu as $file => $item): ?>
      <a href="<?php echo $file; ?>" class="admin-nav-link <?php echo $current === $file ? 'active' : ''; ?>">
        <span class="admin-nav-icon"><?php echo $item['icon']; ?></span>
        <?php e($item['label']); ?>
      </a>
    <?php endforeach; ?>
  </nav>
</aside>
