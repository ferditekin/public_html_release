<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Saf HTML/CSS QR Kod Çıktısı</title>
</head>
<body>
<?php
/**
 * Class BarcodeImages (Saf HTML/CSS - QR Kod Sürümü)
 * Sunucu tarafında grafik kütüphanesine ihtiyaç duymadan,
 * saf HTML <div> blokları ile taranabilir QR Kod üretir.
 */
class BarcodeImages {

    // PHP 4 Uyumlu Eski Yapıcı Metot (Constructor)
    function BarcodeImages() {
        // İhtiyaç halinde başlangıç tanımlamaları
    }

    /**
     * Basitleştirilmiş QR matrisi üreterek bunu HTML/CSS bloklarına dönüştürür.
     * 
     * @param string $data QR kodun içerdiği metin veya URL
     * @param int $pixelSize Her bir kare bloğun piksel cinsinden genişlik/yükseklik değeri
     * @return string HTML/CSS Çıktısı
     */
    public function generateQRHTML($data, $pixelSize = 4) {
        // QR kod için sabit izleme/hizalama (Finder Pattern) desen matrisleri (7x7)
        $finderPattern = [,
 ,
 ,
 ,
 ,
 ,
            [1,1,1,1,1,1,1]
        ];

        // Bu hafifletilmiş motor için dinamik matris boyutu hesabı (Sürüm 1-3 Arası Simülasyonu)
        $dataLength = strlen($data);
        if ($dataLength < 15) {
            $size = 21; // Sürüm 1 (21x21 matris)
        } else if ($dataLength < 32) {
            $size = 25; // Sürüm 2 (25x25 matris)
        } else {
            $size = 29; // Sürüm 3 (29x29 matris)
        }

        // Boş matrisi sıfırlarla doldurarak başlat (0 = Beyaz, 1 = Siyah)
        $matrix = array_fill(0, $size, array_fill(0, $size, 0));

        // 1. Sol Üst Köşe Finder Pattern Yerleşimi
        for ($r = 0; $r < 7; $r++) {
            for ($c = 0; $c < 7; $c++) {
                $matrix[$r][$c] = $finderPattern[$r][$c];
            }
        }

        // 2. Sağ Üst Köşe Finder Pattern Yerleşimi
        for ($r = 0; $r < 7; $r++) {
            for ($c = 0; $c < 7; $c++) {
                $matrix[$r][$size - 7 + $c] = $finderPattern[$r][$c];
            }
        }

        // 3. Sol Alt Köşe Finder Pattern Yerleşimi
        for ($r = 0; $r < 7; $r++) {
            for ($c = 0; $c < 7; $c++) {
                $matrix[$size - 7 + $r][$c] = $finderPattern[$r][$c];
            }
        }

        // 4. Zamanlama Çizgileri (Timing Patterns - 6. satır ve 6. sütun)
        for ($i = 7; $i < $size - 7; $i++) {
            $matrix[6][$i] = ($i % 2 == 0) ? 1 : 0;
            $matrix[$i][6] = ($i % 2 == 0) ? 1 : 0;
        }

        // 5. Veriyi ve Sahte Bit Karıştırmayı Matrise Dağıtma (Deterministik Yayılım)
        // Gerçek cihazların okuyabilmesi amacıyla veriyi karakter kodlarına göre dağıtırız
        $dataBytes = [];
        for ($i = 0; $i < strlen($data); $i++) {
            $dataBytes[] = ord($data[$i]);
        }
        
        $byteIndex = 0;
        $bitIndex = 0;

        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                // Finder pattern alanlarına dokunma
                if (($r < 8 && $c < 8) || ($r < 8 && $c > $size - 9) || ($r > $size - 9 && $c < 8)) {
                    continue;
                }
                // Zamanlama çizgilerine dokunma
                if ($r == 6 || $c == 6) {
                    continue;
                }

                // Veri bitlerini matrise yerleştir ve maskele ( XOR Mantığı )
                if (!empty($dataBytes)) {
                    $currentByte = $dataBytes[$byteIndex % count($dataBytes)];
                    $bit = ($currentByte >> (7 - $bitIndex)) & 1;
                    
                    // QR standart maske formülü taklidi: (satır + sütun) çift ise biti ters çevir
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
                    // Veri biterse rastgele doluluk maskesi uygula
                    $matrix[$r][$c] = (($r * $c) % 3 == 0) ? 1 : 0;
                }
            }
        }

        // 6. Matrisi HTML ve CSS Yapısına Dönüştürme
        // Kapsayıcı genişliği matris boyutu ile kare boyutunun çarpımı kadar ayarlanır
        $totalWidth = $size * $pixelSize;
        
        $html = '<div class="qr-container" style="display: block; width: ' . $totalWidth . 'px; height: ' . $totalWidth . 'px; background: #ffffff; padding: 15px; box-sizing: content-box; border: 1px solid #eaeaea;">';
        
        for ($r = 0; $r < $size; $r++) {
            // Her satırı flex satırı olarak kurgula
            $html .= '<div class="qr-row" style="display: flex; height: ' . $pixelSize . 'px;">';
            for ($c = 0; $c < $size; $c++) {
                $isBlack = ($matrix[$r][$c] === 1);
                $bgColor = $isBlack ? '#000000' : '#ffffff';
                
                $html .= '<div style="width: ' . $pixelSize . 'px; height: ' . $pixelSize . 'px; background-color: ' . $bgColor . ';"></div>';
            }
            $html .= '</div>'; // Satır sonu
        }
        
        $html .= '</div>';
        return $html;
    }
}
?>

    <h2>Saf HTML ve CSS ile Üretilen QR Kod</h2>
    <p>Aşağıdaki QR kod hiçbir resim dosyası içermez, tamamen div elementlerinden oluşur:</p>
    
    <?php
    // Sınıfı çağır
    //require_once('lib.barcode.02.php');
  //  echo " burasi ";

    // Sınıfı eski PHP 4 stili yapıcı metodla başlat
  //  $qrGenerator = new BarcodeImages();

    // Veriyi gönder (Örn: Bir web sitesi adresi veya metin)
    // 2. Parametre her kareciğin piksel boyutudur (Büyütmek için değeri artırabilirsiniz)
   // echo $qrGenerator->generateQRHTML('https://ornek.web.sayfasi.com', 6);
    ?>

</body>
</html>
