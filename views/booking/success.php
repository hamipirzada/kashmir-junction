<!-- Success Hero Section -->
<section class="success-hero">
    <div class="container">
        <div class="success-content text-center">
            <div class="success-icon animate-scale-in">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h1 class="success-title animate-fade-up delay-200">Booking Confirmed!</h1>
            <p class="success-subtitle animate-fade-up delay-400">Thank you for choosing Kashmir Junction. Your Kashmir adventure awaits!</p>
            
            <div class="confirmation-details animate-fade-up delay-600">
                <div class="confirmation-box">
                    <h3>What happens next?</h3>
                    <div class="next-steps">
                        <div class="step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Confirmation Email</h4>
                                <p>You'll receive a detailed confirmation email within 15 minutes with your booking reference</p>
                            </div>
                        </div>
                        
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h4>Personal Call</h4>
                                <p>Our travel coordinator will call you within 24 hours to discuss your itinerary and preferences</p>
                            </div>
                        </div>
                        
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h4>Final Details</h4>
                                <p>We'll send you complete travel information 7 days before your departure date</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="success-actions animate-fade-up delay-800">
                <a href="/KashmirJunction/" class="btn btn-primary btn-large">
                    <i class="fas fa-home"></i>
                    Back to Home
                </a>
                <a href="/KashmirJunction/packages" class="btn btn-outline btn-large">
                    <i class="fas fa-search"></i>
                    Browse More Packages
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Important Information -->
<section class="important-info section-padding bg-light">
    <div class="container">
        <div class="info-grid">
            <div class="info-card animate-slide-up">
                <div class="info-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Check Your Email</h3>
                <p>We've sent a confirmation email with all the details. If you don't see it in your inbox, please check your spam folder.</p>
            </div>
            
            <div class="info-card animate-slide-up delay-200">
                <div class="info-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3>We'll Contact You</h3>
                <p>Our travel coordinator will call you within 24 hours to finalize your itinerary and answer any questions.</p>
            </div>
            
            <div class="info-card animate-slide-up delay-400">
                <div class="info-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3>Flexible Dates</h3>
                <p>Need to change your travel dates? No problem! Contact us up to 48 hours before departure for free changes.</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Support -->
<section class="support-section section-padding">
    <div class="container">
        <div class="support-content text-center">
            <h2 class="section-title animate-fade-up">Need Immediate Assistance?</h2>
            <p class="section-description animate-fade-up delay-200">Our customer support team is here to help you with any questions or concerns</p>
            
            <div class="support-options animate-fade-up delay-400">
                <div class="support-option">
                    <div class="support-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h4>Call Us</h4>
                    <p>Speak directly with our travel experts</p>
                    <a href="tel:+919876543210" class="btn btn-outline">+91 9876543210</a>
                </div>
                
                <div class="support-option">
                    <div class="support-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h4>WhatsApp</h4>
                    <p>Quick responses via WhatsApp chat</p>
                    <a href="https://wa.me/919876543210" target="_blank" class="btn btn-outline">Chat Now</a>
                </div>
                
                <div class="support-option">
                    <div class="support-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email</h4>
                    <p>Send us your queries anytime</p>
                    <a href="mailto:info@kashmirjunction.com" class="btn btn-outline">Email Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Social Sharing -->
<section class="social-sharing section-padding bg-primary">
    <div class="container">
        <div class="sharing-content text-center">
            <h2 class="sharing-title animate-fade-up">Share Your Excitement!</h2>
            <p class="sharing-subtitle animate-fade-up delay-200">Tell your friends and family about your upcoming Kashmir adventure</p>
            
            <div class="sharing-buttons animate-fade-up delay-400">
                <a href="#" onclick="shareOnFacebook()" class="share-btn facebook">
                    <i class="fab fa-facebook-f"></i>
                    Facebook
                </a>
                <a href="#" onclick="shareOnTwitter()" class="share-btn twitter">
                    <i class="fab fa-twitter"></i>
                    Twitter
                </a>
                <a href="#" onclick="shareOnWhatsApp()" class="share-btn whatsapp">
                    <i class="fab fa-whatsapp"></i>
                    WhatsApp
                </a>
                <a href="#" onclick="shareOnInstagram()" class="share-btn instagram">
                    <i class="fab fa-instagram"></i>
                    Instagram
                </a>
            </div>
        </div>
    </div>
</section>

