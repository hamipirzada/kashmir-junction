<!-- Booking Hero Section -->
<section class="booking-hero">
    <div class="container">
        <div class="booking-hero-content">
            <div class="breadcrumb animate-fade-up">
                <a href="/KashmirJunction/">Home</a>
                <span>/</span>
                <a href="/KashmirJunction/packages">Packages</a>
                <span>/</span>
                <a href="/KashmirJunction/package/<?php echo $package['id']; ?>"><?php echo htmlspecialchars($package['title']); ?></a>
                <span>/</span>
                <span>Book Now</span>
            </div>
            
            <h1 class="booking-title animate-fade-up delay-200">Book Your Kashmir Experience</h1>
            <p class="booking-subtitle animate-fade-up delay-400">Complete your booking for the ultimate Kashmir adventure</p>
        </div>
    </div>
</section>

<!-- Booking Content -->
<section class="booking-content section-padding">
    <div class="container">
        <div class="booking-layout">
            <!-- Booking Form -->
            <div class="booking-form-section">
                <div class="form-header">
                    <h2>Booking Details</h2>
                    <p>Fill in your details to secure your Kashmir experience</p>
                </div>
                
                <form id="bookingForm" action="/KashmirJunction/book" method="POST" class="booking-form" x-data="bookingForm()">
                    <input type="hidden" name="package_id" value="<?php echo $package['id']; ?>">
                    
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-user"></i> Personal Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       x-model="form.name"
                                       required 
                                       class="form-control"
                                       placeholder="Enter your full name">
                                <span class="form-hint">As it appears on your ID</span>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       x-model="form.email"
                                       required 
                                       class="form-control"
                                       placeholder="your.email@example.com">
                                <span class="form-hint">We'll send confirmation here</span>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" 
                                       id="phone" 
                                       name="phone" 
                                       x-model="form.phone"
                                       required 
                                       class="form-control"
                                       placeholder="+91 9876543210">
                                <span class="form-hint">Include country code</span>
                            </div>
                            
                            <div class="form-group">
                                <label for="age">Age</label>
                                <select id="age" name="age" class="form-control">
                                    <option value="">Select age range</option>
                                    <option value="18-25">18-25 years</option>
                                    <option value="26-35">26-35 years</option>
                                    <option value="36-45">36-45 years</option>
                                    <option value="46-55">46-55 years</option>
                                    <option value="55+">55+ years</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Travel Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-calendar-alt"></i> Travel Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="preferred_date">Preferred Travel Date *</label>
                                <input type="date" 
                                       id="preferred_date" 
                                       name="preferred_date" 
                                       x-model="form.preferred_date"
                                       required 
                                       class="form-control"
                                       :min="minDate">
                                <span class="form-hint">Select your preferred departure date</span>
                            </div>
                            
                            <div class="form-group">
                                <label for="travelers">Number of Travelers</label>
                                <div class="travelers-selector">
                                    <button type="button" @click="decrementTravelers()" class="traveler-btn">-</button>
                                    <input type="number" 
                                           id="travelers" 
                                           name="travelers" 
                                           x-model="form.travelers"
                                           min="1" 
                                           max="8" 
                                           class="traveler-input"
                                           readonly>
                                    <button type="button" @click="incrementTravelers()" class="traveler-btn">+</button>
                                </div>
                                <span class="form-hint">Adults (including yourself)</span>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="accommodation">Accommodation Preference</label>
                                <select id="accommodation" name="accommodation" class="form-control">
                                    <option value="">Select preference</option>
                                    <option value="standard">Standard Rooms</option>
                                    <option value="deluxe">Deluxe Rooms</option>
                                    <option value="suite">Suites</option>
                                    <option value="houseboat">Houseboat Experience</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="dietary">Dietary Requirements</label>
                                <select id="dietary" name="dietary" class="form-control">
                                    <option value="">No special requirements</option>
                                    <option value="vegetarian">Vegetarian</option>
                                    <option value="vegan">Vegan</option>
                                    <option value="jain">Jain</option>
                                    <option value="halal">Halal</option>
                                    <option value="other">Other (specify in notes)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Additional Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-info-circle"></i> Additional Information</h3>
                        
                        <div class="form-group">
                            <label for="notes">Special Requests / Notes</label>
                            <textarea id="notes" 
                                      name="notes" 
                                      x-model="form.notes"
                                      class="form-control" 
                                      rows="4" 
                                      placeholder="Any special requests, celebrations, medical conditions, or other information we should know about..."></textarea>
                            <span class="form-hint">Optional - Help us make your trip special</span>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter" x-model="form.newsletter">
                                <span class="checkmark"></span>
                                Subscribe to our newsletter for exclusive offers and Kashmir travel tips
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="terms" x-model="form.terms" required>
                                <span class="checkmark"></span>
                                I agree to the <a href="/KashmirJunction/terms" target="_blank">Terms & Conditions</a> and <a href="/KashmirJunction/privacy" target="_blank">Privacy Policy</a> *
                            </label>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="form-actions">
                        <button type="submit" 
                                class="btn btn-primary btn-large btn-block" 
                                :disabled="!canSubmit"
                                :class="{ 'loading': submitting }">
                            <span x-show="!submitting">
                                <i class="fas fa-calendar-check"></i>
                                Confirm Booking
                            </span>
                            <span x-show="submitting" class="loading-text">
                                <span class="spinner"></span>
                                Processing...
                            </span>
                        </button>
                        
                        <p class="form-note">
                            <i class="fas fa-shield-alt"></i>
                            Your booking is secure and can be cancelled up to 48 hours before departure
                        </p>
                    </div>
                </form>
            </div>
            
            <!-- Booking Summary -->
            <div class="booking-summary">
                <div class="summary-card">
                    <div class="package-summary">
                        <div class="package-image">
                            <img src="/assets/img/packages/<?php echo json_decode($package['images'])[0] ?? 'default.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($package['title']); ?>">
                        </div>
                        
                        <div class="package-info">
                            <h3><?php echo htmlspecialchars($package['title']); ?></h3>
                            <div class="package-details">
                                <div class="detail-item">
                                    <i class="fas fa-clock"></i>
                                    <span><?php echo $package['duration']; ?></span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?php echo ucfirst($package['season']); ?> Season</span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-users"></i>
                                    <span>Up to 8 people</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="price-breakdown" x-data="priceCalculator()">
                        <h4>Price Breakdown</h4>
                        
                        <div class="price-item">
                            <span>Base price (per person)</span>
                            <span>₹<?php echo number_format($package['price']); ?></span>
                        </div>
                        
                        <div class="price-item" x-show="travelers > 1">
                            <span x-text="`Number of travelers: ${travelers}`"></span>
                            <span x-text="`₹${(basePrice * travelers).toLocaleString()}`"></span>
                        </div>
                        
                        <div class="price-item discount" x-show="discount > 0">
                            <span x-text="discountLabel"></span>
                            <span class="discount-amount" x-text="`-₹${discount.toLocaleString()}`"></span>
                        </div>
                        
                        <div class="price-total">
                            <span>Total Amount</span>
                            <span class="total-price" x-text="`₹${totalPrice.toLocaleString()}`"></span>
                        </div>
                        
                        <div class="price-note">
                            <i class="fas fa-info-circle"></i>
                            <small>Final price may vary based on specific dates and availability. GST included.</small>
                        </div>
                    </div>
                    
                    <div class="booking-features">
                        <h4>What's Included</h4>
                        <ul>
                            <li><i class="fas fa-check"></i> Expert local guides</li>
                            <li><i class="fas fa-check"></i> Premium accommodations</li>
                            <li><i class="fas fa-check"></i> All meals as specified</li>
                            <li><i class="fas fa-check"></i> Transportation</li>
                            <li><i class="fas fa-check"></i> 24/7 customer support</li>
                        </ul>
                    </div>
                    
                    <div class="contact-support">
                        <h4>Need Help?</h4>
                        <div class="support-options">
                            <a href="tel:+919876543210" class="support-btn">
                                <i class="fas fa-phone"></i>
                                Call Us
                            </a>
                            <a href="https://wa.me/919876543210" target="_blank" class="support-btn">
                                <i class="fab fa-whatsapp"></i>
                                WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Indicators -->
