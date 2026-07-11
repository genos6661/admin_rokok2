<?php
/**
 * news.php
 * Lists all news articles from data/news.json with edit/delete actions.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $news = read_json('news.json');
    $id = (int) $_GET['id'];
    $toDelete = null;
    $news = array_values(array_filter($news, function ($n) use ($id, &$toDelete) {
        if ($n['id'] === $id) {
            $toDelete = $n;
            return false;
        }
        return true;
    }));
    if ($toDelete) delete_upload_file($toDelete['thumbnail'] ?? null);
    write_json('news.json', $news);
    set_flash('Artikel berhasil dihapus.');
    redirect('news.php');
}

$news = read_json('news.json');
$pageTitle = 'News';
include __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <p style="color:#6b6485; font-size:0.9rem; margin:0;">Kelola artikel berita perusahaan.</p>
  <a href="news_form.php" class="clay-btn clay-btn-primary">+ Tambah Artikel</a>
</div>

<div class="clay-card">
  <table class="data-table">
    <thead>
      <tr>
        <th>Thumbnail</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($news as $article): ?>
        <tr>
          <td><img src="<?php e($article['thumbnail']); ?>" class="thumb-sm" alt=""></td>
          <td><strong><?php e($article['title']); ?></strong></td>
          <td><?php e($article['date']); ?></td>
          <td>
            <span class="badge badge-<?php echo $article['status'] === 'published' ? 'active' : 'inactive'; ?>">
              <?php e($article['status']); ?>
            </span>
          </td>
          <td class="actions">
            <a href="news_form.php?id=<?php echo $article['id']; ?>" class="clay-btn clay-btn-outline clay-btn-sm">Edit</a>
            <a href="news.php?action=delete&id=<?php echo $article['id']; ?>"
               class="clay-btn clay-btn-danger clay-btn-sm"
               onclick="return confirm('Hapus artikel ini?');">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($news)): ?>
        <tr><td colspan="5" style="text-align:center; color:#8a83a8;">Belum ada artikel.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
