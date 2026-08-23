<?php
include('includes/dbconnection.php');

$subjects = [];
$featureCount = 0;
if ($con) {
    $tableCheck = mysqli_query($con, "SHOW TABLES LIKE 'subject'");
    if ($tableCheck && mysqli_num_rows($tableCheck) > 0) {
        $q = mysqli_query($con, "SELECT * FROM subject ORDER BY cfull, subid");
        if ($q) {
            while ($row = mysqli_fetch_assoc($q)) {
                $subjects[] = $row;
            }
            $featureCount = count($subjects);
        }
    }
}
?>
<?php include __DIR__ . '/includes/site-header.php'; ?>

<style>
.feature-detail-wrap { padding:110px 0 70px; min-height:70vh; }
.feature-detail-card { max-width:1050px; margin:0 auto; background:#fff; border-radius:22px; padding:42px; box-shadow:0 12px 35px rgba(15,23,42,.08); }
.feature-detail-icon { width:76px; height:76px; border-radius:20px; display:flex; align-items:center; justify-content:center; background:#eef2ff; color:#4f46e5; font-size:32px; margin-bottom:22px; }
.feature-detail-card h1 { margin:0 0 12px; font-size:36px; font-weight:800; color:#0f172a; }
.feature-detail-card .lead { color:#64748b; font-size:17px; line-height:1.8; margin-bottom:28px; }
.feature-detail-card ul { padding-left:22px; color:#475569; line-height:2; }
.feature-detail-count { margin:28px 0; padding:20px 22px; border-radius:16px; background:#f8fafc; display:inline-block; min-width:220px; }
.feature-detail-count strong { display:block; font-size:30px; color:#0f172a; }
.feature-detail-count span { color:#64748b; }
.feature-data-card { margin-top:28px; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; }
.feature-data-head { padding:16px 20px; background:#f8fafc; font-weight:700; color:#0f172a; }
.feature-data-table { width:100%; border-collapse:collapse; }
.feature-data-table th,.feature-data-table td { padding:13px 15px; border-top:1px solid #e2e8f0; text-align:left; vertical-align:top; }
.feature-data-table th { color:#334155; background:#fff; }
.feature-data-table td { color:#475569; }
.subject-pill { display:inline-block; margin:3px 5px 3px 0; padding:5px 9px; border-radius:999px; background:#eef2ff; color:#4338ca; font-size:13px; }
.feature-empty { padding:22px; color:#64748b; background:#f8fafc; border-radius:12px; }
.feature-back { margin-left:12px; }
@media(max-width:700px) { .feature-detail-card { padding:28px 18px; } .feature-detail-card h1 { font-size:28px; } .feature-back { margin:12px 0 0; display:inline-block; } .feature-data-table { font-size:13px; } }
</style>

<section class="feature-detail-wrap">
    <div class="container">
        <div class="feature-detail-card">
            <div class="feature-detail-icon"><i class="fa fa-book"></i></div>
            <span class="section-tag">Feature Details</span>
            <h1>Subject Management</h1>
            <p class="lead">View the subjects currently configured by the administrator. This list is connected directly to the same subject data used in the admin panel.</p>

            <div class="feature-detail-count">
                <strong><?php echo $featureCount; ?></strong>
                <span>Course-wise Subject Records</span>
            </div>

            <div class="feature-data-card">
                <div class="feature-data-head"><i class="fa fa-book"></i> Subjects Added by Admin</div>
                <?php if ($featureCount > 0) { ?>
                <div style="overflow-x:auto;">
                    <table class="feature-data-table">
                        <thead><tr><th>Course</th><th>Subject 1</th><th>Subject 2</th><th>Subject 3</th><th>Subject 4</th></tr></thead>
                        <tbody>
                        <?php foreach ($subjects as $row) { ?>
                            <tr>
                                <td><strong><?php echo htmlentities(strtoupper($row['cfull'])); ?></strong></td>
                                <td><?php echo htmlentities($row['sub1']); ?></td>
                                <td><?php echo htmlentities($row['sub2']); ?></td>
                                <td><?php echo htmlentities($row['sub3']); ?></td>
                                <td><?php echo htmlentities($row['sub4']); ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } else { ?><div class="feature-empty">No subjects have been added by the administrator yet.</div><?php } ?>
            </div>

            <a href="index.php" class="hero-btn hero-btn-ghost feature-back"><i class="fa fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
