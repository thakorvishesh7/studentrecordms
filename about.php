<?php
include __DIR__ . '/includes/dbconnection.php';

/* Fetch courses for the About page. */
$courseQuery = mysqli_query(
    $con,
    "SELECT cshort, cfull FROM tbl_course ORDER BY cid DESC"
);

include __DIR__ . '/includes/site-header.php';
?>
<div style="padding-top:80px;">
<!-- COURSES -->
<section id="about">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <span class="section-tag">Our Courses</span>
                <h2 class="section-title">Programs We Offer</h2>
                <p class="section-sub" style="margin:12px 0 0;text-align:left;">A growing list of academic programs managed through the portal. New courses are added by the administration as they are introduced.</p>
                <br>
                <div class="feature-card" style="max-width:420px;">
                    <i class="fa fa-graduation-cap" style="font-size:34px;color:#4f46e5;"></i>
                    <h4 style="margin-top:12px;">Admission Open</h4>
                    <p>Students can register online through the Student Portal and track their records year-round.</p>
                    <a class="hero-btn hero-btn-primary" style="padding:10px 26px;font-size:14px;" href="signup.php">Apply Now</a>
                </div>
            </div>
            <div class="col-md-7">
                <br><br>
                <?php
                if ($courseQuery && mysqli_num_rows($courseQuery) > 0) {
                    while ($c = mysqli_fetch_array($courseQuery)) { ?>
                <div class="feature-card" style="padding:20px 24px;margin-bottom:16px;height:auto;">
                    <div class="row">
                        <div class="col-xs-2 text-center">
                            <div style="width:52px;height:52px;border-radius:14px;background:#eef2ff;color:#4f46e5;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:18px;">
                                <?php echo strtoupper(substr($c['cshort'], 0, 3)); ?>
                            </div>
                        </div>
                        <div class="col-xs-10">
                            <h4 style="margin:0;font-size:16px;"><a href="login.php" style="color:#0f172a;"><?php echo htmlentities($c['cshort']); ?></a></h4>
                            <p style="margin:4px 0 0;"><?php echo htmlentities($c['cfull']); ?></p>
                        </div>
                    </div>
                </div>
                <?php } } else { ?>
                <p style="color:#64748b;">No courses added yet.</p>
                <?php } ?>
            </div>
        </div>
    </div>
</section>


</div>
<?php include __DIR__ . '/includes/site-footer.php'; ?>