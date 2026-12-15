<?php
$host = '127.0.0.1';
$db   = 'a_test_db';
$user = 'ferditekin';
$pass = '123456';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "Connected successfully via standard PDO.";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

echo " PHP version: ".phpversion().".";
?>
