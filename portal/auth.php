<?php
require_once __DIR__ . '/auth.php';
// Portal-side authentication guard.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: 0');

if (empty($_SESSION['pid'])) {
    header('Location: ../portal-login.php');
    exit;
}

include(__DIR__ . '/../includes/dbconnection.php');
