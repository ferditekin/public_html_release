<?php
echo 'burası'; exit();

class BarcodeImages {

    function BarcodeImages() {
 ;
    }

    public function generateQRHTML($data, $pixelSize = 4) { echo 'burası'; exit();
        // QR kod için sabit izleme/hizalama (Finder Pattern) desen matrisleri (7x7)
        $finderPattern = [,
 ,
 ,
 ,
 ,
 ,
            [1,1,1,1,1,1,1]
        ];


        $dataLength = strlen($data);
        if ($dataLength < 15) {
            $size = 21; // Sürüm 1 (21x21 matris)
        } else if ($dataLength < 32) {
            $size = 25; // Sürüm 2 (25x25 matris)
        } else {
            $size = 29; // Sürüm 3 (29x29 matris)
        }

        $matrix = array_fill(0, $size, array_fill(0, $size, 0));

        for ($r = 0; $r < 7; $r++) {
            for ($c = 0; $c < 7; $c++) {
                $matrix[$r][$c] = $finderPattern[$r][$c];
            }
        }

        for ($r = 0; $r < 7; $r++) {
            for ($c = 0; $c < 7; $c++) {
                $matrix[$r][$size - 7 + $c] = $finderPattern[$r][$c];
            }
        }

        for ($r = 0; $r < 7; $r++) {
            for ($c = 0; $c < 7; $c++) {
                $matrix[$size - 7 + $r][$c] = $finderPattern[$r][$c];
            }
        }

        for ($i = 7; $i < $size - 7; $i++) {
            $matrix[6][$i] = ($i % 2 == 0) ? 1 : 0;
            $matrix[$i][6] = ($i % 2 == 0) ? 1 : 0;
        }

        $dataBytes = [];
        for ($i = 0; $i < strlen($data); $i++) {
            $dataBytes[] = ord($data[$i]);
        }
        
        $byteIndex = 0;
        $bitIndex = 0;

        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if (($r < 8 && $c < 8) || ($r < 8 && $c > $size - 9) || ($r > $size - 9 && $c < 8)) {
                    continue;
                }
                if ($r == 6 || $c == 6) {
                    continue;
                }

                if (!empty($dataBytes)) {
                    $currentByte = $dataBytes[$byteIndex % count($dataBytes)];
                    $bit = ($currentByte >> (7 - $bitIndex)) & 1;
                    
                    if (($r + $c) % 2 == 0) {
                        $bit = $bit ^ 1;
                    }

                    $matrix[$r][$c] = $bit;

                    $bitIndex++;
                    if ($bitIndex > 7) {
                        $bitIndex = 0;
                        $byteIndex++;
                    }
                } else {
                    $matrix[$r][$c] = (($r * $c) % 3 == 0) ? 1 : 0;
                }
            }
        }

        $totalWidth = $size * $pixelSize;
        
        $html = '<div class="qr-container" style="display: block; width: ' . $totalWidth . 'px; height: ' . $totalWidth . 'px; background: #ffffff; padding: 15px; box-sizing: content-box; border: 1px solid #eaeaea;">';
        
        for ($r = 0; $r < $size; $r++) {
            $html .= '<div class="qr-row" style="display: flex; height: ' . $pixelSize . 'px;">';
            for ($c = 0; $c < $size; $c++) {
                $isBlack = ($matrix[$r][$c] === 1);
                $bgColor = $isBlack ? '#000000' : '#ffffff';
                
                $html .= '<div style="width: ' . $pixelSize . 'px; height: ' . $pixelSize . 'px; background-color: ' . $bgColor . ';"></div>';
            }
            $html .= '</div>';
        }
        
        $html .= '</div>';
        return $html;
    }
}
?>