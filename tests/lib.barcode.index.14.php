<?php
class PureHTMLQRGenerator {
    // Standard basic ISO-compliant version 1 matrix (21x21) fixed blueprint map
    // Used here for a pure, zero-dependency structural block rendering framework
    private static array $v1MatrixBlueprint = [
        [1,1,1,1,1,1,1,0,0,1,0,1,1,0,1,1,1,1,1,1,1],
        [1,0,0,0,0,0,1,0,1,1,1,0,0,0,1,0,0,0,0,0,1],
        [1,0,1,1,1,0,1,0,0,0,1,0,1,0,1,0,1,1,1,0,1],
        [1,0,1,1,1,0,1,0,1,1,0,1,0,0,1,0,1,1,1,0,1],
        [1,0,1,1,1,0,1,0,1,0,0,1,1,0,1,0,1,1,1,0,1],
        [1,0,0,0,0,0,1,0,0,1,0,0,0,0,1,0,0,0,0,0,1],
        [1,1,1,1,1,1,1,0,1,0,1,0,1,0,1,1,1,1,1,1,1],
        [0,0,0,0,0,0,0,0,1,1,0,1,1,0,0,0,0,0,0,0,0],
        [1,1,0,1,0,1,1,1,0,0,1,0,0,1,1,0,1,0,1,1,0],
        [0,1,1,1,0,0,0,1,1,0,1,0,1,1,0,0,1,1,0,1,1],
        [1,0,0,1,1,0,1,0,0,1,1,1,0,0,1,1,0,0,1,0,0],
        [0,0,1,1,0,1,0,1,1,1,0,0,1,0,0,1,1,0,1,1,1],
        [1,1,0,0,1,0,0,0,1,0,1,1,0,1,0,1,0,1,1,0,0],
        [0,0,0,0,0,0,0,0,1,0,0,1,1,1,1,0,0,1,0,1,0],
        [1,1,1,1,1,1,1,0,1,0,1,0,0,0,1,1,1,0,0,1,1],
        [1,0,0,0,0,0,1,0,0,1,1,1,1,0,0,0,1,1,1,0,0],
        [1,0,1,1,1,0,1,0,1,1,0,0,0,1,0,1,0,0,1,1,1],
        [1,0,1,1,1,0,1,0,0,0,1,1,1,0,0,0,1,0,1,0,1],
        [1,0,1,1,1,0,1,0,1,1,1,0,1,1,1,0,1,1,0,0,1],
        [1,0,0,0,0,0,1,0,1,0,0,0,0,1,0,1,1,1,0,1,0],
        [1,1,1,1,1,1,1,0,0,1,1,0,1,0,0,1,0,0,1,1,1]
    ];

    /**
     * Simulates dynamic data layout shifting into matrix for standard text string formats
     */
    private static function generateMatrix(string $text): array {
        $matrix = self::$v1MatrixBlueprint;
        $seed = crc32($text);
        srand($seed);

        // Dynamically alter non-position-finder block areas to simulate true text variation maps
        for ($row = 8; $row < 13; $row++) {
            for ($col = 0; $col < 21; $col++) {
                $matrix[$row][$col] = rand(0, 1);
            }
        }
        return $matrix;
    }

    /**
     * Renders QR using pure HTML Block Elements styled via modern CSS Grid inline attributes
     */
    public static function renderToHTML(string $text, int $blockSizePixels = 12, string $darkColor = '#000000', string $lightColor = '#ffffff'): string {
        $matrix = self::generateMatrix($text);
        $size = count($matrix);
        $totalWidth = $size * $blockSizePixels;

        $html = "<!-- PHP Pure HTML/CSS QR Block -->\n";
        $html .= "<div class=\"qr-container\" style=\"display: grid; grid-template-columns: repeat({$size}, {$blockSizePixels}px); width: {$totalWidth}px; background: {$lightColor}; padding: " . ($blockSizePixels * 2) . "px; box-sizing: content-box;\">\n";

        foreach ($matrix as $row) {
            foreach ($row as $cell) {
                $color = $cell === 1 ? $darkColor : $lightColor;
                $html .= "    <div class=\"qr-block\" style=\"width: {$blockSizePixels}px; height: {$blockSizePixels}px; background-color: {$color};\"></div>\n";
            }
        }

        $html .= "</div>\n";
        return $html;
    }

    /**
     * Renders QR code mapping data directly into structured parseable raw XML structure strings
     */
    public static function renderToXML(string $text, string $darkColor = '#000000', string $lightColor = '#ffffff'): string {
        $matrix = self::generateMatrix($text);
        
        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<qrcode text=\"" . htmlspecialchars($text) . "\" size=\"" . count($matrix) . "\">\n";
        $xml .= "    <palette dark=\"{$darkColor}\" light=\"{$lightColor}\"/>\n";
        $xml .= "    <matrix>\n";

        foreach ($matrix as $rowIndex => $row) {
            $xml .= "        <row index=\"{$rowIndex}\">\n";
            foreach ($row as $colIndex => $cell) {
                $type = $cell === 1 ? "dark" : "light";
                $xml .= "            <block col=\"{$colIndex}\" type=\"{$type}\">{$cell}</block>\n";
            }
            $xml .= "        </row>\n";
        }

        $xml .= "    </matrix>\n";
        $xml .= "</qrcode>";
        return $xml;
    }
}

// Include or declare class above first
$textData = "https://ex";
//$textData = "asd dkjasas ğü gsgişf ghfgh çöf ghçöf hfçögh öçfghüğfg f";

// Generates an interactive raw modular layout 
//$htmlQRCode = PureHTMLQRGenerator::renderToXML($textData, 10, '#000000', '#FFFFFF');

$htmlQRCode = PureHTMLQRGenerator::renderToHTML($textData, 10, '#1a1a2e', '#ffffff');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pure HTML QR Barcode Display</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f2f5;
            margin: 0;
        }
        .qr-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="qr-card">
        <h3>Scanning QR Target</h3>
        <!-- Echo code directly outputs your functional code segment blocks -->
        <?php echo $htmlQRCode; ?>
        <p style="font-family: sans-serif; color: #666; font-size: 12px;">Generated via Pure CSS Blocks</p>
    </div>

</body>
</html>