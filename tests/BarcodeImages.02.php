<?php
/**
 * Class BarcodeImages
 * Saf HTML ve CSS kullanarak barkod üreten tek dosyadan oluşan sınıf.
 * PHP 4 legacy yapıcı metot (constructor) mimarisini korur.
 */
class BarcodeImages {
    
    // PHP 4 Uyumlu Eski Yapıcı Metot
    function BarcodeImages() {
        // Gerekli başlangıç tanımlamaları
    }

    /**
     * Verilen metni HTML ve CSS çubuklarına (div) dönüştürerek string olarak döndürür.
     * 
     * @param string $text Barkoda dönüştürülecek metin (Örn: "A123-B")
     * @param int $height Çubukların piksel cinsinden yüksekliği
     * @param int $barWidth En dar çubuğun piksel cinsinden genişliği
     * @return string HTML/CSS çıktısı
     */
    public function generateHTML($text, $height = 60, $barWidth = 2) {
        // Örnek amaçlı basitleştirilmiş Code 39 karakter desenleri (1 = Siyah Çizgi, 0 = Beyaz Boşluk)
        // Her karakter tam olarak 9 elementten oluşur.
        $charMap = [
            '0' => '101001101101', '1' => '110100101011', '2' => '101100101011', '3' => '110110010101',
            '4' => '101001101011', '5' => '110100110101', '6' => '101100110101', '7' => '101001011011',
            '8' => '110100101101', '9' => '101100101101', 'A' => '110101001011', 'B' => '101101001011',
            'C' => '110110100101', 'D' => '101011001011', 'E' => '110101100101', 'F' => '101101100101',
            'G' => '101010011011', 'H' => '110101001101', 'I' => '101101001101', 'J' => '101011001101',
            '-' => '101001011011', ' ' => '100110101101', '*' => '100101101101'
        ];

        // Girdiyi büyük harfe çevir ve Code 39 için zorunlu başlangıç/bitiş yıldızlarını ekle
        $text = '*' . strtoupper($text) . '*';
        
        // HTML çıktısını başlat (Gaps ve çubukları yan yana tutmak için flex yapısı kullanılır)
        $html = '<div class="barcode-container" style="display: inline-flex; height: ' . $height . 'px; background: #fff; padding: 10px; box-sizing: content-box;">';

        // Metindeki her bir karakteri dönüştür
        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            
            // Eğer karakter haritada yoksa es geç
            if (!isset($charMap[$char])) {
                continue;
            }

            $pattern = $charMap[$char];
            
            // Karakter desenindeki her '1' ve '0' için div üret
            for ($j = 0; $j < strlen($pattern); $j++) {
                $isBlack = ($pattern[$j] === '1');
                $bgColor = $isBlack ? '#000000' : '#ffffff';
                
                $html .= '<div style="width: ' . $barWidth . 'px; height: 100%; background-color: ' . $bgColor . ';"></div>';
            }
            
            // Karakterler arası ufak bir boşluk (Karakter ayracı)
            $html .= '<div style="width: ' . $barWidth . 'px; height: 100%; background-color: #ffffff;"></div>';
        }

        $html .= '</div>';
        return $html;
    }
}
?>