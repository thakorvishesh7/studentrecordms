<?php
require_once __DIR__ . '/includes/root-auth.php';
session_start();
include('includes/dbconnection.php');

if (strlen($_SESSION['aid']) == 0) {
    header('location:logout.php');
    exit;
}

$_SESSION['admin_last_seen_reg'] = date('Y-m-d H:i:s');

/* Dashboard counts */
$query = mysqli_query($con, "SELECT cid FROM tbl_course");
$listedcourses = $query ? mysqli_num_rows($query) : 0;

$query1 = mysqli_query($con, "SELECT subid FROM subject");
$tsubjects = $query1 ? mysqli_num_rows($query1) : 0;

$query2 = mysqli_query($con, "SELECT id FROM registration");
$totalstudents = $query2 ? mysqli_num_rows($query2) : 0;

$totalstaff = 0;
$queryStaff = mysqli_query($con, "SHOW TABLES LIKE 'staff'");
if ($queryStaff && mysqli_num_rows($queryStaff) > 0) {
    $qs = mysqli_query($con, "SELECT id FROM staff");
    if ($qs) $totalstaff = mysqli_num_rows($qs);
}

$totalatt = 0;
$queryAtt = mysqli_query($con, "SHOW TABLES LIKE 'attendance'");
if ($queryAtt && mysqli_num_rows($queryAtt) > 0) {
    $qa = mysqli_query($con, "SELECT id FROM attendance");
    if ($qa) $totalatt = mysqli_num_rows($qa);
}

$totalnotices = 0;
$queryNot = mysqli_query($con, "SHOW TABLES LIKE 'notices'");
if ($queryNot && mysqli_num_rows($queryNot) > 0) {
    $qn = mysqli_query($con, "SELECT id FROM notices");
    if ($qn) $totalnotices = mysqli_num_rows($qn);
}

$totalfees = 0;
$queryFee = mysqli_query($con, "SHOW TABLES LIKE 'fees_schedule'");
if ($queryFee && mysqli_num_rows($queryFee) > 0) {
    $qf = mysqli_query($con, "SELECT id FROM fees_schedule");
    if ($qf) $totalfees = mysqli_num_rows($qf);
}

$totalact = 0;
$queryAct = mysqli_query($con, "SHOW TABLES LIKE 'activities'");
if ($queryAct && mysqli_num_rows($queryAct) > 0) {
    $qac = mysqli_query($con, "SELECT id FROM activities");
    if ($qac) $totalact = mysqli_num_rows($qac);
}

$totaltt = 0;
$queryTt = mysqli_query($con, "SHOW TABLES LIKE 'timetable'");
if ($queryTt && mysqli_num_rows($queryTt) > 0) {
    $qt = mysqli_query($con, "SELECT id FROM timetable");
    if ($qt) $totaltt = mysqli_num_rows($qt);
}

