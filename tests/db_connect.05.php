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

// assume $mysqli is already connected and running object-oriented style
$category = 'electronics';
$minPrice = 150;

// 1. Prepare the SQL template with standard positional parameters
$sql = "SELECT product_name, price FROM products WHERE category = ? AND price >= ?";
$stmt = $mysqli->prepare($sql);

try {
    // 2. Bind and Execute simultaneously (supported natively in modern PHP versions)
    // The order of the array items must match the sequence of '?' in the query
    $stmt->execute([$category, $minPrice]);

    // 3. Retrieve results cleanly
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        echo " Product: " . htmlspecialchars($row['product_name']) . " | Price: " . $row['price'] . "<br>";
    }

} catch (\mysqli_sql_exception $e) {
    error_log(" MySQLi statement error: " . $e->getMessage());
    die(" An execution error occurred.");
} finally {
    // Close the statement to clear server memory allocation
    $stmt->close();
}
?>
