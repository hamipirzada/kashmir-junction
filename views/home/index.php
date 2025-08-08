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
                            <a href="https://wa.me/917006000906" class="btn btn-primary" target="_blank">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="tel:+917006000906" class="btn btn-outline">
                                <i class="fas fa-phone"></i> Call Now
                            </a>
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
                            <a href="https://wa.me/917006000906" class="btn btn-primary" target="_blank">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="tel:+917006000906" class="btn btn-outline">
                                <i class="fas fa-phone"></i> Call Now
                            </a>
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
                            <a href="https://wa.me/917006000906" class="btn btn-primary" target="_blank">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="tel:+917006000906" class="btn btn-outline">
                                <i class="fas fa-phone"></i> Call Now
                            </a>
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
                            <a href="https://wa.me/917006000906" class="btn btn-primary" target="_blank">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="tel:+917006000906" class="btn btn-outline">
                                <i class="fas fa-phone"></i> Call Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                    <img src="<?php echo htmlspecialchars($package['image']); ?>" alt="<?php echo htmlspecialchars($package['title']); ?>" loading="lazy">
                    <div class="package-badge"><?php echo ucfirst($package['season']); ?></div>
                </div>
                <div class="package-content">
                    <h3 class="package-title"><?php echo htmlspecialchars($package['title']); ?></h3>
                    <p class="package-description"><?php echo htmlspecialchars($package['short_description']); ?></p>
                    <div class="package-details">
                        <span class="package-duration"><i class="fas fa-clock"></i> <?php echo $package['duration']; ?></span>
                        <span class="package-price">₹<?php echo number_format(array_values($package['pricing'])[0]['price']); ?></span>
                    </div>
                    <div class="package-actions">
                        <button onclick="openPackageModal(<?php echo htmlspecialchars(json_encode($package)); ?>)" class="btn btn-outline">View Details</button>
                        <button onclick="openBookingModal(<?php echo htmlspecialchars(json_encode($package)); ?>)" class="btn btn-primary">Book Now</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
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
                            <img src="/assets/img/hero/team2.jpg" alt="Spring in Kashmir">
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
                            <img src="/assets/img/hero/hero2.webp" alt="Summer in Kashmir">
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
                            <img src="/assets/img/hero/hero3.jpeg" alt="Autumn in Kashmir">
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
                            <img src="/assets/img/hero/hero4.jpg" alt="Winter in Kashmir">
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
                            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=80&h=80&fit=crop&q=80" alt="Priya & Arjun">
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
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop&q=80" alt="Sharma Family">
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
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=80&h=80&fit=crop&q=80" alt="Adventure Group">
                            <div>
                                <h4>Adventure Enthusiasts</h4>
                                <span>Bangalore, Karnataka</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                <a href="https://wa.me/917006000906" class="btn btn-outline-white" target="_blank">
                    <i class="fab fa-whatsapp"></i> WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Package Details Modal -->
<div id="packageModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closePackageModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalPackageTitle"></h2>
            <button class="modal-close" onclick="closePackageModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="package-details-grid">
                <div class="package-info">
                    <div class="package-meta">
                        <span class="package-season" id="modalPackageSeason"></span>
                        <span class="package-duration" id="modalPackageDuration"></span>
                    </div>
                    <div class="package-price-large">₹<span id="modalPackagePrice"></span></div>
                    
                    <div class="package-section">
                        <h3>Description</h3>
                        <p id="modalPackageDescription"></p>
                    </div>
                    
                    <div class="package-section">
                        <h3>What's Included</h3>
                        <div id="modalPackageIncluded"></div>
                    </div>
                </div>
                
                <div class="package-itinerary">
                    <h3>Itinerary</h3>
                    <div id="modalPackageItinerary"></div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button onclick="closePackageModal()" class="btn btn-outline">Close</button>
            <button onclick="switchToBookingModal()" class="btn btn-primary">Book This Package</button>
        </div>
    </div>
</div>

