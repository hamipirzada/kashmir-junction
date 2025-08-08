<!-- Package Hero Section -->
<section class="package-hero">
    <div class="package-hero-gallery" x-data="packageGallery()">
        <div class="main-image">
            <img x-bind:src="currentImage" :alt="'<?php echo htmlspecialchars($package['title']); ?>'" class="hero-image">
            <div class="image-overlay">
                <div class="package-hero-badges">
                    <span class="season-badge"><?php echo ucfirst($package['season']); ?></span>
                    <?php if($package['is_featured']): ?>
                    <span class="featured-badge">Featured</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="image-thumbnails">
            <?php 
            $images = json_decode($package['images'], true) ?: ['default.jpg'];
            foreach($images as $index => $image): 
            ?>
            <div class="thumbnail" :class="{ 'active': currentIndex === <?php echo $index; ?> }" 
                 @click="setImage(<?php echo $index; ?>)">
                <img src="/assets/img/packages/<?php echo $image; ?>" 
                     alt="<?php echo htmlspecialchars($package['title']); ?> - Image <?php echo $index + 1; ?>">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Package Details Header -->
<section class="package-details-header section-padding">
    <div class="container">
        <div class="package-header-content">
            <div class="package-info">
                <div class="breadcrumb animate-fade-up">
                    <a href="/KashmirJunction/">Home</a>
                    <span>/</span>
                    <a href="/KashmirJunction/packages">Packages</a>
                    <span>/</span>
                    <span><?php echo htmlspecialchars($package['title']); ?></span>
                </div>
                
                <h1 class="package-title animate-fade-up delay-200"><?php echo htmlspecialchars($package['title']); ?></h1>
                
                <div class="package-meta animate-fade-up delay-400">
                    <div class="meta-item">
                        <div class="rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="rating-text">5.0 (28 reviews)</span>
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <span><?php echo $package['duration']; ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-users"></i>
                        <span>2-8 People</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Kashmir Valley</span>
                    </div>
                </div>
                
                <p class="package-short-description animate-fade-up delay-600">
                    <?php echo htmlspecialchars($package['short_description']); ?>
                </p>
            </div>
            
            <div class="package-booking-card animate-slide-left">
                <?php 
                $pricing_key = array_keys($package['pricing'])[0];
                $pricing_details = $package['pricing'][$pricing_key];
                ?>
                <div class="price-section">
                    <div class="price-label">Package Price</div>
                    <div class="price-amount">₹<?php echo number_format($pricing_details['price']); ?></div>
                    <div class="price-note"><?php echo str_replace('_', ' ', ucwords($pricing_key, '_')); ?></div>
                </div>
                
                <div class="pricing-options">
                    <h4>Package Details</h4>
                    <div class="pricing-table">
                        <div class="pricing-row">
                            <span class="group-size"><?php echo str_replace('_', ' ', ucwords($pricing_key, '_')); ?></span>
                            <span class="vehicle"><?php echo $pricing_details['vehicle']; ?></span>
                            <span class="accommodation"><?php echo $pricing_details['accommodation']; ?></span>
                        </div>
                    </div>
                    <p class="pricing-note">
                        <strong>Advance Payment:</strong> ₹<?php echo number_format($package['advance_payment']); ?><br>
                        <strong>Balance:</strong> On arrival or via online transfer
                    </p>
                </div>
                
                <div class="booking-actions">
                    <a href="/KashmirJunction/book/<?php echo $package['id']; ?>" class="btn btn-primary btn-large">
                        <i class="fas fa-calendar-check"></i>
                        Book This Package
                    </a>
                    <button class="btn btn-outline btn-large" onclick="sharePackage()">
                        <i class="fas fa-share-alt"></i>
                        Share Package
                    </button>
                </div>
                
                <div class="package-highlights">
                    <h4>Package Highlights</h4>
                    <ul>
                        <li><i class="fas fa-check"></i> Expert Local Guides</li>
                        <li><i class="fas fa-check"></i> Premium Accommodations</li>
                        <li><i class="fas fa-check"></i> All Meals Included</li>
                        <li><i class="fas fa-check"></i> Transportation Covered</li>
                        <li><i class="fas fa-check"></i> 24/7 Support</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Package Content Tabs -->
