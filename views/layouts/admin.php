<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Admin Panel - Kashmir Junction'; ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="admin-body">
    <!-- Admin Sidebar -->
    <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
    <aside class="admin-sidebar" x-data="{ collapsed: false }">
        <div class="sidebar-header">
            <div class="sidebar-brand" :class="{ 'collapsed': collapsed }">
                <img src="/assets/img/logo.png" alt="Kashmir Junction" class="sidebar-logo">
                <span class="brand-text" x-show="!collapsed">Kashmir Junction</span>
            </div>
            <button class="sidebar-toggle" @click="collapsed = !collapsed">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <nav class="sidebar-nav">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="/KashmirJunction/admin/dashboard" class="nav-link" :class="{ 'collapsed': collapsed }">
                        <i class="fas fa-tachometer-alt"></i>
                        <span x-show="!collapsed">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/KashmirJunction/admin/bookings" class="nav-link" :class="{ 'collapsed': collapsed }">
                        <i class="fas fa-calendar-check"></i>
                        <span x-show="!collapsed">Bookings</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/KashmirJunction/admin/packages" class="nav-link" :class="{ 'collapsed': collapsed }">
                        <i class="fas fa-box"></i>
                        <span x-show="!collapsed">Packages</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="sidebar-footer">
            <div class="admin-info" :class="{ 'collapsed': collapsed }">
                <div class="admin-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="admin-details" x-show="!collapsed">
                    <span class="admin-name"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
                    <span class="admin-role">Administrator</span>
                </div>
            </div>
            
            <form action="/KashmirJunction/admin/logout" method="POST" class="logout-form">
                <button type="submit" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span x-show="!collapsed">Logout</span>
                </button>
            </form>
        </div>
    </aside>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main class="admin-main" :class="{ 'sidebar-collapsed': collapsed }">
        <!-- Admin Header -->
        <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
        <header class="admin-header">
            <div class="header-left">
                <h1 class="page-title">
                    <?php 
                    $pageTitles = [
                        'dashboard' => 'Dashboard',
                        'bookings' => 'Bookings',
                        'packages' => 'Packages'
                    ];
                    
                    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                    foreach($pageTitles as $path => $pageTitle) {
                        if(strpos($currentPath, $path) !== false) {
                            echo $pageTitle;
                            break;
                        }
                    }
                    ?>
                </h1>
            </div>
            
            <div class="header-right">
                <div class="header-actions">
                    <a href="/KashmirJunction/" target="_blank" class="btn btn-outline btn-sm">
                        <i class="fas fa-external-link-alt"></i>
                        View Site
                    </a>
                    
                    <div class="notifications" x-data="{ open: false }">
                        <button class="notification-btn" @click="open = !open">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">3</span>
                        </button>
                        
                        <div class="notification-dropdown" x-show="open" @click.outside="open = false">
                            <div class="notification-header">
                                <h4>Notifications</h4>
                            </div>
                            <div class="notification-list">
                                <div class="notification-item">
                                    <i class="fas fa-calendar-plus"></i>
                                    <div class="notification-content">
                                        <p>New booking received</p>
                                        <small>2 minutes ago</small>
                                    </div>
                                </div>
                                <div class="notification-item">
                                    <i class="fas fa-envelope"></i>
                                    <div class="notification-content">
                                        <p>Contact form submission</p>
                                        <small>1 hour ago</small>
                                    </div>
                                </div>
                                <div class="notification-item">
                                    <i class="fas fa-star"></i>
                                    <div class="notification-content">
                                        <p>New customer review</p>
                                        <small>3 hours ago</small>
                                    </div>
                                </div>
                            </div>
                            <div class="notification-footer">
                                <a href="#" class="view-all">View All</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <?php endif; ?>
        
        <!-- Alert Messages -->
        <?php if(isset($_SESSION['admin_success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo $_SESSION['admin_success']; unset($_SESSION['admin_success']); ?>
        </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['admin_error'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $_SESSION['admin_error']; unset($_SESSION['admin_error']); ?>
        </div>
        <?php endif; ?>
        
        <!-- Page Content -->
        <div class="admin-content">
            <?php echo $content; ?>
        </div>
    </main>
    
    <!-- Admin Scripts -->
    <script src="/KashmirJunction/assets/js/admin.js"></script>
</body>
</html>