$totalgal = 0;
$queryGal = mysqli_query($con, "SHOW TABLES LIKE 'gallery'");
if ($queryGal && mysqli_num_rows($queryGal) > 0) {
    $qg = mysqli_query($con, "SELECT id FROM gallery");
    if ($qg) $totalgal = mysqli_num_rows($qg);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>EduTrack - Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet">
<link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="dist/css/admin-style.css" rel="stylesheet">
<link href="dist/css/dark-mode.css" rel="stylesheet">

<style>
:root{
    --sidebar:#10182f;
    --sidebar2:#171d3d;
    --primary:#6548e8;
    --primary2:#5335d6;
    --text:#15213a;
    --muted:#70809a;
    --bg:#f5f7fc;
    --card:#ffffff;
    --border:#e8ebf4;
    --green:#16a978;
    --blue:#238bd2;
    --yellow:#e6a817;
    --red:#e85b68;
}
*{box-sizing:border-box}
html,body{min-height:100%;margin:0}
body{
    font-family:'Poppins',sans-serif;
    background:var(--bg);
    color:var(--text);
}
a{text-decoration:none!important}
#wrapper{min-height:100vh;display:block!important;width:100%;}

/* Sidebar: works with the existing leftbar.php / SB-Admin menu */
#side-menu,.navbar-default.sidebar{
    width:300px!important;
    min-height:100vh;
    position:fixed;
    left:0;
    top:0;
    bottom:0;
    z-index:1000;
    background:linear-gradient(180deg,var(--sidebar),#111a36 65%,#1d1948);
    border:0!important;
    padding:0;
}
.navbar-default{background:transparent;border:0}
.sidebar-nav{background:transparent!important}
.sidebar .sidebar-nav ul{background:transparent}
.sidebar .sidebar-nav li a,
#side-menu li a{
    color:#dce2f3!important;
    font-size:14px;
    font-weight:500;
    padding:14px 22px!important;
    transition:.2s ease;
}
.sidebar .sidebar-nav li a:hover,
#side-menu li a:hover{
    background:rgba(255,255,255,.08)!important;
    color:#fff!important;
}
.sidebar .sidebar-nav li.active>a,
#side-menu li.active>a{
    margin:0 14px;
    border-radius:12px;
    background:linear-gradient(90deg,#7051ef,#865af4)!important;
    color:#fff!important;
    box-shadow:0 8px 20px rgba(101,72,232,.25);
}
.sidebar .sidebar-nav li ul li a,
#side-menu li ul li a{background:transparent!important}
.sidebar .sidebar-nav .fa,
#side-menu .fa{margin-right:12px}

