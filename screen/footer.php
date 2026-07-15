<style>
strong.brand {
    font-family: arial;
    font-size: 18px;
    color: #fff;
}

.smallLogo {
    text-align: right;
    line-height: 0.1;
    position: relative;
    left: 0px;
    top: -4px;
}

/* @media (max-width: 768px) {
    .smallLogo {
        text-align: center;
        padding-top: 10px;
        left: 9px;
    }
} */
</style>

<footer class="footer-top-area jarallax">
    <div class="footer-bg"><img src="img/footer/goldenleafresorts-frontdesk.jpg" alt="hotel Golden leaf resorts image">
    </div>
    <div class="container">
        <div class="footer-middle-area pt-60">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="single-widget">
                        <a href="index.php">
                            <img class="footer_imgs" src="https://goldenleafresorts.com/img/logo/logo.png"
                                alt=" hotel Golden leaf resorts logo">
                        </a>
                        <p><?php echo $HotelDesc; ?></p>
                        <ul class="social-icon">
                            <li>
                                <a target="_blank" href="https://www.facebook.com/TheGoldenLeafResort">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="https://www.instagram.com/thegoldenleafresortjsr/">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="https://maps.app.goo.gl/cMVXPr4XwiBTVcZs8">
                                    <i class="fab fa-google-plus-g"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-widget">
                        <h3>Information</h3>
                        <ul>
                            <li>
                                <a href="<?= SITE ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Home
                                </a>
                            </li>
                            <li>
                                <a href="<?= SITE . 'about' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    About
                                </a>
                            </li>
                            <li>
                                <a href="<?= SITE . 'room' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Rooms
                                </a>
                            </li>
                            <li>
                                <a href="<?= SITE . 'gallery' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Gallery
                                </a>
                            </li>
                            <li>
                                <a href="<?= SITE . 'wedding' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Wedding
                                </a>
                            </li>
                            <li>
                                <a href="<?= SITE . 'meeting' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Meeting-events
                                </a>
                            </li>
                            <li>
                                <a href="<?= SITE . 'event' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Events
                                </a>
                            </li>


                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-widget">
                        <h3>Information</h3>
                        <ul>
                            <li>
                                <a href="<?= SITE . 'theater' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Theater
                                </a>
                            </li>
                            <li>
                                <a href="<?= SITE . 'spa' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Spa
                                </a>
                            </li>
                            <li>
                                <a href="<?= SITE . 'blog' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Blog
                                </a>
                            </li>
                            <!---<li>
                                <a href="<?= SITE . 'career' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Career
                                </a>
                            </li>--->
                            <li>
                                <a href="<?= SITE . 'contact' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Contact
                                </a>
                            </li>

                            <li>
                                <a href="<?= SITE . 'policy' ?>">
                                    <i class="fas fa-angle-double-right"></i>
                                    Terms and Conditions
                                </a>
                            </li>


                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-widget">
                        <h3>Contact Info</h3>
                        <ul class="information">
                            <li class="address">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Address</span>
                                <?php echo $address . '' . $address2 .' '. $city .' '. $state .' '. $country .' '.$pincode;?>
                            </li>
                            <li class="address">
                                <i class="fas fa-phone-alt"></i>
                                <span>Phone</span>
                                <a href="tel:<?php echo $hotelPhoneNum; ?>">
                                    <?php echo '+91 '.$hotelPhoneNum; ?>
                                </a>
                                <a href="tel:<?php echo $waNum; ?>">
                                    <?php echo '+91 '.$waNum; ?>
                                </a>
                            </li>
                            <li class="address">
                                <i class="far fa-envelope-open"></i>
                                <span>Email</span>
                                <a href="mailto:<?php echo $hotelEmailId;?>"><?php echo $hotelEmailId;?></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom-area" style="position: relative;">
            <div class="row align-items-center">
                <!-- <div class="col-lg-6">
                    <div class="copy-right">
                        <p>© Copyright <a href="index.php">A Unit Of Vrajdham (The Golden Leaf Resort)</a>. All Rights
                            Reserved</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="designed">
                        <div style="color: #eee;font-weight: 600;"> Powered By <a class="Powerby"
                                href="https://retrodtech.com/" target="_blank">
                                <img style="width: 75px;" src="https://retrodtech.com/img/new_logo.png"
                                    alt="retrod_logo">
                            </a></div>
                    </div>

                </div> -->

                <div class="col-lg-2">
                    <div class="sitemap_sec">
                        <a href="sitemap.php">Sitemap</a>
                    </div>

                </div>
            </div>
        </div>
        <div class="">
            <div class="container">
                <div
                    style="display: flex;justify-content: space-between;padding: 2px 2px;color: #ffffff;font-size: 15px;position: relative;background-color: #000000;">
                    <div style="margin: 0px auto;">
                        © <?php echo date("Y"); ?> All Rights Reserved Powered by<a href="https://retrodtech.com/"
                            target="_blank" style="text-decoration: none;"><strong class="brand">
                                Retrod.</strong>
                            <div class="smallLogo">
                                <br>
                                <small style="font-size: 8px;color: #ffffff;font-family: arial;">Travel
                                    Tech</small>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="footer-shape">
        <img src="https://goldenleafresorts.com/img/footer/white-shape-bottom.png" alt="Image">
    </div>

</footer>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-V3E3NVW3W0"></script>

<script>
window.dataLayer = window.dataLayer || [];

function gtag() {
    dataLayer.push(arguments);
}
gtag('js', new Date());

gtag('config', 'G-V3E3NVW3W0');
</script>



<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API = Tawk_API || {},
    Tawk_LoadStart = new Date();
(function() {
    var s1 = document.createElement("script"),
        s0 = document.getElementsByTagName("script")[0];
    s1.async = true;
    s1.src = 'https://embed.tawk.to/65969bae8d261e1b5f4f5515/1hja50907';
    s1.charset = 'UTF-8';
    s1.setAttribute('crossorigin', '*');
    s0.parentNode.insertBefore(s1, s0);
})();
</script>
<!--End of Tawk.to Script-->