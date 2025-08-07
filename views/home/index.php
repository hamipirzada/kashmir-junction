<!-- Hero Section -->
<section class="hero" x-data="heroSlider()">
    <div class="hero-slider swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="hero-bg hero-spring"></div>
                <div class="hero-content">
                    <div class="container">
                        <h1 class="hero-title animate-fade-up">Discover Kashmir</h1>
                        <h2 class="hero-subtitle animate-fade-up delay-200">Like Never Before</h2>
                        <p class="hero-description animate-fade-up delay-400">Experience the paradise on earth across all seasons with our premium, curated tour packages</p>
                        <div class="hero-actions animate-fade-up delay-600">
                            <a href="/packages" class="btn btn-primary">Explore Packages</a>
                            <a href="#popular-packages" class="btn btn-outline">View Tours</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-bg hero-summer"></div>
                <div class="hero-content">
                    <div class="container">
                        <h1 class="hero-title animate-fade-up">Summer Paradise</h1>
                        <h2 class="hero-subtitle animate-fade-up delay-200">Cool Mountain Escapes</h2>
                        <p class="hero-description animate-fade-up delay-400">Escape to the cool valleys and lush meadows during Kashmir's perfect summer season</p>
                        <div class="hero-actions animate-fade-up delay-600">
                            <a href="/packages" class="btn btn-primary">Book Summer Tour</a>
                            <a href="#seasonal-highlights" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-bg hero-autumn"></div>
                <div class="hero-content">
                    <div class="container">
                        <h1 class="hero-title animate-fade-up">Autumn Colors</h1>
                        <h2 class="hero-subtitle animate-fade-up delay-200">Golden Kashmir</h2>
                        <p class="hero-description animate-fade-up delay-400">Witness the magical transformation as Kashmir dresses in golden autumn hues</p>
                        <div class="hero-actions animate-fade-up delay-600">
                            <a href="/packages" class="btn btn-primary">Autumn Packages</a>
                            <a href="#contact" class="btn btn-outline">Plan Trip</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-bg hero-winter"></div>
                <div class="hero-content">
                    <div class="container">
                        <h1 class="hero-title animate-fade-up">Winter Wonderland</h1>
                        <h2 class="hero-subtitle animate-fade-up delay-200">Snow-Covered Dreams</h2>
                        <p class="hero-description animate-fade-up delay-400">Experience Kashmir's winter magic with snow activities and cozy mountain stays</p>
                        <div class="hero-actions animate-fade-up delay-600">
                            <a href="/packages" class="btn btn-primary">Winter Tours</a>
                            <a href="#how-it-works" class="btn btn-outline">How It Works</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

