<?php
/**
 * Class BarcodeImages
 * Single-file legacy style PHP class for barcode image generation.
 */
class BarcodeImages {
    
    // PHP 4 Legacy Constructor Style
    function BarcodeImages() {
        // Initialization code if needed
    }

    /**
     * Generates a Code 39 Barcode Image and outputs it to the browser
     * 
     * @param string $text Text/Numbers to encode
     * @param int $height Height of the barcode in pixels
     * @param int $barWidth Width of a single narrow bar element
     */
    public function generate($text, $height = 50, $barWidth = 2) {
        // Standard Code 39 Character Mapping (0 = narrow, 1 = wide)
        $code39 = [
            '0' => '000110100', '1' => '100100001', '2' => '001100001', '3' => '101100000',
            '4' => '000110001', '5' => '100110000', '6' => '001110000', '7' => '000100101',
            '8' => '100100100', '9' => '001100100', 'A' => '100001001', 'B' => '001001001',
            'C' => '101001000', 'D' => '000011001', 'E' => '100011000', 'F' => '001011000',
            'G' => '000001101', 'H' => '100001100', 'I' => '001001100', 'J' => '000011100',
            'K' => '100000011', 'L' => '001000011', 'M' => '101000010', 'N' => '000010011',
            'O' => '100010010', 'P' => '001010010', 'Q' => '000000111', 'R' => '100000110',
            'S' => '001000110', 'T' => '000010110', 'U' => '110000001', 'V' => '011000001',
            'W' => '111000000', 'X' => '010010001', 'Y' => '110010000', 'Z' => '011010000',
            '-' => '010000101', '.' => '110000100', ' ' => '011000100', '*' => '010010100',
            '$' => '010101000', '/' => '010100010', '+' => '010001010', '%' => '000101010'
        ];

        // Format string with required Code 39 start/stop asterisks
        $text = strtoupper($text);
        if (strpos($text, '*') !== 0) {
            $text = '*' . $text . '*';
        }

        // Calculate visual dimensions
        $wideBarMultiplier = 3; 
        $gapWidth = $barWidth;
        $totalWidth = 0;

        // Calculate total canvas width requirements dynamically
        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            if (!isset($code39[$char])) continue;
            
            $pattern = $code39[$char];
            for ($j = 0; $j < 9; $j++) {
                $totalWidth += ($pattern[$j] == '1') ? ($barWidth * $wideBarMultiplier) : $barWidth;
            }
            $totalWidth += $gapWidth; // Gap between characters
        }

        // Initialize GD Image Canvas
        $image = imagecreatetruecolor($totalWidth + 20, $height + 20);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);

        // Fill background white
        imagefill($image, 0, 0, $white);

        // Draw the barcode bars
        $xPos = 10; // Left margin margin padding
        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            if (!isset($code39[$char])) continue;

            $pattern = $code39[$char];
            for ($j = 0; $j < 9; $j++) {
                $currentElementWidth = ($pattern[$j] == '1') ? ($barWidth * $wideBarMultiplier) : $barWidth;
                
                // Alternating patterns (Even = Bar, Odd = Space)
                if ($j % 2 == 0) {
                    imagefilledrectangle($image, $xPos, 10, $xPos + $currentElementWidth - 1, 10 + $height, $black);
                }
                
                $xPos += $currentElementWidth;
            }
            $xPos += $gapWidth;
        }

        // Output image straight to browser
        header('Content-Type: image/png');
        imagepng($image);
        imagedestroy($image);
    }
}

// Instantiate using the class name matching your constructor structure
$barcodeGenerator = new BarcodeImages();

// Render text string output directly
$barcodeGenerator->generate('CODE39123', 160, 2);
?>