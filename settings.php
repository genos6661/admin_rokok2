<?php
/**
 * settings.php
 * Single-record settings form (company info, contact, social links, logo).
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$settings = read_json('settings.json');
if (empty($settings)) {
    $settings = [
        'company_name' => '', 'logo' => '', 'address' => '', 'phone' => '',
        'email' => '', 'instagram' => '', 'facebook' => '', 'linkedin' => '', 'youtube' => ''
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings['company_name'] = trim($_POST['company_name'] ?? '');
    $settings['address'] = trim($_POST['address'] ?? '');
    $settings['phone'] = trim($_POST['phone'] ?? '');
    $settings['email'] = trim($_POST['email'] ?? '');
    $settings['instagram'] = trim($_POST['instagram'] ?? '');
    $settings['facebook'] = trim($_POST['facebook'] ?? '');
    $settings['linkedin'] = trim($_POST['linkedin'] ?? '');
    $settings['youtube'] = trim($_POST['youtube'] ?? '');

    $settings['logo'] = resolve_image_input('logo_url', 'logo', 'logo', $settings['logo'] ?? null);

    write_json('settings.json', $settings);
    set_flash('Pengaturan berhasil disimpan.');
    redirect('settings.php');
}

$pageTitle = 'Settings';
include __DIR__ . '/includes/header.php';
?>

<div class="clay-card">
  <form action="settings.php" method="POST" enctype="multipart/form-data">
    <div class="two-col-form">
      <div class="form-group">
        <label>Nama Perusahaan</label>
        <input type="text" name="company_name" class="form-control" required value="<?php e($settings['company_name']); ?>">
      </div>
      <div class="form-group">
        <label>Logo</label>
        <div class="image-input-group">
          <input type="url" name="logo_url" class="form-control" placeholder="https://... (tempel link logo, opsional)">
          <span class="image-input-or">atau</span>
          <input type="file" name="logo" class="form-control" accept="image/*">
        </div>
        <p class="field-hint">Isi salah satu saja: link gambar ATAU upload file.</p>
        <?php if (!empty($settings['logo'])): ?>
          <img src="<?php e($settings['logo']); ?>" style="max-width:120px; margin-top:0.6rem; border-radius:0.75rem;">
        <?php endif; ?>
      </div>
    </div>

    <div class="form-group">
      <label>Alamat</label>
      <textarea name="address" class="form-control"><?php e($settings['address']); ?></textarea>
    </div>

    <div class="two-col-form">
      <div class="form-group">
        <label>Telepon</label>
        <input type="text" name="phone" class="form-control" value="<?php e($settings['phone']); ?>">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?php e($settings['email']); ?>">
      </div>
    </div>

    <div class="two-col-form">
      <div class="form-group">
        <label>Instagram URL</label>
        <input type="text" name="instagram" class="form-control" value="<?php e($settings['instagram']); ?>">
      </div>
      <div class="form-group">
        <label>Facebook URL</label>
        <input type="text" name="facebook" class="form-control" value="<?php e($settings['facebook']); ?>">
      </div>
    </div>

    <div class="two-col-form">
      <div class="form-group">
        <label>LinkedIn URL</label>
        <input type="text" name="linkedin" class="form-control" value="<?php e($settings['linkedin']); ?>">
      </div>
      <div class="form-group">
        <label>YouTube URL</label>
        <input type="text" name="youtube" class="form-control" value="<?php e($settings['youtube']); ?>">
      </div>
    </div>

    <button type="submit" class="clay-btn clay-btn-primary" style="margin-top:1rem;">Simpan Pengaturan</button>
  </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
