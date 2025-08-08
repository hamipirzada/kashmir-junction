<!-- Packages Header -->
<section class="page-hero">
    <div class="container">
        <div class="page-hero-content text-center">
            <h1 class="page-title animate-fade-up">Tour Packages</h1>
            <p class="page-subtitle animate-fade-up delay-200">Discover our carefully curated Kashmir experiences</p>
            <div class="breadcrumb animate-fade-up delay-400">
                <a href="/">Home</a>
                <span>/</span>
                <span>Packages</span>
            </div>
        </div>
    </div>
</section>

<!-- Packages Filters -->
<section class="packages-filters section-padding">
    <div class="container">
        <div class="filters-wrapper" x-data="packageFilters()">
            <div class="filter-group">
                <label class="filter-label">Season:</label>
                <div class="filter-buttons">
                    <button class="filter-btn" :class="{ 'active': activeSeason === 'all' }" @click="filterBySeason('all')">All Seasons</button>
                    <button class="filter-btn" :class="{ 'active': activeSeason === 'spring' }" @click="filterBySeason('spring')">Spring</button>
                    <button class="filter-btn" :class="{ 'active': activeSeason === 'summer' }" @click="filterBySeason('summer')">Summer</button>
                    <button class="filter-btn" :class="{ 'active': activeSeason === 'autumn' }" @click="filterBySeason('autumn')">Autumn</button>
                    <button class="filter-btn" :class="{ 'active': activeSeason === 'winter' }" @click="filterBySeason('winter')">Winter</button>
                </div>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Price Range:</label>
                <div class="filter-buttons">
                    <button class="filter-btn" :class="{ 'active': priceRange === 'all' }" @click="filterByPrice('all')">All Prices</button>
                    <button class="filter-btn" :class="{ 'active': priceRange === 'budget' }" @click="filterByPrice('budget')">Under ₹50,000</button>
                    <button class="filter-btn" :class="{ 'active': priceRange === 'mid' }" @click="filterByPrice('mid')">₹50,000 - ₹80,000</button>
                    <button class="filter-btn" :class="{ 'active': priceRange === 'luxury' }" @click="filterByPrice('luxury')">Above ₹80,000</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Packages Grid -->
<section class="packages-listing section-padding bg-light">
    <div class="container">
        <div class="packages-grid" x-data="{ inView: false }" x-intersect="inView = true">
            <?php foreach($packages as $index => $package): ?>
            <div class="package-card-full animate-slide-up hover-lift" 
                 style="animation-delay: <?php echo $index * 100; ?>ms" 
                 :class="{ 'animate': inView }"
                 data-season="<?php echo strtolower($package['season']); ?>"
                 data-price="<?php echo array_values($package['pricing'])[0]['price']; ?>">
                
                <div class="package-image-full">
                    <img src="/assets/img/packages/<?php echo json_decode($package['images'])[0] ?? 'default.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($package['title']); ?>"
                         loading="lazy">
                    <div class="package-overlay">
                        <div class="package-badges">
                            <span class="season-badge"><?php echo ucfirst($package['season']); ?></span>
                            <?php if($package['is_featured']): ?>
                            <span class="featured-badge">Featured</span>
                            <?php endif; ?>
                        </div>
                        <div class="package-quick-actions">
                            <a href="/package/<?php echo $package['id']; ?>" class="quick-btn" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/book/<?php echo $package['id']; ?>" class="quick-btn" title="Book Now">
                                <i class="fas fa-calendar-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="package-content-full">
                    <div class="package-header">
                        <h3 class="package-title-full">
                            <a href="/package/<?php echo $package['id']; ?>">
                                <?php echo htmlspecialchars($package['title']); ?>
                            </a>
                        </h3>
                        <div class="package-rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="rating-text">5.0 (24 reviews)</span>
                        </div>
                    </div>
                    
                    <p class="package-description-full"><?php echo htmlspecialchars($package['short_description']); ?></p>
                    
                    <div class="package-features">
                        <div class="feature-item">
                            <i class="fas fa-clock"></i>
                            <span><?php echo $package['duration']; ?></span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-users"></i>
                            <span>2-8 People</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Kashmir Valley</span>
                        </div>
                    </div>
                    
                    <div class="package-footer">
                        <div class="package-price-full">
                            <span class="price-label">Package Price</span>
                            <span class="price-amount">₹<?php echo number_format(array_values($package['pricing'])[0]['price']); ?></span>
                            <span class="price-note"><?php echo str_replace('_', ' ', ucwords(array_keys($package['pricing'])[0], '_')); ?></span>
                        </div>
                        
                        <div class="package-actions-full">
                            <a href="/package/<?php echo $package['id']; ?>" class="btn btn-outline">
                                <i class="fas fa-info-circle"></i>
                                Details
                            </a>
                            <a href="/book/<?php echo $package['id']; ?>" class="btn btn-primary">
                                <i class="fas fa-calendar-check"></i>
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Load More Button -->
        <div class="text-center" style="margin-top: 3rem;">
            <button class="btn btn-large btn-outline" x-data="{ loading: false }" 
                    @click="loading = true; setTimeout(() => loading = false, 1000)">
                <span x-show="!loading">Load More Packages</span>
                <span x-show="loading" class="spinner"></span>
            </button>
        </div>
    </div>
</section>

