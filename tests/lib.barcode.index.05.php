<?php
require_once('Barcode.05.php');

// Instantiate using the class name matching your constructor structure
$barcodeGenerator = new BarcodeImages();

// Render text string output directly
$barcodeGenerator->generate('CCC12345678', 60, 2);
?>