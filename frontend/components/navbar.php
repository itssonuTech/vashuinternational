<?php
/**
 * Global Navbar Component - Vashu International Hotel
 */
if (!isset($hotelEmailId)) {
    if (file_exists(__DIR__ . '/../fun.php')) {
        include_once __DIR__ . '/../fun.php';
    } elseif (file_exists(__DIR__ . '/../../fun.php')) {
        include_once __DIR__ . '/../../fun.php';
    }
}
?>
<header class="header-area header-three">
    <div class="header-top second-header d-none d-md-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-9 col-md-9 d-none d-lg-block">
                    <div class="header-cta">
                        <ul class="contactSec">
                            <li>
                                <a href="mailto:<?= htmlspecialchars($hotelEmailId) ?>">
                                    <i class="far fa-envelope-open"></i>
                                    <strong><?= htmlspecialchars($hotelEmailId) ?></strong>
                                </a>
                            </li>
                            <li>
                                <a href="tel:<?= htmlspecialchars($hotelPhoneNum) ?>">
                                    <i class="fa-solid fa-mobile-screen"></i>
                                    <strong>+91 <?= htmlspecialchars($hotelPhoneNum) ?></strong>
                                </a>
                            </li>
                            <li class="d-none d-xl-inline-block">
                                <span style="color: #bbb; font-size: 13px;">
                                    <i class="fas fa-map-marker-alt" style="color: var(--accent-gold);"></i>
                                    Nawada, Bihar, India 805110
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-3 d-none d-lg-block text-right">
                    <div class="header-social">
                        <span class="socialIcon">
                            <a target="_blank" href="https://www.facebook.com/" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a target="_blank" href="https://www.instagram.com/" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a target="_blank" href="https://wa.me/919973886801" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="header-sticky" class="menu-area">
        <div class="container-fluid px-lg-5 px-3">
            <div class="second-menu vashu-navbar-flex">
                <!-- Brand Logo & Hotel Name (Pinned Left) -->
                <div class="vashu-nav-col-left">
                    <div class="logo">
                        <a href="<?= SITE ?>" class="vashu-logo-container" title="Vashu International Hotel" style="display: inline-flex !important; align-items: center !important; gap: 14px !important; text-decoration: none !important;">
                            <img src="<?= SITE ?>assets/images/logo/vashu-logo.png" alt="Vashu International Hotel" class="vashu-logo-img">
                            <div class="vashu-brand-text" style="display: flex !important; flex-direction: column !important; align-items: center !important; justify-content: center !important; text-align: center !important; line-height: 1.15 !important;">
                                <span class="brand-title" style="display: block !important; text-align: center !important; font-family: var(--font-heading) !important; font-size: 19px !important; font-weight: 700 !important; color: #FFFFFF !important; letter-spacing: 1.2px !important; white-space: nowrap !important;">VASHU INTERNATIONAL</span>
                                <span class="brand-subtitle" style="display: block !important; text-align: center !important; width: 100% !important; font-family: var(--font-body) !important; font-size: 11px !important; font-weight: 600 !important; color: var(--accent-gold) !important; letter-spacing: 3px !important; text-transform: uppercase !important; margin-top: 2px !important;">HOTEL</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Right-Aligned Nav Items: Menu Links + BOOK NOW Button (Grouped Together) -->
                <div class="vashu-nav-right-group d-flex align-items-center">
                    <!-- Navigation Links -->
                    <div class="main-menu d-none d-lg-block">
                        <nav id="mobile-menu">
                            <ul class="d-flex align-items-center mb-0">
                                <li class="has-sub"><a class="homeactive" href="<?= SITE ?>">Home</a></li>
                                <li class="has-sub"><a class="aboutactive" href="<?= SITE . 'about' ?>">About</a></li>
                                <li class="has-sub"><a class="roomactive" href="<?= SITE . 'room' ?>">Rooms</a></li>
                                <li class="has-sub"><a class="galleryactive" href="<?= SITE . 'gallery' ?>">Gallery</a></li>
                                <li class="has-sub"><a class="contactactive" href="<?= SITE . 'contact' ?>">Contact</a></li>
                            </ul>
                        </nav>
                    </div>

                    <!-- High-Contrast BOOK NOW Button -->
                    <div class="vashu-nav-cta-wrap">
                        <a href="#booking" class="btn-book-now vashu-navbar-cta" data-toggle="modal" data-target="#bookingModal" role="button">
                            <i class="far fa-calendar-check"></i>
                            <span>BOOK NOW</span>
                        </a>
                    </div>
                </div>

                <!-- Mobile Menu Container -->
                <div class="col-12 d-lg-none">
                    <div class="mobile-menu"></div>
                </div>
            </div>
        </div>
    </div>
</header>
