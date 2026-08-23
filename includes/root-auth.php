<?php
// Centralized authentication guard for admin-side root PHP pages.
// Must be loaded before any output.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Prevent cached protected pages from being shown after logout.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: 0');

if (empty($_SESSION['aid'])) {
    header('Location: login.php');
    exit;
}
