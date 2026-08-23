<?php
session_start();
unset($_SESSION['pid'], $_SESSION['pname'], $_SESSION['pemail']);
session_destroy();
header('location:../portal-login.php');
exit;
?>
