<?php

// Database Configuration Template
// Copy this file to config.php and update with your database credentials

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'your_database_username');
define('DB_PASSWORD', 'your_database_password');
define('DB_NAME', 'TechStore');
define('DB_PORT', 3306); 

// Create Connection 
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

?>