<!-- Popular Packages Section -->
<section id="popular-packages" class="popular-packages section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge animate-fade-up">Featured Tours</span>
            <h2 class="section-title animate-fade-up delay-200">Popular Packages</h2>
            <p class="section-description animate-fade-up delay-400">Handpicked experiences that showcase the best of Kashmir</p>
        </div>
        
        <div class="packages-grid" x-data="{ inView: false }" x-intersect="inView = true">
            <?php foreach($featuredPackages as $index => $package): ?>
            <div class="package-card animate-slide-up" style="animation-delay: <?php echo $index * 200; ?>ms" :class="{ 'animate': inView }">
                <div class="package-image">
                    <div class="package-image-placeholder package-<?php echo strtolower($package['season']); ?>">
                        <div class="package-placeholder-text">
                            <i class="fas fa-mountain"></i>
                            <span><?php echo htmlspecialchars($package['title']); ?></span>
                        </div>
                    </div>
                    <div class="package-badge"><?php echo ucfirst($package['season']); ?></div>
                </div>
                <div class="package-content">
                    <h3 class="package-title"><?php echo htmlspecialchars($package['title']); ?></h3>
                    <p class="package-description"><?php echo htmlspecialchars($package['short_description']); ?></p>
                    <div class="package-details">
                        <span class="package-duration"><i class="fas fa-clock"></i> <?php echo $package['duration']; ?></span>
                        <span class="package-price">₹<?php echo number_format($package['price']); ?></span>
                    </div>
                    <div class="package-actions">
                        <a href="/KashmirJunction/package/<?php echo $package['id']; ?>" class="btn btn-outline">View Details</a>
                        <a href="/KashmirJunction/book/<?php echo $package['id']; ?>" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center animate-fade-up delay-800">
            <a href="/packages" class="btn btn-large btn-primary">View All Packages</a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-us section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge animate-fade-up">Why Choose Us</span>
            <h2 class="section-title animate-fade-up delay-200">Your Perfect Kashmir Experience</h2>
            <p class="section-description animate-fade-up delay-400">We provide unmatched service and authentic experiences</p>
        </div>
        
        <div class="features-grid" x-data="{ inView: false }" x-intersect="inView = true">
            <div class="feature-card animate-float" style="animation-delay: 0ms" :class="{ 'animate': inView }">
                <div class="feature-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3>Local Expertise</h3>
                <p>Born and raised in Kashmir, our guides know every hidden gem and authentic experience the valley offers.</p>
            </div>
            
            <div class="feature-card animate-float" style="animation-delay: 200ms" :class="{ 'animate': inView }">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3>Curated Trips</h3>
                <p>Each itinerary is carefully crafted to give you the perfect balance of adventure, culture, and relaxation.</p>
            </div>
            
            <div class="feature-card animate-float" style="animation-delay: 400ms" :class="{ 'animate': inView }">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>From planning to departure, we're with you every step of the way with round-the-clock assistance.</p>
            </div>
        </div>
    </div>
</section>

<!-- Seasonal Highlights Section -->
<section id="seasonal-highlights" class="seasonal-highlights section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge animate-fade-up">All Seasons</span>
            <h2 class="section-title animate-fade-up delay-200">Kashmir Through The Year</h2>
            <p class="section-description animate-fade-up delay-400">Each season brings its own magic to the valley</p>
        </div>
        
        <div class="seasons-carousel swiper" x-data="seasonsSlider()">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="season-card">
                        <div class="season-image">
                            <img src="/assets/img/seasons/spring-detail.jpg" alt="Spring in Kashmir">
                        </div>
                        <div class="season-content">
                            <h3>Spring (March - May)</h3>
                            <h4>Blossom Season</h4>
                            <p>Cherry and almond blossoms create a pink carpet across the valley. Perfect weather for sightseeing and photography.</p>
                            <ul>
                                <li>Blooming gardens and orchards</li>
                                <li>Pleasant 15-25°C temperatures</li>
                                <li>Best for photography</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="swiper-slide">
                    <div class="season-card">
                        <div class="season-image">
                            <img src="/assets/img/seasons/summer-detail.jpg" alt="Summer in Kashmir">
                        </div>
                        <div class="season-content">
                            <h3>Summer (June - August)</h3>
                            <h4>Peak Season</h4>
                            <p>Escape the heat with cool mountain air, lush meadows, and perfect weather for all outdoor activities.</p>
                            <ul>
                                <li>Cool 10-30°C temperatures</li>
                                <li>Lush green valleys</li>
                                <li>Perfect for trekking</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="swiper-slide">
                    <div class="season-card">
                        <div class="season-image">
                            <img src="/assets/img/seasons/autumn-detail.jpg" alt="Autumn in Kashmir">
                        </div>
                        <div class="season-content">
                            <h3>Autumn (September - November)</h3>
                            <h4>Golden Valley</h4>
                            <p>Chinar trees turn golden-red, creating breathtaking landscapes. Crisp air and clear skies offer stunning views.</p>
                            <ul>
                                <li>Golden Chinar trees</li>
                                <li>Crystal clear skies</li>
                                <li>Harvest season</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="swiper-slide">
                    <div class="season-card">
                        <div class="season-image">
                            <img src="/assets/img/seasons/winter-detail.jpg" alt="Winter in Kashmir">
                        </div>
                        <div class="season-content">
                            <h3>Winter (December - February)</h3>
                            <h4>Snow Paradise</h4>
                            <p>Transform Kashmir into a winter wonderland with snow activities, cozy stays, and unique cultural experiences.</p>
                            <ul>
                                <li>Snow-covered landscapes</li>
                                <li>Skiing and snowboarding</li>
                                <li>Authentic winter culture</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Customer Reviews Section -->
