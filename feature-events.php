<?php
include('includes/dbconnection.php');

$featureCount = 0;
if ($con) {
    $tableCheck = mysqli_query($con, "SHOW TABLES LIKE 'notices'");
    if ($tableCheck && mysqli_num_rows($tableCheck) > 0) {
        $countQuery = mysqli_query($con, "SELECT COUNT(id) AS c FROM notices WHERE notice_type='Event'");
        if ($countQuery) {
            $countRow = mysqli_fetch_assoc($countQuery);
            $featureCount = (int)($countRow['c'] ?? 0);
        }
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

.event-detail-item { margin:16px 0; padding:20px 22px; border:1px solid #e2e8f0; border-radius:16px; background:#fff; }
.event-detail-item-head { display:flex; justify-content:space-between; gap:16px; align-items:flex-start; }
.event-detail-item h4 { margin:0; color:#0f172a; font-size:19px; font-weight:700; }
.event-detail-item-head span { color:#64748b; font-size:13px; white-space:nowrap; }
.event-detail-item p { margin:10px 0 0; color:#475569; line-height:1.7; white-space:normal; }
.event-empty { margin-top:16px; padding:26px 22px; border-radius:16px; background:#f8fafc; color:#64748b; display:flex; flex-direction:column; gap:7px; }
.event-empty i { font-size:28px; color:#db2777; margin-bottom:3px; }
.event-empty strong { color:#334155; font-size:17px; }
@media(max-width:600px) { .event-detail-item-head { flex-direction:column; } .event-detail-item-head span { white-space:normal; } }

.feature-back { margin-left:12px; }
@media(max-width:600px) { .feature-detail-card { padding:28px 22px; } .feature-detail-card h1 { font-size:28px; } .feature-back { margin:12px 0 0; display:inline-block; } }
</style>

<section class="feature-detail-wrap">
    <div class="container">
        <div class="feature-detail-card">
            <div class="feature-detail-icon"><i class="fa fa-bullhorn"></i></div>
            <span class="section-tag">Feature Details</span>
            <h1>Events</h1>
            <p class="lead">Publish notices and events so important campus information can be communicated to students.</p>

            <h3>What you can do</h3>
            <ul>
                <li>Create and manage notices and events from the existing admin page.</li>
                <li>Display current information without changing the existing database design.</li>
                <li>Keep students informed through the student portal.</li>
            </ul>

            <div class="feature-detail-count">
                <strong><?php echo $featureCount; ?></strong>
                <span>Events Added</span>
            </div>

            <h3 style="margin-top:34px;">Added Events</h3>
            <?php if ($featureCount > 0) {
                $eventQuery = mysqli_query($con, "SELECT id, title, message, created_at FROM notices WHERE notice_type='Event' ORDER BY created_at DESC");
                if ($eventQuery) {
                    while ($event = mysqli_fetch_assoc($eventQuery)) { ?>
                        <div class="event-detail-item">
                            <div class="event-detail-item-head">
                                <h4><?php echo htmlentities($event['title']); ?></h4>
                                <span><i class="fa fa-calendar"></i> <?php echo htmlentities(date('d M Y, h:i A', strtotime($event['created_at']))); ?></span>
                            </div>
                            <p><?php echo nl2br(htmlentities($event['message'])); ?></p>
                        </div>
                    <?php }
                }
            } else { ?>
                <div class="event-empty">
                    <i class="fa fa-calendar-o"></i>
                    <strong>No events added yet</strong>
                    <span>When an event is added from the admin panel, its title, message and date will appear here.</span>
                </div>
            <?php } ?>

            <!-- <div style="margin-top:28px;">
                <a href="manage-notices.php" class="hero-btn hero-btn-primary"><i class="fa fa-bullhorn"></i> Manage Events</a>
            </div> -->

            <a href="index.php" class="hero-btn hero-btn-ghost feature-back"><i class="fa fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
