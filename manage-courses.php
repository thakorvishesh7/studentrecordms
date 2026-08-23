<?php
require_once __DIR__ . '/includes/root-auth.php';
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid'])==0) {
  header('location:logout.php');
  } else{

if(isset($_POST['submit'])){
    $cshortname=mysqli_real_escape_string($con, $_POST['course-short']);
    $cfullname=mysqli_real_escape_string($con, $_POST['course-full']);
    $cdate=mysqli_real_escape_string($con, $_POST['cdate']);
    $query=mysqli_query($con,"insert into tbl_course(cshort,cfull,cdate)values('$cshortname','$cfullname','$cdate')");
    if($query){
        echo '<script>alert("Course Added successfully")</script>';
        echo "<script>window.location.href='manage-courses.php'</script>";
        exit;
    } else{
        echo '<script>alert("Something went wrong. Please try again")</script>';
    }
}

if(isset($_GET['del'])){  
$courseid=$_GET['del'];
$query=mysqli_query($con,"delete from tbl_course where cid='$courseid'");
echo '<script>alert("Course deleted")</script>';
echo '<script>window.location.href=manage-courses.php</script>';

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Manage Courses</title>
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
    <link href="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">
    <link href="bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="dist/css/dark-mode.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="dist/css/admin-style.css" rel="stylesheet">
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
   

<style>
/* Keep this page consistent with the rest of the admin theme */
#page-wrapper{
    --page-bg:#f5f5f5;
    --surface:#fff;
    --surface-alt:#f8f8f8;
    --border:#e7e7e7;
    --text:#333;
    --muted:#777;
    --heading:#333;
}

/* Support the theme markers used by the existing dark-mode stylesheet */
html.dark #page-wrapper, body.dark #page-wrapper,
html.dark-mode #page-wrapper, body.dark-mode #page-wrapper,
html.dark-theme #page-wrapper, body.soft-dark #page-wrapper,
html[data-theme="dark"] #page-wrapper, body[data-theme="dark"] #page-wrapper,
html[data-bs-theme="dark"] #page-wrapper, body[data-bs-theme="dark"] #page-wrapper{
    --page-bg:#1f2430;
    --surface:#272d3a;
    --surface-alt:#222833;
    --border:#3a4252;
    --text:#e6e9ef;
    --muted:#b8bec9;
    --heading:#fff;
}

#page-wrapper{
    background:var(--page-bg) !important;
    color:var(--text);
    min-height:100vh;
}

#page-wrapper .panel{
    background:var(--surface) !important;
    border-color:var(--border) !important;
    color:var(--text) !important;
}

#page-wrapper .panel-heading{
    background:var(--surface-alt) !important;
    color:var(--heading) !important;
    border-color:var(--border) !important;
    font-weight:600;
}

#page-wrapper .panel-body{
    background:var(--surface) !important;
    color:var(--text) !important;
}

#page-wrapper .table{
    background:var(--surface) !important;
    color:var(--text) !important;
}

#page-wrapper .table > thead > tr > th{
    background:var(--surface-alt) !important;
    color:var(--heading) !important;
    border-color:var(--border) !important;
}

#page-wrapper .table > tbody > tr > td{
    background:var(--surface) !important;
    color:var(--text) !important;
    border-color:var(--border) !important;
}

#page-wrapper .table-striped > tbody > tr:nth-of-type(odd) > td{
    background:var(--surface-alt) !important;
}

#page-wrapper .table-hover > tbody > tr:hover > td{
    background:rgba(127,127,127,.12) !important;
    color:var(--heading) !important;
}

#page-wrapper .dataTables_wrapper,
#page-wrapper .dataTables_info,
#page-wrapper .dataTables_length,
#page-wrapper .dataTables_filter,
#page-wrapper .dataTables_paginate{
    color:var(--text) !important;
}

#page-wrapper .dataTables_filter input,
#page-wrapper .dataTables_length select{
    background:var(--surface) !important;
    color:var(--text) !important;
    border-color:var(--border) !important;
}

#page-wrapper .pagination > li > a,
#page-wrapper .pagination > li > span{
    background:var(--surface) !important;
    color:var(--text) !important;
    border-color:var(--border) !important;
}

#page-wrapper .pagination > .active > a,
#page-wrapper .pagination > .active > span{
    color:#fff !important;
}

#page-wrapper .form-control{
    background:var(--surface) !important;
    color:var(--text) !important;
    border-color:var(--border) !important;
}

