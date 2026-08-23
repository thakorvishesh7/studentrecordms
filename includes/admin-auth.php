<?php
// Centralized admin authentication guard.
// Include this file at the very top of every admin-protected PHP page.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['aid']) || strlen((string)$_SESSION['aid']) === 0) {
    header('Location: login.php');
    exit;
}
?>
