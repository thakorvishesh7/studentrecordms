<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management System | Campus Portal</title>
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --accent: #22d3ee;
            --dark: #0f172a;
            --muted: #64748b;
        }
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f8fafc; color: #1e293b; overflow-x: hidden; transition: background .25s ease, color .25s ease; }

        body.dark-mode { background: #111827; color: #e5e7eb; }
        body.dark-mode .site-nav { background: rgba(17,24,39,.94); box-shadow: 0 2px 20px rgba(0,0,0,.28); }
        body.dark-mode .site-nav .navbar-nav > li > a { color: #d1d5db; }
        body.dark-mode .site-nav .navbar-brand small { color: #9ca3af !important; }
        body.dark-mode .stats-strip,
        body.dark-mode .feature-card,
        body.dark-mode .notice-card { background: #1f2937; border-color: #374151; }
        body.dark-mode .section-title,
        body.dark-mode .feature-card h4,
        body.dark-mode .notice-card h5 { color: #f9fafb; }
        body.dark-mode .section-sub,
        body.dark-mode .feature-card p,
        body.dark-mode .notice-card p,
        body.dark-mode .home-caption { color: #aab4c3 !important; }
        body.dark-mode .section-tag { background: #312e81; color: #c7d2fe; }
        body.dark-mode .notice-section { background: linear-gradient(180deg, #111827 0%, #1e1b4b 100%); }
        body.dark-mode .feature-card h4 a { color: #f9fafb !important; }
        body.dark-mode .site-nav .navbar-toggle { border-color: #6b7280; }
        body.dark-mode .site-nav .icon-bar { background-color: #d1d5db; }
        .theme-toggle {
            border: 2px solid rgba(79,70,229,.35); background: linear-gradient(135deg,#eef2ff,#e0e7ff); color: #4f46e5;
            border-radius: 50%; width: 40px; height: 40px; padding: 0; margin: 5px 0 5px 12px;
            display: inline-flex; align-items: center; justify-content: center;
            box-shadow: 0 5px 16px rgba(79,70,229,.20); transition: all .3s ease;
        }
        .theme-toggle-li { margin-left: 12px !important; margin-right: 0 !important; }
        .site-nav .navbar-nav { padding-right: 0; }
        .theme-toggle:hover { color:#fff; background:linear-gradient(135deg,#4f46e5,#7c3aed); border-color:#4f46e5; transform:translateY(-2px) rotate(8deg); box-shadow:0 8px 22px rgba(79,70,229,.35); }
        .theme-toggle:hover, .theme-toggle:focus { color: var(--primary); border-color: var(--primary); outline: none; }
        body.dark-mode .theme-toggle { border-color:rgba(250,204,21,.45); background:linear-gradient(135deg,#374151,#1f2937); color:#facc15; box-shadow:0 5px 18px rgba(250,204,21,.15); }
        body.dark-mode .theme-toggle:hover { background:linear-gradient(135deg,#facc15,#f59e0b); color:#111827; border-color:#facc15; box-shadow:0 8px 24px rgba(250,204,21,.30); }

        /* ===== NAVBAR ===== */
        .site-nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            background: rgba(255,255,255,0.92); backdrop-filter: blur(12px);
            box-shadow: 0 2px 20px rgba(15,23,42,0.06);
        }
        .site-nav .navbar-brand {
            font-weight: 800; color: var(--primary); font-size: 20px;
            letter-spacing: -0.3px;
        }
        .site-nav .navbar-brand i { color: var(--accent); }
        .site-nav .navbar-nav > li > a {
            color: #334155; font-weight: 500; font-size: 14px;
            transition: color .2s;
        }
        .site-nav .navbar-nav > li > a:hover { color: var(--primary); }
        .btn-login {
            background: var(--primary); color: #fff !important; border-radius: 50px;
            padding: 8px 22px !important; font-weight: 600;
            box-shadow: 0 4px 14px rgba(79,70,229,0.35); transition: all .25s;
        }
        .btn-login:hover { background: var(--primary-dark); transform: translateY(-2px); }
        .btn-outline-login {
            border: 2px solid var(--primary); color: var(--primary) !important;
            border-radius: 50px; padding: 6px 20px !important; font-weight: 600;
            transition: all .25s;
        }
        .btn-outline-login:hover { background: var(--primary); color: #fff !important; }


        /* ===== NAV ITEM ANIMATION ===== */
        .site-nav .navbar-nav > li:not(:has(.btn-outline-login)) > a {
            position: relative;
            overflow: hidden;
            transition: color .25s ease, transform .25s ease;
        }

        .site-nav .navbar-nav > li:not(:has(.btn-outline-login)) > a::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 4px;
            width: 0;
            height: 2px;
            border-radius: 10px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transform: translateX(-50%);
            transition: width .3s ease;
        }

        .site-nav .navbar-nav > li:not(:has(.btn-outline-login)) > a:hover {
            transform: translateY(-2px);
        }

        .site-nav .navbar-nav > li:not(:has(.btn-outline-login)) > a:hover::after {
            width: 70%;
        }

        .site-nav .navbar-nav > li > .btn-outline-login {
            position: relative;
            transition: all .3s ease;
        }

        .site-nav .navbar-nav > li > .btn-outline-login:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 20px rgba(79,70,229,.20);
        }

        @keyframes navFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-1px); }
        }

        .site-nav .navbar-brand {
            transition: transform .3s ease;
        }

        .site-nav .navbar-brand:hover {
            transform: translateY(-2px);
        }

        @media (prefers-reduced-motion: reduce) {
            .site-nav .navbar-nav > li > a,
            .site-nav .navbar-nav > li > .btn-outline-login,
            .site-nav .navbar-brand {
                transition: none !important;
                animation: none !important;
                transform: none !important;
            }
        }


        /* ===== ACTIVE NAV ITEM HIGHLIGHT ===== */
        .site-nav .navbar-nav > li.active-nav > a {
            color: var(--primary) !important;
            font-weight: 700;
        }

        .site-nav .navbar-nav > li.active-nav > a::after {
            width: 70%;
        }

        .site-nav .navbar-nav > li.active-nav > a:hover {
            color: var(--primary-dark) !important;
        }

        /* ===== HERO ===== */
        .hero {
            padding: 150px 0 110px;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 45%, #4c1d95 100%);
            position: relative; overflow: hidden;
        }
        .hero::before, .hero::after {
            content: ''; position: absolute; border-radius: 50%;
            filter: blur(80px); opacity: .45;
        }
        .hero::before { width: 400px; height: 400px; background: #22d3ee; top: -120px; right: -80px; }
        .hero::after { width: 350px; height: 350px; background: #f43f5e; bottom: -140px; left: -60px; }
        .hero .container { position: relative; z-index: 2; }
        .hero h1 {
            color: #fff; font-weight: 800; font-size: 54px; line-height: 1.15;
            letter-spacing: -1px;
        }
        .hero h1 span { color: var(--accent); }
        .hero p.lead { color: #cbd5e1; font-size: 18px; margin: 24px 0 36px; }
        .hero-btn {
            border-radius: 50px; font-weight: 600; padding: 14px 34px;
            font-size: 15px; transition: all .25s; display: inline-block;
        }
        .hero-btn-primary { background: var(--accent); color: #0f172a !important; box-shadow: 0 8px 30px rgba(34,211,238,0.4); }
        .hero-btn-primary:hover { transform: translateY(-3px); background: #67e8f9; }
        .hero-btn-ghost { border: 2px solid rgba(255,255,255,0.35); color: #fff !important; margin-left: 14px; }
        .hero-btn-ghost:hover { border-color: #fff; background: rgba(255,255,255,0.08); }
        .hero-card {
            background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 20px; padding: 30px; backdrop-filter: blur(10px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.35);
        }
        .hero-card .big-icon { font-size: 42px; color: var(--accent); }
        .hero-card h4 { color: #fff; font-weight: 700; margin-top: 14px; }
        .hero-card p { color: #94a3b8; font-size: 13px; }

        /* ===== STATS ===== */
        .stats-strip {
            background: #fff; border-radius: 24px; margin-top: -60px; position: relative; z-index: 5;
            box-shadow: 0 20px 50px rgba(15,23,42,0.10);
            padding: 40px 20px;
        }
        .stat-item { text-align: center; }
        .stat-item .num { font-size: 40px; font-weight: 800; color: var(--primary); }
        .stat-item .lbl { color: var(--muted); font-weight: 500; font-size: 14px; }
        .stat-item .ic {
            width: 56px; height: 56px; border-radius: 16px; margin: 0 auto 14px;
            display: flex; align-items: center; justify-content: center; font-size: 24px;
        }

        /* ===== SECTIONS ===== */
        section { padding: 90px 0; }
        .section-tag {
            display: inline-block; background: #eef2ff; color: var(--primary);
            font-weight: 600; font-size: 13px; padding: 6px 18px; border-radius: 50px;
            letter-spacing: 1px; text-transform: uppercase;
        }
        .section-title { font-weight: 800; font-size: 38px; color: var(--dark); margin-top: 14px; }
        .section-sub { color: var(--muted); font-size: 16px; max-width: 620px; margin: 12px auto 0; }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .feature-card {
            text-decoration: none !important;
            color: inherit;
            background: #fff; border-radius: 20px; padding: 34px 28px;
            border: 1px solid #e2e8f0; transition: all .3s;
        }
        .feature-card:hover {
            text-decoration: none !important;
            color: inherit;
            transform: translateY(-8px); box-shadow: 0 24px 50px rgba(79,70,229,0.14);
            border-color: var(--primary);
        }
        .feature-card .fic {
            width: 60px; height: 60px; border-radius: 16px; font-size: 26px;
            display: flex; align-items: center; justify-content: center; margin-bottom: 20px;
        }
        .feature-card h4 { font-weight: 700; font-size: 18px; }
        .feature-card p { color: var(--muted); font-size: 14px; margin-top: 8px; }
        .feature-card:focus, .feature-card:active, .feature-card:visited { text-decoration: none !important; color: inherit; }

        /* ===== NOTICES ===== */
        .notice-section { background: linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%); }
        .notice-card {
            background: #fff; border-radius: 16px; padding: 22px; height: 100%;
            border-left: 5px solid var(--primary); box-shadow: 0 10px 30px rgba(15,23,42,0.06);
            transition: all .3s;
        }
        .notice-card:hover { transform: translateY(-5px); box-shadow: 0 18px 40px rgba(79,70,229,0.15); }
        .notice-card .badge-custom {
            font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 50px;
            text-transform: uppercase; letter-spacing: .5px;
        }
        .notice-card h5 { font-weight: 700; margin-top: 12px; }
        .notice-card p { color: var(--muted); font-size: 13px; }

        /* ===== CTA ===== */
        .cta {
            background: linear-gradient(120deg, var(--primary) 0%, #7c3aed 100%);
            border-radius: 28px; padding: 60px 40px; position: relative; overflow: hidden;
        }
        .cta::before {
            content: ''; position: absolute; width: 300px; height: 300px; border-radius: 50%;
            background: rgba(255,255,255,0.08); top: -120px; right: -80px;
        }
        .cta h2 { color: #fff; font-weight: 800; font-size: 34px; }
        .cta p { color: #e0e7ff; }

        /* ===== FOOTER ===== */
        .site-footer { background: var(--dark); color: #94a3b8; padding: 60px 0 24px; }
        .site-footer h5 { color: #fff; font-weight: 700; margin-bottom: 18px; }
        .site-footer a { color: #94a3b8; display: block; margin-bottom: 8px; text-decoration: none; }
        .site-footer a:hover { color: var(--accent); }
        .site-footer .social a {
            display: inline-flex; width: 40px; height: 40px; border-radius: 50%;
            background: rgba(255,255,255,0.08); align-items: center; justify-content: center;
            margin-right: 8px; font-size: 16px; transition: all .25s;
        }
        .site-footer .social a:hover { background: var(--primary); color: #fff; }

        @media (max-width: 991px) {
            .feature-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .feature-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 767px) {
            .hero { padding: 120px 0 90px; }
            .hero h1 { font-size: 36px; }
            .stats-strip { margin-top: -30px; }
            .stat-item { margin-bottom: 24px; }
        }

        /* ===== SHARED DARK MODE: ALL MAIN INTERFACE PAGES ===== */
        body.dark-mode {
            background:#111827 !important;
            color:#e5e7eb !important;
        }
        body.dark-mode .site-nav {
            background:rgba(17,24,39,.97) !important;
            border-color:#374151 !important;
            box-shadow:0 2px 20px rgba(0,0,0,.35) !important;
        }
        body.dark-mode .site-nav .navbar-brand,
        body.dark-mode .site-nav .navbar-nav > li > a {
            color:#e5e7eb !important;
        }
        body.dark-mode .site-nav .navbar-brand small { color:#9ca3af !important; }
        body.dark-mode .site-nav .navbar-nav > li.active-nav > a,
        body.dark-mode .site-nav .navbar-nav > li > a:hover {
            color:#a5b4fc !important;
        }
        body.dark-mode .site-nav .navbar-toggle { border-color:#6b7280 !important; }
        body.dark-mode .site-nav .icon-bar { background:#e5e7eb !important; }

        body.dark-mode .stats-strip,
        body.dark-mode .feature-card,
        body.dark-mode .notice-card {
            background:#1f2937 !important;
            border-color:#374151 !important;
            color:#e5e7eb !important;
        }
        body.dark-mode .section-title,
        body.dark-mode .feature-card h4,
        body.dark-mode .notice-card h5 {
            color:#f9fafb !important;
        }
        body.dark-mode .section-sub,
        body.dark-mode .feature-card p,
        body.dark-mode .notice-card p,
        body.dark-mode .home-caption,
        body.dark-mode .stat-item .lbl {
            color:#aab4c3 !important;
        }
        body.dark-mode .section-tag {
            background:#312e81 !important;
            color:#c7d2fe !important;
        }
        body.dark-mode .notice-section {
            background:linear-gradient(180deg,#111827 0%,#1e1b4b 100%) !important;
        }
        body.dark-mode .site-nav .btn-outline-login {
            border-color:#818cf8 !important;
            color:#c7d2fe !important;
        }
        body.dark-mode .site-nav .btn-outline-login:hover {
            background:#4f46e5 !important;
            color:#fff !important;
        }
        body.dark-mode .navbar-collapse {
            border-color:#374151 !important;
        }
        @media(max-width:767px){
            body.dark-mode .navbar-collapse {
                background:#111827 !important;
            }
        }
    </style>
</head>
<body class="<?php echo isset($pageClass) ? htmlentities($pageClass) : ''; ?>">

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$isHome = ($currentPage === 'index.php');
$isCampus = ($currentPage === 'campus.php');
$isFeatures = ($currentPage === 'features.php' || strpos($currentPage, 'feature-') === 0);
$isAbout = ($currentPage === 'about.php');
$isContact = ($currentPage === 'contact.php');
?>

<!-- NAVBAR -->

<nav class="navbar site-nav">
    <br>
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#siteNav">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php"><i class="fa fa-graduation-cap"></i> &nbsp;EduTrack <small style="font-weight:400;color:#64748b;">| Student Records</small></a>
        </div>
        <div class="collapse navbar-collapse" id="siteNav">
            <ul class="nav navbar-nav navbar-right" style="display:flex;align-items:center;">
                <li class="<?php echo $isHome ? 'active-nav' : ''; ?>"><a href="index.php"<?php echo $isHome ? ' aria-current="page"' : ''; ?>>Home</a></li>
                <li class="<?php echo $isCampus ? 'active-nav' : ''; ?>"><a href="campus.php"<?php echo $isCampus ? ' aria-current="page"' : ''; ?>>Campus</a></li>
                <li class="<?php echo $isFeatures ? 'active-nav' : ''; ?>"><a href="features.php"<?php echo $isFeatures ? ' aria-current="page"' : ''; ?>>Features</a></li>
                <!-- <li><a href="#notices">Notices</a></li> -->
                <li class="<?php echo $isAbout ? 'active-nav' : ''; ?>"><a href="about.php"<?php echo $isAbout ? ' aria-current="page"' : ''; ?>>About</a></li>
                <li class="<?php echo $isContact ? 'active-nav' : ''; ?>"><a href="contact.php"<?php echo $isContact ? ' aria-current="page"' : ''; ?>>Contact</a></li>
                <li style="margin:0 8px;"><a class="btn-outline-login" href="signup.php">Student Sign Up</a></li>
                <li style="margin:0 8px;"><a class="btn-outline-login" href="student/login.php">Student Login</a></li>
                <li class="theme-toggle-li"><button type="button" class="theme-toggle" id="themeToggle" aria-label="Switch to dark mode" title="Switch to dark mode"><i class="fa fa-moon-o" aria-hidden="true"></i></button></li>
                <!-- <li><a class="btn-login" href="login.php">Admin Login</a></li> -->
            </ul>
        </div>
    </div>
</nav>

<script>
(function () {
    var page = document.body;
    var toggle = document.getElementById('themeToggle');
    if (!toggle) return;

    var darkMode = localStorage.getItem('edutrack-theme') === 'dark';

    function updateTheme() {
        var icon = toggle.querySelector('i');
        page.classList.toggle('dark-mode', darkMode);
        if (icon) icon.className = darkMode ? 'fa fa-sun-o' : 'fa fa-moon-o';
        toggle.setAttribute('aria-label', darkMode ? 'Switch to light mode' : 'Switch to dark mode');
        toggle.setAttribute('title', darkMode ? 'Switch to light mode' : 'Switch to dark mode');
    }

    updateTheme();

    toggle.addEventListener('click', function () {
        darkMode = !darkMode;
        localStorage.setItem('edutrack-theme', darkMode ? 'dark' : 'light');
        updateTheme();
    });
}());
</script>