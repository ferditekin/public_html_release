<?php

//require_once __DIR__ . 'vendor/autoload.php';
require_once ('vendor/autoload.php');

use Tecnickcom\Tcpdf;

// Advanced configuration
$config = [
    'option1' => 'value1',
    'option2' => 'value2',
];

try {
    // Use with configuration
    $result = process($config);
} catch (\Exception $e) {
    // Handle exceptions
    error_log($e->getMessage());
}

?>