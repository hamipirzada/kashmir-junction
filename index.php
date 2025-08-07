<?php
require_once 'config/config.php';
require_once 'routes/Router.php';

$router = new Router();

// Public routes
$router->addRoute('GET', '/', 'HomeController', 'index');
$router->addRoute('GET', '/packages', 'PackageController', 'index');
$router->addRoute('GET', '/packages/', 'PackageController', 'index'); // Handle trailing slash
$router->addRoute('GET', '/package/{id}', 'PackageController', 'show');
$router->addRoute('GET', '/book/{package_id}', 'BookingController', 'show');
$router->addRoute('POST', '/book', 'BookingController', 'store');
$router->addRoute('GET', '/booking/success', 'BookingController', 'success');
$router->addRoute('GET', '/booking/error', 'BookingController', 'error');
$router->addRoute('GET', '/about', 'PageController', 'about');
$router->addRoute('GET', '/about/', 'PageController', 'about'); // Handle trailing slash
$router->addRoute('GET', '/contact', 'PageController', 'contact');
$router->addRoute('GET', '/contact/', 'PageController', 'contact'); // Handle trailing slash
$router->addRoute('POST', '/contact', 'PageController', 'contactSubmit');

// Admin routes
$router->addRoute('GET', '/admin', 'AdminController', 'login');
$router->addRoute('GET', '/admin/', 'AdminController', 'login'); // Handle trailing slash
$router->addRoute('POST', '/admin/login', 'AdminController', 'authenticate');
$router->addRoute('GET', '/admin/dashboard', 'AdminController', 'dashboard');
$router->addRoute('GET', '/admin/bookings', 'AdminController', 'bookings');
$router->addRoute('GET', '/admin/packages', 'AdminController', 'packages');
$router->addRoute('POST', '/admin/logout', 'AdminController', 'logout');

$router->dispatch();
?>