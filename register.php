<?php
require_once __DIR__ . '/includes/root-auth.php';
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid']) == 0) {
    header('location:logout.php');
} else {
    if (isset($_POST['submit'])) {
        $cshort = $_POST['course-short'];
        // $cfull = $_POST['c-full'];
        $fname = $_POST['fname'];
        $mname = $_POST['mname'];
        $lname = $_POST['lname'];
        // $ocp = $_POST['ocp'];
        $gender = $_POST['gender'];
        // $income = $_POST['income'];
        $category = $_POST['category'];
        $nation = $_POST['nation'];
        $mobno = $_POST['mobno'];
        $pmobno = $_POST['pmobno'];
        $email = $_POST['email'];
        $country = $_POST['country'];
        $state = $_POST['state'];
        $city = $_POST['city'];
        $paddress = $_POST['padd'];
        $board1 = $_POST['board1'];
        $board2 = $_POST['board2'];
        $roll1 = $_POST['roll1'];
        $roll2 = $_POST['roll2'];
        $passyear1 = $_POST['pyear1'];
        $passyear2 = $_POST['pyear2'];
        $grade1 = $_POST['grade1'] ?? '';
        $grade2 = $_POST['grade2'] ?? '';
        // $sub1 = $_POST['sub1'];
        // $sub2 = $_POST['sub2'];
        // $marks1 = $_POST['marks1'];
        // $marks2 = $_POST['marks2'];
        // $fullmarks1 = $_POST['fmarks1'];
        // $fullmarks2 = $_POST['fmarks2'];
        $session = $_POST['session'];
        $regno = mt_rand(1000000000, 9999999999);

        $grade1Check = mysqli_query($con, "SHOW COLUMNS FROM registration LIKE 'grade1'");
        if (!$grade1Check || mysqli_num_rows($grade1Check) == 0) {
            mysqli_query($con, "ALTER TABLE registration ADD grade1 VARCHAR(50) NULL DEFAULT NULL");
        }

        $grade2Check = mysqli_query($con, "SHOW COLUMNS FROM registration LIKE 'grade2'");
        if (!$grade2Check || mysqli_num_rows($grade2Check) == 0) {
            mysqli_query($con, "ALTER TABLE registration ADD grade2 VARCHAR(50) NULL DEFAULT NULL");
        }

        $sql = "INSERT INTO registration (`course`, `fname`, `mname`, `lname`, `gender`, `category`, `nationality`, `mobno`, `pmobno`, `emailid`, `country`, `state`, `dist`, `padd`, `board`, `board1`, `roll`, `roll1`, `pyear`, `yop1`, `session`, `regno`, `grade1`, `grade2`) 
        VALUES ('" . mysqli_real_escape_string($con, $cshort) . "', '" . mysqli_real_escape_string($con, $fname) . "', '" . mysqli_real_escape_string($con, $mname) . "', '" . mysqli_real_escape_string($con, $lname) . "', '" . mysqli_real_escape_string($con, $gender) . "', '" . mysqli_real_escape_string($con, $category) . "', '" . mysqli_real_escape_string($con, $nation) . "', '" . mysqli_real_escape_string($con, $mobno) . "', '" . mysqli_real_escape_string($con, $pmobno) . "', '" . mysqli_real_escape_string($con, $email) . "', '" . mysqli_real_escape_string($con, $country) . "', '" . mysqli_real_escape_string($con, $state) . "', '" . mysqli_real_escape_string($con, $city) . "', '" . mysqli_real_escape_string($con, $paddress) . "', '" . mysqli_real_escape_string($con, $board1) . "', '" . mysqli_real_escape_string($con, $board2) . "', '" . mysqli_real_escape_string($con, $roll1) . "', '" . mysqli_real_escape_string($con, $roll2) . "', '" . mysqli_real_escape_string($con, $passyear1) . "', '" . mysqli_real_escape_string($con, $passyear2) . "', '" . mysqli_real_escape_string($con, $session) . "', '" . mysqli_real_escape_string($con, $regno) . "', '" . mysqli_real_escape_string($con, $grade1) . "', '" . mysqli_real_escape_string($con, $grade2) . "')";
        $query = mysqli_query($con, $sql);

        if ($query) {
            echo '<script>alert("Student Registration successful")</script>';
            echo "<script>window.location.href='manage-students.php'</script>";
        } else {
            $dbError = mysqli_error($con);
            echo '<script>alert("Something went wrong. Please try again. ' . addslashes($dbError) . '")</script>';
            echo "<script>window.location.href='register.php'</script>";
        }
    }
 }
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Student Registration</title>
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="dist/css/dark-mode.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="dist/css/admin-style.css" rel="stylesheet">
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script type="text/javascript">
        function showSub(val) {
            $.ajax({
                type: "POST",
                url: "subject.php",
                data: 'cid=' + val,
                success: function(data) {
                    $("#c-full").val(data);
                }
            });
        }
    </script>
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
<form method="post">
    <div id="wrapper">
        <?php include('leftbar.php'); ?>
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header"><?php echo strtoupper("welcome user"); ?></h4>
                </div>
            </div>
            
            <!-- Course & Session -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">Register</div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-10">
                                    <div class="form-group">
                                        <div class="col-lg-4">
                                            <label>Select Course<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-6">
                                            <select class="form-control" name="course-short" id="cshort" onchange="showSub(this.value)" required="required">
                                                <option value="">SELECT</option>
                                                <?php 
                                                $query = mysqli_query($con, "select * from tbl_course");
                                                while ($res = mysqli_fetch_array($query)) { ?>
                                                    <option value="<?php echo htmlentities($res['cid']); ?>"><?php echo htmlentities($res['cshort'] . "-" . $res['cfull']) ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <br><br>
                                    <!-- <div class="form-group">
                                        <div class="col-lg-4">
                                            <label>Select Subject<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-6">
                                            <input class="form-control" name="c-full" id="c-full" required>
                                        </div>
                                    </div>
                                    <br><br> -->
                                    <div class="form-group">
                                        <div class="col-lg-4">
                                            <label>Current Session<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-6">
                                            <?php 
                                            $query = mysqli_query($con, "SELECT * FROM `session` where status=1");
                                            while ($res = mysqli_fetch_array($query)) { ?>
                                                <input class="form-control" name="session" value="<?php echo htmlentities($res['session']); ?>" readonly>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">Personal Information</div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <div class="col-lg-2">
                                            <label>First Name<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <input class="form-control" name="fname" required="required" pattern="[A-Za-z]+$">
                                        </div>
                                        <div class="col-lg-2">
                                            <label>Middle Name<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <input class="form-control" name="mname" required="required" pattern="[A-Za-z]+$">
                                        </div>
                                    </div>
                                    <br><br>
                                    <div class="form-group">
                                        <div class="col-lg-2">
                                            <label>Last Name<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <input class="form-control" name="lname" pattern="[A-Za-z]+$">
                                        </div>
                                        <div class="col-lg-2">
                                            <label>Gender</label>
                                        </div>
                                        <div class="col-lg-4">
                                            <input type="radio" name="gender" id="male" value="Male"> &nbsp; Male &nbsp;
                                            <input type="radio" name="gender" id="female" value="Female"> &nbsp; Female &nbsp;
                                            <input type="radio" name="gender" id="other" value="Other"> &nbsp; Other &nbsp;
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <!-- <div class="col-lg-2">
                                            <label>Occupation</label>
                                        </div>
                                        <div class="col-lg-4">
                                            <input class="form-control" name="ocp" id="ocp">
                                        </div>
                                        <div class="col-lg-2">
                                            <label>Family Income<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <select class="form-control" name="income" id="income" required="required">
                                                <option value="">SELECT</option>
                                                <option value="200000">200000</option>
                                                <option value="500000">500000</option>
                                                <option value="700000">700000</option>
                                            </select>
                                        </div> -->
                                    </div>
                                    <br><br>
                                    <div class="form-group">
                                        <div class="col-lg-2">
                                            <label>Category<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <select class="form-control" name="category" id="category" required="required">
                                                <option value="">SELECT</option>
                                                <option value="general">General</option>
                                                <option value="obc">OBC</option>
                                                <option value="sc">SC</option>
                                                <option value="st">ST</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2">
                                            <label>Nationality<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <input class="form-control" name="nation" id="nation" required="required">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">Contact Information</div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <div class="col-lg-2">
                                            <label>Mobile Number<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <input class="form-control" type="number" name="mobno" required="required" maxlength="10">
                                        </div>
                                                                                                                                                                 
                                        <div class="col-lg-2">
                                            <label>Email Id<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <input class="form-control" type="email" name="email">
                                        </div><br><br><br>

                                        <div class="col-lg-2">
                                            <label> Parent Mobile Number<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <input class="form-control" type="number" name="pmobno" required="required" maxlength="10">
                                        </div>

                                    </div>
                                    <br><br>
                                    <div class="form-group">
                                        <div class="col-lg-2">
                                            <label>Country<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <select class="form-control" name="country" id="country" onchange="showState(this.value)" required="required">
                                                <option value="">Select Country<span style="font-size:11px;color:red">*</span></option>
                                                <?php 
                                                $ret = mysqli_query($con, "SELECT * FROM countries");
                                                while ($res = mysqli_fetch_array($ret)) { ?>
                                                    <option value="<?php echo htmlentities($res['id']); ?>"><?php echo htmlentities($res['name']) ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-lg-2">
                                            <label>State<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <select name="state" id="state" class="form-control" onchange="showDist(this.value)" required="required">
                                                <option value="">Select State<span style="font-size:11px;color:red">*</span></option>
                                            </select>
                                        </div>
                                    </div>
                                    <br><br>
                                    <div class="form-group">
                                        <div class="col-lg-2">
                                            <label>City<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                         <div class="col-lg-4">
                                            <input class="form-control" type="text" name="city" required="required" >
                                        </div>
                                        <!-- <div class="col-lg-4">
                                            <select name="city" id="dist" class="form-control" required="required">
                                                <option value="">Select City</option>
                                            </select>
                                        </div> -->
                                        <div class="col-lg-2">
                                            <label>Permanent Address<span style="font-size:11px;color:red">*</span></label>
                                        </div>
                                        <div class="col-lg-4">
                                            <textarea class="form-control" rows="3" name="padd" id="padd" required="required"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">Academic Information</div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Board<span style="font-size:11px;color:red">*</span></th>
                                                    <th>Seat No</th>
                                                    <th>Year Of Passing<span style="font-size:11px;color:red">*</span></th>
                                                    <th>Grade<span style="font-size:11px;color:red">*</span></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><input class="form-control" type="text" name="board1" required></td>
                                                    <td><input class="form-control" type="text" name="roll1"></td>
                                                    <td><input class="form-control" type="text" name="pyear1" required></td>
                                                    <td><input class="form-control" type="text" name="grade1" required></td>
                                                </tr>
                                                <tr>
                                                    <td><input class="form-control" type="text" name="board2"></td>
                                                    <td><input class="form-control" type="text" name="roll2"></td>
                                                    <td><input class="form-control" type="text" name="pyear2"></td>
                                                    <td><input class="form-control" type="text" name="grade2" required></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Subject</th>
                                                    <th>Marks Obtained</th>
                                                    <th>Full Marks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td><input class="form-control" type="text" name="sub1"></td>
                                                    <td><input class="form-control" type="text" name="marks1"></td>
                                                    <td><input class="form-control" type="text" name="fmarks1"></td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td><input class="form-control" type="text" name="sub2"></td>
                                                    <td><input class="form-control" type="text" name="marks2"></td>
                                                    <td><input class="form-control" type="text" name="fmarks2"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div> -->
                                    
                                    <div class="form-group text-right">
                                        <br>
                                        <center>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Register">
                                        </center>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</form>

<script src="bower_components/jquery/dist/jquery.min.js" type="text/javascript"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js" type="text/javascript"></script>
<script src="bower_components/metisMenu/dist/metisMenu.min.js" type="text/javascript"></script>
<script src="dist/js/sb-admin-2.js" type="text/javascript"></script>
<script>
function showState(val) {
    $.ajax({
        type: "POST",
        url: "subject.php",
        data: 'id=' + val,
        success: function(data) {
            $("#state").html(data);
        }
    });
}

function showDist(val) {
    $.ajax({
        type: "POST",
        url: "subject.php",
        data: 'did=' + val,
        success: function(data) {
            $("#dist").html(data);
        }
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
<?php  ?>