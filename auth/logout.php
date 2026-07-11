<?php
/**
 * auth/logout.php
 * Destroys the admin session and redirects to login.
 */
require_once __DIR__ . '/../config/config.php';

session_unset();
session_destroy();

header('Location: ../index.php');
exit;