<!-- Booking Modal -->
<div id="bookingModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeBookingModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2>Book Package: <span id="bookingPackageTitle"></span></h2>
            <button class="modal-close" onclick="closeBookingModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="bookingForm" onsubmit="submitBooking(event)">
                <input type="hidden" id="bookingPackageId" name="package_id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="customerName">Full Name *</label>
                        <input type="text" id="customerName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="customerEmail">Email Address *</label>
                        <input type="email" id="customerEmail" name="email" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="customerPhone">Phone Number *</label>
                        <input type="tel" id="customerPhone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="preferredDate">Preferred Date *</label>
                        <input type="date" id="preferredDate" name="preferred_date" required>
                    </div>
                </div>
                
                
                <div class="form-group">
                    <label for="specialRequests">Special Requests / Message</label>
                    <textarea id="specialRequests" name="notes" rows="4" placeholder="Any special requirements, dietary preferences, or questions..."></textarea>
                </div>
                
                <div class="booking-summary">
                    <div class="summary-item">
                        <span>Package:</span>
                        <span id="summaryPackageTitle"></span>
                    </div>
                    <div class="summary-item">
                        <span>Duration:</span>
                        <span id="summaryPackageDuration"></span>
                    </div>
                    <div class="summary-item total">
                        <span>Package Price:</span>
                        <span>₹<span id="summaryPackagePrice"></span></span>
                    </div>
                    <div class="payment-details">
                        <div class="payment-item">
                            <span>Advance Payment:</span>
                            <span id="summaryAdvancePayment">₹8,000 - ₹15,000</span>
                        </div>
                        <div class="payment-item">
                            <span>Balance Payment:</span>
                            <span>On arrival or via online transfer</span>
                        </div>
                    </div>
                    <div class="cancellation-policy">
                        <h5>Cancellation Policy:</h5>
                        <div class="policy-item">
                            <span>20 days before:</span>
                            <span>95% refund</span>
                        </div>
                        <div class="policy-item">
                            <span>&lt;20 days:</span>
                            <span>No refund (treated as no-show)</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button onclick="closeBookingModal()" class="btn btn-outline">Cancel</button>
            <button type="submit" form="bookingForm" class="btn btn-primary">Submit Booking</button>
        </div>
    </div>
</div>

<!-- General Booking Modal (from navbar) -->
<div id="generalBookingModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeGeneralBookingModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2>Book Your Kashmir Experience</h2>
            <button class="modal-close" onclick="closeGeneralBookingModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="generalBookingForm" onsubmit="submitGeneralBooking(event)">
                <div class="form-group">
                    <label for="generalPackageSelect">Select Package *</label>
                    <select id="generalPackageSelect" name="package_id" required>
                        <option value="">Choose a package...</option>
                        <option value="1">3 Nights / 4 Days (2 Adults) - ₹23,000</option>
                        <option value="2">3 Nights / 4 Days (4 Adults) - ₹34,000</option>
                        <option value="3">3 Nights / 4 Days (6 Adults) - ₹47,000</option>
                        <option value="4">4 Nights / 5 Days (2 Adults) - ₹30,000</option>
                        <option value="5">4 Nights / 5 Days (4 Adults) - ₹42,000</option>
                        <option value="6">4 Nights / 5 Days (6 Adults) - ₹55,000</option>
                        <option value="7">5 Nights / 6 Days (2 Adults) - ₹35,000</option>
                        <option value="8">5 Nights / 6 Days (4 Adults) - ₹53,000</option>
                        <option value="9">5 Nights / 6 Days (6 Adults) - ₹68,000</option>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="generalCustomerName">Full Name *</label>
                        <input type="text" id="generalCustomerName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="generalCustomerEmail">Email Address *</label>
                        <input type="email" id="generalCustomerEmail" name="email" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="generalCustomerPhone">Phone Number *</label>
                        <input type="tel" id="generalCustomerPhone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="generalPreferredDate">Preferred Date *</label>
                        <input type="date" id="generalPreferredDate" name="preferred_date" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="generalSpecialRequests">Special Requests / Message</label>
                    <textarea id="generalSpecialRequests" name="notes" rows="4" placeholder="Any special requirements, dietary preferences, or questions..."></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button onclick="closeGeneralBookingModal()" class="btn btn-outline">Cancel</button>
            <button type="submit" form="generalBookingForm" class="btn btn-primary">Submit Booking</button>
        </div>
    </div>
</div>