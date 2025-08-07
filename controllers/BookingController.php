<?php
require_once 'controllers/BaseController.php';
require_once 'models/Package.php';
require_once 'models/Booking.php';
require_once 'hooks/BookingHooks.php';

class BookingController extends BaseController {
    
    public function show($package_id) {
        error_log("BookingController::show called with package_id: $package_id");
        
        $packageModel = new Package($this->db);
        $package = $packageModel->getById($package_id);
        
        error_log("Package found for booking: " . ($package ? "YES" : "NO"));
        if ($package) {
            error_log("Package title for booking: " . $package['title']);
        }
        
        if (!$package) {
            error_log("Redirecting to packages page from booking");
            $this->redirect('/packages');
            return;
        }
        
        error_log("Rendering booking form");
        $this->render('booking/form', [
            'package' => $package,
            'title' => 'Book ' . $package['title'] . ' - Kashmir Junction'
        ]);
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/packages');
            return;
        }
        
        $bookingData = [
            'package_id' => $_POST['package_id'],
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'],
            'preferred_date' => $_POST['preferred_date'],
            'notes' => $_POST['notes'] ?? ''
        ];
        
        // Execute pre-booking hook
        BookingHooks::beforeBooking($bookingData);
        
        $bookingModel = new Booking($this->db);
        $success = $bookingModel->create($bookingData);
        
        if ($success) {
            // Execute post-booking hook
            BookingHooks::afterBooking($bookingData);
            
            $this->redirect('/booking/success');
        } else {
            $this->redirect('/booking/error');
        }
    }
    
    public function success() {
        $this->render('booking/success', [
            'title' => 'Booking Successful - Kashmir Junction'
        ]);
    }
    
    public function error() {
        $this->render('booking/error', [
            'title' => 'Booking Error - Kashmir Junction'
        ]);
    }
}
?>