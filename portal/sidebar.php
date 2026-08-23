<?php require_once __DIR__ . '/auth.php'; ?>
    <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="fa fa-graduation-cap"></i>
                <div>EduTrack<small>Student Portal</small></div>
            </div>

            <div class="sidebar-user">
                <div class="avatar"><?php echo isset($_SESSION['pname']) ? strtoupper(substr(trim($_SESSION['pname']), 0, 1)) : 'S'; ?></div>
                <div>
                    <div class="uname"><?php echo htmlentities(isset($_SESSION['pname']) ? ucwords(trim($_SESSION['pname'])) : 'Student'); ?></div>
                    <div class="uregno"><?php echo htmlentities($_SESSION['pemail'] ?? ''); ?></div>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li class="menu-label">Main Menu</li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                    <a href="dashboard.php"><i class="fa fa-th-large"></i> Dashboard</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'timetable.php') ? 'active' : ''; ?>">
                    <a href="timetable.php"><i class="fa fa-calendar"></i> Time Table</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'staff.php') ? 'active' : ''; ?>">
                    <a href="staff.php"><i class="fa fa-users"></i> Teachers &amp; Staff</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'gallery.php') ? 'active' : ''; ?>">
                    <a href="gallery.php"><i class="fa fa-picture-o"></i> Campus Gallery</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'activities.php') ? 'active' : ''; ?>">
                    <a href="activities.php"><i class="fa fa-flag"></i> Activities</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'fees.php') ? 'active' : ''; ?>">
                    <a href="fees.php"><i class="fa fa-money"></i> Fees Schedule</a>
                </li>
            </ul>

            <div class="sidebar-foot">
                <a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
            </div>
        </aside>

        <!-- MAIN -->
        <main class="app-main">
            <header class="topbar">
                <div style="display:flex;align-items:center;gap:14px;">
                    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fa fa-bars"></i></button>
                    <h4 id="pageTitle">Student Portal</h4>
                </div>
                <div class="topbar-right">
                    <div class="chip"><span class="dot"></span> Logged in as <?php echo htmlentities(isset($_SESSION['pname']) ? ucwords(trim($_SESSION['pname'])) : 'Student'); ?></div>
                    <button class="btn-theme" id="theme-toggle" title="Toggle dark mode"><i class="fa fa-moon-o"></i></button>
                    <a href="logout.php" class="btn-logout" title="Logout"><i class="fa fa-sign-out"></i> <span>Logout</span></a>
                </div>
            </header>