<section class="package-tabs section-padding bg-light">
    <div class="container">
        <div class="tabs-container" x-data="packageTabs()">
            <div class="tab-navigation">
                <button class="tab-btn" :class="{ 'active': activeTab === 'overview' }" @click="setTab('overview')">Overview</button>
                <button class="tab-btn" :class="{ 'active': activeTab === 'itinerary' }" @click="setTab('itinerary')">Itinerary</button>
                <button class="tab-btn" :class="{ 'active': activeTab === 'includes' }" @click="setTab('includes')">What's Included</button>
                <button class="tab-btn" :class="{ 'active': activeTab === 'reviews' }" @click="setTab('reviews')">Reviews</button>
            </div>
            
            <div class="tab-content">
                <!-- Overview Tab -->
                <div x-show="activeTab === 'overview'" class="tab-pane">
                    <div class="overview-content">
                        <h3>About This Package</h3>
                        <div class="description-text">
                            <?php echo nl2br(htmlspecialchars($package['full_description'])); ?>
                        </div>
                        
                        <div class="package-features-grid">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-mountain"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Scenic Destinations</h4>
                                    <p>Visit the most beautiful and iconic locations in Kashmir</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-camera"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Photography Opportunities</h4>
                                    <p>Perfect moments for capturing memories that last forever</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Local Cuisine</h4>
                                    <p>Experience authentic Kashmiri flavors and traditional dishes</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-leaf"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Nature Immersion</h4>
                                    <p>Connect with nature in one of the world's most beautiful valleys</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Itinerary Tab -->
                <div x-show="activeTab === 'itinerary'" class="tab-pane">
                    <div class="itinerary-content">
                        <h3>Detailed Itinerary</h3>
                        <div class="itinerary-timeline">
                            <?php 
                            $itinerary_lines = explode("\n", $package['itinerary']);
                            foreach($itinerary_lines as $index => $line):
                                if(trim($line)):
                            ?>
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span><?php echo $index + 1; ?></span>
                                </div>
                                <div class="timeline-content">
                                    <h4><?php echo htmlspecialchars(trim($line)); ?></h4>
                                    <p>Experience the best that this day has to offer with carefully planned activities and visits to iconic locations.</p>
                                </div>
                            </div>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                </div>
                
                <!-- What's Included Tab -->
                <div x-show="activeTab === 'includes'" class="tab-pane">
                    <div class="includes-content">
                        <div class="includes-grid">
                            <div class="includes-section">
                                <h3><i class="fas fa-check-circle"></i> What's Included</h3>
                                <div class="includes-list">
                                    <?php 
                                    $included_items = explode(',', $package['what_included']);
                                    foreach($included_items as $item):
                                    ?>
                                    <div class="include-item">
                                        <i class="fas fa-check"></i>
                                        <span><?php echo trim(htmlspecialchars($item)); ?></span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <div class="includes-section">
                                <h3><i class="fas fa-times-circle"></i> What's Not Included</h3>
                                <div class="excludes-list">
                                    <?php 
                                    $excluded_items = explode(',', $package['what_excluded']);
                                    foreach($excluded_items as $item):
                                    ?>
                                    <div class="exclude-item">
                                        <i class="fas fa-times"></i>
                                        <span><?php echo trim(htmlspecialchars($item)); ?></span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <div class="includes-section">
                                <h3><i class="fas fa-info-circle"></i> Payment Details</h3>
                                <div class="payment-details">
                                    <div class="payment-item">
                                        <strong>Advance Payment:</strong> ₹<?php echo number_format($package['advance_payment']); ?>
                                    </div>
                                    <div class="payment-item">
                                        <strong>Balance Payment:</strong> On arrival or via online transfer
                                    </div>
                                </div>
                            </div>
                            
                            <div class="includes-section">
                                <h3><i class="fas fa-times-circle"></i> Cancellation Policy</h3>
                                <div class="policy-text">
                                    <div class="policy-item">
                                        <strong>20 days before:</strong> 95% refund
                                    </div>
                                    <div class="policy-item">
                                        <strong>&lt;20 days:</strong> No refund (treated as no-show)
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reviews Tab -->
                <div x-show="activeTab === 'reviews'" class="tab-pane">
                    <div class="reviews-content">
                        <div class="reviews-summary">
                            <div class="rating-overview">
                                <div class="overall-rating">
                                    <span class="rating-number">5.0</span>
                                    <div class="rating-stars">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <p>Based on 28 reviews</p>
                                </div>
                                
                                <div class="rating-breakdown">
                                    <div class="rating-bar">
                                        <span>5 stars</span>
                                        <div class="bar">
                                            <div class="fill" style="width: 85%"></div>
                                        </div>
                                        <span>85%</span>
                                    </div>
                                    <div class="rating-bar">
                                        <span>4 stars</span>
                                        <div class="bar">
                                            <div class="fill" style="width: 15%"></div>
                                        </div>
                                        <span>15%</span>
                                    </div>
                                    <div class="rating-bar">
                                        <span>3 stars</span>
                                        <div class="bar">
                                            <div class="fill" style="width: 0%"></div>
                                        </div>
                                        <span>0%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="reviews-list">
                            <div class="review-item">
                                <div class="review-header">
                                    <div class="reviewer-info">
                                        <img src="/assets/img/reviews/reviewer1.jpg" alt="Sarah M.">
                                        <div>
                                            <h5>Sarah M.</h5>
                                            <span>Traveled in March 2024</span>
                                        </div>
                                    </div>
                                    <div class="review-rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <p>"Absolutely incredible experience! The spring blossoms were breathtaking, and our guide was so knowledgeable. Every detail was perfectly planned. Highly recommend Kashmir Junction!"</p>
                            </div>
                            
                            <div class="review-item">
                                <div class="review-header">
                                    <div class="reviewer-info">
                                        <img src="/assets/img/reviews/reviewer2.jpg" alt="Raj P.">
                                        <div>
                                            <h5>Raj P.</h5>
                                            <span>Traveled in July 2024</span>
                                        </div>
                                    </div>
                                    <div class="review-rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <p>"Kashmir Junction exceeded our expectations in every way. The accommodations were luxurious, the food was amazing, and the scenery was beyond words. Can't wait to book another trip!"</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Packages -->
