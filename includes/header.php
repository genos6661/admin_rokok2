<?php
/**
 * header.php
 * Shared HTML head + opening layout markup for admin pages.
 * Expects $pageTitle to be set by the including page.
 */
$flash = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php e($pageTitle ?? 'Admin Panel'); ?> | Nusantara Kretek Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<div class="admin-shell">
  <?php include __DIR__ . '/sidebar.php'; ?>

  <div class="admin-content">
    <header class="admin-topbar">
      <h1><?php e($pageTitle ?? 'Dashboard'); ?></h1>
      <a href="auth/logout.php" class="clay-btn clay-btn-outline">Logout</a>
    </header>

    <?php if ($flash): ?>
      <div class="flash flash-<?php e($flash['type']); ?>"><?php e($flash['message']); ?></div>
    <?php endif; ?>

    <main class="admin-main">
