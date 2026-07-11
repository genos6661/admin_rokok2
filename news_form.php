<?php
/**
 * news_form.php
 * Handles both creating a new article and editing an existing one.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$news = read_json('news.json');
$editId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$editing = null;

if ($editId) {
    foreach ($news as $n) {
        if ($n['id'] === $editId) {
            $editing = $n;
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $date = $_POST['date'] ?? date('Y-m-d');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status = $_POST['status'] ?? 'published';

    $thumbnail = resolve_image_input('thumbnail_url', 'thumbnail', 'news', $editing['thumbnail'] ?? null);

    if ($editing) {
        foreach ($news as &$n) {
            if ($n['id'] === $editId) {
                $n['title'] = $title;
                $n['date'] = $date;
                $n['summary'] = $summary;
                $n['content'] = $content;
                $n['thumbnail'] = $thumbnail;
                $n['status'] = $status;
            }
        }
        unset($n);
        set_flash('Artikel berhasil diperbarui.');
    } else {
        $news[] = [
            'id' => next_id($news),
            'title' => $title,
            'date' => $date,
            'thumbnail' => $thumbnail ?? 'https://placehold.co/700x450?text=No+Image',
            'summary' => $summary,
            'content' => $content,
            'status' => $status
        ];
        set_flash('Artikel berhasil ditambahkan.');
    }

    write_json('news.json', $news);
    redirect('news.php');
}

$pageTitle = $editing ? 'Edit Artikel' : 'Tambah Artikel';
include __DIR__ . '/includes/header.php';
?>

<div class="clay-card">
  <form action="news_form.php<?php echo $editId ? '?id=' . $editId : ''; ?>" method="POST" enctype="multipart/form-data">
    <div class="two-col-form">
      <div class="form-group">
        <label>Judul Artikel</label>
        <input type="text" name="title" class="form-control" required value="<?php e($editing['title'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Tanggal</label>
        <input type="date" name="date" class="form-control" required value="<?php e($editing['date'] ?? date('Y-m-d')); ?>">
      </div>
    </div>

    <div class="form-group">
      <label>Ringkasan</label>
      <textarea name="summary" class="form-control" required><?php e($editing['summary'] ?? ''); ?></textarea>
    </div>

    <div class="form-group">
      <label>Isi Artikel</label>
      <textarea name="content" class="form-control" style="min-height:160px;" required><?php e($editing['content'] ?? ''); ?></textarea>
    </div>

    <div class="two-col-form">
      <div class="form-group">
        <label>Thumbnail</label>
        <div class="image-input-group">
          <input type="url" name="thumbnail_url" class="form-control" placeholder="https://... (tempel link gambar, opsional)">
          <span class="image-input-or">atau</span>
          <input type="file" name="thumbnail" class="form-control" accept="image/*">
        </div>
        <p class="field-hint">Isi salah satu saja: link gambar ATAU upload file.</p>
        <?php if (!empty($editing['thumbnail'])): ?>
          <img src="<?php e($editing['thumbnail']); ?>" class="thumb-sm" style="margin-top:0.6rem;">
        <?php endif; ?>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="published" <?php echo ($editing['status'] ?? 'published') === 'published' ? 'selected' : ''; ?>>Published</option>
          <option value="draft" <?php echo ($editing['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
        </select>
      </div>
    </div>

    <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
      <button type="submit" class="clay-btn clay-btn-primary">Simpan</button>
      <a href="news.php" class="clay-btn clay-btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
