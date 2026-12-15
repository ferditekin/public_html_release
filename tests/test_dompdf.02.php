<?php
// Hata ayıklama modunu açın
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Mutlak yolu tanımlayın
$basePath = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
$autoloader = $basePath . '/include/dompdf/src/Autoloader.php';

if (!file_exists($autoloader)) {
    die("Hata: Autoloader bulunamadı! Yol: " . $autoloader);
}

// Autoloader'ı yükle
require_once $autoloader;
Dompdf\Autoloader::register();

use Dompdf\Dompdf;
use Dompdf\Options;

// Dompdf Seçenekleri
$options = new Options();
$options->set('isRemoteEnabled', true); // Görselleri uzaktan çekebilmek için
$options->set('chroot', $basePath);

$dompdf = new Dompdf($options);

// Test HTML içeriği
$html = '<html><body><h1>Debian 8.4 & Dompdf 3.1.6</h1><p>Kurulum başarıyla tamamlandı!</p></body></html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// PDF'i tarayıcıya çıktı ver
$dompdf->stream("test_debian.pdf", array("Attachment" => false));
?>