<?php
/**
 * Class BarcodeImages (Interleaved 2 of 5 Sürümü)
 * Sadece rakamları (0-9) destekleyen, çift sayıda karakter isteyen barkod yapısı.
 */
class BarcodeImages {
    
    // PHP 4 Uyumlu Eski Yapıcı Metot (Constructor)
    function BarcodeImages() {
        // İhtiyaç halinde başlangıç tanımlamaları buraya yazılabilir.
    }

    /**
     * Interleaved 2 of 5 (ITF) barkod görseli üretir ve tarayıcıya basar.
     * 
     * @param string $digits Sadece çift sayıda rakam olmalıdır (Örn: "1234", "012345")
     * @param int $height Barkod çubuk yüksekliği (piksel)
     */
    public function generate($digits, $height = 60) {
        // Girdi kontrolü: Sadece rakam olmalı
        if (!preg_match("/^[0-9]+$/", $digits)) {
            die("Hata: ITF Barkod sadece sayısal karakterleri destekler.");
        }
        
        // ITF çift sayıda karakter gerektirir, tek ise başına 0 ekle
        if (strlen($digits) % 2 != 0) {
            $digits = '0' . $digits;
        }

        // 0-9 arası rakamların ITF karakter haritası (N=Dar, W=Geniş)
        $itf_map = [
            '0' => 'NNWWN', '1' => 'WNNNW', '2' => 'NWNNW', '3' => 'WWNNN', '4' => 'NNWNW',
            '5' => 'WNWWN', '6' => 'NWWNN', '7' => 'NNNWW', '8' => 'WNNWN', '9' => 'NWNWN'
        ];

        // Barkod başlangıç (Start) ve bitiş (Stop) desenleri
        $start_pattern = "NNNN"; // Dar çizgi, dar boşluk, dar çizgi, dar boşluk
        $stop_pattern  = "WNN";  // Geniş çizgi, dar boşluk, dar çizgi

        // Karakter haritasını tarayıp çizgi dizilim dizisini (string) oluşturma
        $master_pattern = $start_pattern;
        for ($i = 0; $i < strlen($digits); $i += 2) {
            $char1 = $itf_map[$digits[$i]];
            $char2 = $itf_map[$digits[$i+1]];
            
            // İki karakteri birbiri arasına ör (Interleave)
            for ($j = 0; $j < 5; $j++) {
                $master_pattern .= $char1[$j] . $char2[$j];
            }
        }
        $master_pattern .= $stop_pattern;

        // Çizgi genişlik tanımları
        $narrow = 2; // Dar çubuk/boşluk genişliği
        $wide   = 5; // Geniş çubuk/boşluk genişliği

        // Toplam genişliği hesapla
        $total_width = 0;
        for ($i = 0; $i < strlen($master_pattern); $i++) {
            $total_width += ($master_pattern[$i] == 'W') ? $wide : $narrow;
        }

        // GD Image Canvas Oluşturma (Sağ ve soldan 10'ar piksel boşluk ekli)
        $img = imagecreatetruecolor($total_width + 20, $height + 20);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);

        imagefill($img, 0, 0, $white);

        // Çizim döngüsü
        $x = 10; // Başlangıç X koordinatı (Sol marj)
        for ($i = 0; $i < strlen($master_pattern); $i++) {
            $w = ($master_pattern[$i] == 'W') ? $wide : $narrow;
            
            // Çift indeksler siyah çizgi, tek indeksler beyaz boşluktur
            if ($i % 2 == 0) {
                imagefilledrectangle($img, $x, 10, $x + $w - 1, 10 + $height, $black);
            }
            $x += $w;
        }

        // Çıktıyı PNG olarak tarayıcıya gönderme
        header("Content-Type: image/png");
        imagepng($img);
        imagedestroy($img);
    }
}
?>