<?php
/**
 * auth/login.php
 * Processes the login form and starts a PHP session on success.
 */
require_once __DIR__ . '/../config/config.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === ADMIN_USERNAME && password_verify($password, ADMIN_PASSWORD_HASH)) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    header('Location: ../dashboard.php');
    exit;
}

$_SESSION['login_error'] = 'Username atau password salah.';
header('Location: ../index.php');
exit;
