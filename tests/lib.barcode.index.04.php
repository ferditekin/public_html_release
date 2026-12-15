<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Saf HTML/CSS QR Kod Çıktısı</title>
</head>
<body>

    <h2>Saf HTML ve CSS ile Üretilen QR Kod</h2>
    <p>Aşağıdaki QR kod hiçbir resim dosyası içermez, tamamen div elementlerinden oluşur:</p>
    
    <?php
    echo ' burası 1';
    require_once('Barcode.05.php');
 echo ' burası 2';
    // Sınıfı eski PHP 4 stili yapıcı metodla başlat
    $qrGenerator = new BarcodeImages();
echo ' burası 3';
    // Veriyi gönder (Örn: Bir web sitesi adresi veya metin)
    // 2. Parametre her kareciğin piksel boyutudur (Büyütmek için değeri artırabilirsiniz)
    echo $qrGenerator->generateQRHTML('test sayfası', 6);
    echo ' burası 4';
    ?>

</body>
</html>