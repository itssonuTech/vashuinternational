<?php
/**
 * Luxury Room Showcase Component - Vashu International Hotel
 * Displays 6 distinct room types in a clean 3-column grid (2 rows of 3).
 */
$roomsList = class_exists('\\Gl\\Site\\ContentFacade') ? \Gl\Site\ContentFacade::visibleRooms() : [];
?>
<section id="services" class="services-area vashu-rooms-showcase-section pt-60 pb-60" style="position: relative; z-index: 1;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12">
                <div class="section-title center-align mb-50 text-center">
                    <span class="facilities-subtitle" style="display: inline-block; font-size: 13px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase; color: #E5B94C; margin-bottom: 12px;">LUXURY ACCOMMODATION</span>
                    <h2 class="facilities-title" style="font-family: var(--font-heading, 'Playfair Display', Georgia, serif); font-size: 38px; font-weight: 700; color: #FFFFFF; line-height: 1.25; margin-bottom: 16px;">
                        Our Luxury Rooms & Suites
                    </h2>
                    <p class="facilities-desc" style="font-size: 15px; line-height: 1.7; color: #D4D4D4; max-width: 680px; margin: 0 auto;">
                        Experience unmatched comfort and royal Bihar hospitality. Each room and suite at Vashu International Hotel is thoughtfully curated with premium furnishings, high-speed Wi-Fi, and 24/7 dedicated service.
                    </p>
                </div>
            </div>
        </div>

        <!-- 3-Column Luxury Room Grid (2 Rows of 3 Cards) -->
        <div class="row vashu-room-grid">
            <?php if (!empty($roomsList)): ?>
                <?php foreach ($roomsList as $room): 
                    $roomName = $room['name'] ?? 'Luxury Room';
                    $roomDesc = $room['description'] ?? 'Sophisticated luxury accommodation with premier amenities in Nawada, Bihar.';
                    $roomPrice = number_format((float) ($room['displayPrice'] ?? 2499));
                    $roomImg = \Gl\Site\ContentFacade::imageUrl($room['mainImage'] ?? 'assets/images/rooms/deluxe-room.jpg', defined('SITE') ? SITE : '/');
                ?>
                <div class="col-lg-4 col-md-6 col-12 mb-4 d-flex">
                    <div class="vashu-luxury-room-card w-100">
                        <!-- Image Container with Zoom & Price Badge -->
                        <div class="vashu-room-thumb-wrap">
                            <a href="#booking" data-toggle="modal" data-target="#bookingModal" data-room-name="<?= htmlspecialchars($roomName) ?>" class="vashu-room-img-link" title="<?= htmlspecialchars($roomName) ?>">
                                <img src="<?= htmlspecialchars($roomImg) ?>" alt="Vashu International Hotel <?= htmlspecialchars($roomName) ?>" class="vashu-room-card-img" loading="lazy">
                            </a>
                            <div class="vashu-room-price-badge">
                                <span class="vashu-price-currency">₹</span><?= htmlspecialchars((string) $roomPrice) ?> <small>/ Night</small>
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="vashu-room-body">
                            <h3 class="vashu-room-name">
                                <a href="#booking" data-toggle="modal" data-target="#bookingModal" data-room-name="<?= htmlspecialchars($roomName) ?>">
                                    <?= htmlspecialchars($roomName) ?>
                                </a>
                            </h3>
                            <p class="vashu-room-desc">
                                <?= htmlspecialchars($roomDesc) ?>
                            </p>

                            <!-- Key Amenities Icons -->
                            <div class="vashu-room-amenities">
                                <span title="Free High-Speed Wi-Fi"><i class="fa-solid fa-wifi"></i> Free Wi-Fi</span>
                                <span title="Air Conditioning"><i class="fa-solid fa-snowflake"></i> AC</span>
                                <span title="King Size Bed"><i class="fa-solid fa-bed"></i> King Bed</span>
                                <span title="24/7 Room Service"><i class="fa-solid fa-bell-concierge"></i> Service</span>
                            </div>

                            <!-- Action CTA Button -->
                            <div class="vashu-room-cta-wrap">
                                <a href="#booking" class="vashu-room-book-btn" data-toggle="modal" data-target="#bookingModal" data-room-name="<?= htmlspecialchars($roomName) ?>">
                                    <span>Book Now</span>
                                    <i class="far fa-calendar-check"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
