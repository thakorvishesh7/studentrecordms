<?php
require_once __DIR__ . '/includes/root-auth.php';
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid'])==0) {
  header('location:logout.php');
  } else{

// Create the activities table only if it doesn't already exist yet.
// This does not touch or alter any existing table/data in the database.
mysqli_query($con, "CREATE TABLE IF NOT EXISTS activities (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    activity_date DATE DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8");

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $adate = mysqli_real_escape_string($con, $_POST['activity_date']);
    $dbPath = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            $newName = 'activity_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
            $target = 'uploads/activities/' . $newName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $dbPath = $target;
            }
        }
    }
    $dbPathEsc = mysqli_real_escape_string($con, $dbPath);

    $query = mysqli_query($con, "INSERT INTO activities (title, description, activity_date, image) VALUES ('$title', '$description', " . ($adate ? "'$adate'" : "NULL") . ", '$dbPathEsc')");
    if ($query) {
        echo '<script>alert("Activity added successfully")</script>';
    } else {
        echo '<script>alert("Something went wrong. Please try again")</script>';
    }
    echo "<script>window.location.href='manage-activities.php'</script>";
    exit;
}

if (isset($_GET['del'])) {
    $acid = intval($_GET['del']);
    $r = mysqli_query($con, "SELECT image FROM activities WHERE id='$acid'");
    if ($row = mysqli_fetch_array($r)) {
        if (!empty($row['image']) && file_exists($row['image'])) {
            @unlink($row['image']);
        }
    }
    mysqli_query($con, "DELETE FROM activities WHERE id='$acid'");
    echo '<script>alert("Activity removed")</script>';
    echo "<script>window.location.href='manage-activities.php'</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Manage Activities</title>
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
                    <div class="panel-heading">Add College Activity</div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <div class="col-lg-2"><label>Title<span style="font-size:11px;color:red">*</span></label></div>
                                <div class="col-lg-6"><input class="form-control" type="text" name="title" required></div>
                            </div>
                            <br><br>
                            <div class="form-group">
                                <div class="col-lg-2"><label>Date</label></div>
                                <div class="col-lg-6"><input class="form-control" type="date" name="activity_date"></div>
                            </div>
                            <br><br>
                            <div class="form-group">
                                <div class="col-lg-2"><label>Description</label></div>
                                <div class="col-lg-6"><textarea class="form-control" rows="3" name="description"></textarea></div>
                            </div>
                            <br><br>
                            <div class="form-group">
                                <div class="col-lg-2"><label>Photo</label></div>
                                <div class="col-lg-6"><input type="file" name="image" accept="image/*"></div>
                            </div>
                            <br><br>
                            <div class="form-group">
                                <div class="col-lg-2"></div>
                                <div class="col-lg-6"><input type="submit" class="btn btn-primary" name="submit" value="Add Activity"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">Activities List</div>
                    <div class="panel-body">
                        <div class="dataTable_wrapper">
                            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>Title</th>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($con, "SELECT * FROM activities ORDER BY activity_date DESC, id DESC");
                                    while ($res = mysqli_fetch_array($query)) { ?>
                                        <tr>
                                            <td><?php if (!empty($res['image'])) { ?><img src="<?php echo htmlentities($res['image']); ?>" style="width:60px;height:45px;object-fit:cover;"><?php } else { ?>-<?php } ?></td>
                                            <td><?php echo htmlentities($res['title']); ?></td>
                                            <td><?php echo htmlentities($res['activity_date']); ?></td>
                                            <td><?php echo htmlentities(substr($res['description'],0,80)); ?></td>
                                            <td>
                                                <a href="manage-activities.php?del=<?php echo htmlentities($res['id']); ?>" class="btn btn-danger btn-xs" onclick="return confirm('Remove this activity?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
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
