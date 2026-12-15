<?php
// /var/www/html/db_connect.php

$host = '127.0.0.1';
//$db   = 'my_database';
$db   = 'a_test_db';
$user = 'ferditekin';
$pass = '123456';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use true prepared statements
];

try {
    // In PHP 8.4, instantiating this with a MySQL DSN returns a type-specific \Pdo\Mysql object
    $pdo = new \Pdo\Mysql($dsn, $user, $pass, $options);
    
    echo "Successfully connected to MySQL using PHP 8.4 Pdo\Mysql!";
} catch (\PDOException $e) {
    // Log the error message safely instead of printing raw details to users
    error_log($e->getMessage());
    die("Database connection failed.");
}

echo " PHP version: ".phpversion().".";
?>
