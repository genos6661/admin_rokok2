<?php
/**
 * auth.php
 * Simple PHP session guard. Include this at the top of every
 * protected admin page (dashboard, products, gallery, news, settings).
 */
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
