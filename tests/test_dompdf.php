<?php
// Hata ayıklama modunu açın
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

// Mutlak yolu tanımlayın
// $basePath = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
$basePath = '/home/ferditekin/public_html/';

// Resmi paketin kendi hazır autoloader dosyasını çağırın
$autoloadPath = $basePath . 'include/dompdf/autoload.inc.php';

if (!file_exists($autoloadPath)) {
    die("Hata: Hazır paket autoloader dosyası bulunamadı! Yol: " . $autoloadPath);
}

// Sadece bu dosyayı require etmeniz tüm kütüphaneleri (Cpdf, Font, Svg, Masterminds) yükler
require_once ($autoloadPath);

use Dompdf\Dompdf;
use Dompdf\Options;

// Dompdf Seçenekleri
$options = new Options();
$options->set('isRemoteEnabled', true); // Görselleri/CSS'leri uzaktan çekebilmek için
$options->set('chroot', $basePath);    // Güvenlik sınırı

$dompdf = new Dompdf($options);

// Test HTML içeriği
	$html = '
	<!DOCTYPE html>
	<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
		<style>
			body { 
				font-family: "DejaVu Sans", sans-serif; 
				font: 12px "DejaVu Sans";
				color: #333; 
			}
		</style>
	</head>
	<body>
		<h1>Tebrikler! ÇŞĞÜÖİşçğüöı</h1><hr />
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bamlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bamlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bamlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bamlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bamlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bamlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bamlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bamlılıklarıyla birlikte başarıyla çalışıyor.Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		
		BEGIN BEGIN BEGIN

<div>
  <!-- Table Header -->
  <div>
    <div>
	Occupation
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<table border="2" style="width: 100%;"><tr><td>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		</td></tr></table>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		SON SON SON SON
	</div>
  </div>
  
  <!-- Table Row 1 -->
  <div>
    <div>Engineer</div>
  </div>
  
  <!-- Table Row 2 -->
  <div>
    <div >Designer</div>
  </div>
</div>

		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bdf irlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla dfbirlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyl sa birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıysdf la birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıylfa birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklars dıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarsf ıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklasd rıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkls dfarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılısd fklarıyla birlikte başarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başad frıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başsarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa dfrıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başabrıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başaprıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başıarıyla çalışıyor.</p>		
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte bauşarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<hr />
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>
		<p>Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.</p>				
	</body>
	</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// PDF'i tarayıcıya ekranda açılacak şekilde gönder
$dompdf->stream("test_debian.pdf", array("Attachment" => false));
?>