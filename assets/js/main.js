// Kashmir Junction - Main JavaScript

// Hero Slider Component
function heroSlider() {
    return {
        init() {
            new Swiper('.hero-slider', {
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
                speed: 1000,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
            });
        }
    }
}

// Seasons Slider Component
function seasonsSlider() {
    return {
        init() {
            new Swiper('.seasons-carousel', {
                loop: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                speed: 800,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    768: {
                        slidesPerView: 1,
                    },
                    1024: {
                        slidesPerView: 1,
                    }
                }
            });
        }
    }
}

// Reviews Slider Component
function reviewsSlider() {
    return {
        init() {
            new Swiper('.reviews-carousel', {
                loop: true,
                autoplay: {
                    delay: 3500,
                    disableOnInteraction: false,
                },
                speed: 600,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    640: {
                        slidesPerView: 1,
                        spaceBetween: 20,
                    },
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

// Smooth Scroll for Anchor Links
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offsetTop = target.offsetTop - 80; // Account for fixed navbar
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Intersection Observer for Scroll Animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                
                // Special handling for counters
                if (entry.target.classList.contains('counter')) {
                    animateCounter(entry.target);
                }
            }
        });
    }, observerOptions);

    // Observe elements with scroll animation classes
    document.querySelectorAll('.fade-in-on-scroll, .counter').forEach(el => {
        observer.observe(el);
    });

    // Mobile Menu Toggle
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('nav-menu-active');
            navToggle.classList.toggle('active');
        });

        // Close mobile menu when clicking on a link
        navMenu.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('nav-menu-active');
                navToggle.classList.remove('active');
            });
        });
    }

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(e) {
        if (navMenu && navToggle && 
            !navMenu.contains(e.target) && 
            !navToggle.contains(e.target)) {
            navMenu.classList.remove('nav-menu-active');
            navToggle.classList.remove('active');
        }
    });

    // Navbar scroll effect
    let lastScrollTop = 0;
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }

        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    });

    // Add loading animation to images
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('shimmer');
                img.classList.add('fade-in-on-scroll');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => {
        img.classList.add('shimmer');
        imageObserver.observe(img);
    });
});

// Counter Animation Function
function animateCounter(element) {
    const target = parseInt(element.dataset.target);
    const duration = 2000; // Animation duration in milliseconds
    const increment = target / (duration / 16); // 60 FPS
    let current = 0;

    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current);
    }, 16);
}

// Utility Functions
const Utils = {
    // Debounce function for performance optimization
    debounce: function(func, wait, immediate) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                timeout = null;
                if (!immediate) func(...args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func(...args);
        };
    },

    // Throttle function for scroll events
    throttle: function(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        }
    },

    // Check if element is in viewport
    isInViewport: function(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    },

    // Format currency
    formatCurrency: function(amount) {
        return new Intl.NumberFormat('en-IN', {
            style: 'currency',
            currency: 'INR'
        }).format(amount);
    },

    // Format date
    formatDate: function(date) {
        return new Intl.DateTimeFormat('en-IN', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        }).format(new Date(date));
    }
};

// Form Validation
class FormValidator {
    constructor(form) {
        this.form = form;
        this.errors = {};
        this.init();
    }

    init() {
        this.form.addEventListener('submit', (e) => {
            if (!this.validate()) {
                e.preventDefault();
                this.displayErrors();
            }
        });

        // Real-time validation
        this.form.querySelectorAll('input, textarea, select').forEach(field => {
            field.addEventListener('blur', () => {
                this.validateField(field);
            });
        });
    }

    validate() {
        this.errors = {};
        const fields = this.form.querySelectorAll('[required]');
        
        fields.forEach(field => {
            this.validateField(field);
        });

        return Object.keys(this.errors).length === 0;
    }

    validateField(field) {
        const value = field.value.trim();
        const name = field.name;

        // Remove existing error
        delete this.errors[name];
        field.classList.remove('error');

        // Required validation
        if (field.hasAttribute('required') && !value) {
            this.errors[name] = `${this.getFieldLabel(field)} is required`;
            field.classList.add('error');
            return;
        }

        // Email validation
        if (field.type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                this.errors[name] = 'Please enter a valid email address';
                field.classList.add('error');
            }
        }

        // Phone validation
        if (field.type === 'tel' && value) {
            const phoneRegex = /^[0-9]{10}$/;
            if (!phoneRegex.test(value.replace(/\D/g, ''))) {
                this.errors[name] = 'Please enter a valid 10-digit phone number';
                field.classList.add('error');
            }
        }

        // Date validation
        if (field.type === 'date' && value) {
            const selectedDate = new Date(value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                this.errors[name] = 'Please select a future date';
                field.classList.add('error');
            }
        }
    }

    getFieldLabel(field) {
        const label = this.form.querySelector(`label[for="${field.id}"]`);
        return label ? label.textContent.replace('*', '').trim() : field.name;
    }

    displayErrors() {
        // Clear existing error messages
        this.form.querySelectorAll('.error-message').forEach(msg => msg.remove());

        // Display new errors
        Object.keys(this.errors).forEach(fieldName => {
            const field = this.form.querySelector(`[name="${fieldName}"]`);
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.textContent = this.errors[fieldName];
            field.parentNode.insertBefore(errorDiv, field.nextSibling);
        });
    }
}

