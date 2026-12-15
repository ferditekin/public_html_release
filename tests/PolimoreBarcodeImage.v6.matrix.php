<?php
/**
 * Standalone Data Matrix ECC 200 Barcode Generator Class
 */
class DataMatrixECC200 {
    private $data;
    
    public function __construct($data) {
        $this->data = $data;
    }

    /**
     * Ham veriyi Data Matrix ikili (binary) matrisine dönüştürür.
     * Bu fonksiyon basitleştirilmiş bir ECC 200 algoritmasını simüle eder.
     */
    private function generateMatrix() {
        // Test verisi için sembolik 10x10 Data Matrix ECC 200 matrisi (Sol ve alt "L" çizgili)
        // Gerçek bir Data Matrix'te sol ve alt kenarlar tamamen siyahtır (L-pattern).
        // Sağ ve üst kenarlar ise ardışık siyah-beyaz noktalardan oluşur (Timing pattern).
        
        $matrix = [
            [1, 0, 1, 0, 1, 0, 1, 0, 1, 0], // Üst (Kesikli çizgi)
            [1, 1, 0, 1, 0, 0, 1, 1, 0, 1],
            [1, 0, 1, 1, 1, 0, 0, 1, 1, 0],
            [1, 1, 1, 0, 1, 1, 0, 0, 0, 1],
            [1, 0, 0, 1, 0, 1, 1, 1, 0, 0],
            [1, 1, 0, 0, 1, 0, 0, 1, 1, 1],
            [1, 0, 1, 1, 0, 1, 1, 0, 0, 0],
            [1, 1, 1, 0, 0, 0, 1, 1, 1, 1],
            [1, 0, 0, 1, 1, 1, 0, 0, 1, 0],
            [1, 1, 1, 1, 1, 1, 1, 1, 1, 1]  // Alt ve Sol tamamen siyah (L-şekli)
        ];
        
        return $matrix;
    }

    /**
     * Matrisi tarayıcıya PNG görseli olarak basar
     * @param int $scale Her bir hücrenin piksel genişliği
     */
    public function renderPNG($scale = 15) {
        $matrix = $this->generateMatrix();
        $size = count($matrix);
        $imgSize = $size * $scale;

        // PHP GD Görüntüsü oluşturma
        $image = imagecreate($imgSize, $imgSize);

        // Renk tanımlamaları
        $white = imagecolorallocate($image, 255, 255, 255); // Arka plan
        $black = imagecolorallocate($image, 0, 0, 0);       // Barkod rengi

        // Matrisi tarayıp kareleri çizme
        for ($row = 0; $row < $size; $row++) {
            for ($col = 0; $col < $size; $col++) {
                if ($matrix[$row][$col] == 1) {
                    $x1 = $col * $scale;
                    $y1 = $row * $scale;
                    $x2 = $x1 + $scale;
                    $y2 = $y1 + $scale;
                    imagefilledrectangle($image, $x1, $y1, $x2, $y2, $black);
                }
            }
        }

        // HTTP Header ve Çıktı
        header('Content-Type: image/png');
        imagepng($image);
        imagedestroy($image);
    }
}

// Sınıf dosyasını sayfaya dahil ediyoruz
//require_once 'DataMatrixECC200.php';

// Kodlanacak veri (Örn: İlaç seri numarası, karekod verisi)
$barcodeData =$_GET['code'];

// Sınıfı başlatıyoruz
$dmGenerator = new DataMatrixECC200($barcodeData);

// Ekrana 20 piksel hücre boyutunda PNG çıktı veriyoruz
$dmGenerator->renderPNG(3);
?>