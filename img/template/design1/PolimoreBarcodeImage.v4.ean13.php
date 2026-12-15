<?php
class Ean13BarcodeGenerator {
    // Sol blok icin kodlama setleri (0-9 arasi rakamlar icin)
    private array $setA = ['0001101', '0011001', '0010011', '0111101', '0100011', '0110001', '0101111', '0111011', '0110111', '0001011'];
    private array $setB = ['0100111', '0110011', '0011011', '0100001', '0011101', '0111001', '0000101', '0010001', '0001001', '0010111'];
    // Sağ blok için kodlama seti
    private array $setC = ['1110010', '1100110', '1101100', '1000010', '1011100', '1001110', '1010000', '1000100', '1001000', '1110100'];

    // Ilk haneye gore sol bloktaki 6 hanenin hangi setle (A veya B) cizilecegini belirleyen tablo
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

    public function generatePNG(string $code, int $barHeight = 60, int $barWidth = 2): void {
        $code = preg_replace('/[^0-9]/', '', $code);

        if (strlen($code) === 12) {
            $code .= $this->calculateChecksum($code);
        }

        if (strlen($code) !== 13) {
            die("Hata: EAN-13 kodu tam olarak 12 veya 13 haneli rakam olmalıdır.");
        }

        $firstDigit = (int)$code[0];
        $leftSide = substr($code, 1, 6);
        $rightSide = substr($code, 7, 6);

        $startGuard = "101";
        $centerGuard = "01010";
        $endGuard = "101";

        $binaryPattern = $startGuard;

        $parity = $this->parityMap[$firstDigit];
        for ($i = 0; $i < 6; $i++) {
            $digit = (int)$leftSide[$i];
            $binaryPattern .= ($parity[$i] === 'A') ? $this->setA[$digit] : $this->setB[$digit];
        }

        $binaryPattern .= $centerGuard;

        for ($i = 0; $i < 6; $i++) {
            $digit = (int)$rightSide[$i];
            $binaryPattern .= $this->setC[$digit];
        }

        $binaryPattern .= $endGuard;
        $quietZoneLeft = 15; 
        $quietZoneRight = 0;
        $imgWidth = (strlen($binaryPattern) * $barWidth) + $quietZoneLeft + $quietZoneRight;
        $imgHeight = $barHeight + 15;

        $image = imagecreate($imgWidth, $imgHeight);
        $bg = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);

        $x = $quietZoneLeft;
        $patternLength = strlen($binaryPattern);

        for ($i = 0; $i < $patternLength; $i++) {
            if ($binaryPattern[$i] === '1') {
                $isGuard = ($i < 3 || ($i >= 45 && $i < 50) || $i >= 92);
                $currentHeight = $isGuard ? ($barHeight + 10) : $barHeight;
                
                imagefilledrectangle($image, $x, 0, $x + $barWidth - 1, 0 + $currentHeight, $black);
            }
            $x += $barWidth;
        }

        $font = 3;
        
        imagestring($image, $font, 5, $barHeight + 0, $code[0], $black);

        $leftTextX = $quietZoneLeft + (3 * $barWidth) + 4;
        imagestring($image, $font, (int)$leftTextX, $barHeight + 0, $leftSide, $black);

        $rightTextX = $quietZoneLeft + (45 * $barWidth) + 6;
        imagestring($image, $font, (int)$rightTextX, $barHeight + 0, $rightSide, $black);

        header("Content-Type: image/png");
        header('Content-Type: application/download');
	    header('Content-Disposition: attachment; filename="img.space.'.$code.'.png"');
        imagepng($image);
        imagedestroy($image);
    }
}

$barcodeValue = $_GET['code'] ?? '869000000123'; 
//$barcodeValue = '869000000123'; 
$generator = new Ean13BarcodeGenerator();
$generator->generatePNG($barcodeValue, 12, 1);
?>