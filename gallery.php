<?php
/**
 * gallery.php
 * CRUD for gallery images. Upload adds a new entry; delete removes
 * both the JSON entry and the physical uploaded file.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$categories = ['Factory', 'Office', 'Products', 'CSR', 'Events'];

// Handle upload (create)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload') {
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? 'Factory';
    $image = resolve_image_input('image_url', 'image', 'gallery', null);

    if ($image) {
        $gallery = read_json('gallery.json');
        $gallery[] = [
            'id' => next_id($gallery),
            'title' => $title !== '' ? $title : $category . ' Photo',
            'category' => $category,
            'image' => $image
        ];
        write_json('gallery.json', $gallery);
        set_flash('Gambar berhasil diunggah.');
    } else {
        set_flash('Gagal mengunggah gambar. Pastikan format jpg/png/webp.', 'error');
    }
    redirect('gallery.php');
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $gallery = read_json('gallery.json');
    $id = (int) $_GET['id'];
    $toDelete = null;
    $gallery = array_values(array_filter($gallery, function ($g) use ($id, &$toDelete) {
        if ($g['id'] === $id) {
            $toDelete = $g;
            return false;
        }
        return true;
    }));
    if ($toDelete) delete_upload_file($toDelete['image'] ?? null);
    write_json('gallery.json', $gallery);
    set_flash('Gambar berhasil dihapus.');
    redirect('gallery.php');
}

$gallery = read_json('gallery.json');
$activeFilter = $_GET['category'] ?? 'all';
$filtered = $activeFilter === 'all' ? $gallery : array_filter($gallery, fn($g) => $g['category'] === $activeFilter);

$pageTitle = 'Gallery';
include __DIR__ . '/includes/header.php';
?>

<div class="clay-card" style="margin-bottom:1.5rem;">
  <h3 style="margin-top:0;">Upload Gambar Baru</h3>
  <form action="gallery.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="upload">
    <div class="two-col-form">
      <div class="form-group">
        <label>Judul (opsional)</label>
        <input type="text" name="title" class="form-control" placeholder="Contoh: Factory Line 3">
      </div>
      <div class="form-group">
        <label>Kategori</label>
        <select name="category" class="form-control">
          <?php foreach ($categories as $cat): ?>
            <option value="<?php e($cat); ?>"><?php e($cat); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label>Gambar</label>
      <div class="image-input-group">
        <input type="url" name="image_url" class="form-control" placeholder="https://... (tempel link gambar, opsional)">
        <span class="image-input-or">atau</span>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <p class="field-hint">Isi salah satu saja: link gambar ATAU upload file.</p>
    </div>
    <button type="submit" class="clay-btn clay-btn-primary">Upload</button>
  </form>
</div>

<div class="filter-row">
  <a href="gallery.php?category=all" class="filter-chip <?php echo $activeFilter === 'all' ? 'active' : ''; ?>">All</a>
  <?php foreach ($categories as $cat): ?>
    <a href="gallery.php?category=<?php echo urlencode($cat); ?>" class="filter-chip <?php echo $activeFilter === $cat ? 'active' : ''; ?>"><?php e($cat); ?></a>
  <?php endforeach; ?>
</div>

<div class="clay-card">
  <div class="gallery-grid">
    <?php foreach ($filtered as $item): ?>
      <div class="gallery-grid-item">
        <img src="<?php e($item['image']); ?>" alt="">
        <p style="font-size:0.78rem; font-weight:600; margin:0.2rem 0;"><?php e($item['category']); ?></p>
        <p style="font-size:0.72rem; color:#8a83a8; margin:0 0 0.5rem;"><?php e($item['title']); ?></p>
        <a href="gallery.php?action=delete&id=<?php echo $item['id']; ?>"
           class="clay-btn clay-btn-danger clay-btn-sm"
           onclick="return confirm('Hapus gambar ini?');">Delete</a>
      </div>
    <?php endforeach; ?>
    <?php if (empty($filtered)): ?>
      <p style="color:#8a83a8;">Tidak ada gambar pada kategori ini.</p>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
