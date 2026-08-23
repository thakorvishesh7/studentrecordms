<?php
require_once __DIR__ . '/includes/root-auth.php';
session_start();
include('includes/dbconnection.php');

if (strlen($_SESSION['aid'])==0) {
    header('location:logout.php');
    exit;
}

if (isset($_POST['submit'])) {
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
    $grade1 = mysqli_real_escape_string($con, $_POST['grade1'] ?? '');
    $grade2 = mysqli_real_escape_string($con, $_POST['grade2'] ?? '');

    $grade1Check = mysqli_query($con, "SHOW COLUMNS FROM registration LIKE 'grade1'");
    if (!$grade1Check || mysqli_num_rows($grade1Check) == 0) {
        mysqli_query($con, "ALTER TABLE registration ADD grade1 VARCHAR(50) NULL DEFAULT NULL");
    }

    $grade2Check = mysqli_query($con, "SHOW COLUMNS FROM registration LIKE 'grade2'");
    if (!$grade2Check || mysqli_num_rows($grade2Check) == 0) {
        mysqli_query($con, "ALTER TABLE registration ADD grade2 VARCHAR(50) NULL DEFAULT NULL");
    }

    $sql = "INSERT INTO registration (`course`, `fname`, `mname`, `lname`, `gender`, `category`, `nationality`, `mobno`, `pmobno`, `emailid`, `country`, `state`, `dist`, `padd`, `board`, `board1`, `roll`, `roll1`, `pyear`, `yop1`, `session`, `regno`, `grade1`, `grade2`) VALUES ('$course', '$fname', '$mname', '$lname', '$gender', '$category', '$nationality', '$mobno', '$pmobno', '$emailid', '$country', '$state', '$dist', '$padd', '$board', '$board1', '$roll', '$roll1', '$pyear', '$yop1', '$sessionVal', '$regno', '$grade1', '$grade2')";

    $query = mysqli_query($con, $sql);
    if ($query) {
        echo '<script>alert("Student added successfully"); window.location.href="manage-students.php";</script>';
        exit;
    }

    echo '<script>alert("Something went wrong while adding student"); window.location.href="manage-students.php";</script>';
    exit;
}

echo '<script>window.location.href="manage-students.php";</script>';
