<?php
// Sınıf dosyasını dahil edin
require_once('Barcode.06.php');

// Sınıfı eski yapıcı metot mantığıyla başlatın
$barcode = new BarcodeImages();

// Yalnızca rakamlardan oluşan bir veri gönderin
$barcode->generate("20260830", 170); 
?>