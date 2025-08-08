<?php
require_once 'controllers/BaseController.php';

class HomeController extends BaseController {
    
    private function getPackages() {
        return include 'data/packages.php';
    }
    
    public function index() {
        $allPackages = $this->getPackages();
        $featuredPackages = array_filter($allPackages, function($package) {
            return $package['is_featured'] && $package['is_active'];
        });
        
        $this->render('home/index', [
            'featuredPackages' => $featuredPackages,
            'title' => 'Kashmir Junction - Discover Kashmir Like Never Before'
        ]);
    }
}
?>