/* Luxury Room Grid & Card Styling */
.vashu-rooms-showcase-section {
    background: transparent !important;
}

.vashu-luxury-room-card {
    background: #161616 !important;
    border: 1px solid rgba(229, 185, 76, 0.28) !important;
    border-radius: 14px !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    transition: all 0.35s cubic-bezier(0.2, 0.8, 0.2, 1) !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important;
}

.vashu-luxury-room-card:hover {
    transform: translateY(-6px) !important;
    border-color: #E5B94C !important;
    box-shadow: 0 18px 45px rgba(0, 0, 0, 0.7), 0 0 20px rgba(229, 185, 76, 0.16) !important;
}

.vashu-room-thumb-wrap {
    position: relative !important;
    width: 100% !important;
    height: 240px !important;
    overflow: hidden !important;
    background: #0E0E0E !important;
}

.vashu-room-img-link {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    overflow: hidden !important;
}

.vashu-room-card-img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    transition: transform 0.5s ease !important;
}

.vashu-luxury-room-card:hover .vashu-room-card-img {
    transform: scale(1.06) !important;
}

.vashu-room-price-badge {
    position: absolute !important;
    top: 14px !important;
    right: 14px !important;
    background: rgba(14, 14, 14, 0.88) !important;
    border: 1px solid rgba(229, 185, 76, 0.5) !important;
    color: #E5B94C !important;
    font-family: var(--font-heading, 'Playfair Display', Georgia, serif) !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    padding: 6px 14px !important;
    border-radius: 20px !important;
    backdrop-filter: blur(4px) !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
}

.vashu-room-price-badge small {
    font-family: var(--font-body, 'Poppins', sans-serif) !important;
    font-size: 11px !important;
    font-weight: 400 !important;
    color: #D4D4D4 !important;
}

.vashu-room-body {
    padding: 24px 22px 22px !important;
    display: flex !important;
    flex-direction: column !important;
    flex: 1 !important;
}

.vashu-room-name {
    font-family: var(--font-heading, 'Playfair Display', Georgia, serif) !important;
    font-size: 22px !important;
    font-weight: 700 !important;
    margin: 0 0 10px !important;
    line-height: 1.3 !important;
}

.vashu-room-name a {
    color: #FFFFFF !important;
    text-decoration: none !important;
    transition: color 0.25s ease !important;
}

.vashu-room-name a:hover {
    color: #E5B94C !important;
}

.vashu-room-desc {
    color: #BDBDBD !important;
    font-size: 13.5px !important;
    line-height: 1.65 !important;
    margin-bottom: 16px !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    min-height: 44px !important;
}

.vashu-room-amenities {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
    margin-bottom: 20px !important;
    padding-top: 12px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
}

.vashu-room-amenities span {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    font-size: 12px !important;
    color: #C0C0C0 !important;
    background: rgba(255, 255, 255, 0.04) !important;
    padding: 4px 10px !important;
    border-radius: 6px !important;
    border: 1px solid rgba(229, 185, 76, 0.15) !important;
}

.vashu-room-amenities span i {
    color: #E5B94C !important;
    font-size: 11px !important;
}

.vashu-room-cta-wrap {
    margin-top: auto !important;
}

.vashu-room-book-btn {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    width: 100% !important;
    padding: 11px 18px !important;
    background: linear-gradient(135deg, #E5B94C 0%, #C9972E 100%) !important;
    color: #0D0D0D !important;
    font-weight: 700 !important;
    font-size: 13.5px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.8px !important;
    border-radius: 8px !important;
    text-decoration: none !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 14px rgba(229, 185, 76, 0.25) !important;
}

.vashu-room-book-btn:hover {
    background: linear-gradient(135deg, #f0ca6a 0%, #d8a53b 100%) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 18px rgba(229, 185, 76, 0.4) !important;
    color: #0D0D0D !important;
}

@media (max-width: 991px) {
    .vashu-room-thumb-wrap {
        height: 220px !important;
    }
}
</style>
