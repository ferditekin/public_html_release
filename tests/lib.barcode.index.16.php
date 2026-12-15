<?php

//declare(strict_types=1);

// Class to handle drawing operations using GD library
class Drawing 
{
    private \GdImage $image;

    public function __construct(int $width, int $height, string $hexBgColor = '#FFFFFF') 
    {
        $this->image = imagecreatetruecolor($width, height: $height);
        $this->allocateColor($hexBgColor); // Set background
    }

    public function allocateColor(string $hexColor): int 
    {
        $hexColor = ltrim($hexColor, '#');
        $r = hexdec(substr($hexColor, 0, 2));
        $g = hexdec(substr($hexColor, 2, 2));
        $b = hexdec(substr($hexColor, 4, 2));
        
        return imagecolorallocate($this->image, $r, $g, $b) ?: 0;
    }

    public function drawRectangle(int $x1, int $y1, int $x2, int $y2, string $hexColor): void 
    {
        $color = $this->allocateColor($hexColor);
        imagefilledrectangle($this->image, $x1, $y1, $x2, $y2, $color);
    }

    public function drawText(string $text, int $x, int $y, int $fontSize, string $hexColor): void 
    {
        $color = $this->allocateColor($hexColor);
        // Using built-in GD fonts (1 to 5) for simplicity without external TTF dependencies
        imagestring($this->image, $fontSize, $x, $y, $text, $color);
    }

    public function renderAndDestroy(): void 
    {
        header('Content-Type: image/png');
        imagepng($this->image);
        imagedestroy($this->image);
    }
}

// Base Barcode processing class (Code 39 / 3 of 9 implementation example)
class BarCode 
{
    protected string $text;
    // Standard Code 39 character map encoding (0 = narrow, 1 = wide)
    protected array $characterMap = [
        '0' => '000110100', '1' => '100100001', '2' => '001100001', '3' => '101100000',
        '4' => '000110001', '5' => '100110000', '6' => '001110000', '7' => '000100101',
        '8' => '100100100', '9' => '001100100', 'A' => '100001001', 'B' => '001001001',
        'C' => '101001000', 'D' => '000011001', 'E' => '100011000', 'F' => '001011000',
        'G' => '000001101', 'H' => '100001100', 'I' => '001001100', 'J' => '000011100',
        'K' => '100000011', 'L' => '001000011', 'M' => '101000010', 'N' => '000010011',
        'O' => '100010010', 'P' => '001010010', 'Q' => '000000111', 'R' => '100000110',
        'S' => '001000110', 'T' => '000010110', 'U' => '110000001', 'V' => '011000001',
        'W' => '111000000', 'X' => '010010001', 'Y' => '110010000', 'Z' => '011010000',
        '-' => '010000101', '.' => '110000100', ' ' => '011000100', '*' => '010010100'
    ];

    public function __construct(string $text) 
    {
        // Code 39 requires asterisks as start/stop identifiers
        $this->text = '*' . strtoupper($text) . '*';
    }

    public function generateBinarySequence(): string 
    {
        $sequence = '';
        foreach (str_split($this->text) as $char) {
            if (isset($this->characterMap[$char])) {
                $sequence .= $this->characterMap[$char] . '0'; // Add inter-character gap
            }
        }
        return rtrim($sequence, '0');
    }

    public function getCleanText(): string 
    {
        return trim($this->text, '*');
    }
}

// Controller class to orchestrate the classes together
class BarcodeImages 
{
    public static function generate(string $text, int $barWidth = 2, int $height = 80): void 
    {
        $barcode = new BarCode($text);
        $sequence = $barcode->generateBinarySequence();
        
        // Calculate image dimensions dynamically
        $sequenceLength = strlen($sequence);
        $padding = 20;
        $imageWidth = ($sequenceLength * $barWidth) + ($padding * 2);
        $imageHeight = $height + $padding + 20;

        $drawing = new Drawing($imageWidth, $imageHeight, '#FFFFFF');

        // Draw the barcode sequences
        $xPosition = $padding;
        for ($i = 0; $i < $sequenceLength; $i++) {
            // Sequence '1' translates to a wide/thick structural block spacing
            $multiplier = ($sequence[$i] === '1') ? 3 : 1; 
            $currentBarWidth = $barWidth * $multiplier;

            // Draw line if index is even (alternating black bars and white gaps)
            if ($i % 2 === 0) {
                $drawing->drawRectangle(
                    $xPosition, 
                    $padding, 
                    $xPosition + $currentBarWidth - 1, 
                    $padding + $height, 
                    '#000000'
                );
            }
            $xPosition += $currentBarWidth;
        }

        // Add human-readable label centered at the bottom
        $textString = $barcode->getCleanText();
        $textXCoordinate = (int)($imageWidth / 2) - (strlen($textString) * 4);
        $drawing->drawText($textString, $textXCoordinate, $padding + $height + 5, 4, '#000000');

        // Output structural graphic binary stream
        $drawing->renderAndDestroy();
    }
}

$temp = new BarcodeImages();

BarcodeImages::generate('PHP8BARCODE');

?>