<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Kashmir Junction'; ?></title>
    <meta name="description" content="Discover Kashmir like never before with our premium tour packages. Experience the beauty of Kashmir across all seasons with expert local guides.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/img/logo.png">
    <link rel="shortcut icon" type="image/png" href="/assets/img/logo.png">
    <link rel="apple-touch-icon" href="/assets/img/logo.png">
    
    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/animations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Page-specific CSS -->
    <?php 
    $currentPage = basename($_SERVER['REQUEST_URI'], '.php');
    $pageCSS = [
        'packages' => '/assets/css/packages.css',
        'about' => '/assets/css/about.css',
        'contact' => '/assets/css/contact.css'
    ];
    
    if (isset($pageCSS[$currentPage])) {
        echo '<link rel="stylesheet" href="' . $pageCSS[$currentPage] . '">';
    }
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Swiper.js -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css">
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" x-data="{ open: false, scrolled: false }" 
         x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)"
         :class="{ 'navbar-scrolled': scrolled }">
        <div class="container">
            <div class="nav-brand">
                <a href="/">
                    <img src="/assets/img/logo.png" alt="Kashmir Junction" class="logo">
                </a>
            </div>
            
            <div class="nav-menu" :class="{ 'nav-menu-active': open }">
                <a href="/" class="nav-link">Home</a>
                <a href="/about" class="nav-link">About</a>
                <a href="/contact" class="nav-link">Contact</a>
                <button onclick="openGeneralBookingModal()" class="nav-link nav-cta">Book Now</button>
            </div>
            
            <div class="nav-toggle" @click="open = !open">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php echo $content; ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-brand">
                        <img src="/assets/img/logo.png" alt="Kashmir Junction" class="footer-logo">
                        <p>Your gateway to experiencing the paradise of Kashmir across all seasons.</p>
                    </div>
                    <div class="social-links">
                        <a href="https://www.facebook.com/profile.php?id=61578931626315" target="_blank"><i class="fab fa-facebook"></i></a>
                        <a href="https://www.instagram.com/kashmirjunction_?igsh=MXkybDY3ZXQxemloYQ==" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/about">About Us</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-phone"></i> +91 7006000906</p>
                        <p><i class="fas fa-envelope"></i> info@kashmirjunction.com</p>
                        <p><i class="fas fa-map-marker-alt"></i> Model Town-D, Sopore, J&K, 193201</p>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Kashmir Junction. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Collapsible Social Media Widget -->
    <div class="social-media-widget" x-data="{ expanded: false }" @mouseenter="expanded = true" @mouseleave="expanded = false">
        <div class="social-trigger" :class="{ 'expanded': expanded }">
            <i class="fas fa-share-alt"></i>
        </div>
        <div class="social-icons-container" :class="{ 'expanded': expanded }">
            <a href="https://wa.me/917006000906" target="_blank" class="social-icon whatsapp" title="WhatsApp">
                <i class="fab fa-whatsapp"></i>
            </a>
            <a href="https://www.facebook.com/profile.php?id=61578931626315" target="_blank" class="social-icon facebook" title="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://www.instagram.com/kashmirjunction_?igsh=MXkybDY3ZXQxemloYQ==" target="_blank" class="social-icon instagram" title="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://twitter.com" target="_blank" class="social-icon twitter" title="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="mailto:info@kashmirjunction.com" class="social-icon email" title="Email">
                <i class="fas fa-envelope"></i>
            </a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="/assets/js/main.js"></script>
    <script src="/assets/js/animations.js"></script>
</body>
</html>