<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Define the core paths
// Define them as absolute paths to ensure that require_once works as expected

// DIRECTORY_SEPARATOR is a PHP pre-defined constant: (\ for Windows, / for Unix)
defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR);

// Corrected SITE_ROOT definition
defined('SITE_ROOT') ? null : define('SITE_ROOT', $_SERVER['DOCUMENT_ROOT'] . DS . 'careers');

// Define the library path
defined('LIB_PATH') ? null : define('LIB_PATH', SITE_ROOT . DS . 'include');

// Load the database configuration first
$required_files = [
    "config.php",
    "function.php",
    "session.php",
    "accounts.php",
    "autonumbers.php",
    "companies.php",
    "job.php",
    "employees.php",
    "categories.php",
    "applicant.php",
    "jobregistration.php",
    "database.php"
];

// Require each necessary file
foreach ($required_files as $file) {
    $file_path = LIB_PATH . DS . $file;
    
    if (file_exists($file_path)) {
        require_once $file_path;
    } else {
        die("Error: Missing required file - " . $file);
    }
}
?>
