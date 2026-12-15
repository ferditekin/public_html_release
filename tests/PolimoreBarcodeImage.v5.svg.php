<?php
/**
 * Standalone PHP EAN-13 Barcode Generator (SVG & PNG)
 * Bağımlılık gerektirmez. GD kütüphanesi yüklüyse PNG, değilse bile SVG üretebilir.
 */

class Ean13BarcodeGenerator {
    private array $setA = ['0001101', '0011001', '0010011', '0111101', '0100011', '0110001', '0101111', '0111011', '0110111', '0001011'];
    private array $setB = ['0100111', '0110011', '0011011', '0100001', '0011101', '0111001', '0000101', '0010001', '0001001', '0010111'];
    private array $setC = ['1110010', '1100110', '1101100', '1000010', '1011100', '1001110', '1010000', '1000100', '1001000', '1110100'];

    private array $parityMap = [
        0 => ['A', 'A', 'A', 'A', 'A', 'A'],
        1 => ['A', 'A', 'B', 'A', 'B', 'B'],
        2 => ['A', 'A', 'B', 'B', 'A', 'B'],
        3 => ['A', 'A', 'B', 'B', 'B', 'A'],
        4 => ['A', 'B', 'A', 'A', 'B', 'B'],
        5 => ['A', 'B', 'B', 'A', 'A', 'B'],
        6 => ['A', 'B', 'B', 'B', 'A', 'A'],
        7 => ['A', 'B', 'A', 'B', 'A', 'B'],
        8 => ['A', 'B', 'A', 'B', 'B', 'A'],
        9 => ['A', 'B', 'B', 'A', 'B', 'A']
    ];

    public function calculateChecksum(string $digits): int {
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += (int)$digits[$i] * ($i % 2 === 0 ? 1 : 3);
        }
        return (10 - ($sum % 10)) % 10;
    }

    private function prepareCode(string $code): array {
        $code = preg_replace('/[^0-9]/', '', $code);
        if (strlen($code) === 12) {
            $code .= $this->calculateChecksum($code);
        }
        if (strlen($code) !== 13) {
            die("Hata: EAN-13 kodu 12 veya 13 haneli olmalıdır.");
        }

        $firstDigit = (int)$code[0];
        $leftSide = substr($code, 1, 6);
        $rightSide = substr($code, 7, 6);

        $binaryPattern = "101"; // Start Guard
        $parity = $this->parityMap[$firstDigit];
        for ($i = 0; $i < 6; $i++) {
            $binaryPattern .= ($parity[$i] === 'A') ? $this->setA[(int)$leftSide[$i]] : $this->setB[(int)$leftSide[$i]];
        }
        $binaryPattern .= "01010"; // Center Guard
        for ($i = 0; $i < 6; $i++) {
            $binaryPattern .= $this->setC[(int)$rightSide[$i]];
        }
        $binaryPattern .= "101"; // End Guard

        return [$code, $firstDigit, $leftSide, $rightSide, $binaryPattern];
    }

    /**
     * SVG Formatında Barkod Üretir
     */
    public function generateSVG(string $rawCode, int $barHeight = 60, int $barWidth = 2): void {
        list($code, $firstDigit, $leftSide, $rightSide, $binaryPattern) = $this->prepareCode($rawCode);

        $quietZone = 20;
        $imgWidth = (strlen($binaryPattern) * $barWidth) + ($quietZone * 2);
        $imgHeight = $barHeight + 30;

        header("Content-Type: image/svg+xml");
        
        echo '<?xml version="1.0" encoding="UTF-8" standalone="no"?>' . "\n";
        echo "<svg width=\"{$imgWidth}\" height=\"{$imgHeight}\" viewBox=\"0 0 {$imgWidth} {$imgHeight}\" xmlns=\"http://w3.org\" style=\"background:#fff;\">\n";

        $x = $quietZone;
        $patternLength = strlen($binaryPattern);

        for ($i = 0; $i < $patternLength; $i++) {
            if ($binaryPattern[$i] === '1') {
                $isGuard = ($i < 3 || ($i >= 45 && $i < 50) || $i >= 92);
                $currentHeight = $isGuard ? ($barHeight + 10) : $barHeight;
                echo "  <rect x=\"{$x}\" y=\"10\" width=\"{$barWidth}\" height=\"{$currentHeight}\" fill=\"#000000\" />\n";
            }
            $x += $barWidth;
        }

        // SVG Metin Hizalamaları (Yazı tipleri tarayıcıda net görünmesi için sans-serif seçildi)
        $textY = $barHeight + 22;
        echo "  <text x=\"5\" y=\"{$textY}\" font-family=\"sans-serif\" font-size=\"14\" fill=\"#000\">{$firstDigit}</text>\n";
        
        $leftTextX = $quietZone + (3 * $barWidth) + 2;
        echo "  <text x=\"{$leftTextX}\" y=\"{$textY}\" font-family=\"sans-serif\" font-size=\"14\" letter-spacing=\"2\" fill=\"#000\">{$leftSide}</text>\n";
        
        $rightTextX = $quietZone + (45 * $barWidth) + 4;
        echo "  <text x=\"{$rightTextX}\" y=\"{$textY}\" font-family=\"sans-serif\" font-size=\"14\" letter-spacing=\"2\" fill=\"#000\">{$rightSide}</text>\n";

        echo "</svg>";
    }

    /**
     * PNG Formatında Barkod Üretir
     */
    public function generatePNG(string $rawCode, int $barHeight = 60, int $barWidth = 2): void {
        list($code, $firstDigit, $leftSide, $rightSide, $binaryPattern) = $this->prepareCode($rawCode);

        $quietZoneLeft = 20; 
        $imgWidth = (strlen($binaryPattern) * $barWidth) + ($quietZoneLeft * 2);
        $imgHeight = $barHeight + 25;

        $image = imagecreate($imgWidth, $imgHeight);
        $bg = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);

        $x = $quietZoneLeft;
        $patternLength = strlen($binaryPattern);

        for ($i = 0; $i < $patternLength; $i++) {
            if ($binaryPattern[$i] === '1') {
                $isGuard = ($i < 3 || ($i >= 45 && $i < 50) || $i >= 92);
                $currentHeight = $isGuard ? ($barHeight + 10) : $barHeight;
                imagefilledrectangle($image, $x, 10, $x + $barWidth - 1, 10 + $currentHeight, $black);
            }
            $x += $barWidth;
        }

        $font = 3;
        imagestring($image, $font, 5, $barHeight + 10, (string)$firstDigit, $black);

        $leftTextX = $quietZoneLeft + (3 * $barWidth) + 4;
        imagestring($image, $font, (int)$leftTextX, $barHeight + 12, $leftSide, $black);

        $rightTextX = $quietZoneLeft + (45 * $barWidth) + 6;
        imagestring($image, $font, (int)$rightTextX, $barHeight + 12, $rightSide, $black);

       header("Content-Type: image/png");
        header('Content-Type: application/download');
	    header('Content-Disposition: attachment; filename="img.space.'.$text.'.png"');

       imagepng($image);
        imagedestroy($image);
    }
}

// URL Parametresine Göre Çalıştırma Örneği:
$code = $_GET['code'] ?? '869000000123';
$format = strtolower($_GET['format'] ?? 'svg'); // Varsayılan format SVG

$generator = new Ean13BarcodeGenerator();

if ($format === 'png') {
    $generator->generatePNG($code, 60, 2);
} else {
    $generator->generateSVG($code, 60, 2);
}
?>