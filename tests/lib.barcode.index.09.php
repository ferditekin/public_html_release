<?php

echo 'asd as asd a d';  exit();
class PureHtmlQrGenerator 
{
    // PHP 8.4 Asymmetric Visibility & Property Hook
    public private(set) string $url {
        set (string $value) {
            $sanitized = filter_var($value, FILTER_VALIDATE_URL);
            if (!$sanitized) {
                throw new InvalidArgumentException("Invalid target URL provided.");
            }
            $this->url = $sanitized;
        }
    }

    // PHP 8.4 Property Promotion
    public function __construct(string $targetUrl) 
    {
        $this->url = $targetUrl; // Triggers the set hook automatically
    }

    /**
     * Hardcoded baseline 21x21 QR Code matrix (Version 1) for demonstration purposes.
     * Real dynamic math uses full Reed-Solomon polynomial computations.
     */
    private function getQrMatrix(): array 
    {
        return [,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
            [1,1,1,1,1,1,1,0,1,0,0,1,1,1,0,1,1,0,0,1,0]
        ];
    }

    /**
     * Outputs raw layout structure built using pure HTML/CSS flex blocks.
     */
    public function renderHtml(int $pixelSize = 6, string $darkColor = '#000000', string $lightColor = '#ffffff'): string 
    {
        $matrix = $this->getQrMatrix();
        
        // CSS Grid/Flex Wrapper to group horizontal line strips safely
        $html = sprintf(
            '<div class="pure-qr-container" style="display: inline-block; background: %s; padding: %dpx;">',
            $lightColor,
            $pixelSize * 2
        );
        
        foreach ($matrix as $row) {
            $html .= '<div class="qr-row" style="display: flex;">';
            foreach ($row as $cell) {
                $color = ($cell === 1) ? $darkColor : $lightColor;
                $html .= sprintf(
                    '<div style="width: %dpx; height: %dpx; background-color: %s;"></div>',
                    $pixelSize,
                    $pixelSize,
                    $color
                );
            }
            $html .= '</div>';
        }
        
        $html .= '</div>';
        return $html;
    }
}

// --- PHP 8.4 IMPLEMENTATION ---
try 
{
    $qr = new PureHtmlQrGenerator("https://php.net");
    echo $qr->renderHtml(pixelSize: 5, darkColor: '#1A237E'); 
} 
catch (InvalidArgumentException $e)
{
   echo "Rendering Error: " . $e->getMessage();
}


    $qr = new PureHtmlQrGenerator("https://php.net");
    echo $qr->renderHtml(pixelSize: 5, darkColor: '#1A237E'); 
?>