@media (max-width:767px){
    #page-wrapper{
        min-height:calc(100vh - 50px);
    }
}
</style>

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

        <!-- Navigation -->
      
     <?php include('leftbar.php')?>

           
         <nav>
        <div id="page-wrapper">

        

            <div class="row">
                 <div class="col-lg-12">
                <h4 class="page-header"><?php echo strtoupper("welcome"." ".htmlentities($_SESSION['login']));?></h4>
            </div>
        </div>

                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Manage Courses
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <!-- <div class="well">
                                <form method="post" class="form-horizontal">
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Course Short Name</label>
                                        <div class="col-sm-4">
                                            <input class="form-control" name="course-short" id="cshort" required="required" onblur="courseAvailability()">
                                            <span id="course-availability-status" style="font-size:12px;"></span>
                                        </div>
                                        <label class="col-sm-2 control-label">Course Full Name</label>
                                        <div class="col-sm-4">
                                            <input class="form-control" name="course-full" id="cfull" required="required" onblur="coursefullAvail()">
                                            <span id="course-status" style="font-size:12px;"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Creation Date</label>
                                        <div class="col-sm-4">
                                            <input class="form-control" value="<?php echo date('d-m-Y');?>" readonly="readonly" name="cdate">
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="submit" class="btn btn-primary" name="submit" value="Create Course">
                                        </div>
                                    </div>
                                </form>
                            </div> -->
                            <div class="dataTables_wrapper">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th>S No</th>
                                            <th>Short Name</th>
                                            <th>Full Name</th>
                                            <th>Created Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php $query=mysqli_query($con,"select * from tbl_course");
                                    $sn=1;
                                     while($res=mysqli_fetch_array($query)){?>	
                                        <tr class="odd gradeX">
                                            <td><?php echo $sn?></td>
                                            <td><?php echo htmlentities(strtoupper($res['cshort']));?></td>
                                            <td><?php echo htmlentities(strtoupper($res['cfull']));?></td>
                                            <td><?php echo htmlentities($res['cdate']);?></td>
                                             <td>&nbsp;&nbsp;<a href="edit-course.php?cid=<?php echo htmlentities($res['cid']);?>" class="btn btn-primary">Edit</a> &nbsp;
                                             <a href="manage-courses.php?del=<?php echo htmlentities($res['cid']); ?>" class="btn btn-danger" onclick="return confirm('Do you really wan to delete?');">Delete</a></td>
                                            
                                        </tr>
                                        
                                    <?php $sn++;}?>   	           
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.table-responsive -->
                           
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
           
            
           
        </div>
        <!-- /.modern-content -->
        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    <script src="bower_components/jquery/dist/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="bower_components/metisMenu/dist/metisMenu.min.js"></script>

    <!-- DataTables JavaScript -->
    <script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
    <script src="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="dist/js/sb-admin-2.js"></script>

    <!-- Page-Level Demo Scripts - Tables - Use for reference -->
    <script>
    (function () {
        function syncTheme() {
            var root = document.documentElement;
            var body = document.body;
            var dark = root.classList.contains('dark') ||
                       root.classList.contains('dark-mode') ||
                       body.classList.contains('dark') ||
                       body.classList.contains('dark-mode') ||
                       root.getAttribute('data-theme') === 'dark' ||
                       body.getAttribute('data-theme') === 'dark' ||
                       root.getAttribute('data-bs-theme') === 'dark' ||
                       body.getAttribute('data-bs-theme') === 'dark';

            body.setAttribute('data-page-theme', dark ? 'dark' : 'light');
        }

        syncTheme();

        var observer = new MutationObserver(syncTheme);
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class', 'data-theme', 'data-bs-theme']
        });
        observer.observe(document.body, {
            attributes: true,
            attributeFilter: ['class', 'data-theme', 'data-bs-theme']
        });
    })();

    $(document).ready(function() {
        $('#dataTables-example').DataTable({
                responsive: true
        });
    });

    function courseAvailability() {
        jQuery.ajax({
            url: "course_availability.php",
            data:'cshort='+$("#cshort").val(),
            type: "POST",
            success:function(data){
                $("#course-availability-status").html(data);
            },
            error:function (){}
        });
    }

    function coursefullAvail() {
        jQuery.ajax({
            url: "course_availability.php",
            data:'cfull='+$("#cfull").val(),
            type: "POST",
            success:function(data){
                $("#course-status").html(data);
            },
            error:function (){}
        });
    }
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