<?php
require_once __DIR__ . '/auth.php'; ?>
<?php
$sid = $_SESSION['sid'];
$sql = "SELECT r.*, c.cshort, c.cfull, co.name AS country_name, st.name AS state_name
        FROM registration r
        LEFT JOIN tbl_course c ON c.cid = r.course
        LEFT JOIN countries co ON co.id = r.country
        LEFT JOIN states st ON st.id = r.state
        WHERE r.id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $sid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$res = mysqli_fetch_array($result);

function val($res, $key) {
    return isset($res[$key]) && $res[$key] !== '' ? htmlentities($res[$key]) : '-';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile | EduTrack</title>
    <link href="../bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="student-style.css" rel="stylesheet">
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
    <?php include('sidebar.php'); ?>
    <div class="app-content">
        <!-- Greeting -->
        <div class="greet-card">
            <i class="fa fa-user-circle greet-ico"></i>
            <h2>My Profile</h2>
            <p>Your complete personal &amp; academic information.</p>
        </div>

        <!-- Personal Information -->
        <div class="card">
            <div class="card-head"><i class="fa fa-user"></i> Personal Information</div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-row"><div class="info-label">Registration No.</div><div class="info-value"><b><?php echo val($res, 'regno'); ?></b></div></div>
                    <div class="info-row"><div class="info-label">Full Name</div><div class="info-value"><?php echo strtoupper(val($res, 'fname') . ' ' . val($res, 'mname') . ' ' . val($res, 'lname')); ?></div></div>
                    <div class="info-row"><div class="info-label">Gender</div><div class="info-value"><?php echo val($res, 'gender'); ?></div></div>
                    <div class="info-row"><div class="info-label">Category</div><div class="info-value"><?php echo strtoupper(val($res, 'category')); ?></div></div>
                    <div class="info-row"><div class="info-label">Nationality</div><div class="info-value"><?php echo val($res, 'nationality'); ?></div></div>
                    <div class="info-row"><div class="info-label">Email</div><div class="info-value"><?php echo val($res, 'emailid'); ?></div></div>
                    <div class="info-row"><div class="info-label">Mobile No.</div><div class="info-value"><?php echo val($res, 'mobno'); ?></div></div>
                    <div class="info-row"><div class="info-label">Parent's Mobile No.</div><div class="info-value"><?php echo val($res, 'pmobno'); ?></div></div>
                    <div class="info-row"><div class="info-label">Country</div><div class="info-value"><?php echo val($res, 'country_name'); ?></div></div>
                    <div class="info-row"><div class="info-label">State</div><div class="info-value"><?php echo val($res, 'state_name'); ?></div></div>
                    <div class="info-row"><div class="info-label">City</div><div class="info-value"><?php echo val($res, 'dist'); ?></div></div>
                    <div class="info-row"><div class="info-label">Permanent Address</div><div class="info-value"><?php echo val($res, 'padd'); ?></div></div>
                </div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="card">
            <div class="card-head"><i class="fa fa-graduation-cap"></i> Academic Information</div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-row"><div class="info-label">Course</div><div class="info-value"><?php echo strtoupper(val($res, 'cshort')) . ' - ' . val($res, 'cfull'); ?></div></div>
                    <div class="info-row"><div class="info-label">Session</div><div class="info-value"><?php echo val($res, 'session'); ?></div></div>
                    <div class="info-row"><div class="info-label">Board (Secondary)</div><div class="info-value"><?php echo val($res, 'board'); ?></div></div>
                    <div class="info-row"><div class="info-label">Roll No. (Secondary)</div><div class="info-value"><?php echo val($res, 'roll'); ?></div></div>
                    <div class="info-row"><div class="info-label">Year of Passing (Secondary)</div><div class="info-value"><?php echo val($res, 'pyear'); ?></div></div>
                    <div class="info-row"><div class="info-label">Board (Higher Secondary)</div><div class="info-value"><?php echo val($res, 'board1'); ?></div></div>
                    <div class="info-row"><div class="info-label">Roll No. (Higher Secondary)</div><div class="info-value"><?php echo val($res, 'roll1'); ?></div></div>
                    <div class="info-row"><div class="info-label">Year of Passing (Higher Secondary)</div><div class="info-value"><?php echo val($res, 'yop1'); ?></div></div>
                </div>
            </div>
        </div>
    </div>

    <script src="../bower_components/jquery/dist/jquery.min.js"></script>
    <script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script>
        document.getElementById('pageTitle').textContent = 'My Profile';
        function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
        (function() {
            var toggle = document.getElementById('theme-toggle');
            var body = document.body;
            function updateButton(theme) {
                if (!toggle) return;
                toggle.innerHTML = theme === 'dark' ? '<i class="fa fa-sun-o"></i>' : '<i class="fa fa-moon-o"></i>';
            }
            function setTheme(theme) {
                body.classList.toggle('dark-theme', theme === 'dark');
                updateButton(theme);
            }
            var stored = localStorage.getItem('theme');
            setTheme(stored === 'dark' ? 'dark' : 'light');
            if (toggle) {
                toggle.addEventListener('click', function() {
                    var next = body.classList.contains('dark-theme') ? 'light' : 'dark';
                    setTheme(next);
                    localStorage.setItem('theme', next);
                });
            }
        })();
    </script>
<!-- <script id="global-dark-mode-script">(function(){
var key='edutrack-theme', stored=localStorage.getItem(key), dark=stored ? stored==='dark' : true;
function apply(){document.documentElement.classList.toggle('dark-mode',dark); document.body && document.body.classList.toggle('dark-mode',dark); var b=document.getElementById('globalThemeToggle'); if(b){b.innerHTML=dark?'☀':'☾';b.title=dark?'Switch to light mode':'Switch to dark mode';}}
function init(){var b=document.createElement('button');b.id='globalThemeToggle';b.type='button';b.setAttribute('aria-label','Toggle dark mode');b.onclick=function(){dark=!dark;localStorage.setItem(key,dark?'dark':'light');apply();};document.body.appendChild(b);apply();}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();</script> -->
</body>

</html>
