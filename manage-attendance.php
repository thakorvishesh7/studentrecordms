<?php
require_once __DIR__ . '/includes/root-auth.php';
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid'])==0) {
  header('location:logout.php');
  } else{

// Create the attendance table only if it doesn't already exist yet.
// This does not touch or alter any existing table/data in the database.
mysqli_query($con, "CREATE TABLE IF NOT EXISTS attendance (
    id INT(11) NOT NULL AUTO_INCREMENT,
    student_id INT(11) NOT NULL,
    course_id INT(11) NOT NULL,
    attendance_date DATE NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'Present',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uniq_student_date (student_id, attendance_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8");

$selectedCourse = isset($_POST['course-short']) ? intval($_POST['course-short']) : (isset($_GET['course']) ? intval($_GET['course']) : 0);
$selectedDate = isset($_POST['attendance_date']) ? $_POST['attendance_date'] : (isset($_GET['adate']) ? $_GET['adate'] : date('Y-m-d'));

// Save attendance for a course + date
if (isset($_POST['submit_attendance'])) {
    $courseId = intval($_POST['course-short']);
    $adate = mysqli_real_escape_string($con, $_POST['attendance_date']);
    $statuses = isset($_POST['status']) ? $_POST['status'] : [];

    foreach ($statuses as $studentId => $status) {
        $studentId = intval($studentId);
        $status = mysqli_real_escape_string($con, $status);
        mysqli_query($con, "INSERT INTO attendance (student_id, course_id, attendance_date, status)
            VALUES ('$studentId', '$courseId', '$adate', '$status')
            ON DUPLICATE KEY UPDATE status = '$status', course_id = '$courseId'");
    }
    echo '<script>alert("Attendance saved successfully")</script>';
    echo "<script>window.location.href='manage-attendance.php?course=".$courseId."&adate=".$adate."'</script>";
    exit;
}

if (isset($_GET['del'])) {
    $aid = intval($_GET['del']);
    mysqli_query($con, "DELETE FROM attendance WHERE id='$aid'");
    echo '<script>alert("Attendance record deleted")</script>';
    echo "<script>window.location.href='manage-attendance.php'</script>";
    exit;
}

// Students of the selected course, with today's/selected date's status if any
$students = [];
if ($selectedCourse) {
    $stmt = mysqli_prepare($con, "SELECT r.id, r.regno, r.fname, r.mname, r.lname, a.status
        FROM registration r
        LEFT JOIN attendance a ON a.student_id = r.id AND a.attendance_date = ?
        WHERE r.course = ?
        ORDER BY r.fname");
    mysqli_stmt_bind_param($stmt, "ss", $selectedDate, $selectedCourse);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_array($res)) {
        $students[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Manage Attendance</title>
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
    <link href="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">
    <link href="bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="dist/css/dark-mode.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="dist/css/admin-style.css" rel="stylesheet">
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<style id="global-dark-mode-style">
html.dark-mode, html.dark-mode body { background:#111827 !important; color:#e5e7eb !important; }
html.dark-mode body, html.dark-mode .container, html.dark-mode .container-fluid, html.dark-mode main, html.dark-mode section, html.dark-mode .content-wrapper { color:#e5e7eb !important; }
html.dark-mode .navbar, html.dark-mode .navbar-default, html.dark-mode .site-nav, html.dark-mode .topbar { background:#111827 !important; border-color:#374151 !important; }
html.dark-mode .navbar a, html.dark-mode .navbar-brand, html.dark-mode .navbar-default .navbar-nav>li>a { color:#e5e7eb !important; }
html.dark-mode .sidebar, html.dark-mode .sidebar-nav, html.dark-mode .leftbar, html.dark-mode #side-menu { background:#0f172a !important; color:#e5e7eb !important; }
html.dark-mode .sidebar a, html.dark-mode .sidebar li a, html.dark-mode #side-menu>li>a { color:#e5e7eb !important; }
html.dark-mode .sidebar a:hover, html.dark-mode .sidebar .active>a, html.dark-mode #side-menu>li>a:hover { background:#1f2937 !important; color:#fff !important; }
html.dark-mode .panel, html.dark-mode .panel-default, html.dark-mode .panel-body, html.dark-mode .well, html.dark-mode .thumbnail, html.dark-mode .card, html.dark-mode .modal-content, html.dark-mode .dropdown-menu { background:#1f2937 !important; color:#e5e7eb !important; border-color:#374151 !important; }
html.dark-mode .panel-heading, html.dark-mode .panel-footer { background:#273449 !important; color:#f9fafb !important; border-color:#374151 !important; }
html.dark-mode .table, html.dark-mode table, html.dark-mode .table>thead>tr>th, html.dark-mode .table>tbody>tr>td, html.dark-mode .table>tfoot>tr>td, html.dark-mode .table>thead>tr>th { color:#e5e7eb !important; border-color:#374151 !important; }
html.dark-mode .table>tbody>tr:nth-child(odd)>td, html.dark-mode .table-striped>tbody>tr:nth-child(odd)>td { background:#182235 !important; }
html.dark-mode .table>tbody>tr:nth-child(even)>td { background:#1f2937 !important; }
html.dark-mode .form-control, html.dark-mode input, html.dark-mode select, html.dark-mode textarea, html.dark-mode .input-group-addon { background:#111827 !important; color:#f3f4f6 !important; border-color:#4b5563 !important; }
html.dark-mode input::placeholder, html.dark-mode textarea::placeholder { color:#9ca3af !important; }
html.dark-mode label, html.dark-mode .control-label, html.dark-mode .help-block, html.dark-mode small, html.dark-mode .text-muted { color:#cbd5e1 !important; }
html.dark-mode .breadcrumb { background:#1f2937 !important; color:#e5e7eb !important; }
html.dark-mode .breadcrumb a { color:#93c5fd !important; }
html.dark-mode a { color:#93c5fd; }
html.dark-mode .btn-default { background:#374151 !important; border-color:#4b5563 !important; color:#f3f4f6 !important; }
html.dark-mode .modal-header, html.dark-mode .modal-footer { border-color:#374151 !important; }
html.dark-mode .list-group-item { background:#1f2937 !important; color:#e5e7eb !important; border-color:#374151 !important; }
html.dark-mode .jumbotron { background:#1f2937 !important; color:#e5e7eb !important; }
html.dark-mode .footer, html.dark-mode footer { background:#0b1220 !important; color:#cbd5e1 !important; }
html.dark-mode .alert { filter:brightness(.82); }
html.dark-mode .bg-white, html.dark-mode [style*="background:#fff"], html.dark-mode [style*="background: #fff"], html.dark-mode [style*="background:white"], html.dark-mode [style*="background: white"] { background:#1f2937 !important; color:#e5e7eb !important; }
#globalThemeToggle { position:fixed; right:18px; bottom:18px; z-index:2147483647; width:44px; height:44px; border-radius:50%; border:1px solid #4b5563; background:#1f2937; color:#facc15; box-shadow:0 8px 24px rgba(0,0,0,.3); cursor:pointer; font-size:18px; }
#globalThemeToggle:hover { transform:translateY(-2px); }
</style>
</head>

<body>
<div id="wrapper">
    <?php include('leftbar.php'); ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="page-header"><?php echo strtoupper("welcome"." ".htmlentities($_SESSION['login']));?></h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">Mark Attendance</div>
                    <div class="panel-body">
                        <form method="get" class="form-inline" style="margin-bottom:20px;">
                            <div class="form-group" style="margin-right:15px;">
                                <label style="margin-right:8px;">Course</label>
                                <select class="form-control" name="course" onchange="this.form.submit()">
                                    <option value="">SELECT COURSE</option>
                                    <?php
                                    $cquery = mysqli_query($con, "select * from tbl_course");
                                    while ($cres = mysqli_fetch_array($cquery)) { ?>
                                        <option value="<?php echo htmlentities($cres['cid']); ?>" <?php echo ($selectedCourse == $cres['cid']) ? 'selected' : ''; ?>><?php echo htmlentities($cres['cshort'] . " - " . $cres['cfull']); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group" style="margin-right:15px;">
                                <label style="margin-right:8px;">Date</label>
                                <input type="date" class="form-control" name="adate" value="<?php echo htmlentities($selectedDate); ?>" onchange="this.form.submit()">
                            </div>
                            <button type="submit" class="btn btn-default">Load</button>
                        </form>

                        <?php if ($selectedCourse && count($students) > 0) { ?>
                        <form method="post">
                            <input type="hidden" name="course-short" value="<?php echo htmlentities($selectedCourse); ?>">
                            <input type="hidden" name="attendance_date" value="<?php echo htmlentities($selectedDate); ?>">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Reg No</th>
                                            <th>Student Name</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($students as $s) {
                                            $current = $s['status'] ?: 'Present'; ?>
                                        <tr>
                                            <td><?php echo htmlentities($s['regno']); ?></td>
                                            <td><?php echo htmlentities(ucwords($s['fname'].' '.$s['mname'].' '.$s['lname'])); ?></td>
                                            <td>
                                                <label style="margin-right:15px;"><input type="radio" name="status[<?php echo htmlentities($s['id']); ?>]" value="Present" <?php echo $current=='Present'?'checked':''; ?>> Present</label>
                                                <label style="margin-right:15px;"><input type="radio" name="status[<?php echo htmlentities($s['id']); ?>]" value="Absent" <?php echo $current=='Absent'?'checked':''; ?>> Absent</label>
                                                <label><input type="radio" name="status[<?php echo htmlentities($s['id']); ?>]" value="Leave" <?php echo $current=='Leave'?'checked':''; ?>> Leave</label>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <input type="submit" class="btn btn-primary" name="submit_attendance" value="Save Attendance">
                        </form>
                        <?php } else if ($selectedCourse) { ?>
                            <div class="alert alert-info">No students found for this course.</div>
                        <?php } else { ?>
                            <div class="alert alert-info">Select a course and date to mark attendance.</div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">Recent Attendance Records</div>
                    <div class="panel-body">
                        <div class="dataTable_wrapper">
                            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>S No</th>
                                        <th>Reg No</th>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($con, "SELECT a.*, r.regno, r.fname, r.mname, r.lname, c.cshort
                                        FROM attendance a
                                        LEFT JOIN registration r ON r.id = a.student_id
                                        LEFT JOIN tbl_course c ON c.cid = a.course_id
                                        ORDER BY a.attendance_date DESC, a.id DESC LIMIT 200");
                                    $sn = 1;
                                    while ($res = mysqli_fetch_array($query)) { ?>
                                        <tr>
                                            <td><?php echo $sn; ?></td>
                                            <td><?php echo htmlentities($res['regno']); ?></td>
                                            <td><?php echo htmlentities(ucwords($res['fname'].' '.$res['lname'])); ?></td>
                                            <td><?php echo htmlentities(strtoupper($res['cshort'])); ?></td>
                                            <td><?php echo htmlentities($res['attendance_date']); ?></td>
                                            <td><?php echo htmlentities($res['status']); ?></td>
                                            <td>
                                                <a href="manage-attendance.php?del=<?php echo htmlentities($res['id']); ?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this record?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php $sn++; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="bower_components/metisMenu/dist/metisMenu.min.js"></script>
<script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.min.js"></script>
<script src="dist/js/sb-admin-2.js"></script>
<script>
$(document).ready(function() {
    $('#dataTables-example').DataTable({ responsive: true });
});
</script>
<!-- <script id="global-dark-mode-script">(function(){
var key='edutrack-theme', stored=localStorage.getItem(key), dark=stored ? stored==='dark' : true;
function apply(){document.documentElement.classList.toggle('dark-mode',dark); document.body && document.body.classList.toggle('dark-mode',dark); var b=document.getElementById('globalThemeToggle'); if(b){b.innerHTML=dark?'☀':'☾';b.title=dark?'Switch to light mode':'Switch to dark mode';}}
function init(){var b=document.createElement('button');b.id='globalThemeToggle';b.type='button';b.setAttribute('aria-label','Toggle dark mode');b.onclick=function(){dark=!dark;localStorage.setItem(key,dark?'dark':'light');apply();};document.body.appendChild(b);apply();}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();</script> -->
</body>
</html>
<?php } ?>
