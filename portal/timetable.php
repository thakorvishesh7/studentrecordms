<?php
require_once __DIR__ . '/auth.php'; ?>
<?php
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$courses = [];
$cquery = mysqli_query($con, "SELECT * FROM tbl_course");
while ($c = mysqli_fetch_array($cquery)) { $courses[] = $c; }

$selectedCourse = isset($_GET['course']) ? intval($_GET['course']) : (count($courses) ? $courses[0]['cid'] : 0);

$timetable = [];
if ($selectedCourse) {
    $stmt = mysqli_prepare($con, "SELECT * FROM timetable WHERE course_id = ? ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), time_slot, id");
    mysqli_stmt_bind_param($stmt, "i", $selectedCourse);
    mysqli_stmt_execute($stmt);
    $ttResult = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_array($ttResult)) {
        $timetable[$row['day']][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Time Table | EduTrack</title>
    <link href="../bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../student/student-style.css" rel="stylesheet">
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
        <div class="greet-card">
            <i class="fa fa-calendar greet-ico"></i>
            <h2>Time Table</h2>
            <p>Preview the class schedule for any course offered by the college.</p>
        </div>

        <div class="card">
            <div class="card-head"><i class="fa fa-filter"></i> Select Course</div>
            <div class="card-body">
                <form method="get">
                    <select class="form-control" name="course" onchange="this.form.submit()" style="max-width:400px;">
                        <?php foreach ($courses as $c) { ?>
                            <option value="<?php echo htmlentities($c['cid']); ?>" <?php echo ($selectedCourse == $c['cid']) ? 'selected' : ''; ?>><?php echo htmlentities($c['cshort'] . ' - ' . $c['cfull']); ?></option>
                        <?php } ?>
                    </select>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><i class="fa fa-calendar-check-o"></i> Weekly Schedule</div>
            <div class="card-body">
                <?php if (count($timetable) > 0) { ?>
                    <div class="table-wrap">
                        <table class="table table-bordered tt-table">
                            <thead>
                                <tr><th>Day</th><th>Time Slot</th><th>Subject</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($days as $day) {
                                    if (empty($timetable[$day])) continue;
                                    $rows = $timetable[$day];
                                    $rowCount = count($rows);
                                    foreach ($rows as $idx => $entry) { ?>
                                        <tr>
                                            <?php if ($idx == 0) { ?>
                                                <td rowspan="<?php echo $rowCount; ?>" class="tt-day"><b><?php echo htmlentities($day); ?></b></td>
                                            <?php } ?>
                                            <td><?php echo htmlentities($entry['time_slot']); ?></td>
                                            <td><?php echo htmlentities(strtoupper($entry['subject'])); ?></td>
                                        </tr>
                                    <?php } ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-info"><i class="fa fa-info-circle"></i> Time table for this course is not available yet.</div>
                <?php } ?>
            </div>
        </div>
    </div>

    <script src="../bower_components/jquery/dist/jquery.min.js"></script>
    <script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script>
        document.getElementById('pageTitle').textContent = 'Time Table';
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
