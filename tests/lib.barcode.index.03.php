<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Saf HTML/CSS Barkod Testi</title>
</head>
<body>

    <h2>Ürün Barkodu (Saf HTML & CSS)</h2>
    
    <?php
    // Sınıfı dahil et
    require_once('BarcodeImages.02.php');

    // Sınıfı başlat
    $barcode = new BarcodeImages();

    // Barkodu HTML olarak ekrana bas (Sadece desteklenen karakterleri kullanın: 0-9, A-Z, -, Boşluk)
    echo $barcode->generateHTML("1234567891", 80, 2);
    ?>

    <p style="font-family: monospace; margin-left: 25px;">XYZ-9876</p>

</body>
</html>