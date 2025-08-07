<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'kashmir_junction');
define('DB_USER', 'postgres');
define('DB_PASS', 'password');
define('BASE_URL', 'http://localhost/KashmirJunction/');
define('ADMIN_URL', BASE_URL . 'admin/');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session start
session_start();
?>