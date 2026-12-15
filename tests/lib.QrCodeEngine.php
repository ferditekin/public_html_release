<?php
// index.php
require_once 'QrCodeEngine.php';

$qr = new QrCodeEngine();
$matrix = $qr->getMatrix();
$size = $qr->getSize();

// 1. Pure HTML Table Method
$htmlTable = '<table style="border-collapse: collapse; background: #fff; padding: 10px;">';
foreach ($matrix as $row) {
    $htmlTable .= '<tr>';
    foreach ($row as $cell) {
        $color = $cell ? '#000000' : '#ffffff';
        $htmlTable .= "<td style='width: 4px; height: 4px; background-color: {$color}; padding: 0; border: none;'></td>";
    }
    $htmlTable .= '</tr>';
}
$htmlTable .= '</table>';

// 2. Pure CSS Grid Block Method
$cssGrid = "<div style='display: grid; grid-template-columns: repeat({$size}, 4px); width: " . ($size * 12) . "px; background: #fff; padding: 10px;'>";
foreach ($matrix as $row) {
    foreach ($row as $cell) {
        $color = $cell ? '#000000' : '#ffffff';
        $cssGrid .= "<div style='width: 4px; height: 4px; background: {$color};'></div>";
    }
}
$cssGrid .= '</div>';

// 3. Raw XML Representation
$xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><qrcode/>');
$xml->addAttribute('size', (string)$size);
foreach ($matrix as $rowIndex => $row) {
    $rowNode = $xml->addChild('row');
    $rowNode->addAttribute('index', (string)$rowIndex);
    foreach ($row as $cellIndex => $cell) {
        $cellNode = $rowNode->addChild('cell', (string)$cell);
        $cellNode->addAttribute('index', (string)$cellIndex);
    }
}
$xmlOutput = $xml->asXML();

// 4. Strict XHTML Variant 
$xhtmlOutput = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" .
               '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://w3.org">' . "\n" .
               '<html xmlns="http://w3.org" xml:lang="en" lang="en">' . "\n" .
               '<head><title>XHTML QR Barcode</title></head>' . "\n" .
               '<body style="background:#ccc; padding:20px;">' . "\n" .
               '  <div style="display:block; background:#fff; padding:10px; width:max-content;">' . "\n";

foreach ($matrix as $row) {
    $xhtmlOutput .= '    <div style="clear:both; height:12px;">' . "\n";
    foreach ($row as $cell) {
        $color = $cell ? '#000' : '#fff';
        $xhtmlOutput .= "      <span style=\"float:left; width:12px; height:12px; background-color:{$color};\"><!-- xhtml compliance --></span>\n";
    }
    $xhtmlOutput .= '    </div>' . "\n";
}
$xhtmlOutput .= "  </div>\n</body>\n</html>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP 8.4 Matrix QR Display</title>
    <style>
        body { font-family: sans-serif; margin: 30px; background: #f4f4f9; color: #333; }
        .box { margin-bottom: 40px; background: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        pre { background: #272822; color: #f8f8f2; padding: 15px; overflow-x: auto; border-radius: 4px; font-size: 13px;}
        h2 { border-bottom: 2px solid #eaeaea; padding-bottom: 8px; }
    </style>
</head>
<body>

    <h1>PHP 8.4 Lightweight Format QR Exporter</h1>

    <div class="box">
        <h2>1. Pure HTML Table Output</h2>
        <?= $htmlTable ?>
    </div>

    <div class="box">
        <h2>2. Pure CSS Grid Output</h2>
        <?= $cssGrid ?>
    </div>

    <div class="box">
        <h2>3. Structured Raw XML Output</h2>
        <pre><?= htmlspecialchars($xmlOutput) ?></pre>
    </div>

    <div class="box">
        <h2>4. Strict XHTML Output Payload</h2>
        <pre><?= htmlspecialchars($xhtmlOutput) ?></pre>
    </div>

</body>
</html>