/* Page */
#page-wrapper{
    margin-left:300px!important;
    width:calc(100% - 300px);
    min-height:100vh;
    background:var(--bg);
    border:0!important;
    padding:0!important;
}
.topbar{
    height:78px;
    background:#fff;
    border-bottom:1px solid #edf0f6;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px;
}
.brand-mini{font-size:20px;font-weight:800;letter-spacing:-.4px}
.top-right{display:flex;align-items:center;gap:12px}
.user-pill{
    display:flex;align-items:center;gap:8px;
    background:#f3f6fb;border-radius:22px;
    padding:9px 15px;color:#23314d;font-size:13px;font-weight:600;
}
.online-dot{width:8px;height:8px;background:#20b777;border-radius:50%}
.icon-btn,.logout-btn{
    width:42px;height:42px;border:1px solid #e6e9f2;
    background:#fff;border-radius:12px;display:flex;
    align-items:center;justify-content:center;color:#26324b;
}
.logout-btn{width:auto;padding:0 17px;color:#ef5360;border-color:#ffd1d5;font-weight:600}
.main-content{padding:20px 30px 45px}
.page-title{font-size:24px;font-weight:800;margin:0 0 5px}
.page-subtitle{color:var(--muted);font-size:13px;margin:0 0 24px}

/* Welcome banner */
.welcome{
    min-height:118px;border-radius:22px;
    background:linear-gradient(105deg,#28205d 0%,#4b269d 58%,#6345e9 100%);
    color:#fff;padding:25px 34px;
    position:relative;overflow:hidden;
    box-shadow:0 14px 35px rgba(76,50,165,.16);
    margin-bottom:26px;
}
.welcome:after{
    content:"\f19d";font-family:FontAwesome;
    position:absolute;right:40px;top:15px;
    font-size:86px;color:rgba(255,255,255,.11);
}
.welcome h1{font-size:28px;margin:0 0 5px;font-weight:800;position:relative;z-index:1}
.welcome p{margin:0;color:#ddd7ff;font-size:14px;position:relative;z-index:1}

/* Summary cards */
.summary-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:26px}
.summary-card{
    background:#fff;border:1px solid #eef0f5;border-radius:18px;
    padding:22px;display:flex;align-items:center;gap:18px;
    box-shadow:0 7px 24px rgba(37,52,88,.055);
}
.summary-icon{
    width:56px;height:56px;border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    font-size:23px;background:#eef1ff;color:#5d48e6;
}
.summary-card:nth-child(2) .summary-icon{background:#e9faf4;color:#0e9c70}
.summary-card:nth-child(3) .summary-icon{background:#fff0f5;color:#e36b9b}
.summary-label{font-size:13px;color:#728099;font-weight:500;margin-bottom:3px}
.summary-value{font-size:21px;font-weight:800;letter-spacing:.2px}

/* Section */
.section{
    background:#fff;border:1px solid #edf0f5;border-radius:18px;
    overflow:hidden;box-shadow:0 7px 24px rgba(37,52,88,.055);
}
.section-head{
    padding:18px 22px;border-bottom:1px solid #edf0f5;
    font-size:15px;font-weight:700;display:flex;align-items:center;gap:9px;
}
.section-head i{color:var(--primary)}
.stats-grid{
    padding:22px;display:grid;
    grid-template-columns:repeat(3,1fr);gap:17px;
}
.stat-card{
    border:1px solid var(--border);border-radius:16px;
    padding:18px;position:relative;background:#fff;
    transition:.2s ease;
}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(40,50,90,.08)}
.stat-top{display:flex;justify-content:space-between;align-items:center}
.stat-icon{
    width:44px;height:44px;border-radius:12px;
    display:flex;align-items:center;justify-content:center;font-size:18px;
}
.stat-number{font-size:25px;font-weight:800;margin-top:13px}
.stat-title{font-size:13px;font-weight:600;color:#56647e;margin-top:2px}
.stat-link{
    display:block;margin-top:14px;padding-top:12px;
    border-top:1px solid #eef0f5;font-size:12px;font-weight:600;
}
.purple .stat-icon{background:#eeebff;color:#6045e9}.purple .stat-link{color:#6045e9}
.green .stat-icon{background:#e8faf3;color:#119d70}.green .stat-link{color:#119d70}
.blue .stat-icon{background:#eaf6ff;color:#1987ca}.blue .stat-link{color:#1987ca}
.yellow .stat-icon{background:#fff7df;color:#d79b13}.yellow .stat-link{color:#d79b13}
.red .stat-icon{background:#fff0f1;color:#df5965}.red .stat-link{color:#df5965}

.quick-section{margin-top:22px}
.quick-links{padding:20px;display:flex;flex-wrap:wrap;gap:13px}
.quick-link{
    border:1px solid #dce3f4;border-radius:12px;
    padding:11px 18px;font-size:13px;font-weight:600;
    color:#42506a;background:#fff;transition:.2s;
}
.quick-link:hover{border-color:#b9adff;color:#5d48e6;background:#faf9ff}
.quick-link i{margin-right:7px;color:#6045e9}

@media(max-width:1100px){
    .summary-grid,.stats-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:768px){
    #side-menu,.navbar-default.sidebar{width:220px!important}
    #page-wrapper{margin-left:220px!important;width:calc(100% - 220px)}
    .topbar{padding:0 15px}
    .user-pill{display:none}
    .main-content{padding:20px 15px 35px}
    .summary-grid,.stats-grid{grid-template-columns:1fr}
    .welcome h1{font-size:23px}
}

/* ===== FINAL LAYOUT + DARK MODE OVERRIDES ===== */

/* Remove the extra left-side blank strip caused by the SB-Admin flex wrapper. */
#wrapper{
    display:block !important;
    width:100% !important;
    margin:0 !important;
    padding:0 !important;
}


/* Prevent SB-Admin's default spacing from creating the extra blank strip */
html, body, #wrapper{
    width:100%;
    max-width:100%;
    overflow-x:hidden;
}
#side-menu,
.navbar-default.sidebar,
.navbar-static-side{
    width:300px !important;
    max-width:300px !important;
    margin:0 !important;
}
#page-wrapper{
    position:relative !important;
    float:none !important;
    margin:0 0 0 300px !important;
    padding:0 !important;
    width:calc(100% - 300px) !important;
    min-height:100vh !important;
    border:0 !important;
}
@media(max-width:768px){
    #side-menu,
    .navbar-default.sidebar,
    .navbar-static-side{width:220px !important;max-width:220px !important}
    #page-wrapper{
        margin-left:220px !important;
        width:calc(100% - 220px) !important;
    }
}

/* Hide the old SB-Admin header links (Notifications / Dark Mode / Logout).
   The dashboard topbar below now contains the controls in the correct position. */
.navbar-top-links,
.navbar-static-top .navbar-top-links{
    display:none !important;
}

/* Topbar notification button */
#notificationTop{
    color:#26324b;
    cursor:pointer;
}
#notificationTop:hover{
    color:var(--primary);
    background:#f7f8ff;
}
body.soft-dark #notificationTop{
    background:#151b30 !important;
    border-color:#303952 !important;
    color:#eef2ff !important;
}
body.soft-dark #notificationTop:hover{
    color:#9c8cff !important;
    background:#20283e !important;
}

/* ===== SIDEBAR DESIGN — MATCH REFERENCE IMAGE ===== */
.navbar-default.sidebar,
.navbar-static-side{
    width:252px !important;
    min-height:100vh !important;
    height:100vh !important;
    position:fixed !important;
    left:0 !important;
    top:0 !important;
    bottom:0 !important;
    z-index:1000 !important;
    background:linear-gradient(180deg,#10182f 0%,#111a36 64%,#1d1948 100%) !important;
    border:0 !important;
    padding:0 !important;
    overflow:hidden !important;
}
#side-menu{
    width:100% !important;
    height:100% !important;
    min-height:100% !important;
    padding:0 0 72px !important;
    margin:0 !important;
    background:transparent !important;
    overflow-y:auto !important;
    overflow-x:hidden !important;
}
.sidebar-admin-head{
    width:100%;
    padding:15px 13px 10px;
    color:#fff;
    background:transparent;
}
.sidebar-admin-logo{
    display:flex;
    align-items:center;
    gap:10px;
    height:52px;
    padding:0 8px 10px;
    border-bottom:1px solid rgba(255,255,255,.08);
}
.sidebar-admin-logo .logo-icon{
    width:34px;
    height:34px;
    flex:0 0 34px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:21px;
    background:transparent;
    box-shadow:none;
}
.sidebar-admin-logo .logo-name{
    font-size:18px;
    font-weight:800;
    line-height:18px;
    letter-spacing:-.3px;
    color:#fff;
}
.sidebar-admin-logo .logo-sub{
    display:block;
    margin-top:2px;
    font-size:9px;
    line-height:10px;
    letter-spacing:1.7px;
    color:#9faac7;
    font-weight:600;
}
.sidebar-admin-card{
    margin:12px 1px 12px;
    padding:12px;
    min-height:67px;
    display:flex;
    align-items:center;
    gap:11px;
    border:1px solid rgba(255,255,255,.09);
    border-radius:14px;
    background:rgba(255,255,255,.055);
}
.sidebar-admin-avatar{
    width:42px;
    height:42px;
    flex:0 0 42px;
    border-radius:11px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#7051ef,#a06bff);
    color:#fff;
    font-size:17px;
    font-weight:700;
}
.sidebar-admin-card .admin-name{
    color:#fff;
    font-size:13px;
    font-weight:700;
    line-height:15px;
}
.sidebar-admin-card .admin-role{
    color:#9faac7;
    font-size:10px;
    line-height:12px;
    margin-top:2px;
}
#side-menu:before{
    /* content:"MAIN MENU"; */
    display:none;
    padding:5px 25px 7px;
    color:#65718f;
    font-size:9px;
    font-weight:700;
    letter-spacing:1.8px;
    line-height:12px;
}
#side-menu > li > a,
.sidebar .sidebar-nav li a,
#side-menu li a{
    min-height:48px;
    display:flex !important;
    align-items:center;
    color:#e4e8f5 !important;
    font-size:14px !important;
    font-weight:500 !important;
    line-height:20px;
    padding:13px 27px !important;
    margin:0 !important;
    border:0 !important;
    border-radius:0 !important;
    background:transparent !important;
    transition:background .18s ease,color .18s ease;
}
#side-menu > li > a .fa,
#side-menu li a > .fa,
.sidebar .sidebar-nav li a > .fa{
    width:18px;
    min-width:18px;
    margin-right:13px !important;
    text-align:center;
    color:#00c9e8;
    font-size:14px;
}
#side-menu > li > a:hover,
#side-menu li a:hover{
    color:#fff !important;
    background:rgba(255,255,255,.055) !important;
}
#side-menu li.active > a,
.sidebar .sidebar-nav li.active > a{
    margin:0 10px !important;
    padding-left:17px !important;
    border-radius:10px !important;
    background:linear-gradient(90deg,#7051ef,#865af4) !important;
    color:#fff !important;
    box-shadow:0 8px 20px rgba(101,72,232,.25);
}
#side-menu li.active > a > .fa{
    color:#fff !important;
}
#side-menu li ul{
    background:rgba(0,0,0,.08) !important;
}
#side-menu li.sidebar-logout-fixed{
    position:absolute !important;
    left:0 !important;
    right:0 !important;
    bottom:0 !important;
    width:100% !important;
    z-index:20 !important;
    padding:9px 0 10px !important;
    border-top:1px solid rgba(255,255,255,.14) !important;
    background:linear-gradient(180deg,rgba(16,24,47,.45),#10182f 35%) !important;
}
#side-menu li.sidebar-logout-fixed > a{
    margin:0 10px !important;
    border-radius:10px !important;
    color:#ff5b68 !important;
}
#side-menu li.sidebar-logout-fixed > a .fa{
    color:#ff5b68 !important;
}
#side-menu li.sidebar-logout-fixed > a:hover{
    color:#fff !important;
    background:rgba(239,83,96,.15) !important;
}
#side-menu li.sidebar-logout-fixed > a:hover .fa{
    color:#fff !important;
}

