<?php
/**
 * product_form.php
 * Handles both creating a new product and editing an existing one.
 * Thumbnail + up to 3 gallery images can be provided either as a
 * direct image URL/link OR as an uploaded file (resolve_image_input()
 * prefers the URL when both are filled in).
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$products = read_json('products.json');
$editId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$editing = null;

if ($editId) {
    foreach ($products as $p) {
        if ($p['id'] === $editId) {
            $editing = $p;
            break;
        }
    }
}

$existingGallery = $editing['gallery'] ?? [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $detail = trim($_POST['detail'] ?? '');
    $status = $_POST['status'] ?? 'active';

    $thumbnail = resolve_image_input('thumbnail_url', 'thumbnail', 'products', $editing['thumbnail'] ?? null);

    $gallery = [];
    foreach ([1, 2, 3] as $i) {
        $slot = $i - 1;
        $value = resolve_image_input(
            "gallery_{$i}_url",
            "gallery_{$i}",
            'products',
            $existingGallery[$slot] ?? null
        );
        if ($value) {
            $gallery[] = $value;
        }
    }

    if ($editing) {
        // Update existing product
        foreach ($products as &$p) {
            if ($p['id'] === $editId) {
                $p['name'] = $name;
                $p['slug'] = strtolower(str_replace(' ', '-', $name));
                $p['description'] = $description;
                $p['detail'] = $detail;
                $p['thumbnail'] = $thumbnail;
                $p['gallery'] = array_values($gallery);
                $p['status'] = $status;
            }
        }
        unset($p);
        set_flash('Produk berhasil diperbarui.');
    } else {
        // Create new product
        $products[] = [
            'id' => next_id($products),
            'name' => $name,
            'slug' => strtolower(str_replace(' ', '-', $name)),
            'description' => $description,
            'detail' => $detail,
            'thumbnail' => $thumbnail ?? 'https://placehold.co/600x600?text=No+Image',
            'gallery' => array_values($gallery),
            'status' => $status
        ];
        set_flash('Produk berhasil ditambahkan.');
    }

    write_json('products.json', $products);
    redirect('products.php');
}

$pageTitle = $editing ? 'Edit Product' : 'Tambah Product';
include __DIR__ . '/includes/header.php';
?>

<div class="clay-card">
  <form action="product_form.php<?php echo $editId ? '?id=' . $editId : ''; ?>" method="POST" enctype="multipart/form-data">
    <div class="two-col-form">
      <div class="form-group">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control" required value="<?php e($editing['name'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="active" <?php echo ($editing['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
          <option value="inactive" <?php echo ($editing['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label>Deskripsi Singkat</label>
      <textarea name="description" class="form-control" required><?php e($editing['description'] ?? ''); ?></textarea>
    </div>

    <div class="form-group">
      <label>Deskripsi Lengkap (Detail)</label>
      <textarea name="detail" class="form-control" required><?php e($editing['detail'] ?? ''); ?></textarea>
    </div>

    <div class="form-group">
      <label>Thumbnail</label>
      <div class="image-input-group">
        <input type="url" name="thumbnail_url" class="form-control" placeholder="https://... (tempel link gambar, opsional)">
        <span class="image-input-or">atau</span>
        <input type="file" name="thumbnail" class="form-control" accept="image/*">
      </div>
      <p class="field-hint">Isi salah satu saja: link gambar ATAU upload file. Link akan diprioritaskan jika keduanya diisi.</p>
      <?php if (!empty($editing['thumbnail'])): ?>
        <img src="<?php e($editing['thumbnail']); ?>" class="thumb-sm" style="margin-top:0.6rem;">
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label>Galeri Produk (opsional, hingga 3 gambar)</label>
      <?php for ($i = 1; $i <= 3; $i++): $existing = $existingGallery[$i - 1] ?? null; ?>
        <div class="image-input-group" style="margin-bottom:0.75rem;">
          <input type="url" name="gallery_<?php echo $i; ?>_url" class="form-control" placeholder="https://... (link gambar ke-<?php echo $i; ?>)">
          <span class="image-input-or">atau</span>
          <input type="file" name="gallery_<?php echo $i; ?>" class="form-control" accept="image/*">
          <?php if (!empty($existing)): ?>
            <img src="<?php e($existing); ?>" class="thumb-sm">
          <?php endif; ?>
        </div>
      <?php endfor; ?>
    </div>

    <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
      <button type="submit" class="clay-btn clay-btn-primary">Simpan</button>
      <a href="products.php" class="clay-btn clay-btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
