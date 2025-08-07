<?php
require_once 'controllers/BaseController.php';
require_once 'models/Package.php';
require_once 'models/Booking.php';

class AdminController extends BaseController {
    
    public function __construct() {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        parent::__construct();
        
        // Check if user is logged in for protected routes
        $this->checkAdminAuth();
    }
    
    private function checkAdminAuth() {
        $currentRoute = $_SERVER['REQUEST_URI'];
        
        error_log("AdminController: Checking auth for route: $currentRoute");
        error_log("AdminController: Session admin_logged_in = " . (isset($_SESSION['admin_logged_in']) ? $_SESSION['admin_logged_in'] : 'not set'));
        
        // Allow access to login page and main admin page (which shows login) without authentication
        if ($currentRoute === '/admin' || strpos($currentRoute, '/admin/login') !== false) {
            error_log("AdminController: Allowing access to public admin route");
            return;
        }
        
        // Check if admin is logged in
        if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
            error_log("AdminController: Not logged in, redirecting to /admin");
            $this->redirect('/admin');
        }
        
        error_log("AdminController: User authenticated, proceeding");
    }
    
    public function login() {
        // If already logged in, redirect to dashboard
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
            $this->redirect('/admin/dashboard');
        }
        
        $this->render('admin/login', [
            'title' => 'Admin Login - Kashmir Junction'
        ]);
    }
    
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin');
            return;
        }
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Query admin user from database
        $query = "SELECT * FROM admin_users WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && password_verify($password, $admin['password'])) {
            // Set session variables
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            
            $this->redirect('/admin/dashboard');
        } else {
            $_SESSION['login_error'] = 'Invalid email or password';
            $this->redirect('/admin');
        }
    }
    
    public function logout() {
        // Clear admin session
        unset($_SESSION['admin_logged_in']);
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_name']);
        unset($_SESSION['admin_email']);
        
        $_SESSION['logout_message'] = 'You have been logged out successfully';
        $this->redirect('/admin');
    }
    
    public function dashboard() {
        // Get dashboard statistics
        $packageModel = new Package($this->db);
        $bookingModel = new Booking($this->db);
        
        $totalPackages = $this->getTotalPackages();
        $totalBookings = $this->getTotalBookings();
        $recentBookings = $bookingModel->getAll();
        $monthlyRevenue = $this->getMonthlyRevenue();
        
        // Get recent bookings (last 5)
        $recentBookings = array_slice($recentBookings, 0, 5);
        
        $this->render('admin/dashboard', [
            'title' => 'Admin Dashboard - Kashmir Junction',
            'totalPackages' => $totalPackages,
            'totalBookings' => $totalBookings,
            'recentBookings' => $recentBookings,
            'monthlyRevenue' => $monthlyRevenue
        ]);
    }
    
    public function bookings() {
        $bookingModel = new Booking($this->db);
        $bookings = $bookingModel->getAll();
        
        $this->render('admin/bookings', [
            'title' => 'Manage Bookings - Kashmir Junction Admin',
            'bookings' => $bookings
        ]);
    }
    
    public function packages() {
        $packageModel = new Package($this->db);
        $packages = $packageModel->getAll();
        
        $this->render('admin/packages', [
            'title' => 'Manage Packages - Kashmir Junction Admin',
            'packages' => $packages
        ]);
    }
    
    public function addPackage() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $packageData = [
                'title' => $_POST['title'],
                'slug' => $this->generateSlug($_POST['title']),
                'short_description' => $_POST['short_description'],
                'full_description' => $_POST['full_description'],
                'itinerary' => $_POST['itinerary'],
                'price' => $_POST['price'],
                'duration' => $_POST['duration'],
                'season' => $_POST['season'],
                'what_included' => $_POST['what_included'],
                'images' => json_encode(['default.jpg']), // Default image, would be updated with file upload
                'is_featured' => isset($_POST['is_featured']) ? true : false
            ];
            
            $packageModel = new Package($this->db);
            $success = $packageModel->create($packageData);
            
            if ($success) {
                $_SESSION['admin_success'] = 'Package added successfully';
            } else {
                $_SESSION['admin_error'] = 'Error adding package';
            }
            
            $this->redirect('/admin/packages');
        }
        
        $this->render('admin/add-package', [
            'title' => 'Add Package - Kashmir Junction Admin'
        ]);
    }
    
    public function editPackage($id) {
        $packageModel = new Package($this->db);
        $package = $packageModel->getById($id);
        
        if (!$package) {
            $_SESSION['admin_error'] = 'Package not found';
            $this->redirect('/admin/packages');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $packageData = [
                'title' => $_POST['title'],
                'slug' => $this->generateSlug($_POST['title']),
                'short_description' => $_POST['short_description'],
                'full_description' => $_POST['full_description'],
                'itinerary' => $_POST['itinerary'],
                'price' => $_POST['price'],
                'duration' => $_POST['duration'],
                'season' => $_POST['season'],
                'what_included' => $_POST['what_included'],
                'images' => $package['images'], // Keep existing images for now
                'is_featured' => isset($_POST['is_featured']) ? true : false
            ];
            
            $success = $packageModel->update($id, $packageData);
            
            if ($success) {
                $_SESSION['admin_success'] = 'Package updated successfully';
            } else {
                $_SESSION['admin_error'] = 'Error updating package';
            }
            
            $this->redirect('/admin/packages');
        }
        
        $this->render('admin/edit-package', [
            'title' => 'Edit Package - Kashmir Junction Admin',
            'package' => $package
        ]);
    }
    
    public function deletePackage($id) {
        $packageModel = new Package($this->db);
        $success = $packageModel->delete($id);
        
        if ($success) {
            $_SESSION['admin_success'] = 'Package deleted successfully';
        } else {
            $_SESSION['admin_error'] = 'Error deleting package';
        }
        
        $this->redirect('/admin/packages');
    }
    
    public function updateBookingStatus($id, $status) {
        $bookingModel = new Booking($this->db);
        $success = $bookingModel->updateStatus($id, $status);
        
        if ($success) {
            $this->json(['success' => true, 'message' => 'Booking status updated']);
        } else {
            $this->json(['success' => false, 'message' => 'Error updating status']);
        }
    }
    
    // Helper Methods
    private function getTotalPackages() {
        $query = "SELECT COUNT(*) FROM tour_packages WHERE is_active = true";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    private function getTotalBookings() {
        $query = "SELECT COUNT(*) FROM bookings";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    private function getMonthlyRevenue() {
        $query = "SELECT SUM(p.price) as revenue 
                  FROM bookings b 
                  JOIN tour_packages p ON b.package_id = p.id 
                  WHERE EXTRACT(MONTH FROM b.created_at) = EXTRACT(MONTH FROM CURRENT_DATE)
                  AND EXTRACT(YEAR FROM b.created_at) = EXTRACT(YEAR FROM CURRENT_DATE)";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['revenue'] ?? 0;
    }
    
    private function generateSlug($title) {
        $slug = strtolower($title);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug;
    }
}
?>