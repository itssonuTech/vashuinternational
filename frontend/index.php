
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Vashu International Hotel - Premier luxury hotel and banquet destination in Nawada, Bihar.">
    <meta name="keywords" content="Vashu International Hotel, luxury hotel Nawada Bihar, best hotel in Nawada, banquet hall, Kakolat waterfall, Rajgir stay">

    <title>Vashu International Hotel | Premier Luxury Hotel in Nawada, Bihar</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php 
    include('components/link.php');
    $homeCms = \Gl\Site\ContentFacade::home();
    ?> 
</head>

<body>
    <!-- <div id="snow"></div> -->
    <?php include('components/nav.php') ?>
    <main>

        <div class="line"><span></span><span></span><span></span><span></span></div>
        <section id="home" class="slider-area fix p-relative">
            <div class="swiper bihar-hero-slider">
                <div class="swiper-wrapper">
                    <?php
                    $sliderItems = class_exists('\\Gl\\Support\\SliderStorage') ? \Gl\Support\SliderStorage::all() : [];
                    if (!empty($sliderItems)):
                        foreach ($sliderItems as $idx => $slide):
                    ?>
                        <div class="swiper-slide" style="background-image: url('<?= htmlspecialchars($slide['image_url']) ?>'); background-position: <?= str_contains($slide['image_url'], 'bodhgaya') ? 'center top' : 'center center' ?> !important;">
                            <div class="bihar-slide-overlay"></div>
                        </div>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>

        <?php include('components/aboutdetails.php') ?>

        <?php include('components/room.php') ?>

        <?php include('components/home-packages.php') ?>

        <section id="service-details2" class="luxury-facilities-section p-relative">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="section-title center-align mb-50 text-center">
                            <span class="facilities-subtitle"><?= htmlspecialchars($homeCms['facilitiesSubtitle'] ?? 'PREMIUM AMENITIES') ?></span>
                            <h2 class="facilities-title">
                                <?= htmlspecialchars($homeCms['facilitiesTitle'] ?? 'Our Hotel Facilities') ?>
                            </h2>
                            <p class="facilities-desc"><?= htmlspecialchars($homeCms['facilitiesDesc'] ?? 'Befitting our status among the city’s premier destinations, Vashu International Hotel offers a complete suite of world-class facilities for business stays, holidays, and celebrations.') ?></p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Facility 1: 24-Hour Front Desk & Concierge -->
                    <div class="col-lg-4 col-md-6 facility-card-item">
                        <div class="facility-card">
                            <div class="facility-icon-badge">
                                <i class="fa-solid fa-bell-concierge"></i>
                            </div>
                            <div class="facility-content">
                                <h3>24-Hour Front Desk</h3>
                                <p>Dedicated round-the-clock concierge and reception assistance to cater seamlessly to all your hospitality needs.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Facility 2: High-Speed Wi-Fi -->
                    <div class="col-lg-4 col-md-6 facility-card-item">
                        <div class="facility-card">
                            <div class="facility-icon-badge">
                                <i class="fa-solid fa-wifi"></i>
                            </div>
                            <div class="facility-content">
                                <h3>High-Speed Wi-Fi</h3>
                                <p>Complimentary high-speed fiber internet connectivity available throughout all guest rooms and public hotel areas.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Facility 3: Doctor On Call -->
                    <div class="col-lg-4 col-md-6 facility-card-item">
                        <div class="facility-card">
                            <div class="facility-icon-badge">
                                <i class="fa-solid fa-user-doctor"></i>
                            </div>
                            <div class="facility-content">
                                <h3>Doctor On Call</h3>
                                <p>Prompt on-demand medical care and professional healthcare assistance available whenever required during your stay.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Facility 4: Ample Secure Parking -->
                    <div class="col-lg-4 col-md-6 facility-card-item">
                        <div class="facility-card">
                            <div class="facility-icon-badge">
                                <i class="fa-solid fa-square-parking"></i>
                            </div>
                            <div class="facility-content">
                                <h3>Secure On-Site Parking</h3>
                                <p>Spacious and monitored on-site vehicle parking with courteous valet assistance provided for all resident guests.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Facility 5: Fine Dining Restaurant -->
                    <div class="col-lg-4 col-md-6 facility-card-item">
                        <div class="facility-card">
                            <div class="facility-icon-badge">
                                <i class="fa-solid fa-utensils"></i>
                            </div>
                            <div class="facility-content">
                                <h3>Fine Dining Restaurant</h3>
                                <p>Savor an exquisite culinary journey of authentic Indian, Continental, and Oriental cuisines crafted by master chefs.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Facility 6: Luxury Banquet & Conference Halls -->
                    <div class="col-lg-4 col-md-6 facility-card-item">
                        <div class="facility-card">
                            <div class="facility-icon-badge">
                                <i class="fa-solid fa-champagne-glasses"></i>
                            </div>
                            <div class="facility-content">
                                <h3>Banquet & Conferences</h3>
                                <p>Opulent pillarless event halls with state-of-the-art audiovisual setups for royal weddings and corporate galas.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Facility 7: 24/7 Room Service & Housekeeping -->
                    <div class="col-lg-4 col-md-6 facility-card-item">
                        <div class="facility-card">
                            <div class="facility-icon-badge">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div class="facility-content">
                                <h3>24/7 In-Room Dining</h3>
                                <p>Delight in fresh gourmet meals, hot beverages, and midnight snacks delivered promptly to your room day or night.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Facility 8: Laundry & Dry Cleaning -->
                    <div class="col-lg-4 col-md-6 facility-card-item">
                        <div class="facility-card">
                            <div class="facility-icon-badge">
                                <i class="fa-solid fa-shirt"></i>
                            </div>
                            <div class="facility-content">
                                <h3>Laundry & Dry Cleaning</h3>
                                <p>Professional same-day laundry, delicate garment dry cleaning, and crisp steam pressing services for your attire.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Facility 9: Travel Desk & Transfers -->
                    <div class="col-lg-4 col-md-6 facility-card-item">
                        <div class="facility-card">
                            <div class="facility-icon-badge">
                                <i class="fa-solid fa-car-side"></i>
                            </div>
                            <div class="facility-content">
                                <h3>Travel Desk & Transfers</h3>
                                <p>Customized sightseeing itineraries, premium chauffeured car rentals, and seamless airport or railway transfers.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php include('components/action-sec.php') ?>

        <?php include('components/home-dining.php') ?>

        <?php include('components/home-attractions.php') ?>

        <section id="eventPageSec">
            <div class="container">

                <div class="row" style="flex-direction: row-reverse;">
                    <div class="col-md-6 mb-3">
                        <div class="imgCon">
                            <img src="<?= SITE ?>assets/images/events/grand-event.jpg" alt="Vashu International Hotel celebrations and events" style="width: 100%; height: 360px; object-fit: cover; border-radius: 12px;">
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <div class="textCon">
                            <h2>Events</h2>
                            <p class="info">Discover the allure of Vashu International Hotel's upcoming events, where every moment is infused with elegance and excitement. From exclusive celebrations to lively cultural gatherings, each event promises an unforgettable experience in Nawada, Bihar.
                            </p>
                            <a class="button secBg" href="<?= SITE . 'event' ?>">Explore More</a>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">

                    <div class="col-md-6 mb-3">
                        <div class="imgCon">
                            <img src="<?= SITE ?>assets/images/events/wedding-hall.jpg" alt="Vashu International Hotel destination weddings" style="width: 100%; height: 360px; object-fit: cover; border-radius: 12px;">
                        </div>
                    </div>

                    <div class="col-md-6 d-flex align-items-center">
                        <div class="textCon">
                            <h2>Weddings</h2>
                            <p class="info">Discover our opulent and versatile banquet spaces, perfect for every stage of your dream wedding. From intimate ring ceremonies to grand royal receptions, our master planners craft bespoke celebrations tailored to your vision and heritage.
                            </p>
                            <a class="button secBg" href="<?= SITE . 'wedding' ?>">Explore More</a>
                        </div>


                    </div>

                </div>

                <div class="row" style="flex-direction: row-reverse;">
                    <div class="col-md-6 mb-3">
                        <div class="imgCon">
                            <img src="<?= SITE ?>assets/images/events/corporate-meeting.jpg" alt="Vashu International Hotel meetings and corporate conferences" style="width: 100%; height: 360px; object-fit: cover; border-radius: 12px;">
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <div class="textCon">
                            <h2>Meetings & Events</h2>
                            <p class="info">Discover sophisticated meeting spaces where business meets luxury. Our versatile meeting rooms are designed to accommodate a range of corporate events, executive retreats, and conferences with state-of-the-art audiovisual setups.
                            </p>
                            <a class="button secBg" href="<?= SITE . 'meeting' ?>">Explore More</a>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        <!-- Luxury Guest Reviews Section -->
        <section class="vashu-testimonial-section pt-70 pb-70 p-relative fix">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="vashu-testi-head center-align mb-45 text-center">
                            <span class="vashu-testi-badge"><i class="fas fa-award mr-2"></i>GUEST EXPERIENCES</span>
                            <h2 class="vashu-testi-title">What Our Guests Say</h2>
                            <p class="vashu-testi-subtitle">Authentic reviews and unforgettable memories from travelers at Vashu International Hotel, Nawada</p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="vashu-reviews-carousel-outer">
                            <div class="swiper vashu-reviews-swiper">
                                <div class="swiper-wrapper">
                                    <?php foreach ($testimonialData as $t): ?>
                                        <div class="swiper-slide">
                                            <div class="vashu-luxury-review-card">
                                                <div class="vashu-review-avatar-col">
                                                    <img src="<?= SITE . htmlspecialchars($t['img']) ?>" alt="<?= htmlspecialchars($t['name']) ?>" class="vashu-review-avatar-img">
                                                </div>
                                                <div class="vashu-review-info-col">
                                                    <div class="vashu-review-meta-row">
                                                        <div class="vashu-review-author-wrap">
                                                            <h4 class="vashu-guest-name"><?= htmlspecialchars($t['name']) ?></h4>
                                                            <span class="vashu-guest-tag"><?= htmlspecialchars($t['degi']) ?></span>
                                                        </div>
                                                        <div class="vashu-gold-stars">
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                        </div>
                                                    </div>
                                                    <p class="vashu-review-quote"><?= htmlspecialchars($t['desc']) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Left/Right Sleek Gold Navigation Arrows -->
                            <button type="button" class="vashu-review-arrow vashu-review-prev" aria-label="Previous Reviews">
                                <i class="fas fa-arrow-left"></i>
                            </button>
                            <button type="button" class="vashu-review-arrow vashu-review-next" aria-label="Next Reviews">
                                <i class="fas fa-arrow-right"></i>
                            </button>

                            <!-- 3 Gold Pagination Dots -->
                            <div class="swiper-pagination vashu-reviews-pagination"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php include('components/page-gallery.php') ?>

        <?php include('components/home-faq.php') ?>

        <!-- Experience Vashu International / Social Showcase Section -->
        <section class="vashu-social-showcase-sec pt-60 pb-60 p-relative fix">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Left Column: Elegant Brand Copy & Luxury Actions -->
                    <div class="col-lg-5 col-md-12 mb-4 mb-lg-0">
                        <div class="vashu-social-content">
                            <span class="vashu-social-pill"><i class="fas fa-sparkles mr-2"></i>CONNECT & EXPLORE</span>
                            <h2 class="vashu-social-title">Moments at Vashu International</h2>
                            <p class="vashu-social-desc">
                                Immerse yourself in the premier luxury hospitality experience of Nawada, Bihar. From serene private suites and gourmet fine dining to grand celebrations and scenic tours of Kakolat Waterfall and Bodh Gaya, explore our latest stories and guest memories.
                            </p>
                            <p class="vashu-social-subtext">
                                Follow our official journeys or reach out directly for group bookings, weddings, and personalized travel itineraries:
                            </p>

                            <!-- Luxury Gold Outlined Social Icons -->
                            <div class="vashu-social-icons">
                                <a href="https://www.instagram.com/thevashuinternationalhotel/" target="_blank" rel="noopener" class="vashu-social-btn" title="Follow on Instagram">
                                    <i class="fab fa-instagram"></i>
                                    <span>Instagram</span>
                                </a>
                                <a href="https://www.facebook.com/Thevashuinternationalhotel" target="_blank" rel="noopener" class="vashu-social-btn" title="Follow on Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                    <span>Facebook</span>
                                </a>
                                <a href="https://wa.me/919973886801?text=Hello%20Vashu%20International%20Hotel,%20I%20would%20like%20to%20inquire%20about%20a%20booking" target="_blank" rel="noopener" class="vashu-social-btn vashu-btn-whatsapp" title="Chat on WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                    <span>WhatsApp</span>
                                </a>
                                <a href="https://www.youtube.com/" target="_blank" rel="noopener" class="vashu-social-btn" title="Watch on YouTube">
                                    <i class="fab fa-youtube"></i>
                                    <span>YouTube</span>
                                </a>
                            </div>

                            <!-- Signature CTA Buttons -->
                            <div class="vashu-social-actions mt-4">
                                <a href="#booking" class="btn-vashu-gold mr-3">
                                    <i class="fas fa-calendar-check mr-2"></i>Book Your Stay
                                </a>
                                <a href="<?= SITE . 'contact' ?>" class="btn-vashu-outline">
                                    <i class="fas fa-envelope mr-2"></i>Contact Us
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: 4-Card Staggered Bento Photo Grid -->
                    <div class="col-lg-7 col-md-12">
                        <div class="vashu-bento-grid">
                            <!-- Card 1: Grand Lobby -->
                            <div class="vashu-bento-card bento-card-1">
                                <img src="<?= SITE ?>assets/images/gallery/lobby.jpg" alt="Vashu International Hotel Luxury Reception & Lobby" class="vashu-bento-img">
                                <div class="vashu-bento-overlay">
                                    <span class="vashu-bento-tag"><i class="fas fa-hotel mr-1"></i>Grand Lobby</span>
                                    <span class="vashu-bento-handle">@vashuinternationalhotel</span>
                                </div>
                            </div>
                            <!-- Card 2: Fine Dining Restaurant -->
                            <div class="vashu-bento-card bento-card-2">
                                <img src="<?= SITE ?>assets/images/gallery/restaurant.jpg" alt="Vashu International Fine Dining Cuisine" class="vashu-bento-img">
                                <div class="vashu-bento-overlay">
                                    <span class="vashu-bento-tag"><i class="fas fa-utensils mr-1"></i>Fine Dining</span>
                                    <span class="vashu-bento-handle">@vashuinternationalhotel</span>
                                </div>
                            </div>
                            <!-- Card 3: Scenic Kakolat Waterfall & Bihar Excursions -->
                            <div class="vashu-bento-card bento-card-3">
                                <img src="<?= SITE ?>assets/images/slider/kakolat.jpg" alt="Kakolat Waterfall Nawada Bihar" class="vashu-bento-img">
                                <div class="vashu-bento-overlay">
                                    <span class="vashu-bento-tag"><i class="fas fa-water mr-1"></i>Kakolat Waterfall</span>
                                    <span class="vashu-bento-handle">@vashuinternationalhotel</span>
                                </div>
                            </div>
                            <!-- Card 4: Hotel Exterior & Banquet -->
                            <div class="vashu-bento-card bento-card-4">
                                <img src="<?= SITE ?>assets/images/gallery/exterior.jpg" alt="Vashu International Hotel Exterior Evening View" class="vashu-bento-img">
                                <div class="vashu-bento-overlay">
                                    <span class="vashu-bento-tag"><i class="fas fa-glass-cheers mr-1"></i>Celebrations</span>
                                    <span class="vashu-bento-handle">@vashuinternationalhotel</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>


    <?php include('components/footer.php') ?>

    <?php include('components/demo-notice-modal.php') ?>

    <?php include('components/script.php') ?>

    <script>
        var heroSwiper = new Swiper(".bihar-hero-slider", {
            slidesPerView: 1,
            spaceBetween: 0,
            loop: true,
            effect: "fade",
            fadeEffect: {
                crossFade: true
            },
            speed: 1000,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".bihar-hero-slider .swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".bihar-hero-slider .swiper-button-next",
                prevEl: ".bihar-hero-slider .swiper-button-prev",
            },
        });
    </script>
    <script>
        $('.homeactive').addClass('active');

        var swiper = new Swiper("#pageGallery.mySwiper", {
            slidesPerView: 1,
            spaceBetween: 10,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 10,
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 10,
                },
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 10,
                },
            },
        });

        // Testimonials 2-Column Horizontal Slide Swiper
        var reviewsSwiper = new Swiper(".vashu-reviews-swiper", {
            slidesPerView: 1,
            slidesPerGroup: 1,
            spaceBetween: 20,
            speed: 700,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".vashu-reviews-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".vashu-review-next",
                prevEl: ".vashu-review-prev",
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                    slidesPerGroup: 2,
                    spaceBetween: 24,
                }
            }
        });

        // FAQ Accordion Toggle Interaction
        $(document).on('click', '.vashu-faq-header', function(e) {
            e.preventDefault();
            var $card = $(this).closest('.vashu-faq-card');
            var $content = $card.find('.vashu-faq-content');
            var $toggleIcon = $card.find('.vashu-faq-toggle i');
            var isActive = $card.hasClass('active');

            // Close other open accordion items
            $('.vashu-faq-card').not($card).removeClass('active').find('.vashu-faq-content').slideUp(250);
            $('.vashu-faq-card').not($card).find('.vashu-faq-toggle i').removeClass('fa-minus').addClass('fa-plus');
            $('.vashu-faq-card').not($card).find('.vashu-faq-header').attr('aria-expanded', 'false');

            if (!isActive) {
                $card.addClass('active');
                $content.slideDown(250);
                $toggleIcon.removeClass('fa-plus').addClass('fa-minus');
                $(this).attr('aria-expanded', 'true');
            } else {
                $card.removeClass('active');
                $content.slideUp(250);
                $toggleIcon.removeClass('fa-minus').addClass('fa-plus');
                $(this).attr('aria-expanded', 'false');
            }
        });
    </script>
</body>



</html>