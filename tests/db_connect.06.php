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

// assume $conn is your functional connection resource via mysqli_connect()
$username = 'username1';

$sql = "SELECT email FROM users WHERE username = ?";
//$stmt = mysqli_prepare($conn, $sql);
$stmt = mysqli_prepare($mysqli, $sql);

if ($stmt) {
    // Bind parameters separately: 's' signifies a string data type
    mysqli_stmt_bind_param($stmt, "s", $username);
    
    // Execute the compiled instruction
    mysqli_stmt_execute($stmt);
    
    // Bind your return columns into native variables
    mysqli_stmt_bind_result($stmt, $fetchedEmail);
    
    // Extract data
    if (mysqli_stmt_fetch($stmt)) {
        echo " The email is: " . htmlspecialchars($fetchedEmail).".";
    }
    
    mysqli_stmt_close($stmt);
}
