<?php
include('includes/dbconnection.php');
$galleryQuery = null;
$galleryCheck = mysqli_query($con, "SHOW TABLES LIKE 'gallery'");
if ($galleryCheck && mysqli_num_rows($galleryCheck) > 0) {
    $galleryQuery = mysqli_query($con, "SELECT * FROM gallery ORDER BY created_at DESC LIMIT 8");
}
?>
<?php include __DIR__ . '/includes/site-header.php'; ?>
<style>
.campus-lightbox {
    display: none;
    position: fixed;
    z-index: 99999;
    inset: 0;
    background: rgba(0,0,0,0.92);
    align-items: center;
    justify-content: center;
    padding: 55px 10px 15px;
}
.campus-lightbox.is-open {
    display: flex;
}
.campus-lightbox-content {
    max-width: 1500px;
    width: 98%;
    text-align: center;
}
.campus-lightbox img {
    max-width: 100%;
    max-height: 90vh;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 10px;
    display: block;
    margin: 0 auto;
    box-shadow: 0 15px 50px rgba(0,0,0,0.35);
}
.campus-lightbox-caption {
    color: #fff;
    margin-top: 12px;
    font-size: 15px;
}
.campus-lightbox-back {
    position: absolute;
    top: 22px;
    left: 24px;
    border: 0;
    border-radius: 10px;
    padding: 10px 18px;
    background: #fff;
    color: #0f172a;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 5px 18px rgba(0,0,0,0.25);
}
.campus-lightbox-back:hover {
    transform: translateY(-1px);
}
.campus-lightbox-close {
    position: absolute;
    top: 22px;
    right: 24px;
    color: #fff;
    font-size: 30px;
    line-height: 1;
    cursor: pointer;
}
html, body {
    margin: 0;
    padding: 0;
    min-height: 100%;
}
body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
body > div[style*="padding-top:80px"] {
    flex: 0 0 auto;
}
body > footer {
    margin-top: auto;
}
</style>

<div style="padding-top:80px;">
<!-- CAMPUS GALLERY -->
<section id="gallery" style="padding-top:60px;">
    <div class="container">
        <div class="text-center">
            <span class="section-tag">Our Campus</span>
            <h2 class="section-title">A Look Around Campus</h2>
            <p class="section-sub">Take a glimpse of our buildings, facilities and student life.</p>
            <a href="javascript:history.back()" class="hero-btn hero-btn-ghost" style="margin-top:18px;">
                <i class="fa fa-arrow-left"></i> &nbsp;Back
            </a>
        </div>
        <br><br>
        <div class="row">
            <?php if ($galleryQuery && mysqli_num_rows($galleryQuery) > 0) {
                while ($g = mysqli_fetch_array($galleryQuery)) { ?>
                <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom:24px;">
                    <div style="border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,0.08);">
                        <a href="#" class="campus-image-link"
                           data-image="<?php echo htmlentities($g['image_path']); ?>"
                           data-caption="<?php echo htmlentities($g['caption'] ?: 'Campus Photo'); ?>"
                           title="Open full image">
                            <img src="<?php echo htmlentities($g['image_path']); ?>" alt="<?php echo htmlentities($g['caption'] ?: 'Campus Photo'); ?>" style="width:100%;height:180px;object-fit:cover;display:block;cursor:pointer;">
                        </a>
                    </div>
                    <?php if (!empty($g['caption'])) { ?>
                        <p style="text-align:center;font-size:13px;color:#64748b;margin-top:8px;"><?php echo htmlentities($g['caption']); ?></p>
                    <?php } ?>
                </div>
            <?php } } else { ?>
                <div class="col-md-12 text-center" style="color:#64748b;">Campus photos will appear here once the administration uploads them.</div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- CAMPUS IMAGE LIGHTBOX -->
<div id="campusLightbox" class="campus-lightbox" aria-hidden="true">
    <button type="button" id="campusLightboxBack" class="campus-lightbox-back">
        <i class="fa fa-arrow-left"></i> &nbsp;Back
    </button>
    <button type="button" id="campusLightboxClose" class="campus-lightbox-close" aria-label="Close">
        &times;
    </button>
    <div class="campus-lightbox-content">
        <img id="campusLightboxImage" src="" alt="Campus Photo">
        <div id="campusLightboxCaption" class="campus-lightbox-caption"></div>
    </div>
</div>

<script>
(function () {
    var lightbox = document.getElementById('campusLightbox');
    var image = document.getElementById('campusLightboxImage');
    var caption = document.getElementById('campusLightboxCaption');
    var back = document.getElementById('campusLightboxBack');
    var close = document.getElementById('campusLightboxClose');

    document.querySelectorAll('.campus-image-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            image.src = link.getAttribute('data-image');
            image.alt = link.getAttribute('data-caption') || 'Campus Photo';
            caption.textContent = link.getAttribute('data-caption') || '';
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        });
    });

    function closeLightbox() {
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        image.src = '';
        document.body.style.overflow = '';
    }

    back.addEventListener('click', closeLightbox);
    close.addEventListener('click', closeLightbox);

    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
            closeLightbox();
        }
    });
})();
</script>

</div>
<?php include __DIR__ . '/includes/site-footer.php'; ?>