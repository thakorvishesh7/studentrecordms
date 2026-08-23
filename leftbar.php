<?php
require_once __DIR__ . '/includes/root-auth.php';
// Read-only notification data for the admin header. No database schema,
// table, column, insert, update or delete is changed here.
$newRegRows = array();
$newRegCount = 0;
if (isset($con) && isset($_SESSION['aid'])) {
    if (!isset($_SESSION['admin_last_seen_reg'])) {
        $_SESSION['admin_last_seen_reg'] = date('Y-m-d H:i:s', strtotime('-3 days'));
    }
    $lastSeen = mysqli_real_escape_string($con, $_SESSION['admin_last_seen_reg']);

    $portalTableExists = mysqli_query($con, "SHOW TABLES LIKE 'student_portal_accounts'");
    if ($portalTableExists && mysqli_num_rows($portalTableExists) > 0) {
        $q1 = mysqli_query($con, "SELECT fullname, email, created_at AS event_time FROM student_portal_accounts WHERE created_at > '$lastSeen' ORDER BY created_at DESC LIMIT 8");
        if ($q1) while ($row = mysqli_fetch_array($q1)) {
            $newRegRows[] = array('title'=>'New student sign-up (portal)','name'=>$row['fullname'],'detail'=>$row['email'],'time'=>$row['event_time']);
        }
    }
    $q2 = mysqli_query($con, "SELECT fname, mname, lname, regno, regdate AS event_time FROM registration WHERE regdate > '$lastSeen' ORDER BY regdate DESC LIMIT 8");
    if ($q2) while ($row = mysqli_fetch_array($q2)) {
        $newRegRows[] = array('title'=>'New student registered','name'=>trim($row['fname'].' '.$row['mname'].' '.$row['lname']),'detail'=>'Reg No: '.$row['regno'],'time'=>$row['event_time']);
    }
    usort($newRegRows, function($a,$b){ return strtotime($b['time']) - strtotime($a['time']); });
    $newRegRows = array_slice($newRegRows, 0, 8);
    $newRegCount = count($newRegRows);
}

$pageKey = basename($_SERVER['PHP_SELF']);
$currentPage = $pageKey;
$pageTitles = array(
    'dashboard.php'=>'Dashboard','manage-students.php'=>'Manage Students','manage-courses.php'=>'Manage Courses',
    'manage-subjects.php'=>'Manage Subjects','add-subject.php'=>'Add Subject','manage-attendance.php'=>'Manage Attendance',
    'manage-staff.php'=>'Manage Staff','manage-notices.php'=>'Notices & Events','manage-timetable.php'=>'Manage Timetable',
    'manage-gallery.php'=>'Campus Gallery','manage-activities.php'=>'Activities','manage-fees.php'=>'Fees Schedule',
    'register.php'=>'Register Student','change-password.php'=>'Change Password','admin-profile.php'=>'Admin Profile',
    'edit-course.php'=>'Edit Course','edit-student.php'=>'Edit Student','edit-subject.php'=>'Edit Subject','edit-timetable.php'=>'Edit Timetable',
    'edit.php'=>'Edit Student','session.php'=>'Session'
);
$adminPageTitle = isset($pageTitles[$pageKey]) ? $pageTitles[$pageKey] : 'Admin Panel';
?>

<style>
/* Cursor-based resizable sidebar + synchronized page area */
:root {
    --admin-sidebar-width: 270px;
}

.admin-sidebar {
    width: var(--admin-sidebar-width) !important;
    min-width: var(--admin-sidebar-width) !important;
    max-width: var(--admin-sidebar-width) !important;
    flex: 0 0 var(--admin-sidebar-width) !important;
}

/* The content and topbar must always follow the exact sidebar width. */
.admin-topbar {
    left: var(--admin-sidebar-width) !important;
    width: calc(100% - var(--admin-sidebar-width)) !important;
}

