<?php
include('includes/dbconnection.php');

$totalCourses = 0;  $totalStudents = 0;  $totalSubjects = 0;  $totalNotices = 0;
$noticeQuery = null;
if ($con) {
    $r1 = mysqli_query($con, "SELECT COUNT(cid) AS c FROM tbl_course");
    if ($r1) { $totalCourses = mysqli_fetch_array($r1)['c']; }
    $r2 = mysqli_query($con, "SELECT COUNT(id) AS c FROM registration");
    if ($r2) { $totalStudents = mysqli_fetch_array($r2)['c']; }
    $r3 = mysqli_query($con, "SELECT COUNT(subid) AS c FROM subject");
    if ($r3) { $totalSubjects = mysqli_fetch_array($r3)['c']; }

    // Notices (table is created by the admin's "Manage Notices" page;
    // this only reads it and never touches or alters any existing table/data).
    $noticesCheck = mysqli_query($con, "SHOW TABLES LIKE 'notices'");
    if ($noticesCheck && mysqli_num_rows($noticesCheck) > 0) {
        $r4 = mysqli_query($con, "SELECT COUNT(id) AS c FROM notices");
        if ($r4) { $totalNotices = mysqli_fetch_array($r4)['c']; }
        $noticeQuery = mysqli_query($con, "SELECT * FROM notices ORDER BY created_at DESC LIMIT 4");
    }
}
$courseQuery = mysqli_query($con, "SELECT * FROM tbl_course LIMIT 6");

// Campus gallery (table is created by the admin's "Campus Gallery" page;
// this only reads it and never touches or alters any existing table/data).
$galleryQuery = null;
$galleryCheck = mysqli_query($con, "SHOW TABLES LIKE 'gallery'");
if ($galleryCheck && mysqli_num_rows($galleryCheck) > 0) {
    $galleryQuery = mysqli_query($con, "SELECT * FROM gallery ORDER BY created_at DESC LIMIT 8");
}
?>
<?php $pageClass = 'home-page'; include __DIR__ . '/includes/site-header.php'; ?>

<!-- HERO -->
<header class="hero" id="home">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1>Manage Your Student<br>Records <span>Effortlessly.</span></h1>
                <p class="lead">A complete campus solution to register students, manage courses, subjects, timetables and notices — all in one beautiful dashboard.</p>
                <a href="signup.php" class="hero-btn hero-btn-primary"><i class="fa fa-user-plus"></i> &nbsp;Register as Student</a>
                <a href="student/login.php" class="hero-btn hero-btn-ghost"><i class="fa fa-user-graduate"></i> &nbsp;Student Login</a>
                <br class="hidden-xs"><br class="hidden-xs">
                <!-- <a href="login.php" class="hero-btn hero-btn-ghost" style="margin-left:0;"><i class="fa fa-lock"></i> &nbsp;Admin Login</a> -->
            </div>
            <div class="col-md-4 col-md-offset-1 hidden-sm hidden-xs">
                <div class="hero-card">
                    <i class="fa fa-tachometer hero-big big-icon"></i>
                    <h4>Smart Dashboard</h4>
                    <p>Real-time insights on courses, subjects and student strength at a glance.</p>
                    <hr style="border-color:rgba(255,255,255,0.12);">
                    <h4><i class="fa fa-shield"></i> &nbsp;Secure Access</h4>
                    <p>Role-based login for administrators and students with password protection.</p>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- STATS -->
<div class="container">
    <div class="stats-strip">
        <div class="row">
            <div class="col-sm-3 col-xs-6">
                <div class="stat-item">
                    <div class="ic" style="background:#eef2ff;color:#4f46e5;"><i class="fa fa-book"></i></div>
                    <div class="num"><?php echo $totalCourses; ?></div>
                    <div class="lbl">Active Courses</div>
                </div>
            </div>
            <div class="col-sm-3 col-xs-6">
                <div class="stat-item">
                    <div class="ic" style="background:#ecfdf5;color:#059669;"><i class="fa fa-users"></i></div>
                    <div class="num"><?php echo $totalStudents; ?></div>
                    <div class="lbl">Registered Students</div>
                </div>
            </div>
            <div class="col-sm-3 col-xs-6">
                <div class="stat-item">
                    <div class="ic" style="background:#fff7ed;color:#ea580c;"><i class="fa fa-files-o"></i></div>
                    <div class="num"><?php echo $totalSubjects; ?></div>
                    <div class="lbl">Subjects Offered</div>
                </div>
            </div>
            <div class="col-sm-3 col-xs-6">
                <div class="stat-item">
                    <div class="ic" style="background:#fdf2f8;color:#db2777;"><i class="fa fa-bullhorn"></i></div>
                    <div class="num"><?php echo $totalNotices; ?></div>
                    <div class="lbl">Events</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CAMPUS GALLERY -->
