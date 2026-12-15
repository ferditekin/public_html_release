<?php
/**
 * Standalone PHP PNG QR Code Generator for URL Links
 * Sıfır Bağımlılık: Sadece standart PHP ve GD kütüphanesini kullanır.
 */

class StandaloneUrlQrGenerator {
    // Sürüm kapasite sınırları (Hafif URL yönlendirmeleri için Versiyon 3 idealdir)
    private array $versionTable = [
        1 => ['side' => 21, 'bytes' => 17],
        2 => ['side' => 25, 'bytes' => 32],
        3 => ['side' => 29, 'bytes' => 53],
        4 => ['side' => 33, 'bytes' => 78],
        5 => ['side' => 37, 'bytes' => 106]
    ];

    private function stringToBinary(string $text): string {
        $bin = "";
        for ($i = 0; $i < strlen($text); $i++) {
            $bin .= sprintf("%08b", ord($text[$i]));
        }
        return $bin;
    }

    private function buildQrMatrix(string $url): array {
        $urlLen = strlen($url);
        $version = 3; // Varsayılan versiyon
        
        foreach ($this->versionTable as $v => $cfg) {
            if ($urlLen <= $cfg['bytes']) {
                $version = $v;
                break;
            }
        }
        
        $side = $this->versionTable[$version]['side'];
        $matrix = array_fill(0, $side, array_fill(0, $side, 0));
        
        // 1. Köşe Konumlandırma Karelerini Çiz (7x7)
        $finders = [0, $side - 7];
        foreach ($finders as $fx) {
            foreach ($finders as $fy) {
                for ($y = 0; $y < 7; $y++) {
                    for ($x = 0; $x < 7; $x++) {
                        $isBlack = ($x == 0 || $x == 6 || $y == 0 || $y == 6 || ($x >= 2 && $x <= 4 && $y >= 2 && $y <= 4));
                        $matrix[$fy + $y][$fx + $x] = $isBlack ? 1 : -1; // -1: Kilitli statik alan
                    }
                }
            }
        }

        // Sağ Üst Köşe Koruması (Sol alt ve sağ üst köşelerin birbirine karışmasını engeller)
        for($i=0; $i<8; $i++) {
            if($side-8 >= 0) {
                if($i < 8) $matrix[$i][$side-8] = -1;
                if($side-8+$i < $side) $matrix[7][$side-8+$i] = -1;
            }
        }

        // 2. Zamanlama Çizgileri (6. Satır ve 6. Sütun)
        for ($i = 8; $i < $side - 8; $i++) {
            if ($matrix[6][$i] === 0) $matrix[6][$i] = ($i % 2 == 0) ? 1 : -1;
            if ($matrix[$i][6] === 0) $matrix[$i][6] = ($i % 2 == 0) ? 1 : -1;
        }

        // 3. URL Bit Verisini Kodlama (Byte Modu Başlığı + Karakter Sayısı + Veri)
        $dataPayload = "0100" . sprintf("%08b", $urlLen) . $this->stringToBinary($url);
        $payloadLen = strlen($dataPayload);
        $bitPointer = 0;

        // Sağ alttan başlayarak matrisi zikzak şeklinde doldurma
        $moveUp = true;
        for ($x = $side - 1; $x > 0; $x -= 2) {
            if ($x == 6) $x--; // Zamanlama çizgisini es geç
            
            $yGrid = $moveUp ? range($side - 1, 0) : range(0, $side - 1);
            foreach ($yGrid as $y) {
                for ($col = 0; $col < 2; $col++) {
                    $targetX = $x - $col;
                    if ($matrix[$y][$targetX] === 0) {
                        $bit = ($bitPointer < $payloadLen) ? (int)$dataPayload[$bitPointer] : 0;
                        
                        // Maskeleme Standardı Uygulaması (Kameraların daha kolay okuması için)
                        $applyMask = (($y + $targetX) % 2 == 0);
                        $matrix[$y][$targetX] = $bit ^ $applyMask ? 1 : 0;
                        $bitPointer++;
                    }
                }
            }
            $moveUp = !$moveUp;
        }

        // Geçici kilitli alanları temizle ve kalıcı siyah/beyaz matrisi üret
        for ($y = 0; $y < $side; $y++) {
            for ($x = 0; $x < $side; $x++) {
                if ($matrix[$y][$x] === -1) {
                    $matrix[$y][$x] = (($x < 7 && $y < 7) || ($x > $side - 8 && $y < 7) || ($x < 7 && $y > $side - 8)) ? 1 : 0;
                    if (($x == 1 || $x == 5 || $y == 1 || $y == 5) && (($x < 7 && $y < 7) || ($x > $side - 8 && $y < 7) || ($x < 7 && $y > $side - 8))) {
                        $matrix[$y][$x] = 0;
                    }
                }
            }
        }

        return [$matrix, $side];
    }

    /**
     * Matris verisini işleyip GD kütüphanesi ile PNG formatında tarayıcıya basar
     */
    public function outputPng(string $url, int $scale = 10, int $margin = 4): void {
        list($matrix, $side) = $this->buildQrMatrix($url);

        // Toplam görsel boyutu hesabı
        $canvasSize = ($side * $scale) + ($margin * 2 * $scale);
        $image = imagecreate($canvasSize, $canvasSize);
        
        // Renk paleti tanımları
        $whiteColor = imagecolorallocate($image, 255, 255, 255); // Arka Plan
        $blackColor = imagecolorallocate($image, 0, 0, 0);       // QR Blokları

        // Matrisi çizim alanına yerleştirme
        for ($y = 0; $y < $side; $y++) {
            for ($x = 0; $x < $side; $x++) {
                if ($matrix[$y][$x] == 1) {
                    $xStart = ($x + $margin) * $scale;
                    $yStart = ($y + $margin) * $scale;
                    $xEnd = $xStart + $scale - 1;
                    $yEnd = $yStart + $scale - 1;
                    imagefilledrectangle($image, $xStart, $yStart, $xEnd, $yEnd, $blackColor);
                }
            }
        }

        // Tarayıcıya PNG çıktısı gönderimi
        header("Content-Type: image/png");
        header('Content-Type: application/download');
	    header('Content-Disposition: attachment; filename="img.space.'.$text.'.png"');
        imagepng($image);
        imagedestroy($image);
    }
}

// ---- ÇALIŞTIRMA VE TETİKLEME ÖRNEĞİ ----
// URL parametresi ile dinamik link alır. Örn: qr.php?link=https://phpclasses.org
$targetUrl = $_GET['link'] ?? 'https://localhost';

$qr = new StandaloneUrlQrGenerator();
// Parametre Yapısı: (URL Adresi, Karelerin Piksel Boyutu, Kenar Boşluk Değeri)
$qr->outputPng($targetUrl, 8, 4);


?>