<?php require_once __DIR__ . '/auth.php'; ?>
 <div class="app">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="fa fa-graduation-cap"></i>
                <div>EduTrack<small>Student Portal</small></div>
            </div>

            <div class="sidebar-user">
                <div class="avatar"><?php echo isset($_SESSION['sname']) ? strtoupper(substr(trim($_SESSION['sname']), 0, 1)) : 'S'; ?></div>
                <div>
                    <div class="uname"><?php echo htmlentities(isset($_SESSION['sname']) ? ucwords(trim($_SESSION['sname'])) : 'Student'); ?></div>
                    <div class="uregno"><?php echo htmlentities(isset($_SESSION['sregno']) ? 'Reg: ' . $_SESSION['sregno'] : ''); ?></div>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li class="menu-label">Main Menu</li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                    <a href="dashboard.php"><i class="fa fa-th-large"></i> Dashboard</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'profile.php') ? 'active' : ''; ?>">
                    <a href="profile.php"><i class="fa fa-user"></i> My Profile</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'subjects.php') ? 'active' : ''; ?>">
                    <a href="subjects.php"><i class="fa fa-book"></i> My Subjects</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'timetable.php') ? 'active' : ''; ?>">
                    <a href="timetable.php"><i class="fa fa-calendar"></i> Time Table</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'attendance.php') ? 'active' : ''; ?>">
                    <a href="attendance.php"><i class="fa fa-check-square-o"></i> My Attendance</a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'notices.php') ? 'active' : ''; ?>">
                    <a href="notices.php"><i class="fa fa-bullhorn"></i> Notices &amp; Events</a>
                </li>
            </ul>

            <div class="sidebar-foot">
                <a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
            </div>
        </aside>

        <!-- MAIN -->
        <main class="app-main">
            <header class="topbar">
                <div style="display:flex;align-items:center;gap:14px; ">
                    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fa fa-bars"></i></button>
                    <h4 id="pageTitle">Student Dashboard</h4>
                </div>
                <div class="topbar-right">
                    <div class="chip"><span class="dot"></span> Logged in as <?php echo htmlentities(isset($_SESSION['sname']) ? ucwords(trim($_SESSION['sname'])) : 'Student'); ?></div>
                    <button class="btn-theme" id="theme-toggle" title="Toggle dark mode"><i class="fa fa-moon-o"></i></button>
                    <a href="logout.php" class="btn-logout" title="Logout"><i class="fa fa-sign-out"></i> <span>Logout</span></a>
                </div>
            </header>