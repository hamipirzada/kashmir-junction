<!-- Contact Hero Section -->
<section class="contact-hero">
    <div class="hero-background">
        <img src="/assets/img/contact/contact-hero.jpg" alt="Kashmir Valley">
        <div class="hero-overlay"></div>
    </div>
    
    <div class="container">
        <div class="hero-content text-center">
            <div class="breadcrumb animate-fade-up">
                <a href="/KashmirJunction/">Home</a>
                <span>/</span>
                <span>Contact</span>
            </div>
            
            <h1 class="hero-title animate-fade-up delay-200">Get in Touch</h1>
            <p class="hero-subtitle animate-fade-up delay-400">Ready to plan your Kashmir adventure? We're here to help make it happen</p>
        </div>
    </div>
</section>

<!-- Success Message -->
<?php if(isset($_SESSION['contact_success']) && $_SESSION['contact_success']): ?>
<section id="success" class="success-message section-padding bg-success">
    <div class="container">
        <div class="success-content text-center">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>Message Sent Successfully!</h3>
            <p>Thank you for contacting us. We'll get back to you within 24 hours.</p>
        </div>
    </div>
</section>
<?php 
unset($_SESSION['contact_success']); 
endif; 
?>

<!-- Contact Information -->
<section class="contact-info section-padding">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-details">
                <div class="section-header">
                    <span class="section-badge animate-fade-up">Contact Information</span>
                    <h2 class="section-title animate-fade-up delay-200">Let's Start Planning Your Journey</h2>
                    <p class="section-description animate-fade-up delay-400">Multiple ways to reach us – choose what's convenient for you</p>
                </div>
                
                <div class="contact-methods">
                    <div class="contact-method animate-slide-up">
                        <div class="method-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="method-content">
                            <h4>Phone</h4>
                            <p>Call us for immediate assistance</p>
                            <div class="contact-details-list">
                                <a href="tel:+919876543210">+91 9876543210</a>
                                <a href="tel:+911942345678">+91 194 234 5678</a>
                            </div>
                            <small>Available 24/7 for emergencies</small>
                        </div>
                    </div>
                    
                    <div class="contact-method animate-slide-up delay-200">
                        <div class="method-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="method-content">
                            <h4>Email</h4>
                            <p>Send us your queries anytime</p>
                            <div class="contact-details-list">
                                <a href="mailto:info@kashmirjunction.com">info@kashmirjunction.com</a>
                                <a href="mailto:bookings@kashmirjunction.com">bookings@kashmirjunction.com</a>
                            </div>
                            <small>Response within 2-4 hours</small>
                        </div>
                    </div>
                    
                    <div class="contact-method animate-slide-up delay-400">
                        <div class="method-icon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div class="method-content">
                            <h4>WhatsApp</h4>
                            <p>Quick chat with our experts</p>
                            <div class="contact-details-list">
                                <a href="https://wa.me/919876543210" target="_blank">+91 9876543210</a>
                            </div>
                            <small>Fastest response - usually within minutes</small>
                        </div>
                    </div>
                    
                    <div class="contact-method animate-slide-up delay-600">
                        <div class="method-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="method-content">
                            <h4>Office Address</h4>
                            <p>Visit us in person</p>
                            <div class="address">
                                <p>Kashmir Junction Tours & Travels<br>
                                Boulevard Road, Near Dal Lake<br>
                                Srinagar, Jammu & Kashmir - 190001<br>
                                India</p>
                            </div>
                            <small>Open: 9:00 AM - 8:00 PM (IST)</small>
                        </div>
                    </div>
                </div>
                
                <div class="business-hours animate-fade-up delay-800">
                    <h4>Business Hours</h4>
                    <div class="hours-grid">
                        <div class="hours-item">
                            <span class="day">Monday - Saturday</span>
                            <span class="time">9:00 AM - 8:00 PM</span>
                        </div>
                        <div class="hours-item">
                            <span class="day">Sunday</span>
                            <span class="time">10:00 AM - 6:00 PM</span>
                        </div>
                        <div class="hours-item emergency">
                            <span class="day">Emergency Support</span>
                            <span class="time">24/7 Available</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-section">
                <div class="form-card">
                    <div class="form-header">
                        <h3>Send Us a Message</h3>
                        <p>Fill out the form below and we'll get back to you soon</p>
                    </div>
                    
                    <form id="contactForm" action="/KashmirJunction/contact" method="POST" class="contact-form" x-data="contactForm()">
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
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" 
                                       id="phone" 
                                       name="phone" 
                                       x-model="form.phone"
                                       class="form-control"
                                       placeholder="+91 9876543210">
                            </div>
                            
                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <select id="subject" name="subject" x-model="form.subject" required class="form-control">
                                    <option value="">Select a subject</option>
                                    <option value="general-inquiry">General Inquiry</option>
                                    <option value="booking-help">Booking Help</option>
                                    <option value="custom-package">Custom Package Request</option>
                                    <option value="group-booking">Group Booking</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="support">Support</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" 
                                      name="message" 
                                      x-model="form.message"
                                      required 
                                      class="form-control" 
                                      rows="6" 
                                      placeholder="Tell us about your Kashmir travel plans, questions, or how we can help..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter" x-model="form.newsletter">
                                <span class="checkmark"></span>
                                Subscribe to our newsletter for travel tips and exclusive offers
                            </label>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" 
                                    class="btn btn-primary btn-large btn-block" 
                                    :disabled="!canSubmit"
                                    :class="{ 'loading': submitting }">
                                <span x-show="!submitting">
                                    <i class="fas fa-paper-plane"></i>
                                    Send Message
                                </span>
                                <span x-show="submitting" class="loading-text">
                                    <span class="spinner"></span>
                                    Sending...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="map-container">
        <div class="map-embed">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3347.7!2d74.8!3d34.08!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzTCsDA0JzQ4LjAiTiA3NMKwNDgnMDAuMCJF!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin"
                width="100%" 
                height="500" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="Kashmir Junction Office Location">
            </iframe>
        </div>
        
        <div class="map-overlay">
            <div class="office-card">
                <h4><i class="fas fa-map-marker-alt"></i> Visit Our Office</h4>
                <p>Boulevard Road, Near Dal Lake<br>
                Srinagar, Kashmir - 190001</p>
                <div class="office-actions">
                    <a href="https://maps.google.com/directions" target="_blank" class="btn btn-outline btn-sm">
                        <i class="fas fa-directions"></i>
                        Get Directions
                    </a>
                    <a href="tel:+919876543210" class="btn btn-primary btn-sm">
                        <i class="fas fa-phone"></i>
                        Call Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge animate-fade-up">FAQ</span>
            <h2 class="section-title animate-fade-up delay-200">Frequently Asked Questions</h2>
            <p class="section-description animate-fade-up delay-400">Quick answers to common questions</p>
        </div>
        
        <div class="faq-container" x-data="faqAccordion()">
            <div class="faq-item animate-slide-up" 
                 x-data="{ open: false }"
                 :class="{ 'active': open }">
                <button class="faq-question" @click="open = !open">
                    <span>How far in advance should I book my Kashmir trip?</span>
                    <i class="fas fa-chevron-down" :class="{ 'rotate': open }"></i>
                </button>
                <div class="faq-answer" x-show="open" x-transition>
                    <p>We recommend booking at least 2-4 weeks in advance, especially for peak seasons (April-June and September-November). This ensures better accommodation availability and allows us to customize your itinerary according to your preferences.</p>
                </div>
            </div>
            
            <div class="faq-item animate-slide-up delay-200" 
                 x-data="{ open: false }"
                 :class="{ 'active': open }">
                <button class="faq-question" @click="open = !open">
                    <span>What's the best time to visit Kashmir?</span>
                    <i class="fas fa-chevron-down" :class="{ 'rotate': open }"></i>
                </button>
                <div class="faq-answer" x-show="open" x-transition>
                    <p>Kashmir is beautiful year-round! Summer (April-June) offers pleasant weather and blooming gardens. Autumn (September-November) brings stunning fall colors. Winter (December-March) is perfect for snow activities and unique cultural experiences. Each season has its own charm.</p>
                </div>
            </div>
            
            <div class="faq-item animate-slide-up delay-400" 
                 x-data="{ open: false }"
                 :class="{ 'active': open }">
                <button class="faq-question" @click="open = !open">
                    <span>Are your tour packages customizable?</span>
                    <i class="fas fa-chevron-down" :class="{ 'rotate': open }"></i>
                </button>
                <div class="faq-answer" x-show="open" x-transition>
                    <p>Absolutely! All our packages are fully customizable. We can adjust itineraries, accommodation levels, activities, and duration based on your preferences, budget, and travel dates. Just let us know your requirements.</p>
                </div>
            </div>
            
            <div class="faq-item animate-slide-up delay-600" 
                 x-data="{ open: false }"
                 :class="{ 'active': open }">
                <button class="faq-question" @click="open = !open">
                    <span>Is Kashmir safe for tourists?</span>
                    <i class="fas fa-chevron-down" :class="{ 'rotate': open }"></i>
                </button>
                <div class="faq-answer" x-show="open" x-transition>
                    <p>Yes, Kashmir is very safe for tourists. We work closely with local authorities and have extensive safety protocols in place. Our experienced local guides ensure you visit only safe areas and we provide 24/7 support throughout your journey.</p>
                </div>
            </div>
            
            <div class="faq-item animate-slide-up delay-800" 
                 x-data="{ open: false }"
                 :class="{ 'active': open }">
                <button class="faq-question" @click="open = !open">
                    <span>What's included in the package price?</span>
                    <i class="fas fa-chevron-down" :class="{ 'rotate': open }"></i>
                </button>
                <div class="faq-answer" x-show="open" x-transition>
                    <p>Our packages typically include accommodation, all meals as specified, transportation, experienced local guides, entrance fees to attractions, and 24/7 customer support. Specific inclusions vary by package – check individual package details for complete information.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Contact CTA -->
