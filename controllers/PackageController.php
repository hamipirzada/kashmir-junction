<?php
require_once 'controllers/BaseController.php';
require_once 'models/Package.php';

class PackageController extends BaseController {
    
    public function index() {
        $packageModel = new Package($this->db);
        $packages = $packageModel->getAll();
        
        $this->render('packages/index', [
            'packages' => $packages,
            'title' => 'Tour Packages - Kashmir Junction'
        ]);
    }
    
    public function show($id) {
        error_log("PackageController::show called with id: $id");
        
        $packageModel = new Package($this->db);
        $package = $packageModel->getById($id);
        
        error_log("Package found: " . ($package ? "YES" : "NO"));
        if ($package) {
            error_log("Package title: " . $package['title']);
        }
        
        if (!$package) {
            error_log("Redirecting to packages page");
            $this->redirect('/packages');
            return;
        }
        
        error_log("Rendering package show page");
        $this->render('packages/show', [
            'package' => $package,
            'title' => $package['title'] . ' - Kashmir Junction'
        ]);
    }
}
?>