<section id="gallery" style="padding-top:60px;">
    <div class="container">
        <div class="text-center">
            <span class="section-tag">Our Campus</span>
            <h2 class="section-title">A Look Around Campus</h2>
            <p class="section-sub">Take a glimpse of our buildings, facilities and student life.</p>
        </div>
        <br><br>
        <div class="row">
            <?php if ($galleryQuery && mysqli_num_rows($galleryQuery) > 0) {
                while ($g = mysqli_fetch_array($galleryQuery)) { ?>
                <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom:24px;">
                    <div style="border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,0.08);">
                        <img src="<?php echo htmlentities($g['image_path']); ?>" style="width:100%;height:180px;object-fit:cover;display:block;">
                    </div>
                    <?php if (!empty($g['caption'])) { ?>
                        <p class="home-caption" style="text-align:center;font-size:13px;color:#64748b;margin-top:8px;"><?php echo htmlentities($g['caption']); ?></p>
                    <?php } ?>
                </div>
            <?php } } else { ?>
                <div class="col-md-12 text-center" style="color:#64748b;">Campus photos will appear here once the administration uploads them.</div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section id="features">
    <div class="container">
        <div class="text-center">
            <span class="section-tag">Features</span>
            <h2 class="section-title">Everything Your Campus Needs</h2>
            <p class="section-sub">Powerful tools designed for modern educational institutions.</p>
        </div>
        <br><br>
        <div class="feature-grid">
            <a href="feature-student-registration.php" class="feature-card" aria-label="Student Registration details">
                <div class="fic" style="background:#eef2ff;color:#4f46e5;"><i class="fa fa-user-plus"></i></div>
                <h4>Student Registration</h4>
                <p>Fast, structured admission forms capturing personal, contact and academic details in one flow.</p>
            </a>
            <a href="feature-subject-management.php" class="feature-card" aria-label="Subject Management details">
                <div class="fic" style="background:#ecfdf5;color:#059669;"><i class="fa fa-book"></i></div>
                <h4>Subject Management</h4>
                <p>Create courses, attach subjects and keep the curriculum organised course-wise.</p>
            </a>
            <a href="feature-timetable-management.php" class="feature-card" aria-label="Timetable Management details">
                <div class="fic" style="background:#fff7ed;color:#ea580c;"><i class="fa fa-calendar"></i></div>
                <h4>Timetable Management</h4>
                <p>Publish and manage class timetables so students always know their schedule.</p>
            </a>
            <a href="feature-college-benefits.php" class="feature-card" aria-label="College Benefits details">
                <div class="fic" style="background:#f5f3ff;color:#7c3aed;"><i class="fa fa-shield"></i></div>
                <h4>College Benifits</h4>
                <p>Our College Benifits Usage</p>
            </a>
            <a href="feature-events.php" class="feature-card" aria-label="Events details">
                <div class="fic" style="background:#fdf2f8;color:#db2777;"><i class="fa fa-bullhorn"></i></div>
                <h4>Events</h4>
                <p>Broadcast announcements and events instantly to every student on the portal.</p>
            </a>
            <!-- <a href="feature-student-records.php" class="feature-card" aria-label="Student Search and Records details">
                <div class="fic" style="background:#f0f9ff;color:#0284c7;"><i class="fa fa-search"></i></div> -->
                <a href="campus.php" class="feature-card" aria-label="College Campus details">
                <div class="fic" style="background:#f0f9ff;color:#0284c7;"><i class="fa fa-university"></i></div>
                <h4>College Campus</h4>
                <p>Explore campus buildings, facilities and student life through the college gallery.</p>
            </a>
                <!-- <p>Search any student by name or registration number and view complete records.</p> -->
            <!-- </a> -->
        </div>
    </div>
</section>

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

<!-- CTA -->
<section id="contact" style="padding-top:30px;">
    <div class="container">
        <div class="cta text-center">
            <h2>Ready to Manage Your Records?</h2>
            <p style="max-width:560px;margin:14px auto 30px;">Login to the admin dashboard to register students, publish notices and manage everything from one place.</p>
            <a class="hero-btn hero-btn-primary" href="signup.php"><i class="fa fa-user-plus"></i> &nbsp;Register as Student</a>
            <a class="hero-btn hero-btn-ghost" href="student/login.php"><i class="fa fa-user-graduate"></i> &nbsp;Student Login</a>
            <!-- <a class="hero-btn hero-btn-ghost" href="login.php"><i class="fa fa-lock"></i> &nbsp;Admin Login</a> -->
        </div>
    </div>
</section>


<?php include __DIR__ . '/includes/site-footer.php'; ?>