<section class="quick-contact-cta section-padding bg-primary">
    <div class="container">
        <div class="cta-content text-center">
            <h2 class="cta-title animate-fade-up">Still Have Questions?</h2>
            <p class="cta-description animate-fade-up delay-200">Our Kashmir experts are ready to help you plan the perfect trip</p>
            <div class="quick-contact-buttons animate-fade-up delay-400">
                <a href="tel:+919876543210" class="btn btn-white btn-large">
                    <i class="fas fa-phone"></i>
                    Call Now
                </a>
                <a href="https://wa.me/919876543210" target="_blank" class="btn btn-outline-white btn-large">
                    <i class="fab fa-whatsapp"></i>
                    WhatsApp Us
                </a>
                <a href="mailto:info@kashmirjunction.com" class="btn btn-outline-white btn-large">
                    <i class="fas fa-envelope"></i>
                    Email Us
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Contact Form Component
function contactForm() {
    return {
        form: {
            name: '',
            email: '',
            phone: '',
            subject: '',
            message: '',
            newsletter: false
        },
        submitting: false,
        
        get canSubmit() {
            return this.form.name && 
                   this.form.email && 
                   this.form.subject && 
                   this.form.message;
        }
    }
}

// FAQ Accordion Component
function faqAccordion() {
    return {
        init() {
            // Close other FAQs when one opens
        }
    }
}

// Form submission handler
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            // Basic validation is handled by Alpine.js and HTML5
            // Form will submit normally to the PHP handler
        });
    }
});
</script>