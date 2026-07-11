<?php
/**
 * products.php
 * Lists all products from data/products.json with edit/delete actions.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $products = read_json('products.json');
    $id = (int) $_GET['id'];
    $toDelete = null;
    $products = array_values(array_filter($products, function ($p) use ($id, &$toDelete) {
        if ($p['id'] === $id) {
            $toDelete = $p;
            return false;
        }
        return true;
    }));
    if ($toDelete) {
        delete_upload_file($toDelete['thumbnail'] ?? null);
        foreach (($toDelete['gallery'] ?? []) as $img) {
            delete_upload_file($img);
        }
    }
    write_json('products.json', $products);
    set_flash('Produk berhasil dihapus.');
    redirect('products.php');
}

$products = read_json('products.json');
$pageTitle = 'Products';
include __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <p style="color:#6b6485; font-size:0.9rem; margin:0;">Kelola daftar produk perusahaan.</p>
  <a href="product_form.php" class="clay-btn clay-btn-primary">+ Tambah Produk</a>
</div>

<div class="clay-card">
  <table class="data-table">
    <thead>
      <tr>
        <th>Foto</th>
        <th>Nama</th>
        <th>Deskripsi</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $product): ?>
        <tr>
          <td><img src="<?php e($product['thumbnail']); ?>" class="thumb-sm" alt=""></td>
          <td><strong><?php e($product['name']); ?></strong></td>
          <td style="max-width:320px;"><?php e(mb_substr($product['description'], 0, 70)); ?>...</td>
          <td>
            <span class="badge badge-<?php echo $product['status'] === 'active' ? 'active' : 'inactive'; ?>">
              <?php e($product['status']); ?>
            </span>
          </td>
          <td class="actions">
            <a href="product_form.php?id=<?php echo $product['id']; ?>" class="clay-btn clay-btn-outline clay-btn-sm">Edit</a>
            <a href="products.php?action=delete&id=<?php echo $product['id']; ?>"
               class="clay-btn clay-btn-danger clay-btn-sm"
               onclick="return confirm('Hapus produk ini?');">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($products)): ?>
        <tr><td colspan="5" style="text-align:center; color:#8a83a8;">Belum ada produk.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
