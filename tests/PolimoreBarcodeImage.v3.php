<?php
class Barcode128Generator
{
    private array $code128B = 
        [
        ' ' => '212222', '!' => '222122', '"' => '222221', '#' => '121223', '$' => '121322',
        '%' => '131222', '&' => '122221', "'" => '122321', '(' => '132221', ')' => '221213',
        '*' => '221312', '+' => '231212', ',' => '112232', '-' => '122132', '.' => '122231',
        '/' => '113222', '0' => '123122', '1' => '123221', '2' => '223211', '3' => '221132',
        '4' => '221231', '5' => '213212', '6' => '223112', '7' => '312131', '8' => '311222',
        '9' => '321122', ':' => '321221', ';' => '312212', '<' => '322112', '=' => '322211',
        '>' => '212123', '?' => '212321', '@' => '232121', 'A' => '111323', 'B' => '131123',
        'C' => '131321', 'D' => '112313', 'E' => '132113', 'F' => '132311', 'G' => '211313',
        'H' => '231113', 'I' => '231311', 'J' => '112133', 'K' => '112331', 'L' => '132131',
        'M' => '113123', 'N' => '113321', 'O' => '133111', 'P' => '314111', 'Q' => '221411',
        'R' => '431111', 'S' => '111224', 'T' => '111422', 'U' => '121124', 'V' => '121421',
        'W' => '141122', 'X' => '141221', 'Y' => '112214', 'Z' => '112412', '[' => '142112',
        '\\' => '142211', ']' => '241211', '^' => '221114', '_' => '213114', '`' => '214112',
        'a' => '211214', 'b' => '211412', 'c' => '231112', 'd' => '131114', 'e' => '131213',
        'f' => '131411', 'g' => '141113', 'h' => '141311', 'i' => '111242', 'j' => '111441',
        'k' => '114212', 'l' => '121142', 'm' => '121441', 'n' => '141112', 'o' => '141211',
        'p' => '211142', 'q' => '211241', 'r' => '211441', 's' => '114122', 't' => '114221',
        'u' => '114421', 'v' => '311124', 'w' => '311221', 'x' => '411112', 'y' => '411211',
        'z' => '111143', '{' => '111341', '|' => '131141', '}' => '114113', '~' => '114311',
        'START' => '211214', 'STOP' => '2331112'
        ];
    private function getChecksum(string $text): int
    {
        $sum = 104; // START B değeri
        for ($i = 0; $i < strlen($text); $i++)
        {
            $char = $text[$i];
            $value = array_search($char, array_keys($this->code128B)) - 1;
            $sum += $value * ($i + 1);
        }
        return $sum % 103;
    }

    public function generatePNG(string $text, int $barHeight = 50, int $barWidth = 2): void
    {
        $chars = array_keys($this->code128B);
        for ($i = 0; $i < strlen($text); $i++)
        {
            if (!in_array($text[$i], $chars))
            {
                die("Hata: Desteklenmeyen karakter -> " . $text[$i]);
            }
        }

        $checksumValue = $this->getChecksum($text);
        $keys = array_keys($this->code128B);
        $checksumChar = $keys[$checksumValue + 1];

        $sequence = $this->code128B['START'] . ' ';
        for ($i = 0; $i < strlen($text); $i++)
        {
            $sequence .= $this->code128B[$text[$i]] . ' ';
        }
        $sequence .= $this->code128B[$checksumChar] . ' ' . $this->code128B['STOP'];
        $sequence = str_replace(' ', '', $sequence);

        $totalBars = 0;
        for ($i = 0; $i < strlen($sequence); $i++)
        {
            $totalBars += (int)$sequence[$i];
        }
        $quietZone = 5;
        $imgWidth = ($totalBars * $barWidth) + ($quietZone * 2);
        $imgHeight = $barHeight + 12;

        $image = imagecreate($imgWidth, $imgHeight);
        $bg = imagecolorallocate($image, 255, 255, 255); // Beyaz arka plan
        $black = imagecolorallocate($image, 0, 0, 0);       // Siyah çizgiler

        $x = $quietZone;
        for ($i = 0; $i < strlen($sequence); $i++)
        {
            $w = (int)$sequence[$i] * $barWidth;
            if ($i % 2 === 0)
            {
                imagefilledrectangle($image, $x, 1, $x + $w - 1, 1 + $barHeight, $black);
            }
            $x += $w;
        }

        $fontWidth = imagefontwidth(3);
        $textWidth = strlen($text) * $fontWidth;
        $textX = ($imgWidth - $textWidth) / 2;
        imagestring($image, 3, (int)$textX, $barHeight + 0, $text, $black);

        header("Content-Type: image/png");
        header('Content-Type: application/download');
	    header('Content-Disposition: attachment; filename="img.space.'.$text.'.png"');
        imagepng($image);
        imagedestroy($image);
    }
}

if(isset($_GET['code']) && $_GET['C'])
{
    $barcodeValue = $_GET['code'] ?? 'Barcode Image';
    $generator = new Barcode128Generator();
    $generator->generatePNG($barcodeValue, 20, 1);
}
else
{
    echo '[Error: No barcode image data.]';
} 
?>