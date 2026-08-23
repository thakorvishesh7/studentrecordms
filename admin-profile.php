<?php
require_once __DIR__ . '/includes/root-auth.php';
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid'])==0) {
  header('location:logout.php');
  } else{


if(isset($_POST['submit'])){	
$aid=$_SESSION['aid'];
$aname=$_POST['adminname'];
$aemail=$_POST['aemailid'];


$query=mysqli_query($con,"update tbl_login set FullName='$aname',AdminEmail='$aemail' where id='$aid'");
if($query){
echo '<script>alert("Admin Profile updated successfully")</script>';
echo "<script>window.location.href='admin-profile.php'</script>";
}
	
 }

?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Edit Profile</title>

<link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
<link href="dist/css/sb-admin-2.css" rel="stylesheet">
<link href="dist/css/dark-mode.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="dist/css/admin-style.css" rel="stylesheet">
<link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

<style>
    html, body {
        min-height: 100%;
        background: #0b1020;
    }

    body {
        font-family: 'Poppins', sans-serif;
        color: #eef2ff;
        background: #0b1020;
    }

    #wrapper {
        min-height: 100vh;
        background: #0b1020;
    }

    #page-wrapper {
        min-height: 100vh;
        padding: 0 28px 40px;
        background: #0b1020;
        border-left: 1px solid #1f2942;
    }

    /* Top header - dark theme, without dark-mode and logout controls */
    .profile-topbar {
        min-height: 76px;
        margin: 0 -28px 0;
        padding: 0 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #151b31;
        border-bottom: 1px solid #29334d;
    }

    .profile-topbar-title {
        margin: 0;
        color: #f7f8ff;
        font-size: 20px;
        font-weight: 700;
        line-height: 1;
    }

    .profile-topbar-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .logged-in-pill {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        min-height: 38px;
        padding: 0 17px;
        border-radius: 22px;
        background: #202942;
        color: #f4f6ff;
        font-size: 13px;
        font-weight: 600;
    }

    .logged-in-pill .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #18c978;
        box-shadow: 0 0 0 3px rgba(24, 201, 120, .08);
    }

    .header-icon-btn {
        width: 42px;
        height: 42px;
        border: 1px solid #303b58;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #151b31;
        color: #f1f4ff;
        font-size: 16px;
    }

    .profile-content {
        max-width: 100%;
        padding-top: 28px;
    }

    .breadcrumb-label {
        margin: 0 0 22px;
        color: #a9b7d8;
        font-size: 13px;
        font-weight: 500;
    }

    .profile-card {
        overflow: hidden;
        background: #151b31;
        border: 1px solid #29334d;
        border-radius: 18px;
        box-shadow: none;
    }

    .profile-card-heading {
        min-height: 58px;
        padding: 0 24px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #f7f8ff;
        background: #151b31;
        border-bottom: 1px solid #29334d;
        font-size: 15px;
        font-weight: 700;
    }

    .profile-card-heading i {
        color: #6c45ff;
        font-size: 16px;
    }

    .profile-card-body {
        padding: 28px 24px 32px;
    }

    .profile-form {
        max-width: 900px;
    }

    .profile-field {
        display: flex;
        align-items: center;
        margin-bottom: 22px;
    }

    .profile-field-label {
        width: 220px;
        padding-right: 20px;
        color: #dce3f7;
        font-size: 13px;
        font-weight: 600;
    }

    .profile-field-control {
        flex: 1;
        max-width: 560px;
    }

    .profile-field-control .form-control {
        height: 46px;
        padding: 10px 14px;
        color: #eef2ff;
        background: #0f1528;
        border: 1px solid #303b58;
        border-radius: 10px;
        box-shadow: none;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
    }

    .profile-field-control .form-control:focus {
        border-color: #6c45ff;
        box-shadow: 0 0 0 3px rgba(108, 69, 255, .12);
    }

    .profile-field-control .form-control:disabled {
        color: #8793b0;
        background: #11172a;
        border-color: #29334d;
        opacity: 1;
    }

    .profile-help {
        display: block;
        margin-top: 7px;
        color: #ff6678;
        font-size: 11px;
        font-weight: 500;
    }

    .profile-submit-row {
        padding-left: 220px;
        padding-top: 8px;
    }

    .profile-submit {
        min-height: 42px;
        padding: 9px 20px;
        border: 0;
        border-radius: 9px;
        background: #5b3be5;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        font-weight: 600;
        box-shadow: none;
    }

    .profile-submit:hover,
    .profile-submit:focus {
        background: #6c45ff;
        color: #fff;
        outline: none;
    }

    /* Keep the included sidebar visually in the same dark layout. */
    #side-menu,
    .sidebar,
    .navbar-static-side {
        background: #0d1224;
    }

    body:not(.soft-dark),
    body:not(.soft-dark) html,
    body:not(.soft-dark) #wrapper,
    body:not(.soft-dark) #page-wrapper {
        background: #f1f5f9;
        color: #1e293b;
    }

    body:not(.soft-dark) .profile-topbar,
    body:not(.soft-dark) .profile-card,
    body:not(.soft-dark) .profile-card-heading,
    body:not(.soft-dark) .header-icon-btn {
        background: #fff;
        border-color: #e2e8f0;
    }

    body:not(.soft-dark) .profile-topbar-title,
    body:not(.soft-dark) .profile-card-heading,
    body:not(.soft-dark) .profile-field-label {
        color: #0f172a;
    }

    body:not(.soft-dark) .breadcrumb-label {
        color: #64748b;
    }

    body:not(.soft-dark) .logged-in-pill {
        background: #f1f5f9;
        color: #334155;
    }

    body:not(.soft-dark) .header-icon-btn {
        color: #334155;
    }

    body:not(.soft-dark) .profile-field-control .form-control {
        color: #1e293b;
        background: #fff;
        border-color: #cbd5e1;
    }

    body:not(.soft-dark) .profile-field-control .form-control:disabled {
        color: #64748b;
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    body.soft-dark html,
    body.soft-dark,
    body.soft-dark #wrapper,
    body.soft-dark #page-wrapper {
        background: #0b1020;
        color: #eef2ff;
    }

    body.soft-dark .profile-topbar,
    body.soft-dark .profile-card,
    body.soft-dark .profile-card-heading,
    body.soft-dark .header-icon-btn {
        background: #151b31;
        border-color: #29334d;
    }

    body.soft-dark #side-menu,
    body.soft-dark .sidebar,
    body.soft-dark .navbar-static-side {
        background: #0d1224;
    }

    @media (max-width: 767px) {
        #page-wrapper {
            padding: 0 16px 30px;
        }

        .profile-topbar {
            margin: 0 -16px;
            padding: 0 16px;
        }

        .logged-in-pill {
            padding: 0 12px;
        }

        .profile-field {
            display: block;
        }

        .profile-field-label {
            width: auto;
            padding: 0 0 8px;
        }

        .profile-field-control {
            max-width: none;
        }

        .profile-submit-row {
            padding-left: 0;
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
<form method="post">
    <div id="wrapper">

        <!-- Navigation -->
        <?php include('leftbar.php'); ?>

        <div id="page-wrapper">

            <!-- <header class="profile-topbar">
                <h1 class="profile-topbar-title">Edit Profile</h1> -->

                <!-- <div class="profile-topbar-actions">
                    <div class="logged-in-pill">
                        <span class="status-dot"></span>
                        Logged in as Admin
                    </div>
                    <div class="header-icon-btn" aria-label="Notifications">
                        <i class="fa fa-bell-o"></i>
                    </div>
                </div> -->
            </header>

            <main class="profile-content">
                <p class="breadcrumb-label">Admin Panel</p>

                <div class="profile-card">
                    <div class="profile-card-heading">
                        <i class="fa fa-user"></i>
                        <span>Edit Admin Profile</span>
                    </div>

                    <div class="profile-card-body">
                        <?php
                        $adminid=intval($_SESSION['aid']);
                        $query=mysqli_query($con,"SELECT * FROM tbl_login where id='$adminid'");
                        $sn=1;
                        while($res=mysqli_fetch_array($query)){?>

                        <div class="profile-form">
                            <div class="profile-field">
                                <label class="profile-field-label" for="adminname">Name</label>
                                <div class="profile-field-control">
                                    <input class="form-control" name="adminname" id="adminname"
                                           value="<?php echo $res['FullName'];?>" required="required">
                                </div>
                            </div>

                            <div class="profile-field">
                                <label class="profile-field-label" for="aemailid">Email id</label>
                                <div class="profile-field-control">
                                    <input class="form-control" name="aemailid" id="aemailid"
                                           value="<?php echo $res['AdminEmail'];?>" required="required">
                                </div>
                            </div>

                            <div class="profile-field">
                                <label class="profile-field-label" for="loginid">Logind Id/ username</label>
                                <div class="profile-field-control">
                                    <input class="form-control" name="loginid" id="loginid"
                                           value="<?php echo $res['loginid'];?>" disabled required="required">
                                    <small class="profile-help">Logind Id/ username can't be edit</small>
                                </div>
                            </div>
                        </div>

                        <?php } ?>

                        <div class="profile-submit-row">
                            <input type="submit" class="btn profile-submit" name="submit" value="Update Profile">
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="bower_components/jquery/dist/jquery.min.js" type="text/javascript"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="bower_components/metisMenu/dist/metisMenu.min.js" type="text/javascript"></script>
    <script src="dist/js/sb-admin-2.js" type="text/javascript"></script>
</form>
<!-- <script id="global-dark-mode-script">(function(){
var key='edutrack-theme', stored=localStorage.getItem(key), dark=stored ? stored==='dark' : true;
function apply(){document.documentElement.classList.toggle('dark-mode',dark); document.body && document.body.classList.toggle('dark-mode',dark); var b=document.getElementById('globalThemeToggle'); if(b){b.innerHTML=dark?'☀':'☾';b.title=dark?'Switch to light mode':'Switch to dark mode';}}
function init(){var b=document.createElement('button');b.id='globalThemeToggle';b.type='button';b.setAttribute('aria-label','Toggle dark mode');b.onclick=function(){dark=!dark;localStorage.setItem(key,dark?'dark':'light');apply();};document.body.appendChild(b);apply();}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();</script> -->
</body>
</html>

<?php } ?>