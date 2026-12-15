<?php
// assume $pdo is already connected via \PDO\MySQL subclass

//PDO  CONNECTION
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

$userInputEmail = 'ferditekin@gmail.com';
$userInputStatus = 'active';

// 1. Prepare the template using named placeholders (e.g., :email)
$sql = "SELECT id, username, password_hash FROM users WHERE email = :email AND status = :status";
$stmt = $pdo->prepare($sql);

try {
    // 2. Bind parameters and execute concurrently in an array
    $stmt->execute([
        ':email'  => $userInputEmail,
        ':status' => $userInputStatus
    ]);

    // 3. Fetch data safely
    $user = $stmt->fetch();

    if ($user) {
        echo " User found: " . htmlspecialchars($user['username']).".";
    } else {
        echo " No matching user found.";
    }

} catch (\PDOException $e) {
    error_log(" Database query error: " . $e->getMessage());
    die(" An error occurred executing your request.");
}
?>