<!-- Why Book With Us -->
<section class="why-book section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge animate-fade-up">Why Choose Us</span>
            <h2 class="section-title animate-fade-up delay-200">Why Book With Kashmir Junction?</h2>
            <p class="section-description animate-fade-up delay-400">Experience the difference with our premium services</p>
        </div>
        
        <div class="benefits-grid" x-data="{ inView: false }" x-intersect="inView = true">
            <div class="benefit-card animate-float" style="animation-delay: 0ms" :class="{ 'animate': inView }">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>Best Price Guarantee</h4>
                <p>We guarantee the best prices for all our packages. If you find a better deal, we'll match it!</p>
            </div>
            
            <div class="benefit-card animate-float" style="animation-delay: 200ms" :class="{ 'animate': inView }">
                <div class="benefit-icon">
                    <i class="fas fa-undo-alt"></i>
                </div>
                <h4>Free Cancellation</h4>
                <p>Cancel up to 48 hours before departure for a full refund. Your plans can change, and we understand.</p>
            </div>
            
            <div class="benefit-card animate-float" style="animation-delay: 400ms" :class="{ 'animate': inView }">
                <div class="benefit-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h4>Expert Local Guides</h4>
                <p>Our certified local guides share authentic stories and take you to hidden gems only locals know.</p>
            </div>
            
            <div class="benefit-card animate-float" style="animation-delay: 600ms" :class="{ 'animate': inView }">
                <div class="benefit-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h4>24/7 Customer Support</h4>
                <p>Round-the-clock assistance throughout your journey. We're always here when you need us most.</p>
            </div>
        </div>
    </div>
</section>

<!-- Customer Testimonials -->
<section class="package-testimonials section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge animate-fade-up">Testimonials</span>
            <h2 class="section-title animate-fade-up delay-200">What Our Travelers Say</h2>
        </div>
        
        <div class="testimonials-grid" x-data="{ inView: false }" x-intersect="inView = true">
            <div class="testimonial-card animate-slide-up" style="animation-delay: 0ms" :class="{ 'animate': inView }">
                <div class="testimonial-header">
                    <div class="customer-info">
                        <img src="/assets/img/testimonials/customer1.jpg" alt="Rahul Sharma">
                        <div>
                            <h5>Rahul Sharma</h5>
                            <span>Mumbai</span>
                        </div>
                    </div>
                    <div class="testimonial-rating">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p>"The Spring Blossom package was absolutely magical. Every detail was perfectly planned, and the local guide was incredibly knowledgeable. Highly recommended!"</p>
                <small>Booked: Spring Blossom Kashmir • March 2024</small>
            </div>
            
            <div class="testimonial-card animate-slide-up" style="animation-delay: 200ms" :class="{ 'animate': inView }">
                <div class="testimonial-header">
                    <div class="customer-info">
                        <img src="/assets/img/testimonials/customer2.jpg" alt="Priya Patel">
                        <div>
                            <h5>Priya Patel</h5>
                            <span>Bangalore</span>
                        </div>
                    </div>
                    <div class="testimonial-rating">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p>"Kashmir Junction exceeded our expectations! The luxury package was worth every penny. Beautiful accommodations and seamless coordination throughout."</p>
                <small>Booked: Luxury Kashmir Experience • July 2024</small>
            </div>
            
            <div class="testimonial-card animate-slide-up" style="animation-delay: 400ms" :class="{ 'animate': inView }">
                <div class="testimonial-header">
                    <div class="customer-info">
                        <img src="/assets/img/testimonials/customer3.jpg" alt="Amit Singh">
                        <div>
                            <h5>Amit Singh</h5>
                            <span>Delhi</span>
                        </div>
                    </div>
                    <div class="testimonial-rating">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p>"Adventure trek was the perfect blend of thrill and safety. Professional guides, great equipment, and stunning views. Will definitely book again!"</p>
                <small>Booked: Adventure Kashmir Trek • September 2024</small>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="packages-cta section-padding bg-primary">
    <div class="container">
        <div class="cta-content text-center">
            <h2 class="cta-title animate-fade-up">Can't Find the Perfect Package?</h2>
            <p class="cta-description animate-fade-up delay-200">Let us create a customized Kashmir experience just for you</p>
            <div class="cta-actions animate-fade-up delay-400">
                <a href="/contact" class="btn btn-white">
                    <i class="fas fa-envelope"></i>
                    Custom Package Request
                </a>
                <a href="https://wa.me/919876543210" class="btn btn-outline-white" target="_blank">
                    <i class="fab fa-whatsapp"></i>
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function packageFilters() {
    return {
        activeSeason: 'all',
        priceRange: 'all',
        
        filterBySeason(season) {
            this.activeSeason = season;
            this.applyFilters();
        },
        
        filterByPrice(range) {
            this.priceRange = range;
            this.applyFilters();
        },
        
        applyFilters() {
            const cards = document.querySelectorAll('.package-card-full');
            
            cards.forEach(card => {
                let showCard = true;
                
                // Season filter
                if (this.activeSeason !== 'all') {
                    const cardSeason = card.getAttribute('data-season');
                    if (cardSeason !== this.activeSeason) {
                        showCard = false;
                    }
                }
                
                // Price filter
                if (this.priceRange !== 'all') {
                    const cardPrice = parseFloat(card.getAttribute('data-price'));
                    if (this.priceRange === 'budget' && cardPrice >= 50000) {
                        showCard = false;
                    } else if (this.priceRange === 'mid' && (cardPrice < 50000 || cardPrice > 80000)) {
                        showCard = false;
                    } else if (this.priceRange === 'luxury' && cardPrice <= 80000) {
                        showCard = false;
                    }
                }
                
                // Apply visibility
                if (showCard) {
                    card.style.display = 'block';
                    card.classList.add('animate-fade-up');
                } else {
                    card.style.display = 'none';
                }
            });
        }
    }
}
</script>