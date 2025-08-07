<?php
require_once 'controllers/BaseController.php';
require_once 'models/Package.php';

class HomeController extends BaseController {
    
    public function index() {
        $packageModel = new Package($this->db);
        $featuredPackages = $packageModel->getAll(true);
        
        $this->render('home/index', [
            'featuredPackages' => $featuredPackages,
            'title' => 'Kashmir Junction - Discover Kashmir Like Never Before'
        ]);
    }
}
?>