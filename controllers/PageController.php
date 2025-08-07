<?php
require_once 'controllers/BaseController.php';

class PageController extends BaseController {
    
    public function about() {
        $this->render('pages/about', [
            'title' => 'About Us - Kashmir Junction'
        ]);
    }
    
    public function contact() {
        $this->render('pages/contact', [
            'title' => 'Contact Us - Kashmir Junction'
        ]);
    }
    
    public function contactSubmit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/contact');
            return;
        }
        
        $contactData = [
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'] ?? '',
            'subject' => $_POST['subject'],
            'message' => $_POST['message'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Here you would typically save to database or send email
        // For now, we'll just log it
        error_log("Contact form submission: " . json_encode($contactData));
        
        // Set success message in session
        $_SESSION['contact_success'] = true;
        
        $this->redirect('/contact#success');
    }
}
?>