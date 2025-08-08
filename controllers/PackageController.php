<?php
require_once 'controllers/BaseController.php';

class PackageController extends BaseController {
    
    private function getPackages() {
        return include 'data/packages.php';
    }
    
    private function getPackageById($id) {
        $packages = $this->getPackages();
        foreach ($packages as $package) {
            if ($package['id'] == $id && $package['is_active']) {
                return $package;
            }
        }
        return null;
    }
    
    public function index() {
        $packages = array_filter($this->getPackages(), function($package) {
            return $package['is_active'];
        });
        
        $this->render('packages/index', [
            'packages' => $packages,
            'title' => 'Tour Packages - Kashmir Junction'
        ]);
    }
    
    public function show($id) {
        $package = $this->getPackageById($id);
        
        if (!$package) {
            $this->redirect('/packages');
            return;
        }
        
        $this->render('packages/show', [
            'package' => $package,
            'title' => $package['title'] . ' - Kashmir Junction'
        ]);
    }
}
?>