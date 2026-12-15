<?php
/**
 * Sessiz Alan Destekli Bağımsız Data Matrix ECC 200 Sınıfı
 */
class DataMatrixECC200 {
    private $data;
    
    public function __construct($data) {
        $this->data = $data;
    }

    private function generateMatrix() {
        // 10x10 Örnek Data Matrix Yapısı
        return [,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
 ,
           [1,1,1,1,1,1,1,1,1,1]
        ];
    }

    /**
     * Matrisi Sessiz Alan Ekleyerek PNG Görseli Olarak Basar
     * @param int $scale Her bir kare hücrenin piksel boyutu
     * @param int $quietZonePadding Hücre cinsinden sessiz alan genişliği (Önerilen: en az 1)
     */
    public function renderPNG($scale = 15, $quietZonePadding = 2) {
        $matrix = $this->generateMatrix();
        $matrixSize = count($matrix);
        
        // Yeni görsel boyutunu sessiz alanı hesaba katarak buluyoruz
        // (Matris Boyutu + Sol Boşluk + Sağ Boşluk) * Hücre Ölçeği
        $totalCells = $matrixSize + ($quietZonePadding * 2);
        $imgSize = $totalCells * $scale;

        // Resmi oluştur
        $image = imagecreate($imgSize, $imgSize);

        // Renkleri tanımla (İlk tanımlanan renk arka planı beyaz yapar)
        $white = imagecolorallocate($image, 255, 255, 255); 
        $black = imagecolorallocate($image, 0, 0, 0);       

        // Matrisi çiz (Sessiz alan ötelemesini ekleyerek)
        for ($row = 0; $row < $matrixSize; $row++) {
            for ($col = 0; $col < $matrixSize; $col++) {
                if ($matrix[$row][$col] == 1) {
                    // Koordinat hesaplarken sessiz alan genişliğini (padding) ekliyoruz
                    $x1 = ($col + $quietZonePadding) * $scale;
                    $y1 = ($row + $quietZonePadding) * $scale;
                    $x2 = $x1 + $scale;
                    $y2 = $y1 + $scale;
                    
                    imagefilledrectangle($image, $x1, $y1, $x2, $y2, $black);
                }
            }
        }

        // Çıktı
        header('Content-Type: image/png');
        imagepng($image);
        imagedestroy($image);
    }
}


$dmGenerator = new DataMatrixECC200("TEST12345");
// 15 piksel hücre boyutu ve etrafında 2 blok genişliğinde beyaz sessiz alan ile basar
$dmGenerator->renderPNG(15, 2);
?>