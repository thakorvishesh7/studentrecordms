<?php
include('includes/dbconnection.php');

$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$courses = [];
$timetable = [];
$featureCount = 0;

if ($con) {
    $tableCheck = mysqli_query($con, "SHOW TABLES LIKE 'timetable'");
    if ($tableCheck && mysqli_num_rows($tableCheck) > 0) {
        $q = mysqli_query($con, "SELECT timetable.*, tbl_course.cshort, tbl_course.cfull FROM timetable LEFT JOIN tbl_course ON tbl_course.cid = timetable.course_id ORDER BY tbl_course.cshort, FIELD(timetable.day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), timetable.time_slot, timetable.id");
        if ($q) {
            while ($row = mysqli_fetch_assoc($q)) {
                $timetable[] = $row;
            }
            $featureCount = count($timetable);
        }
    }
}

foreach ($timetable as $row) {
    $courseKey = $row['course_id'];
    if (!isset($courses[$courseKey])) {
        $courses[$courseKey] = ['short'=>$row['cshort'], 'full'=>$row['cfull'], 'rows'=>[]];
    }
    $courses[$courseKey]['rows'][] = $row;
}
?>
<?php include __DIR__ . '/includes/site-header.php'; ?>

<style>
.feature-detail-wrap { padding:110px 0 70px; min-height:70vh; }
.feature-detail-card { max-width:1050px; margin:0 auto; background:#fff; border-radius:22px; padding:42px; box-shadow:0 12px 35px rgba(15,23,42,.08); }
.feature-detail-icon { width:76px; height:76px; border-radius:20px; display:flex; align-items:center; justify-content:center; background:#fff7ed; color:#ea580c; font-size:32px; margin-bottom:22px; }
.feature-detail-card h1 { margin:0 0 12px; font-size:36px; font-weight:800; color:#0f172a; }
.feature-detail-card .lead { color:#64748b; font-size:17px; line-height:1.8; margin-bottom:28px; }
.feature-detail-count { margin:28px 0; padding:20px 22px; border-radius:16px; background:#f8fafc; display:inline-block; min-width:220px; }
.feature-detail-count strong { display:block; font-size:30px; color:#0f172a; }
.feature-detail-count span { color:#64748b; }
.tt-course { margin-top:22px; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; }
.tt-course-head { padding:16px 20px; background:#fff7ed; color:#9a3412; font-weight:800; }
.tt-table { width:100%; border-collapse:collapse; }
.tt-table th,.tt-table td { padding:12px 15px; border-top:1px solid #e2e8f0; text-align:left; }
.tt-table th { color:#334155; background:#f8fafc; }
.tt-table td { color:#475569; }
.feature-empty { margin-top:20px; padding:22px; color:#64748b; background:#f8fafc; border-radius:12px; }
.feature-back { margin-left:12px; }
@media(max-width:700px) { .feature-detail-card { padding:28px 18px; } .feature-detail-card h1 { font-size:28px; } .feature-back { margin:12px 0 0; display:inline-block; } .tt-table { font-size:13px; } }
</style>

<section class="feature-detail-wrap">
    <div class="container">
        <div class="feature-detail-card">
            <div class="feature-detail-icon"><i class="fa fa-calendar"></i></div>
            <span class="section-tag">Feature Details</span>
            <h1>Timetable Management</h1>
            <p class="lead">View the timetable entries currently published by the administrator. The schedule below uses the same timetable data maintained in the admin panel.</p>

            <div class="feature-detail-count">
                <strong><?php echo $featureCount; ?></strong>
                <span>Timetable Entries</span>
            </div>

            <?php if ($featureCount > 0) { foreach ($courses as $course) { ?>
                <div class="tt-course">
                    <div class="tt-course-head"><i class="fa fa-graduation-cap"></i> <?php echo htmlentities(strtoupper($course['short'] . ' - ' . $course['full'])); ?></div>
                    <div style="overflow-x:auto;">
                        <table class="tt-table">
                            <thead><tr><th>Day</th><th>Time Slot</th><th>Subject</th></tr></thead>
                            <tbody>
                            <?php foreach ($course['rows'] as $row) { ?>
                                <tr><td><?php echo htmlentities($row['day']); ?></td><td><?php echo htmlentities($row['time_slot']); ?></td><td><?php echo htmlentities(strtoupper($row['subject'])); ?></td></tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } } else { ?><div class="feature-empty"><i class="fa fa-info-circle"></i> No timetable entries have been added by the administrator yet.</div><?php } ?>

            <a href="index.php" class="hero-btn hero-btn-ghost feature-back"><i class="fa fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
