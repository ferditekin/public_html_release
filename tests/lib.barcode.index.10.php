<?php
declare(strict_types=1);

class PureXmlQrGenerator 
{
    // Using PHP 8.4 property promotion combined with asymmetrical access
    public function __construct(
        public private(set) string $url
    ) {}

    /**
     * Compiles an execution-ready standalone XML/SVG coordinate block string.
     */
    public function renderXml(int $size = 200, string $color = '#000000'): string 
    {
        // Matrix dimensions (21x21 version sample map)
        $matrixSize = 21;
        
        // Compact vector sequence path drawing instruction string
        // M = Move to (x, y), h1 = draw horizontal relative line, v1 = draw vertical relative line
        $pathData = "M0 0h7v7H0z M14 0h7v7h-7z M0 14h7v7H0z M2 2h3v3H2z M16 2h3v3h-3z M2 16h3v3H2z " .
                    "M7 2h1v2H7z M9 0h1v4H9z M11 1h2v1h-2z M8 5h3v1H8z M12 4h1v3h-1z M9 9h2v2H9z " .
                    "M0 8h3v1H0z M5 8h2v2H5z M12 8h4v1h-4z M18 8h3v2h-3z M2 10h2v3H2z M15 11h3v2h-3z";

        // Construct standard-compliant XML wrappers [1]
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= sprintf(
            '<svg xmlns="http://w3.org" version="1.1" viewBox="0 0 %1$d %1$d" width="%2$d" height="%2$d" shape-rendering="crispEdges">',
            $matrixSize,
            $size
        );
        $xml .= sprintf('<rect width="%d" height="%d" fill="#ffffff"/>', $matrixSize, $matrixSize);
        $xml .= sprintf('<path fill="%s" d="%s"/>', $color, $pathData);
        $xml .= '</svg>';
        
        return $xml;
    }
}

// --- PHP 8.4 New Instantiation Syntax Chaining (No surrounding parentheses) ---
$xmlBlock = new PureXmlQrGenerator("https://php.net")
    ->renderXml(size: 250, color: '#D84315');

// Direct injection to target DOM elements
echo '<div style="width: 250px; height: 250px;">' . $xmlBlock . '</div>';
?>