<section class="reviews section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge animate-fade-up">Testimonials</span>
            <h2 class="section-title animate-fade-up delay-200">What Our Travelers Say</h2>
            <p class="section-description animate-fade-up delay-400">Real experiences from our satisfied customers</p>
        </div>
        
        <div class="reviews-carousel swiper" x-data="reviewsSlider()">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>"Kashmir Junction made our honeymoon absolutely magical! The spring blossom tour was perfectly planned, and our guide Rashid was incredibly knowledgeable about local culture and history."</p>
                        <div class="review-author">
                            <img src="/assets/img/reviews/couple1.jpg" alt="Priya & Arjun">
                            <div>
                                <h4>Priya & Arjun</h4>
                                <span>Mumbai, Maharashtra</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>"The luxury Kashmir experience exceeded all expectations. From the houseboat on Dal Lake to the helicopter ride to Gulmarg, every moment was perfectly orchestrated."</p>
                        <div class="review-author">
                            <img src="/assets/img/reviews/family1.jpg" alt="Sharma Family">
                            <div>
                                <h4>Sharma Family</h4>
                                <span>Delhi, India</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>"Adventure trek was absolutely thrilling! Professional guides, top-notch safety equipment, and breathtaking camping spots. Will definitely book again!"</p>
                        <div class="review-author">
                            <img src="/assets/img/reviews/group1.jpg" alt="Adventure Group">
                            <div>
                                <h4>Adventure Enthusiasts</h4>
                                <span>Bangalore, Karnataka</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="how-it-works section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge animate-fade-up">Simple Process</span>
            <h2 class="section-title animate-fade-up delay-200">How It Works</h2>
            <p class="section-description animate-fade-up delay-400">Book your dream Kashmir experience in three easy steps</p>
        </div>
        
        <div class="steps-container" x-data="{ inView: false }" x-intersect="inView = true">
            <div class="step animate-slide-right" style="animation-delay: 0ms" :class="{ 'animate': inView }">
                <div class="step-number">01</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Browse</h3>
                    <p>Explore our curated tour packages and find the perfect Kashmir experience that matches your preferences and season.</p>
                </div>
            </div>
            
            <div class="step-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
            
            <div class="step animate-slide-up" style="animation-delay: 300ms" :class="{ 'animate': inView }">
                <div class="step-number">02</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>Book</h3>
                    <p>Select your preferred dates, fill in your details, and confirm your booking. Our team will handle all the arrangements.</p>
                </div>
            </div>
            
            <div class="step-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
            
            <div class="step animate-slide-left" style="animation-delay: 600ms" :class="{ 'animate': inView }">
                <div class="step-number">03</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h3>Travel</h3>
                    <p>Pack your bags and get ready for an unforgettable journey. We'll take care of everything from arrival to departure.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact CTA Section -->
<section id="contact" class="cta-section section-padding bg-primary">
    <div class="container">
        <div class="cta-content text-center">
            <h2 class="cta-title animate-fade-up">Ready to Experience Kashmir?</h2>
            <p class="cta-description animate-fade-up delay-200">Contact us today to plan your perfect Kashmir getaway</p>
            <div class="cta-actions animate-fade-up delay-400">
                <a href="/packages" class="btn btn-white">Browse Packages</a>
                <a href="https://wa.me/919876543210" class="btn btn-outline-white" target="_blank">
                    <i class="fab fa-whatsapp"></i> WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>