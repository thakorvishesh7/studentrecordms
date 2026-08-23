<?php
require_once __DIR__ . '/includes/root-auth.php';
session_start();
include('includes/dbconnection.php');

if (strlen($_SESSION['aid'])==0) {
    header('location:logout.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = mysqli_query($con, "DELETE FROM registration WHERE id='$id'");

    if ($query) {
        echo '<script>alert("Student deleted successfully"); window.location.href="manage-students.php";</script>';
        exit;
    }

    echo '<script>alert("Something went wrong while deleting student"); window.location.href="manage-students.php";</script>';
    exit;
}

echo '<script>window.location.href="manage-students.php";</script>';
