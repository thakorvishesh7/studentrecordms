<?php
include('includes/dbconnection.php');

$featureCount = 0;
if ($con) {
    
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
.feature-back { margin-left:12px; }
@media(max-width:600px) { .feature-detail-card { padding:28px 22px; } .feature-detail-card h1 { font-size:28px; } .feature-back { margin:12px 0 0; display:inline-block; } }
</style>

<section class="feature-detail-wrap">
    <div class="container">
        <div class="feature-detail-card">
            <div class="feature-detail-icon"><i class="fa fa-shield"></i></div>
            <span class="section-tag">Feature Details</span>
            <h1>College Benefits</h1>
            <p class="lead">A quick overview of how the student record system helps the college manage academic operations.</p>

            <h3>College Benefits</h3>
            <ul>
                <li><i class="fa fa-snowflake-o" style="color:#4f46e5;"></i> <strong>AC Room</strong> &mdash; Comfortable air-conditioned rooms for students.</li>
                <li><i class="fa fa-tint" style="color:#0891b2;"></i> <strong>Mineral Water</strong> &mdash; Clean and safe drinking water facility.</li>
                <li><i class="fa fa-desktop" style="color:#7c3aed;"></i> <strong>Personal PC</strong> &mdash; Personal computer access for academic work and learning.</li>
            </ul>

            <a href="index.php" class="hero-btn hero-btn-ghost feature-back"><i class="fa fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>