<?php
class BaseController {
    protected $db;
    
    public function __construct() {
        require_once 'models/Database.php';
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    protected function render($view, $data = []) {
        extract($data);
        ob_start();
        include "views/{$view}.php";
        $content = ob_get_clean();
        
        if (strpos($view, 'admin/') === 0) {
            include 'views/layouts/admin.php';
        } else {
            include 'views/layouts/main.php';
        }
    }
    
    protected function redirect($url) {
        header("Location: {$url}");
        exit();
    }
    
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}
?>