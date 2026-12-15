<?php
if (extension_loaded('gd') && function_exists('gd_info')) {
    echo "GD Kütüphanesi Başarıyla Kurulu!<br>";
    $info = gd_info();
    echo "FreeType (TTF) Desteği: " . ($info['FreeType Support'] ? 'Aktif ✅' : 'Pasif ❌') . "<br>";
    echo "PNG Desteği: " . ($info['PNG Support'] ? 'Aktif ✅' : 'Pasif ❌');
} else {
    echo "HATA: GD Kütüphanesi bu sunucuda yüklü değil! ❌";
}
?>