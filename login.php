<?php session_start();
include('includes/dbconnection.php');

if(isset($_POST['submit']))
  {
    $uname=$_POST['id'];
    $Password=$_POST['password'];
    $query=mysqli_query($con,"select ID,loginid from tbl_login where  loginid='$uname' && password='$Password' ");
    $ret=mysqli_fetch_array($query);
    if($ret>0){
      // Prevent session fixation after successful admin authentication.
      session_regenerate_id(true);
      $_SESSION['aid']=$ret['ID'];
      $_SESSION['login']=$ret['loginid'];
     header('location:dashboard.php');
    }
    else{
    //   echo "Invalid Details";
    }
  }
  ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management System | Admin Login</title>

    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --accent: #22d3ee;
            --dark: #0f172a;
        }
        * { font-family: 'Poppins', sans-serif; }
        body { margin: 0; padding: 0; min-height: 100vh; }

        .login-bg {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 45%, #4c1d95 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 30px 16px; position: relative; overflow: hidden;
        }
        .login-bg::before, .login-bg::after {
            content: ''; position: absolute; border-radius: 50%; filter: blur(90px); opacity: .45;
        }
        .login-bg::before { width: 420px; height: 420px; background: #22d3ee; top: -140px; right: -100px; }
        .login-bg::after { width: 380px; height: 380px; background: #f43f5e; bottom: -140px; left: -100px; }

        .login-card {
            background: #fff; border-radius: 24px; padding: 44px 42px; width: 100%;
            max-width: 440px; box-shadow: 0 30px 70px rgba(0,0,0,0.45);
            position: relative; z-index: 2;
        }
        .card-head {
            text-align: center; margin-bottom: 30px;
        }
        .card-head .avatar {
            width: 68px; height: 68px; border-radius: 20px; margin: 0 auto 18px;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 30px;
            box-shadow: 0 10px 28px rgba(79,70,229,0.4);
        }
        .card-head .logo-avatar {
            width: 150px; height: 150px; border-radius: 18px; margin: 0 auto 14px;
            background: #fff; box-shadow: none; overflow: hidden;
        }
        .card-head .logo-avatar img {
            display: block; width: 100%; height: 100%; object-fit: contain;
        }
        .card-head h2 { font-weight: 800; font-size: 26px; color: var(--dark); margin: 0 0 6px; }
        .card-head .sub { color: #64748b; font-size: 14px; margin: 0; }

        .form-group label { font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 8px; }
        .input-group-addon {
            background: #f1f5f9; border: 1px solid #e2e8f0; border-right: none;
            color: var(--primary); border-radius: 12px 0 0 12px !important; min-width: 46px;
        }
        .form-control {
            height: 50px; border-radius: 12px !important; border: 1px solid #e2e8f0;
            box-shadow: none; font-size: 14px; transition: all .2s;
        }
        .form-group .input-group .form-control { border-left: none; border-radius: 0 12px 12px 0 !important; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79,70,229,0.12); }
        .btn-login {
            width: 100%; height: 50px; border-radius: 12px; border: none;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            color: #fff; font-weight: 600; font-size: 15px; letter-spacing: .5px;
            box-shadow: 0 8px 24px rgba(79,70,229,0.35); transition: all .25s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(79,70,229,0.45); }
        .form-options {
            display: flex; justify-content: space-between; align-items: center;
            margin: 6px 0 22px; font-size: 13.5px;
        }
        .form-options .remember { color: #475569; font-weight: 500; cursor: pointer; margin: 0; }
        .form-options .remember input { margin-right: 6px; }
        .form-options a { color: var(--primary); font-weight: 600; }
        .alert-box {
            background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;
            border-radius: 12px; padding: 12px 16px; font-size: 14px; margin-bottom: 20px;
        }
        .alt-link { text-align: center; margin-top: 22px; font-size: 14px; color: #64748b; }
        .alt-link a { color: var(--primary); font-weight: 600; }
        .card-foot-note { text-align: center; color: #94a3b8; font-size: 12px; margin-top: 26px; }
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
    <div class="login-bg">
        <div class="login-card">
            <div class="card-head">
                <div class="avatar logo-avatar"><img src="assets/student-management-logo.png" alt="Student Management System Logo"></div>
                <h2>Admin Sign In</h2>
                <p class="sub">Enter your admin credentials to continue</p>
            </div>

            <form method="post">
                <div class="form-group">
                    <label>Login ID</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user"></i></span>
                        <input class="form-control" placeholder="Enter login id" id="id" name="id" type="text" required autofocus autocomplete="off">
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                        <input class="form-control pwd-toggle" placeholder="Enter password" id="password" name="password" type="password" value="" required>
                    </div>
                </div>
                <div class="form-options">
                    <label class="remember"><input type="checkbox" id="showpw" onclick="togglePasswords()"> Show Password</label>
                    <a href="password-recovery.php">Password Recovery</a>
                </div>
                <input type="submit" value="Login" name="submit" class="btn-login">
            </form>

            <!-- <p class="alt-link">Are you a student? <a href="student/login.php">Student Login &rarr;</a></p> -->
            <!-- <p class="card-foot-note">&copy; <?php echo date('Y'); ?> EduTrack &mdash; Student Management System</p> -->
        </div>
    </div>

    <script src="../bower_components/jquery/dist/jquery.min.js"></script>
    <script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script>
    function togglePasswords() {
        var inputs = document.querySelectorAll('.pwd-toggle');
        inputs.forEach(function(i){
            if (i.type === 'password') i.type = 'text'; else i.type = 'password';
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
