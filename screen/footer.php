<?php
/**
 * Global Footer Component - Vashu International Hotel
 */
if (!isset($HotelDesc)) {
    if (file_exists(__DIR__ . '/../fun.php')) {
        include_once __DIR__ . '/../fun.php';
    } elseif (file_exists(__DIR__ . '/../../fun.php')) {
        include_once __DIR__ . '/../../fun.php';
    }
}
?>
<footer class="footer-top-area">
    <div class="container">
        <div class="footer-middle-area pt-60 pb-30">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="single-widget">
                        <a href="<?= SITE ?>" class="vashu-footer-logo-container" title="Vashu International Hotel" style="display: inline-flex !important; align-items: center !important; gap: 14px !important; text-decoration: none !important; margin-bottom: 18px !important;">
                            <img src="<?= SITE ?>assets/images/logo/vashu-logo.png" alt="Vashu International Hotel" class="vashu-footer-logo-img" style="width: 54px; height: 54px; object-fit: contain;">
                            <div class="vashu-footer-brand-text" style="display: flex !important; flex-direction: column !important; justify-content: center !important; line-height: 1.15 !important;">
                                <span style="font-family: var(--font-heading, 'Playfair Display', Georgia, serif) !important; font-size: 19px !important; font-weight: 700 !important; color: #FFFFFF !important; letter-spacing: 1.2px !important; white-space: nowrap !important;">VASHU INTERNATIONAL</span>
                                <span style="font-family: var(--font-body, 'Poppins', sans-serif) !important; font-size: 11px !important; font-weight: 600 !important; color: #E5B94C !important; letter-spacing: 3px !important; text-transform: uppercase !important; margin-top: 2px !important;">HOTEL</span>
                            </div>
                        </a>
                        <p style="font-size: 14px; line-height: 1.7; color: #bbb;"><?= htmlspecialchars($HotelDesc ?? 'Experience unparalleled luxury, modern comfort, and timeless Bihar hospitality at Vashu International Hotel in Nawada.') ?></p>
                        <ul class="social-icon mt-3">
                            <li><a target="_blank" href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a target="_blank" href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a></li>
                            <li><a target="_blank" href="https://wa.me/919973886801"><i class="fab fa-whatsapp"></i></a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="single-widget">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="<?= SITE ?>"><i class="fas fa-angle-right"></i> Home</a></li>
                            <li><a href="<?= SITE . 'about' ?>"><i class="fas fa-angle-right"></i> About Us</a></li>
                            <li><a href="<?= SITE . 'room' ?>"><i class="fas fa-angle-right"></i> Rooms & Suites</a></li>
                            <li><a href="<?= SITE . 'gallery' ?>"><i class="fas fa-angle-right"></i> Gallery</a></li>
                            <li><a href="<?= SITE . 'contact' ?>"><i class="fas fa-angle-right"></i> Contact Us</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="single-widget">
                        <h3>Our Accommodations</h3>
                        <ul>
                            <li><a href="<?= SITE . 'room' ?>"><i class="fas fa-bed"></i> Deluxe Room</a></li>
                            <li><a href="<?= SITE . 'room' ?>"><i class="fas fa-bed"></i> Premium Room</a></li>
                            <li><a href="<?= SITE . 'room' ?>"><i class="fas fa-bed"></i> Suite Deluxe</a></li>
                            <li><a href="#booking" class="btn-book-now vashu-footer-book-btn mt-2" data-toggle="modal" data-target="#bookingModal">Book a Room</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="single-widget">
                        <h3>Contact Info</h3>
                        <ul style="color: #bbb; font-size: 14px;">
                            <li class="mb-2">
                                <i class="fas fa-map-marker-alt" style="color: var(--accent-gold); margin-right: 8px;"></i>
                                Nawada, Bihar, India 805110
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-phone" style="color: var(--accent-gold); margin-right: 8px;"></i>
                                <a href="tel:9973886801">+91 9973886801</a>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-envelope" style="color: var(--accent-gold); margin-right: 8px;"></i>
                                <a href="mailto:Vashuinternational97@gmail.com">Vashuinternational97@gmail.com</a>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-shield-alt" style="color: var(--accent-gold); margin-right: 8px;"></i>
                                <a href="<?= SITE ?>admin" style="color: var(--accent-gold);">Admin Portal</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Luxury Centered Signature Layout (Zero Overlap with Floating Buttons) -->
    <div class="vashu-footer-signature-bar">
        <div class="container text-center">
            <p class="vashu-signature-copyright">
                &copy; <?= date('Y') ?> <strong>Vashu International Hotel</strong>, Nawada, Bihar. All Rights Reserved.
            </p>
            <div class="vashu-signature-badge-wrap">
                <a href="https://wa.me/919973886801?text=Hello%20Yadav%20Sonu,%20I%20saw%20your%20work%20on%20Vashu%20International%20Hotel%20website%20and%20would%20like%20to%20discuss%20a%20website%20project!" target="_blank" rel="noopener noreferrer" class="vashu-dev-signature-pill" title="Contact Developer Yadav Sonu">
                    <i class="fas fa-crown vashu-pill-crown-icon"></i>
                    <span class="vashu-pill-credit-label">Designed &amp; Developed by</span>
                    <strong class="vashu-pill-dev-name">Yadav Sonu</strong>
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Quick-Action Controls: WhatsApp (Bottom-Left) & Book Now (Bottom-Right) -->
<div class="vashu-floating-whatsapp" id="vashuFloatingWhatsapp">
    <div class="vashu-whatsapp-bubble" id="vashuWhatsappBubble">
        <button type="button" class="vashu-whatsapp-bubble-close" id="vashuWhatsappClose" aria-label="Dismiss message">&times;</button>
        <a href="https://wa.me/919973886801?text=Hello%20Vashu%20International%20Hotel,%20I%20would%20like%20to%20enquire%20about%20room%20booking%20and%20events." target="_blank" rel="noopener noreferrer" class="vashu-whatsapp-bubble-link">
            <span>Welcome to Vashu International Hotel! Share your room or event enquiry with us.</span>
        </a>
    </div>
    <a href="https://wa.me/919973886801?text=Hello%20Vashu%20International%20Hotel,%20I%20would%20like%20to%20enquire%20about%20room%20booking%20and%20events." target="_blank" rel="noopener noreferrer" class="vashu-whatsapp-icon-btn" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
        <span class="vashu-whatsapp-badge">1</span>
    </a>
</div>

<div class="vashu-floating-booking">
    <a href="#booking" class="vashu-floating-book-btn btn-book-now" data-toggle="modal" data-target="#bookingModal" aria-label="Book Your Stay Now" title="Book Your Stay Now">
        <i class="far fa-calendar-check mr-2"></i>
        <span>Book Now</span>
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var closeBtn = document.getElementById('vashuWhatsappClose');
    var bubble = document.getElementById('vashuWhatsappBubble');
    if (closeBtn && bubble) {
        if (sessionStorage.getItem('vashu_wa_bubble_closed') === 'true') {
            bubble.classList.add('dismissed');
        }
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            bubble.classList.add('dismissed');
            sessionStorage.setItem('vashu_wa_bubble_closed', 'true');
        });
    }
});
</script>

<?php include_once __DIR__ . '/booking-modal.php'; ?>
<script src="<?= SITE ?>assets/js/custom-main.js"></script>
