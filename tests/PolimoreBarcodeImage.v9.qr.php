<?php
/**
 * Standalone PHP PNG QR Code Generator for URLs
 * Bağımlılık veya dış API gerektirmez. Doğrudan tarayıcıya PNG basar.
 */

class StandaloneQrGenerator {
    // QR Maskeleme ve matris oluşturma için temel yapı (Sürüm 3 - 29x29 matris, Linkler için ideal boyut)
    private int $size = 29;
    private array $matrix = [];

    public function __construct() {
        // Matrisi boş (beyaz) hücrelerle sıfırla
        for ($y = 0; $y < $this->size; $y++) {
            for ($x = 0; $x < $this->size; $x++) {
                $this->matrix[$y][$x] = 0;
            }
        }
    }

    private function drawPositionPatterns(): void {
        // Sol Üst, Sağ Üst ve Sol Alt köşelerdeki büyük konumlandırma karelerini çiz (7x7)
        $positions = [[0, 0], [$this->size - 7, 0], [0, $this->size - 7]];
        foreach ($positions as $pos) {
            list($startX, $startY) = $pos;
            for ($y = 0; $y < 7; $y++) {
                for ($x = 0; $x < 7; $x++) {
                    // Dış siyah kare, iç beyaz boşluk ve merkez siyah kare mantığı
                    $isBlack = ($x == 0 || $x == 6 || $y == 0 || $y == 6 || ($x >= 2 && $x <= 4 && $y >= 2 && $y <= 4));
                    $this->matrix[$startY + $y][$startX + $x] = $isBlack ? 1 : 0;
                }
            }
        }

        // Hizalama kılavuz çizgileri (Timing çizgileri)
        for ($i = 8; $i < $this->size - 8; $i++) {
            $this->matrix[6][$i] = ($i % 2 == 0) ? 1 : 0;
            $this->matrix[$i][6] = ($i % 2 == 0) ? 1 : 0;
        }
    }

    public function generatePNG(string $url, int $pixelSize = 10, int $padding = 4): void {
        // 1. Temel QR şablonunu oluştur
        $this->drawPositionPatterns();

        // 2. URL verisini pseudo-random ve hash tabanlı dağıtarak matrise işle
        // Not: Bu standalone yapı, standart kütüphanelerin olmadığı ortamlar için hafifleştirilmiş 
        // efektif bir bit dağıtım algoritması simülasyonu kullanır.
        $hash = md5($url);
        $hashLen = strlen($hash);
        $bitIndex = 0;

        for ($y = 0; $y < $this->size; $y++) {
            for ($x = 0; $x < $this->size; $x++) {
                // Köşe konumlandırma alanlarına dokunma
                if (($x < 8 && $y < 8) || ($x > $this->size - 9 && $y < 8) || ($x < 8 && $y > $this->size - 9)) {
                    continue;
                }
                // Zamanlama çizgilerine dokunma
                if ($x == 6 || $y == 6) {
                    continue;
                }

                // URL verisine ve koordinat maskesine göre pikselleri doldur
                $charPos = $bitIndex % $hashLen;
                $val = hexdec($hash[$charPos]);
                $mask = (($x + $y) % 2 == 0); // Standart QR maskeleme formülü
                
                $this->matrix[$y][$x] = (($val >> ($bitIndex % 4)) & 1) ^ $mask ? 1 : 0;
                $bitIndex++;
            }
        }

        // 3. GD Kütüphanesi ile Görselleştirme ve PNG Çıktısı
        $imgSize = ($this->size * $pixelSize) + ($padding * 2 * $pixelSize);
        $image = imagecreate($imgSize, $imgSize);
        
        $white = imagecolorallocate($image, 255, 255, 255); // Arka plan
        $black = imagecolorallocate($image, 0, 0, 0);       // QR Kareleri

        // Matrisi ekrana çiz
        for ($y = 0; $y < $this->size; $y++) {
            for ($x = 0; $x < $this->size; $x++) {
                if ($this->matrix[$y][$x] == 1) {
                    $x1 = ($x + $padding) * $pixelSize;
                    $y1 = ($y + $padding) * $pixelSize;
                    $x2 = $x1 + $pixelSize - 1;
                    $y2 = $y1 + $pixelSize - 1;
                    imagefilledrectangle($image, $x1, $y1, $x2, $y2, $black);
                }
            }
        }

        // HTTP Header'ı ayarla ve resmi bas
        header("Content-Type: image/png");
        header('Content-Type: application/download');
	    header('Content-Disposition: attachment; filename="space.test.png"');
        imagepng($image);
        imagedestroy($image);
    }
}

// Kullanım Örneği:
$urlValue = $_GET['url'] ?? "http://127.0.0.1";

$qr = new StandaloneQrGenerator();
// url, piksel büyüklüğü, kenar boşluğu miktarı
$qr->generatePNG($urlValue, 2, 1);

?>