/* Sidebar logout = red */
#side-menu li:last-child > a,
.sidebar-nav li:last-child > a,
.navbar-default.sidebar #side-menu li:last-child a{
    color:#ff4d5f !important;
}
#side-menu li:last-child > a:hover,
.sidebar-nav li:last-child > a:hover,
.navbar-default.sidebar #side-menu li:last-child a:hover{
    color:#fff !important;
    background:rgba(239,83,96,.16) !important;
}

/* Real dark mode */
body.soft-dark{
    --bg:#0d1224;
    --card:#151b30;
    --text:#f4f6ff;
    --muted:#a8b2c9;
    --border:#29314a;
}
body.soft-dark,
body.soft-dark #page-wrapper{
    background:var(--bg) !important;
    color:var(--text) !important;
}
body.soft-dark .topbar{
    background:#151b30 !important;
    border-bottom-color:#29314a !important;
}
body.soft-dark .brand-mini,
body.soft-dark .page-title,
body.soft-dark .section-head,
body.soft-dark .summary-value,
body.soft-dark .stat-number{
    color:#f5f7ff !important;
}
body.soft-dark .page-subtitle,
body.soft-dark .summary-label,
body.soft-dark .stat-title{
    color:#aeb8ce !important;
}
body.soft-dark .user-pill{
    background:#20283e !important;
    color:#eef2ff !important;
}
body.soft-dark .icon-btn,
body.soft-dark .logout-btn{
    background:#151b30 !important;
    border-color:#303952 !important;
}
body.soft-dark .icon-btn{
    color:#ffd35c !important;
}
body.soft-dark .summary-card,
body.soft-dark .section,
body.soft-dark .stat-card,
body.soft-dark .quick-link{
    background:#151b30 !important;
    border-color:#29314a !important;
    color:#eef2ff !important;
}
body.soft-dark .section-head{
    border-bottom-color:#29314a !important;
}
body.soft-dark .stat-link{
    border-top-color:#29314a !important;
}
body.soft-dark .quick-link{
    color:#cbd4e8 !important;
}
body.soft-dark .quick-link:hover{
    background:#20283e !important;
    border-color:#5f50c9 !important;
}
body.soft-dark .summary-card,
body.soft-dark .section{
    box-shadow:0 10px 28px rgba(0,0,0,.22) !important;
}
body.soft-dark .welcome{
    box-shadow:0 14px 35px rgba(0,0,0,.30) !important;
}

