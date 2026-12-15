<?php
// /var/www/html/mysqli_connect.php

$host = '127.0.0.1';
$user = 'ferditekin';
$pass = '123456';
$db   = 'a_test_db';

// Enable mysqli exception error reporting mode
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mysqli = new mysqli($host, $user, $pass, $db);
    
    // Set charset to avoid SQL injection risks
    $mysqli->set_charset('utf8mb4');
    
    echo "Connected successfully via MySQLi Object-Oriented!";
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    die("Database connection failed.");
}

echo " PHP version: ".phpversion().".";
?>
