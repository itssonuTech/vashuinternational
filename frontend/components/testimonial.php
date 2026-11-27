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
                    <div class="col-lg-12 mb-3">
                        <div class="testimonial-active vashu-testi-slider">
                            <?php foreach ($testimonialData as $t): ?>
                                <div class="single-testimonial vashu-luxury-review-card">
                                    <div class="vashu-card-quote-icon">
                                        <i class="fas fa-quote-right"></i>
                                    </div>
                                    <div class="vashu-card-header">
                                        <div class="vashu-avatar-wrap">
                                            <img src="<?= SITE . htmlspecialchars($t['img']) ?>" alt="<?= htmlspecialchars($t['name']) ?>" class="vashu-review-avatar vashu-guest-avatar" style="width: 52px; height: 52px; border-radius: 50%; object-fit: cover; border: 2px solid #E5B94C; display: block;">
                                        </div>
                                        <div class="vashu-guest-meta">
                                            <h6 class="vashu-guest-name"><?= htmlspecialchars($t['name']) ?></h6>
                                            <span class="vashu-guest-tag"><?= htmlspecialchars($t['degi']) ?></span>
                                            <div class="vashu-gold-stars">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="vashu-card-body">
                                        <p class="vashu-review-quote"><?= htmlspecialchars($t['desc']) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
