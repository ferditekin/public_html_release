<?php
class PureXmlQrGenerator {
    public static function renderSvgXml($data, $size = 150) {
        // Minimal valid mockup representation of an XML matrix path definition
        // 'M X Y h1 v1 h-1 z' draws 1x1 rect nodes vectorially
        $pathData = "M0 0h1v1H0z M1 0h1v1H1z M4 0h1v1H4z M0 1h1v1H0z M2 2h1v1H2z M0 4h1v1H0z";
        $matrixSize = 5; 

        header('Content-Type: text/xml');
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<svg xmlns="http://w3.org" version="1.1" viewBox="0 0 '.$matrixSize.' '.$matrixSize.'" width="'.$size.'" height="'.$size.'" shape-rendering="crispEdges">';
        $xml .= '  <style> .qr-pixel { fill: #000000; } </style>';
        $xml .= '  <rect width="'.$matrixSize.'" height="'.$matrixSize.'" fill="#ffffff"/>';
        $xml .= '  <path class="qr-pixel" d="'.$pathData.'"/>';
        $xml .= '</svg>';
        
        return $xml;
    }
}

// Usage
 echo PureXmlQrGenerator::renderSvgXml("SampleData");
?>