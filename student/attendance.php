<?php
require_once __DIR__ . '/auth.php'; ?>
<?php
$sid = $_SESSION['sid'];

// Make sure the attendance table exists (created by the admin side too);
// this does not touch or alter any existing table/data.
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

$selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
    $selectedMonth = date('Y-m');
}

$stmt = mysqli_prepare($con, "SELECT * FROM attendance WHERE student_id = ? AND DATE_FORMAT(attendance_date, '%Y-%m') = ? ORDER BY attendance_date");
mysqli_stmt_bind_param($stmt, "is", $sid, $selectedMonth);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$records = [];
$present = 0; $absent = 0; $leave = 0;
while ($row = mysqli_fetch_array($result)) {
    $records[] = $row;
    if ($row['status'] == 'Present') $present++;
    else if ($row['status'] == 'Absent') $absent++;
    else if ($row['status'] == 'Leave') $leave++;
}
$total = count($records);
$percent = $total > 0 ? round(($present / $total) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Attendance | EduTrack</title>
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
            <i class="fa fa-calendar-check-o greet-ico"></i>
            <h2>My Attendance</h2>
            <p>Track your monthly attendance record.</p>
        </div>

        <div class="card">
            <div class="card-head"><i class="fa fa-filter"></i> Select Month</div>
            <div class="card-body">
                <form method="get" class="form-inline">
                    <input type="month" class="form-control" name="month" value="<?php echo htmlentities($selectedMonth); ?>" onchange="this.form.submit()">
                </form>
            </div>
        </div>

        <!-- Stat cards -->
        <div class="row">
            <div class="col-md-3 col-sm-6" style="margin-bottom:20px;">
                <div class="stat-card">
                    <div class="ic" style="background:#eef2ff;color:#4f46e5;"><i class="fa fa-percent"></i></div>
                    <div>
                        <h4>Attendance %</h4>
                        <div class="big"><?php echo $percent; ?>%</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" style="margin-bottom:20px;">
                <div class="stat-card">
                    <div class="ic" style="background:#ecfdf5;color:#059669;"><i class="fa fa-check"></i></div>
                    <div>
                        <h4>Present</h4>
                        <div class="big"><?php echo $present; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" style="margin-bottom:20px;">
                <div class="stat-card">
                    <div class="ic" style="background:#fef2f2;color:#dc2626;"><i class="fa fa-close"></i></div>
                    <div>
                        <h4>Absent</h4>
                        <div class="big"><?php echo $absent; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" style="margin-bottom:20px;">
                <div class="stat-card">
                    <div class="ic" style="background:#fff7ed;color:#ea580c;"><i class="fa fa-plane"></i></div>
                    <div>
                        <h4>Leave</h4>
                        <div class="big"><?php echo $leave; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><i class="fa fa-list"></i> Day-wise Record</div>
            <div class="card-body">
                <?php if ($total > 0) { ?>
                    <div class="table-wrap">
                        <table class="table table-bordered tt-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($records as $r) { ?>
                                    <tr>
                                        <td><?php echo htmlentities(date('d M Y', strtotime($r['attendance_date']))); ?></td>
                                        <td><?php echo htmlentities(date('l', strtotime($r['attendance_date']))); ?></td>
                                        <td>
                                            <?php
                                            $badgeColor = $r['status']=='Present' ? '#059669' : ($r['status']=='Absent' ? '#dc2626' : '#ea580c');
                                            ?>
                                            <span style="background:<?php echo $badgeColor; ?>;color:#fff;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:600;"><?php echo htmlentities($r['status']); ?></span>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-info"><i class="fa fa-info-circle"></i> No attendance records found for this month.</div>
                <?php } ?>
            </div>
        </div>
    </div>

    <script src="../bower_components/jquery/dist/jquery.min.js"></script>
    <script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script>
        document.getElementById('pageTitle').textContent = 'My Attendance';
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