// Initialize form validation for all forms
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('form').forEach(form => {
        new FormValidator(form);
    });
});

// Performance optimization: Preload critical images
// Note: Currently using CSS gradients for hero backgrounds
// const preloadImages = [
//     '/assets/img/hero/spring.jpg',
//     '/assets/img/hero/summer.jpg',
//     '/assets/img/hero/autumn.jpg',
//     '/assets/img/hero/winter.jpg'
// ];
//
// preloadImages.forEach(imageSrc => {
//     const img = new Image();
//     img.src = imageSrc;
// });

// Modal functionality for package details and booking
let currentPackageData = null;

function openPackageModal(packageData) {
    currentPackageData = packageData;
    
    // Get price from pricing structure
    const pricing = packageData.pricing || {};
    const firstPricingKey = Object.keys(pricing)[0];
    const packagePrice = pricing[firstPricingKey] ? pricing[firstPricingKey].price : 0;
    
    document.getElementById('modalPackageTitle').textContent = packageData.title;
    document.getElementById('modalPackageSeason').textContent = packageData.season;
    document.getElementById('modalPackageDuration').textContent = packageData.duration;
    document.getElementById('modalPackagePrice').textContent = formatPrice(packagePrice);
    document.getElementById('modalPackageDescription').textContent = packageData.full_description || packageData.short_description;
    
    // Format what's included
    const includedContainer = document.getElementById('modalPackageIncluded');
    const includedItems = packageData.what_included ? packageData.what_included.split(',') : [];
    includedContainer.innerHTML = includedItems.map(item => 
        `<div class="included-item"><i class="fas fa-check"></i> ${item.trim()}</div>`
    ).join('');
    
    // Format itinerary
    const itineraryContainer = document.getElementById('modalPackageItinerary');
    const itineraryItems = packageData.itinerary ? packageData.itinerary.split('\n') : [];
    itineraryContainer.innerHTML = itineraryItems.map(item => 
        `<div class="itinerary-item">${item.trim()}</div>`
    ).join('');
    
    document.getElementById('packageModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closePackageModal() {
    document.getElementById('packageModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function openBookingModal(packageData) {
    currentPackageData = packageData;
    
    // Get price from pricing structure
    const pricing = packageData.pricing || {};
    const firstPricingKey = Object.keys(pricing)[0];
    const packagePrice = pricing[firstPricingKey] ? pricing[firstPricingKey].price : 0;
    
    document.getElementById('bookingPackageTitle').textContent = packageData.title;
    document.getElementById('bookingPackageId').value = packageData.id;
    document.getElementById('summaryPackageTitle').textContent = packageData.title;
    document.getElementById('summaryPackageDuration').textContent = packageData.duration;
    document.getElementById('summaryPackagePrice').textContent = formatPrice(packagePrice);
    document.getElementById('summaryAdvancePayment').textContent = '₹' + formatPrice(packageData.advance_payment || 8000);
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('preferredDate').min = today;
    
    document.getElementById('bookingModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeBookingModal() {
    document.getElementById('bookingModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    
    // Clear form
    document.getElementById('bookingForm').reset();
}

function switchToBookingModal() {
    closePackageModal();
    setTimeout(() => {
        openBookingModal(currentPackageData);
    }, 300);
}

function formatPrice(price) {
    return new Intl.NumberFormat('en-IN').format(price);
}


async function submitBooking(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    // Add loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Submitting...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch('/booking/submit', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Booking submitted successfully! We will contact you soon to confirm your booking.');
            closeBookingModal();
        } else {
            alert('There was an error submitting your booking. Please try again or contact us directly.');
        }
    } catch (error) {
        console.error('Booking submission error:', error);
        alert('There was an error submitting your booking. Please try again or contact us directly.');
    } finally {
        // Reset button state
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    }
}

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        closePackageModal();
        closeBookingModal();
        closeGeneralBookingModal();
    }
});

// Close modals with escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePackageModal();
        closeBookingModal();
        closeGeneralBookingModal();
    }
});

// General booking modal functions (from navbar)
function openGeneralBookingModal() {
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('generalPreferredDate').min = today;
    
    document.getElementById('generalBookingModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeGeneralBookingModal() {
    document.getElementById('generalBookingModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    
    // Clear form
    document.getElementById('generalBookingForm').reset();
}

async function submitGeneralBooking(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    // Add loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Submitting...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch('/booking/submit', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Booking submitted successfully! We will contact you soon to confirm your booking.');
            closeGeneralBookingModal();
        } else {
            alert('There was an error submitting your booking. Please try again or contact us directly.');
        }
    } catch (error) {
        console.error('General booking submission error:', error);
        alert('There was an error submitting your booking. Please try again or contact us directly.');
    } finally {
        // Reset button state
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    }
}

// Export for use in other modules
window.Utils = Utils;
window.FormValidator = FormValidator;