#page-wrapper {
    margin-left: var(--admin-sidebar-width) !important;
    width: calc(100% - var(--admin-sidebar-width)) !important;
}

body {
    overflow-x: hidden;
}

.admin-sidebar-resizer {
    position: absolute;
    top: 0;
    right: -4px;
    width: 8px;
    height: 100%;
    cursor: col-resize;
    z-index: 9999;
    background: transparent;
}

.admin-sidebar-resizer:hover,
.admin-sidebar-resizer.resizing {
    background: rgba(100, 100, 100, 0.18);
}

/* Sidebar icons: Manage Attendance + Manage Staff */
#side-menu > li > a > .sidebar-menu-icon {
    display: inline-block !important;
    width: 20px !important;
    margin-right: 10px !important;
    text-align: center !important;
    visibility: visible !important;
    opacity: 1 !important;
}
</style>

<!-- Shared admin sidebar -->
<nav class="admin-sidebar" id="adminSidebar" role="navigation">
    <div class="admin-sidebar-head">
        <a class="admin-brand" href="dashboard.php">
            <span class="admin-brand-icon"><i class="fa fa-graduation-cap"></i></span>
            <span><strong>EduTrack</strong><small>STUDENT PORTAL</small></span>
        </a>
    </div>
    <div class="admin-user-card">
        <div class="admin-avatar"><?php echo htmlentities(isset($_SESSION['login']) ? strtoupper(substr($_SESSION['login'],0,1)) : 'A'); ?></div>
        <div class="admin-user-info">
            <strong><?php echo htmlentities(isset($_SESSION['login']) ? $_SESSION['login'] : 'Admin'); ?></strong>
            <small>Administrator</small>
        </div>
    </div>
    <div class="admin-menu-label">MAIN MENU</div>
    <ul class="nav admin-side-menu" id="side-menu">
        <li><a href="dashboard.php"><i class="fa fa-dashboard fa-fw"></i><span>Dashboard</span></a></li>
        <li><a href="#"><i class="fa fa-file fa-fw"></i><span>Course</span><i class="fa fa-angle-down menu-arrow"></i></a>
            <ul class="nav nav-second-level"><li><a href="manage-courses.php"><i class="fa fa-book fa-fw"></i><span>Manage Courses</span></a></li></ul>
        </li>
        <li><a href="#"><i class="fa fa-files-o fa-fw"></i><span>Subject</span><i class="fa fa-angle-down menu-arrow"></i></a>
            <ul class="nav nav-second-level"><li><a href="add-subject.php"><i class="fa fa-plus-circle fa-fw"></i><span>Add Subject</span></a></li><li><a href="manage-subjects.php"><i class="fa fa-list fa-fw"></i><span>View</span></a></li></ul>
        </li>
        <li class="<?php echo $currentPage === 'manage-notices.php' ? 'active' : ''; ?>"><a href="manage-notices.php"><i class="fa fa-bullhorn fa-fw"></i><span>Notices &amp; Events</span></a></li>
        <li class="<?php echo in_array($currentPage, array('manage-timetable.php','edit-timetable.php'), true) ? 'active' : ''; ?>">
            <a href="manage-timetable.php" class="<?php echo in_array($currentPage, array('manage-timetable.php','edit-timetable.php'), true) ? 'active' : ''; ?>"><i class="fa fa-calendar fa-fw"></i><span>Manage Timetable</span></a>
        </li>
        <li class="<?php echo $currentPage === 'manage-attendance.php' ? 'active' : ''; ?>">
            <a href="manage-attendance.php" class="<?php echo $currentPage === 'manage-attendance.php' ? 'active' : ''; ?>"><i class="fa fa-calendar fa-fw sidebar-menu-icon"></i><span>Manage Attendance</span></a>
        </li>
        <li class="<?php echo $currentPage === 'manage-staff.php' ? 'active' : ''; ?>">
            <a href="manage-staff.php" class="<?php echo $currentPage === 'manage-staff.php' ? 'active' : ''; ?>"><i class="fa fa-users fa-fw sidebar-menu-icon"></i><span>Manage Staff</span></a>
        </li>
        <li><a href="manage-gallery.php"><i class="fa fa-picture-o fa-fw"></i><span>Campus Gallery</span></a></li>
        <li><a href="manage-activities.php"><i class="fa fa-flag fa-fw"></i><span>Activities</span></a></li>
        <li><a href="manage-fees.php"><i class="fa fa-money fa-fw"></i><span>Fees Schedule</span></a></li>
        <li><a href="register.php"><i class="fa fa-user fa-fw"></i><span>Register</span></a></li>
        <li><a href="manage-students.php"><i class="fa fa-users fa-fw"></i><span>View Students</span></a></li>
        <li><a href="change-password.php"><i class="fa fa-cog fa-fw"></i><span>Change Password</span></a></li>
        <li><a href="admin-profile.php"><i class="fa fa-user fa-fw"></i><span>Admin Profile</span></a></li>
        <br>
        <li class="admin-sidebar-logout"><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i><span>Logout</span></a></li>
    </ul>
    <div class="admin-sidebar-resizer" id="adminSidebarResizer" title="Drag to resize sidebar"></div>