<section class="trust-indicators section-padding bg-light">
    <div class="container">
        <div class="trust-grid">
            <div class="trust-item">
                <div class="trust-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>Secure Booking</h4>
                <p>Your personal and payment information is protected with bank-level security</p>
            </div>
            
            <div class="trust-item">
                <div class="trust-icon">
                    <i class="fas fa-undo-alt"></i>
                </div>
                <h4>Free Cancellation</h4>
                <p>Cancel up to 48 hours before departure for a full refund</p>
            </div>
            
            <div class="trust-item">
                <div class="trust-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h4>Best Price Guarantee</h4>
                <p>We guarantee the best prices or we'll match any lower price you find</p>
            </div>
            
            <div class="trust-item">
                <div class="trust-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h4>24/7 Support</h4>
                <p>Round-the-clock customer support throughout your journey</p>
            </div>
        </div>
    </div>
</section>

<script>
// Booking Form Component
function bookingForm() {
    return {
        form: {
            name: '',
            email: '',
            phone: '',
            preferred_date: '',
            travelers: 2,
            notes: '',
            newsletter: false,
            terms: false
        },
        submitting: false,
        
        get minDate() {
            const today = new Date();
            today.setDate(today.getDate() + 1); // Minimum next day
            return today.toISOString().split('T')[0];
        },
        
        get canSubmit() {
            return this.form.name && 
                   this.form.email && 
                   this.form.phone && 
                   this.form.preferred_date && 
                   this.form.terms;
        },
        
        incrementTravelers() {
            if (this.form.travelers < 8) {
                this.form.travelers++;
            }
        },
        
        decrementTravelers() {
            if (this.form.travelers > 1) {
                this.form.travelers--;
            }
        }
    }
}

// Price Calculator Component
function priceCalculator() {
    return {
        basePrice: <?php echo $package['price']; ?>,
        travelers: 2,
        
        get discount() {
            if (this.travelers >= 4) {
                return Math.round(this.basePrice * this.travelers * 0.1); // 10% group discount
            }
            return 0;
        },
        
        get discountLabel() {
            if (this.travelers >= 4) {
                return 'Group discount (10%)';
            }
            return '';
        },
        
        get totalPrice() {
            return Math.max(0, (this.basePrice * this.travelers) - this.discount);
        },
        
        init() {
            // Watch for traveler changes from the form
            this.$watch('$store.bookingForm.travelers', (value) => {
                this.travelers = value || 2;
            });
        }
    }
}

// Form Submission Handler
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bookingForm');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Basic validation
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('error');
                isValid = false;
            } else {
                field.classList.remove('error');
            }
        });
        
        if (!isValid) {
            alert('Please fill in all required fields');
            return;
        }
        
        // Submit the form
        form.submit();
    });
});
</script>