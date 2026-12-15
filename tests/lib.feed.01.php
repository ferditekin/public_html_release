<?php

use Dom\HTMLDocument;

$html = <<<'HTML'
<!DOCTYPE html>
<html>
<head><title>PHP 8.4 HTML5</title></head>
<body>
    <main class="content">
        <p>Hello from native HTML5 support!</p>
    </main>
</body>
</html>
HTML;

// Parse HTML5 string natively using PHP 8.4 DOM API
$dom = HTMLDocument::createFromString($html, LIBXML_NOERROR);

// Query using modern CSS selectors
echo  $dom->textContent; //$dom->querySelector('main.content p');

//echo $paragraph->textContent; 
// Output: Hello from native HTML5 support!
?>