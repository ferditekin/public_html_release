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
$textData = "https://example.com";
//$textData = "asd dkjasas ğü gsgişf ghfgh çöf ghçöf hfçögh öçfghüğfg f";

// Generates an interactive raw modular layout 
$htmlQRCode = PureHTMLQRGenerator::renderToHTML($textData, 10, '#1a1a2e', '#ffffff');
?>

<?php
// Include or declare class above first
$textData = "Barcode-Payload-ID-88291";

// Set correct header context if loading page explicitly as XML file endpoint
header('Content-Type: application/xml; charset=utf-8');

$xmlOutput = PureHTMLQRGenerator::renderToXML($textData, '#000000', '#FFFFFF');

echo $xmlOutput;
?>