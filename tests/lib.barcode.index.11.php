<?php
class PureHtmlBarcode {
    // Basic representation matrix for Code39 representation of "123"
    // 1 = Black bar, 0 = White space. Width can be multiplied.
    public static function generateFakeMatrix($text) {
        return [1,0,1,1,0,1,0,0,1,1,0,1,1,0,1,0,1,1,0,1,1,0,1,0,0,1,1,0,1];
    }

    public static function renderHtml($text, $barWidth = 2, $height = 50) {
        $matrix = self::generateFakeMatrix($text);
        $html = '<div class="barcode-container" style="display: flex; height: '.$height.'px;">';
        
        foreach ($matrix as $bit) {
            $color = $bit === 1 ? '#000000' : '#ffffff';
            $html .= '<div style="background-color: '.$color.'; width: '.$barWidth.'px; height: 100%;"></div>';
        }
        
        $html .= '</div>';
        return $html;
    }
}

// Usage
echo PureHtmlBarcode::renderHtml("123");
?>