<?php
require_once __DIR__ . '/includes/root-auth.php';
session_start();
// error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['aid']) == 0) {
    header('location:logout.php');
    exit;
}

/*
 * Gallery upload folder
 * Use an absolute filesystem path for move_uploaded_file().
 * The browser/database path remains relative to the project.
 */
$galleryDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'gallery';
$galleryWebPath = 'uploads/gallery/';

// Create the folder automatically if it does not exist.
if (!is_dir($galleryDir)) {
    if (!mkdir($galleryDir, 0777, true) && !is_dir($galleryDir)) {
        die('Unable to create gallery upload folder: ' . htmlentities($galleryDir));
    }
}

// Create the gallery table only if it doesn't already exist.
mysqli_query($con, "CREATE TABLE IF NOT EXISTS gallery (
    id INT(11) NOT NULL AUTO_INCREMENT,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8");

if (isset($_POST['submit'])) {

    $caption = isset($_POST['caption'])
        ? mysqli_real_escape_string($con, trim($_POST['caption']))
        : '';

    $uploadOk = false;
    $dbPath = '';

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {

        $fileTmp = $_FILES['photo']['tmp_name'];
        $originalName = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');

        if (in_array($ext, $allowed, true) && is_uploaded_file($fileTmp)) {

            // Optional MIME check for safer uploads.
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $finfo ? finfo_file($finfo, $fileTmp) : '';
            if ($finfo) {
                finfo_close($finfo);
            }

            $allowedMime = array(
                'image/jpeg',
                'image/png',
                'image/gif',
                'image/webp'
            );

            if (in_array($mime, $allowedMime, true)) {

                $newName = 'gallery_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;

                // IMPORTANT: filesystem path, not browser-relative path.
                $target = $galleryDir . DIRECTORY_SEPARATOR . $newName;

                // Path saved in DB/browser.
                $dbPath = $galleryWebPath . $newName;

                if (move_uploaded_file($fileTmp, $target)) {
                    $uploadOk = true;
                }
            }
        }
    }

    if ($uploadOk) {

        $dbPathEsc = mysqli_real_escape_string($con, $dbPath);

        $query = mysqli_query(
            $con,
            "INSERT INTO gallery (image_path, caption)
             VALUES ('$dbPathEsc', '$caption')"
        );

        if ($query) {
            echo '<script>alert("Photo added to gallery");</script>';
        } else {
            // Remove uploaded file if DB insert fails.
            $uploadedFile = $galleryDir . DIRECTORY_SEPARATOR . basename($dbPath);
            if (file_exists($uploadedFile)) {
                @unlink($uploadedFile);
            }

            echo '<script>alert("Something went wrong while saving the record");</script>';
        }

    } else {
        echo '<script>alert("Please upload a valid image (jpg, jpeg, png, gif, webp)");</script>';
    }

    echo "<script>window.location.href='manage-gallery.php';</script>";
    exit;
}

if (isset($_GET['del'])) {

    $gid = intval($_GET['del']);

    $r = mysqli_query(
        $con,
        "SELECT image_path FROM gallery WHERE id='$gid'"
    );

    if ($row = mysqli_fetch_assoc($r)) {

        if (!empty($row['image_path'])) {
            // Convert the DB/browser path to the actual filesystem path.
            $relativePath = str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $row['image_path']);
            $relativePath = ltrim($relativePath, '/\\');

            $filePath = __DIR__ . DIRECTORY_SEPARATOR . $relativePath;

            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }
    }

    mysqli_query($con, "DELETE FROM gallery WHERE id='$gid'");

    echo '<script>alert("Photo removed");</script>';
    echo "<script>window.location.href='manage-gallery.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Manage Campus Gallery</title>

    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="dist/css/dark-mode.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="dist/css/admin-style.css" rel="stylesheet">
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<style id="global-dark-mode-style">
html.dark-mode, html.dark-mode body { background:#111827 !important; color:#e5e7eb !important; }
html.dark-mode body, html.dark-mode .container, html.dark-mode .container-fluid, html.dark-mode main, html.dark-mode section, html.dark-mode .content-wrapper { color:#e5e7eb !important; }
html.dark-mode .navbar, html.dark-mode .navbar-default, html.dark-mode .site-nav, html.dark-mode .topbar { background:#111827 !important; border-color:#374151 !important; }
html.dark-mode .navbar a, html.dark-mode .navbar-brand, html.dark-mode .navbar-default .navbar-nav>li>a { color:#e5e7eb !important; }
html.dark-mode .sidebar, html.dark-mode .sidebar-nav, html.dark-mode .leftbar, html.dark-mode #side-menu { background:#0f172a !important; color:#e5e7eb !important; }
html.dark-mode .sidebar a, html.dark-mode .sidebar li a, html.dark-mode #side-menu>li>a { color:#e5e7eb !important; }
html.dark-mode .sidebar a:hover, html.dark-mode .sidebar .active>a, html.dark-mode #side-menu>li>a:hover { background:#1f2937 !important; color:#fff !important; }
html.dark-mode .panel, html.dark-mode .panel-default, html.dark-mode .panel-body, html.dark-mode .well, html.dark-mode .thumbnail, html.dark-mode .card, html.dark-mode .modal-content, html.dark-mode .dropdown-menu { background:#1f2937 !important; color:#e5e7eb !important; border-color:#374151 !important; }
html.dark-mode .panel-heading, html.dark-mode .panel-footer { background:#273449 !important; color:#f9fafb !important; border-color:#374151 !important; }
html.dark-mode .table, html.dark-mode table, html.dark-mode .table>thead>tr>th, html.dark-mode .table>tbody>tr>td, html.dark-mode .table>tfoot>tr>td, html.dark-mode .table>thead>tr>th { color:#e5e7eb !important; border-color:#374151 !important; }
html.dark-mode .table>tbody>tr:nth-child(odd)>td, html.dark-mode .table-striped>tbody>tr:nth-child(odd)>td { background:#182235 !important; }
html.dark-mode .table>tbody>tr:nth-child(even)>td { background:#1f2937 !important; }
html.dark-mode .form-control, html.dark-mode input, html.dark-mode select, html.dark-mode textarea, html.dark-mode .input-group-addon { background:#111827 !important; color:#f3f4f6 !important; border-color:#4b5563 !important; }
html.dark-mode input::placeholder, html.dark-mode textarea::placeholder { color:#9ca3af !important; }
html.dark-mode label, html.dark-mode .control-label, html.dark-mode .help-block, html.dark-mode small, html.dark-mode .text-muted { color:#cbd5e1 !important; }
html.dark-mode .breadcrumb { background:#1f2937 !important; color:#e5e7eb !important; }
html.dark-mode .breadcrumb a { color:#93c5fd !important; }
html.dark-mode a { color:#93c5fd; }
html.dark-mode .btn-default { background:#374151 !important; border-color:#4b5563 !important; color:#f3f4f6 !important; }
html.dark-mode .modal-header, html.dark-mode .modal-footer { border-color:#374151 !important; }
html.dark-mode .list-group-item { background:#1f2937 !important; color:#e5e7eb !important; border-color:#374151 !important; }
html.dark-mode .jumbotron { background:#1f2937 !important; color:#e5e7eb !important; }
html.dark-mode .footer, html.dark-mode footer { background:#0b1220 !important; color:#cbd5e1 !important; }
html.dark-mode .alert { filter:brightness(.82); }
html.dark-mode .bg-white, html.dark-mode [style*="background:#fff"], html.dark-mode [style*="background: #fff"], html.dark-mode [style*="background:white"], html.dark-mode [style*="background: white"] { background:#1f2937 !important; color:#e5e7eb !important; }
#globalThemeToggle { position:fixed; right:18px; bottom:18px; z-index:2147483647; width:44px; height:44px; border-radius:50%; border:1px solid #4b5563; background:#1f2937; color:#facc15; box-shadow:0 8px 24px rgba(0,0,0,.3); cursor:pointer; font-size:18px; }
#globalThemeToggle:hover { transform:translateY(-2px); }
</style>
</head>

<body>
<div id="wrapper">

    <?php include('leftbar.php'); ?>

    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12">
                <h4 class="page-header">
                    <?php echo strtoupper("welcome " . htmlentities($_SESSION['login'])); ?>
                </h4>
            </div>
        </div>

        <!-- Add Photo -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">

                    <div class="panel-heading">
                        <i class="fa fa-picture-o"></i> Add Campus Photo
                    </div>

                    <div class="panel-body">

                        <form method="post" enctype="multipart/form-data">

                            <div class="form-group">
                                <div class="col-lg-2">
                                    <label>
                                        Photo <span style="font-size:11px;color:red">*</span>
                                    </label>
                                </div>

                                <div class="col-lg-6">
                                    <input
                                        type="file"
                                        name="photo"
                                        accept=".jpg,.jpeg,.png,.gif,.webp,image/*"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="clearfix"></div>
                            <br>

                            <div class="form-group">
                                <div class="col-lg-2">
                                    <label>Caption</label>
                                </div>

                                <div class="col-lg-6">
                                    <input
                                        class="form-control"
                                        type="text"
                                        name="caption"
                                        placeholder="e.g. Main Building"
                                        maxlength="255"
                                    >
                                </div>
                            </div>

                            <div class="clearfix"></div>
                            <br>

                            <div class="form-group">
                                <div class="col-lg-2"></div>

                                <div class="col-lg-6">
                                    <input
                                        type="submit"
                                        class="btn btn-primary"
                                        name="submit"
                                        value="Upload Photo"
                                    >
                                </div>
                            </div>

                            <div class="clearfix"></div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

        <!-- Gallery -->
        <div class="row">
            <div class="col-lg-12">

                <div class="panel panel-default">

                    <div class="panel-heading">
                        <i class="fa fa-image"></i> Campus Gallery
                    </div>

                    <div class="panel-body">

                        <div class="row">

                            <?php
                            $query = mysqli_query(
                                $con,
                                "SELECT * FROM gallery ORDER BY created_at DESC"
                            );

                            if ($query && mysqli_num_rows($query) > 0) {

                                while ($res = mysqli_fetch_assoc($query)) {
                            ?>

                                <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom:20px;">

                                    <div class="panel panel-default" style="overflow:hidden;">

                                        <a href="<?php echo htmlentities($res['image_path']); ?>" target="_blank" rel="noopener noreferrer" title="Open full image">
                                            <img
                                                src="<?php echo htmlentities($res['image_path']); ?>"
                                                alt="<?php echo htmlentities($res['caption'] ?: 'Campus Photo'); ?>"
                                                style="width:100%;height:150px;object-fit:cover;cursor:pointer;"
                                            >
                                        </a>

                                        <div style="padding:10px;">

                                            <?php if (!empty($res['caption'])) { ?>
                                                <div style="font-size:13px;margin-bottom:8px;">
                                                    <?php echo htmlentities($res['caption']); ?>
                                                </div>
                                            <?php } ?>

                                            <a
                                                href="manage-gallery.php?del=<?php echo intval($res['id']); ?>"
                                                class="btn btn-danger btn-xs"
                                                onclick="return confirm('Remove this photo?')"
                                            >
                                                <i class="fa fa-trash"></i> Delete
                                            </a>

                                        </div>

                                    </div>

                                </div>

                            <?php
                                }

                            } else {
                            ?>

                                <div class="col-lg-12">
                                    <div class="alert alert-info">
                                        <i class="fa fa-info-circle"></i>
                                        No campus photos uploaded yet.
                                    </div>
                                </div>

                            <?php } ?>

                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="bower_components/metisMenu/dist/metisMenu.min.js"></script>
<script src="dist/js/sb-admin-2.js"></script>

<!-- <script id="global-dark-mode-script">(function(){
var key='edutrack-theme', stored=localStorage.getItem(key), dark=stored ? stored==='dark' : true;
function apply(){document.documentElement.classList.toggle('dark-mode',dark); document.body && document.body.classList.toggle('dark-mode',dark); var b=document.getElementById('globalThemeToggle'); if(b){b.innerHTML=dark?'☀':'☾';b.title=dark?'Switch to light mode':'Switch to dark mode';}}
function init(){var b=document.createElement('button');b.id='globalThemeToggle';b.type='button';b.setAttribute('aria-label','Toggle dark mode');b.onclick=function(){dark=!dark;localStorage.setItem(key,dark?'dark':'light');apply();};document.body.appendChild(b);apply();}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();</script> -->
</body>
</html>
