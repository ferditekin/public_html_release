<?php
class PureHtmlQrGenerator {
    /**
     * Minimal sample placeholder matrix mapping a 5x5 structural mockup 
     * (Real generators use chillerlan/php-qrcode or PHPQRCode matrix arrays)
     */
    private static function getSampleMatrix($data) {
        return [
            [1, 1, 1, 1, 1],
            [1, 0, 0, 0, 1],
            [1, 0, 1, 0, 1],
            [1, 0, 0, 0, 1],
            [1, 1, 1, 1, 1],
        ];
    }

    /**
     * Outputs raw layout code using nested CSS block components
     */
    public static function render($data, $pixelSize = 6) {
        $matrix = self::getSampleMatrix($data);
        $output = '<div class="qr-matrix-wrapper" style="display: inline-block; background: #fff; padding: 10px; border: 1px solid #ddd;">';
        
        foreach ($matrix as $row) {
            // Force line wrap natively using flex layouts
            $output .= '<div class="qr-matrix-row" style="display: flex;">';
            foreach ($row as $pixel) {
                $bg = $pixel === 1 ? '#000000' : '#ffffff';
                $output .= '<div style="width: '.$pixelSize.'px; height: '.$pixelSize.'px; background-color: '.$bg.';"></div>';
            }
            $output .= '</div>';
        }
        
        $output .= '</div>';
        return $output;
    }
}

// Rendering Execution
echo PureHtmlQrGenerator::render("https://example.com");
?>