/* Keep the sidebar dark in both modes */
body.soft-dark #side-menu,
body.soft-dark .navbar-default.sidebar,
body.soft-dark .navbar-static-side{
    background:linear-gradient(180deg,#0b1022,#11182f 65%,#17143b) !important;
}


/* Common admin header/sidebar final overrides for this dashboard. */
.admin-sidebar #side-menu{position:static !important;left:auto !important;top:auto !important;bottom:auto !important;width:100% !important;max-width:none !important;height:calc(100vh - 215px) !important;min-height:0 !important;padding:0 10px 65px !important;margin:0 !important;overflow-y:auto !important;overflow-x:hidden !important;}
.admin-sidebar #side-menu > li > a{margin:2px 0 !important;border-radius:10px !important;}
#page-wrapper{margin:0 0 0 255px !important;width:calc(100% - 255px) !important;padding:78px 0 0 !important;min-height:100vh !important;}
@media(max-width:768px){.admin-sidebar #side-menu{width:100% !important;height:calc(100vh - 215px) !important}.admin-sidebar{width:220px !important}.admin-topbar{left:220px !important}.admin-sidebar #page-wrapper,#page-wrapper{margin-left:220px !important;width:calc(100% - 220px) !important;padding-top:68px !important;}}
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
/* #globalThemeToggle:hover { transform:translateY(-2px); } */
</style>
</head>

<body>
<div id="wrapper">

    <!-- Existing project sidebar -->
    <?php include('leftbar.php'); ?>

    <div id="page-wrapper">
        <main class="main-content">
            <p class="page-subtitle">Admin Panel</p>

            <div class="welcome">
                <h1>Welcome back, <?php echo htmlentities($_SESSION['login']); ?>! 👋</h1>
                <p>Here’s a quick overview of your student management system.</p>
            </div>

            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fa fa-users"></i></div>
                    <div>
                        <div class="summary-label">Total Students</div>
                        <div class="summary-value"><?php echo htmlentities($totalstudents); ?></div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon"><i class="fa fa-graduation-cap"></i></div>
                    <div>
                        <div class="summary-label">Listed Courses</div>
                        <div class="summary-value"><?php echo htmlentities($listedcourses); ?></div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon"><i class="fa fa-book"></i></div>
                    <div>
                        <div class="summary-label">Subjects</div>
                        <div class="summary-value"><?php echo htmlentities($tsubjects); ?></div>
                    </div>
                </div>
            </div>

            <section class="section">
                <div class="section-head"><i class="fa fa-bar-chart"></i> Dashboard Overview</div>

                <div class="stats-grid">
                    <div class="stat-card purple">
                        <div class="stat-top"><div class="stat-icon"><i class="fa calendar-check-o"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($totalstudents); ?></div>
                        <div class="stat-title">Total Students</div>
                        <a class="stat-link" href="manage-students.php">View Details <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="stat-card green">
                        <div class="stat-top"><div class="stat-icon"><i class="fa fa-file-text-o"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($listedcourses); ?></div>
                        <div class="stat-title">Listed Courses</div>
                        <a class="stat-link" href="manage-courses.php">View Details <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="stat-card blue">
                        <div class="stat-top"><div class="stat-icon"><i class="fa fa-book"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($tsubjects); ?></div>
                        <div class="stat-title">Subjects</div>
                        <a class="stat-link" href="manage-subjects.php">Courses Wise Subjects <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="stat-card red">
                        <div class="stat-top"><div class="stat-icon"><i class="fa fa-users"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($totalstaff); ?></div>
                        <div class="stat-title">Staff &amp; Teachers</div>
                        <a class="stat-link" href="manage-staff.php">View Details <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="stat-card purple">
                        <div class="stat-top"><div class="stat-icon"><i class="fa fa-calendar-check-o"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($totalatt); ?></div>
                        <div class="stat-title">Attendance Records</div>
                        <a class="stat-link" href="manage-attendance.php">View Details <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="stat-card yellow">
                        <div class="stat-top"><div class="stat-icon"><i class="fa fa-bullhorn"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($totalnotices); ?></div>
                        <div class="stat-title">Notices &amp; Events</div>
                        <a class="stat-link" href="manage-notices.php">View Details <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="stat-card green">
                        <div class="stat-top"><div class="stat-icon"><i class="fa fa-money"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($totalfees); ?></div>
                        <div class="stat-title">Fee Schedules</div>
                        <a class="stat-link" href="manage-fees.php">View Details <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="stat-card red">
                        <div class="stat-top"><div class="stat-icon"><i class="fa fa-flag"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($totalact); ?></div>
                        <div class="stat-title">Activities</div>
                        <a class="stat-link" href="manage-activities.php">View Details <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="stat-card blue">
                        <div class="stat-top"><div class="stat-icon"><i class="fa fa-calendar"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($totaltt); ?></div>
                        <div class="stat-title">Timetable Entries</div>
                        <a class="stat-link" href="manage-timetable.php">View Details <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="stat-card yellow">
                        <div class="stat-top"><div class="stat-icon"><i class="fa fa-picture-o"></i></div></div>
                        <div class="stat-number"><?php echo htmlentities($totalgal); ?></div>
                        <div class="stat-title">Campus Gallery Photos</div>
                        <a class="stat-link" href="manage-gallery.php">View Details <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </section>

            <section class="section quick-section">
                <div class="section-head"><i class="fa fa-link"></i> Quick Links</div>
                <div class="quick-links">
                    <a class="quick-link" href="manage-students.php"><i class="fa fa-users"></i> Students</a>
                    <a class="quick-link" href="manage-courses.php"><i class="fa fa-graduation-cap"></i> Courses</a>
                    <a class="quick-link" href="manage-subjects.php"><i class="fa fa-book"></i> Subjects</a>
                    <a class="quick-link" href="manage-attendance.php"><i class="fa fa-check-square-o"></i> Attendance</a>
                    <a class="quick-link" href="manage-notices.php"><i class="fa fa-bullhorn"></i> Notices &amp; Events</a>
                    <a class="quick-link" href="manage-timetable.php"><i class="fa fa-calendar"></i> Timetable</a>
                </div>
            </section>
        </main>
    </div>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="bower_components/metisMenu/dist/metisMenu.min.js"></script>
<script src="dist/js/sb-admin-2.js"></script>


<!-- <script id="global-dark-mode-script">(function(){ 
var key='edutrack-theme', stored=localStorage.getItem(key), dark=stored ? stored==='dark' : true;
function apply(){document.documentElement.classList.toggle('dark-mode',dark); document.body && document.body.classList.toggle('dark-mode',dark); var b=document.getElementById('globalThemeToggle'); if(b){b.innerHTML=dark?'☀':'☾';b.title=dark?'Switch to light mode':'Switch to dark mode';}}
function init(){var b=document.createElement('button');b.id='globalThemeToggle';b.type='button';b.setAttribute('aria-label','Toggle dark mode');b.onclick=function(){dark=!dark;localStorage.setItem(key,dark?'dark':'light');apply();};document.body.appendChild(b);apply();}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();</script>
</body>
</html>