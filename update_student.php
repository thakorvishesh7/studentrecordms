<?php
require_once __DIR__ . '/includes/root-auth.php';
session_start();
include('includes/dbconnection.php');

if (strlen($_SESSION['aid'])==0) {
    header('location:logout.php');
    exit;
}

if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $course = mysqli_real_escape_string($con, $_POST['course'] ?? '');
    $fname = mysqli_real_escape_string($con, $_POST['fname'] ?? '');
    $mname = mysqli_real_escape_string($con, $_POST['mname'] ?? '');
    $lname = mysqli_real_escape_string($con, $_POST['lname'] ?? '');
    $gender = mysqli_real_escape_string($con, $_POST['gender'] ?? '');
    $category = mysqli_real_escape_string($con, $_POST['category'] ?? '');
    $nationality = mysqli_real_escape_string($con, $_POST['nationality'] ?? '');
    $mobno = mysqli_real_escape_string($con, $_POST['mobno'] ?? '');
    $pmobno = mysqli_real_escape_string($con, $_POST['pmobno'] ?? '');
    $emailid = mysqli_real_escape_string($con, $_POST['emailid'] ?? '');
    $country = mysqli_real_escape_string($con, $_POST['country'] ?? '');
    $state = mysqli_real_escape_string($con, $_POST['state'] ?? '');
    $dist = mysqli_real_escape_string($con, $_POST['dist'] ?? '');
    $padd = mysqli_real_escape_string($con, $_POST['padd'] ?? '');
    $board = mysqli_real_escape_string($con, $_POST['board'] ?? '');
    $board1 = mysqli_real_escape_string($con, $_POST['board1'] ?? '');
    $roll = mysqli_real_escape_string($con, $_POST['roll'] ?? '');
    $roll1 = mysqli_real_escape_string($con, $_POST['roll1'] ?? '');
    $pyear = mysqli_real_escape_string($con, $_POST['pyear'] ?? '');
    $yop1 = mysqli_real_escape_string($con, $_POST['yop1'] ?? '');
    $sessionVal = mysqli_real_escape_string($con, $_POST['session'] ?? '');
    $regno = mysqli_real_escape_string($con, $_POST['regno'] ?? '');

    $sql = "UPDATE registration SET course='$course', fname='$fname', mname='$mname', lname='$lname', gender='$gender', category='$category', nationality='$nationality', mobno='$mobno', pmobno='$pmobno', emailid='$emailid', country='$country', state='$state', dist='$dist', padd='$padd', board='$board', board1='$board1', roll='$roll', roll1='$roll1', pyear='$pyear', yop1='$yop1', session='$sessionVal', regno='$regno' WHERE id='$id'";
    $query = mysqli_query($con, $sql);

    if ($query) {
        echo '<script>alert("Student updated successfully"); window.location.href="manage-students.php";</script>';
        exit;
    }

    echo '<script>alert("Something went wrong while updating student"); window.location.href="manage-students.php";</script>';
    exit;
}

echo '<script>window.location.href="manage-students.php";</script>';