</nav>

<!-- Shared admin header: same placement as the reference student portal -->
<header class="admin-topbar">
    <div class="admin-top-title"><?php echo htmlentities($adminPageTitle); ?></div>
    <div class="admin-top-actions">
        <div class="admin-login-pill"><span class="admin-online-dot"></span>Logged in as <?php echo htmlentities(isset($_SESSION['login']) ? $_SESSION['login'] : 'Admin'); ?></div>
        <div class="dropdown admin-notification">
            <a href="#" class="admin-icon-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Notifications" aria-label="Notifications">
                <i class="fa fa-bell-o"></i>
                <?php if ($newRegCount > 0) { ?><span class="admin-badge-dot"><?php echo $newRegCount; ?></span><?php } ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-right admin-notification-menu">
                <?php if ($newRegCount > 0) { foreach ($newRegRows as $nr) { ?>
                    <li><a href="manage-students.php"><strong><i class="fa fa-user-plus"></i> <?php echo htmlentities($nr['title']); ?></strong><small><?php echo htmlentities($nr['name']); ?> &middot; <?php echo htmlentities($nr['detail']); ?></small><small><?php echo date('d M Y, h:i A', strtotime($nr['time'])); ?></small></a></li>
                <?php } } else { ?><li><div class="admin-notification-empty">No new student registrations</div></li><?php } ?>
            </ul>
        </div>
        <button class="admin-icon-btn" id="adminThemeToggle" type="button" title="Dark mode" aria-label="Toggle dark mode"><i class="fa fa-moon-o"></i></button>
        <a class="admin-header-logout" href="logout.php"><i class="fa fa-sign-out"></i><span>Logout</span></a>
    </div>
</header>

