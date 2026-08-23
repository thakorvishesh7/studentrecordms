<?php
// Dedicated "/admin" entry point.
// Visiting the admin folder never shows the public/student site -
// it only ever leads to the admin login or the admin dashboard.
session_start();
if (isset($_SESSION['aid']) && strlen($_SESSION['aid']) > 0) {
    header('location: ../dashboard.php');
} else {
    header('location: ../login.php');
}
exit;