<section class="related-packages section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge animate-fade-up">You Might Also Like</span>
            <h2 class="section-title animate-fade-up delay-200">Similar Packages</h2>
        </div>
        
        <div class="packages-carousel swiper" x-data="relatedPackagesSlider()">
            <div class="swiper-wrapper">
                <!-- This would dynamically load related packages -->
                <div class="swiper-slide">
                    <div class="package-card hover-lift">
                        <div class="package-image">
                            <img src="/assets/img/packages/summer1.jpg" alt="Summer Paradise Kashmir">
                            <div class="package-badge">Summer</div>
                        </div>
                        <div class="package-content">
                            <h3 class="package-title">Summer Paradise Kashmir</h3>
                            <p class="package-description">Escape the heat with cool mountain air and lush green valleys.</p>
                            <div class="package-details">
                                <span class="package-duration"><i class="fas fa-clock"></i> 8 Days / 7 Nights</span>
                                <span class="package-price">₹65,000</span>
                            </div>
                            <div class="package-actions">
                                <a href="/KashmirJunction/package/2" class="btn btn-outline">View Details</a>
                                <a href="/KashmirJunction/book/2" class="btn btn-primary">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="swiper-slide">
                    <div class="package-card hover-lift">
                        <div class="package-image">
                            <img src="/assets/img/packages/winter1.jpg" alt="Winter Wonderland Kashmir">
                            <div class="package-badge">Winter</div>
                        </div>
                        <div class="package-content">
                            <h3 class="package-title">Winter Wonderland Kashmir</h3>
                            <p class="package-description">Experience snow-covered Kashmir with winter sports and cozy stays.</p>
                            <div class="package-details">
                                <span class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</span>
                                <span class="package-price">₹55,000</span>
                            </div>
                            <div class="package-actions">
                                <a href="/KashmirJunction/package/4" class="btn btn-outline">View Details</a>
                                <a href="/KashmirJunction/book/4" class="btn btn-primary">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="package-cta section-padding bg-primary">
    <div class="container">
        <div class="cta-content text-center">
            <h2 class="cta-title animate-fade-up">Ready to Book This Experience?</h2>
            <p class="cta-description animate-fade-up delay-200">Join thousands of satisfied travelers who have experienced Kashmir with us</p>
            <div class="cta-actions animate-fade-up delay-400">
                <a href="/KashmirJunction/book/<?php echo $package['id']; ?>" class="btn btn-white btn-large">
                    <i class="fas fa-calendar-check"></i>
                    Book Now - ₹<?php echo number_format($package['price']); ?>
                </a>
                <a href="https://wa.me/919876543210?text=Hi, I'm interested in the <?php echo urlencode($package['title']); ?> package" class="btn btn-outline-white btn-large" target="_blank">
                    <i class="fab fa-whatsapp"></i>
                    Ask Questions
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Package Gallery Component
function packageGallery() {
    return {
        currentIndex: 0,
        images: <?php echo json_encode(array_map(function($img) { return '/assets/img/packages/' . $img; }, json_decode($package['images'], true) ?: ['default.jpg'])); ?>,
        
        get currentImage() {
            return this.images[this.currentIndex];
        },
        
        setImage(index) {
            this.currentIndex = index;
        },
        
        nextImage() {
            this.currentIndex = (this.currentIndex + 1) % this.images.length;
        },
        
        prevImage() {
            this.currentIndex = this.currentIndex === 0 ? this.images.length - 1 : this.currentIndex - 1;
        }
    }
}

// Package Tabs Component
function packageTabs() {
    return {
        activeTab: 'overview',
        
        setTab(tab) {
            this.activeTab = tab;
        }
    }
}

// Related Packages Slider
function relatedPackagesSlider() {
    return {
        init() {
            new Swiper('.packages-carousel', {
                slidesPerView: 1,
                spaceBetween: 20,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 30,
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 40,
                    }
                }
            });
        }
    }
}

// Share Package Function
function sharePackage() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo htmlspecialchars($package['title']); ?> - Kashmir Junction',
            text: '<?php echo htmlspecialchars($package['short_description']); ?>',
            url: window.location.href
        });
    } else {
        // Fallback for browsers that don't support Web Share API
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            alert('Package link copied to clipboard!');
        });
    }
}
</script>