<script>
(function(){
    var sidebar = document.getElementById('adminSidebar');
    var resizer = document.getElementById('adminSidebarResizer');

    if (!sidebar || !resizer) return;

    var minWidth = 180;
    var maxWidth = 420;
    var storageKey = 'edutrack-sidebar-width';

    function setSidebarWidth(width) {
        width = Math.round(Math.max(minWidth, Math.min(maxWidth, width)));

        sidebar.style.setProperty('width', width + 'px', 'important');
        sidebar.style.setProperty('min-width', width + 'px', 'important');
        sidebar.style.setProperty('max-width', width + 'px', 'important');
        sidebar.style.setProperty('flex-basis', width + 'px', 'important');
        sidebar.style.setProperty('flex-grow', '0', 'important');
        sidebar.style.setProperty('flex-shrink', '0', 'important');

        /* Keep every right-side layout element synchronized with the drag. */
        document.documentElement.style.setProperty('--admin-sidebar-width', width + 'px');
        var page = document.getElementById('page-wrapper');
        var topbar = document.querySelector('.admin-topbar');
        if (page) {
            page.style.setProperty('margin-left', width + 'px', 'important');
            page.style.setProperty('width', 'calc(100% - ' + width + 'px)', 'important');
        }
        if (topbar) {
            topbar.style.setProperty('left', width + 'px', 'important');
            topbar.style.setProperty('width', 'calc(100% - ' + width + 'px)', 'important');
        }

        try { localStorage.setItem(storageKey, String(width)); } catch(e) {}
    }

    try {
        var savedWidth = parseInt(localStorage.getItem(storageKey), 10);
        if (!isNaN(savedWidth)) setSidebarWidth(savedWidth);
    } catch(e) {}

    var dragging = false;

    resizer.addEventListener('mousedown', function(e) {
        e.preventDefault();
        dragging = true;
        resizer.classList.add('resizing');
        document.body.style.userSelect = 'none';
        document.body.style.cursor = 'col-resize';
    });

    document.addEventListener('mousemove', function(e) {
        if (!dragging) return;
        var rect = sidebar.getBoundingClientRect();
        setSidebarWidth(e.clientX - rect.left);
    });

    document.addEventListener('mouseup', function() {
        if (!dragging) return;
        dragging = false;
        resizer.classList.remove('resizing');
        document.body.style.userSelect = '';
        document.body.style.cursor = '';
    });
})();

(function(){
    var body=document.body, toggle=document.getElementById('adminThemeToggle');
    var pageToggle=document.getElementById('themeToggle');
    function applyTheme(theme){
        var dark=theme==='dark';
        body.classList.toggle('soft-dark',dark);
        body.classList.toggle('light-mode',!dark);
        document.documentElement.classList.toggle('dark-theme',dark);
        if(toggle){ var i=toggle.querySelector('i'); if(i)i.className=dark?'fa fa-sun-o':'fa fa-moon-o'; toggle.title=dark?'Light mode':'Dark mode'; toggle.setAttribute('aria-label',dark?'Light mode':'Dark mode'); }
        if(pageToggle){ var pi=pageToggle.querySelector('i'); if(pi)pi.className=dark?'fa fa-sun-o':'fa fa-moon-o'; pageToggle.title=dark?'Light mode':'Dark mode'; pageToggle.setAttribute('aria-label',dark?'Light mode':'Dark mode'); }
        try{localStorage.setItem('edutrack-theme',dark?'dark':'light');}catch(e){}
    }
    var saved=null; try{saved=localStorage.getItem('edutrack-theme');}catch(e){}
    applyTheme(saved==='dark'?'dark':'light');
    if(toggle) toggle.addEventListener('click',function(){applyTheme(body.classList.contains('light-mode')?'dark':'light');});

    var current=location.pathname.split('/').pop().toLowerCase() || 'dashboard.php';
    document.querySelectorAll('#side-menu > li').forEach(function(li){li.classList.remove('active');});
    document.querySelectorAll('#side-menu > li > a').forEach(function(a){a.classList.remove('active');});
    document.querySelectorAll('#side-menu > li > a').forEach(function(a){
        var href=(a.getAttribute('href')||'').split('?')[0].toLowerCase();
        if(href && href===current){a.parentElement.classList.add('active'); a.classList.add('active');}
    });
    document.querySelectorAll('#side-menu > li').forEach(function(li){
        var sub=li.querySelector('.nav-second-level');
        if(!sub)return;
        var matched=false;
        sub.querySelectorAll('a').forEach(function(a){if((a.getAttribute('href')||'').split('?')[0].toLowerCase()===current){matched=true; a.parentElement.classList.add('active');}});
        if(matched)li.classList.add('active open');
        var parent=li.querySelector(':scope > a');
        if(parent)parent.addEventListener('click',function(e){if((parent.getAttribute('href')||'#')==='#'){e.preventDefault();li.classList.toggle('open');}});
    });
})();
</script>