<style>
/* Success Page Styles */
.success-hero {
    background: linear-gradient(135deg, var(--success-color) 0%, var(--primary-color) 100%);
    color: var(--text-light);
    padding: 120px 0 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.success-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('/assets/img/patterns/celebration.svg') repeat;
    opacity: 0.1;
    z-index: 0;
}

.success-content {
    position: relative;
    z-index: 1;
}

.success-icon {
    font-size: 5rem;
    color: var(--text-light);
    margin-bottom: 2rem;
    display: inline-block;
}

.success-title {
    font-size: clamp(2.5rem, 6vw, 4rem);
    margin-bottom: 1rem;
    color: var(--text-light);
}

.success-subtitle {
    font-size: 1.25rem;
    margin-bottom: 3rem;
    opacity: 0.9;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.confirmation-box {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: var(--border-radius);
    padding: 2rem;
    margin-bottom: 2rem;
    text-align: left;
}

.confirmation-box h3 {
    color: var(--text-light);
    text-align: center;
    margin-bottom: 2rem;
}

.next-steps {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.step {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.step-number {
    width: 40px;
    height: 40px;
    background: var(--secondary-color);
    color: var(--text-light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    flex-shrink: 0;
}

.step-content h4 {
    color: var(--text-light);
    margin-bottom: 0.5rem;
}

.step-content p {
    color: rgba(255, 255, 255, 0.9);
    margin: 0;
}

.success-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

/* Info Cards */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.info-card {
    background: var(--bg-white);
    padding: 2rem;
    border-radius: var(--border-radius);
    text-align: center;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.info-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--success-color), var(--primary-color));
    color: var(--text-light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin: 0 auto 1.5rem;
}

.info-card h3 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

/* Support Section */
.support-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.support-option {
    text-align: center;
    padding: 2rem;
}

.support-icon {
    width: 80px;
    height: 80px;
    background: var(--bg-light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: var(--primary-color);
    margin: 0 auto 1rem;
}

.support-option h4 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.support-option p {
    margin-bottom: 1.5rem;
    color: var(--text-secondary);
}

/* Social Sharing */
.social-sharing {
    text-align: center;
}

.sharing-title {
    color: var(--text-light);
    margin-bottom: 1rem;
}

.sharing-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.125rem;
    margin-bottom: 2rem;
}

.sharing-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.share-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 12px 24px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition);
    color: var(--text-light);
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.share-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
    border-color: var(--text-light);
}

.share-btn.facebook:hover { background: #1877F2; border-color: #1877F2; }
.share-btn.twitter:hover { background: #1DA1F2; border-color: #1DA1F2; }
.share-btn.whatsapp:hover { background: #25D366; border-color: #25D366; }
.share-btn.instagram:hover { background: #E4405F; border-color: #E4405F; }

/* Responsive Design */
@media (max-width: 768px) {
    .next-steps {
        gap: 1rem;
    }
    
    .step {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .success-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .sharing-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .share-btn {
        width: 200px;
        justify-content: center;
    }
}
</style>

<script>
// Social Sharing Functions
function shareOnFacebook() {
    const url = encodeURIComponent(window.location.origin + '/KashmirJunction/');
    const text = encodeURIComponent('Just booked my Kashmir adventure with Kashmir Junction! Can\'t wait for this amazing experience! 🏔️');
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}&quote=${text}`, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
    const url = encodeURIComponent(window.location.origin + '/KashmirJunction/');
    const text = encodeURIComponent('Just booked my Kashmir adventure with @KashmirJunction! Can\'t wait for this amazing experience! 🏔️ #Kashmir #Travel');
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
}

function shareOnWhatsApp() {
    const text = encodeURIComponent('Just booked my Kashmir adventure with Kashmir Junction! Can\'t wait for this amazing experience! 🏔️\n\nCheck out their packages: ' + window.location.origin + '/KashmirJunction/');
    window.open(`https://wa.me/?text=${text}`, '_blank');
}

function shareOnInstagram() {
    // Instagram doesn't support direct URL sharing, so we'll copy to clipboard
    const text = 'Just booked my Kashmir adventure with Kashmir Junction! Can\'t wait for this amazing experience! 🏔️\n\n#Kashmir #Travel #KashmirJunction';
    
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Caption copied to clipboard! You can now paste it in your Instagram post.');
        });
    } else {
        prompt('Copy this text for your Instagram post:', text);
    }
}
</script>