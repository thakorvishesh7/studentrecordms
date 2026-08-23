<?php
// Kept only so any old bookmark to admin/login.php still lands on the
// real, working, already-styled admin login page. All admin login
// logic lives in ../login.php - nothing is duplicated here anymore.
session_start();
if (isset($_SESSION['aid']) && strlen($_SESSION['aid']) > 0) {
    header('location: ../dashboard.php');
} else {
    header('location: ../login.php');
}
exit;
