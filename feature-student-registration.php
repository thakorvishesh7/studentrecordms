<?php
require_once __DIR__ . '/includes/root-auth.php';
include('includes/dbconnection.php');

$featureCount = 0;
$registeredStudents = null;

if ($con) {
    $tableCheck = mysqli_query($con, "SHOW TABLES LIKE 'registration'");
    if ($tableCheck && mysqli_num_rows($tableCheck) > 0) {
        $countQuery = mysqli_query($con, "SELECT COUNT(id) AS c FROM registration");
        if ($countQuery) {
            $countRow = mysqli_fetch_assoc($countQuery);
            $featureCount = (int)($countRow['c'] ?? 0);
        }

        // Read existing registration records only. No database/table changes are made.
        $registeredStudents = mysqli_query($con, "
            SELECT r.id, r.regno, r.fname, r.mname, r.lname, r.emailid, r.mobno,
                   r.session, r.grade1, r.grade2, c.cshort
            FROM registration r
            LEFT JOIN tbl_course c ON c.cid = r.course
            ORDER BY r.id DESC
        ");
    }
}
?>
<?php include __DIR__ . '/includes/site-header.php'; ?>

<style>
.feature-detail-wrap { padding:110px 0 70px; min-height:70vh; }
.feature-detail-card { max-width:900px; margin:0 auto; background:#fff; border-radius:22px; padding:42px; box-shadow:0 12px 35px rgba(15,23,42,.08); }
.feature-detail-icon { width:76px; height:76px; border-radius:20px; display:flex; align-items:center; justify-content:center; background:#eef2ff; color:#4f46e5; font-size:32px; margin-bottom:22px; }
.feature-detail-card h1 { margin:0 0 12px; font-size:36px; font-weight:800; color:#0f172a; }
.feature-detail-card .lead { color:#64748b; font-size:17px; line-height:1.8; margin-bottom:28px; }
.feature-detail-card ul { padding-left:22px; color:#475569; line-height:2; }
.feature-detail-count { margin:28px 0; padding:20px 22px; border-radius:16px; background:#f8fafc; display:inline-block; min-width:220px; }
.feature-detail-count strong { display:block; font-size:30px; color:#0f172a; }
.feature-detail-count span { color:#64748b; }
.registered-title { margin-top:34px; margin-bottom:16px; font-weight:800; color:#0f172a; }
.registered-table-wrap { overflow-x:auto; border:1px solid #e2e8f0; border-radius:16px; }
.registered-table { width:100%; min-width:760px; margin:0; background:#fff; }
.registered-table th { background:#f8fafc; color:#334155; font-size:13px; font-weight:700; padding:13px 12px !important; white-space:nowrap; }
.registered-table td { color:#475569; font-size:13px; padding:13px 12px !important; vertical-align:middle !important; }
.registered-table tbody tr:hover { background:#f8fafc; }
.no-registered { padding:22px; border-radius:14px; background:#f8fafc; color:#64748b; text-align:center; }
.feature-back { margin-left:12px; }
@media(max-width:600px) { .feature-detail-card { padding:28px 22px; } .feature-detail-card h1 { font-size:28px; } .feature-back { margin:12px 0 0; display:inline-block; } }
</style>

<section class="feature-detail-wrap">
    <div class="container">
        <div class="feature-detail-card">
            <div class="feature-detail-icon"><i class="fa fa-user-plus"></i></div>
            <span class="section-tag">Feature Details</span>
            <h1>Student Registration</h1>
            <p class="lead">A simple and structured registration flow for capturing student admission and academic information.</p>

            <h3>What you can do</h3>
            <ul>
                <li>Capture student personal and contact information in one place.</li>
                <li>Store course and academic details using the existing registration workflow.</li>
                <li>Keep registration records available for administration and student management.</li>
            </ul>

            <div class="feature-detail-count">
                <strong><?php echo $featureCount; ?></strong>
                <span>Registered Students</span>
            </div>
            <div>
                <a href="signup.php" class="hero-btn hero-btn-primary"><i class="fa fa-user-plus"></i> Register as Student</a>
            </div>

            <h3 class="registered-title">Registered Students</h3>
            <?php if ($registeredStudents && mysqli_num_rows($registeredStudents) > 0) { ?>
                <div class="registered-table-wrap">
                    <table class="table registered-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <!-- <th>Registration No.</th> -->
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <!-- <th>Session</th>
                                <th>Grade</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php $studentNo = 1; while ($student = mysqli_fetch_assoc($registeredStudents)) {
                                $fullName = trim(($student['fname'] ?? '') . ' ' . ($student['mname'] ?? '') . ' ' . ($student['lname'] ?? ''));
                                $grade = trim(($student['grade1'] ?? '') . (!empty($student['grade2']) ? ' / ' . $student['grade2'] : ''));
                            ?>
                                <tr>
                                    <td><?php echo $studentNo++; ?></td>
                                    <!-- <td><?php echo htmlentities($student['regno'] ?? ''); ?></td> -->
                                    <td><?php echo htmlentities($fullName); ?></td>
                                    <td><?php echo htmlentities($student['cshort'] ?? ($student['course'] ?? '')); ?></td>
                                    <td><?php echo htmlentities($student['emailid'] ?? ''); ?></td>
                                    <td><?php echo htmlentities($student['mobno'] ?? ''); ?></td>
                                    <!-- <td><?php echo htmlentities($student['session'] ?? ''); ?></td> -->
                                    <!-- <td><?php echo htmlentities($grade); ?></td> -->
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="no-registered">
                    <i class="fa fa-users" style="font-size:24px;margin-bottom:8px;"></i><br>
                    No students have registered yet.
                </div>
            <?php } ?>

            <a href="index.php" class="hero-btn hero-btn-ghost feature-back"><i class="fa fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
