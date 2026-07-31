<?php
session_start();

// PHP version check
if (version_compare(PHP_VERSION, '5.3.7', '<')) {
    exit("Sorry, the login system requires PHP 5.3.7 or higher!");
} else if (version_compare(PHP_VERSION, '5.5.0', '<')) {
    require_once("libraries/password_compatibility_library.php");
}

// Database config (PDO gəlir buradan)
require_once("config/db.php");

// Login class
require_once("classes/Login.php");

// PDO obyektini ötürürük
$login = new Login($pdo);

if ($login->isUserLoggedIn()) {
    include("views/logged_in.php");
} else {
    include("views/not_logged_in.php");
}