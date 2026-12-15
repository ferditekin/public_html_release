<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

$WEB["tr"][0]["Name"] = "Taşımacılık Sistemi";
$WEB["tr"][0]["Title"] = "Taşımacılık Sistemi";
$WEB["tr"][0]["Root"] = 0;
$WEB["tr"][0]["Node"] = 0;
$WEB["tr"][0]["Type"] = "Page";
$WEB["tr"][0]["Order"] = 1;
$WEB["tr"][0]["Icon"] = "";
$WEB["tr"][0]["Text"][0] = "Taşımacılık Sistemi ana sayfası.";
$WEB["tr"][0]["Text"][1] = "Taşımacılık Sistemi ana sayfası.";

$WEB["tr"][1]["Name"] = "Kayıt Ekle";
$WEB["tr"][1]["Title"] = "Kayıt Ekle";
$WEB["tr"][1]["Root"] = 0;
$WEB["tr"][1]["Node"] = 1;
$WEB["tr"][1]["Order"] = 1;
$WEB["tr"][1]["Type"] = "Page";
$WEB["tr"][1]["Icon"] = "arac.".rand(1,4).".17x16.disabled.gif";
$WEB["tr"][1]["Text"][0] = "Kayıt Ekle ana sayfası.";
$WEB["tr"][1]["Text"][1] = "Kayıt Ekle ana sayfası.";

$WEB["tr"][2]["Name"] = "Kayıt Taşı";
$WEB["tr"][2]["Title"] = "Kayıt Taşı";
$WEB["tr"][2]["Root"] = 0;
$WEB["tr"][2]["Node"] = 2;
$WEB["tr"][2]["Order"] = 2;
$WEB["tr"][2]["Type"] = "Page";
$WEB["tr"][2]["Icon"] = "arac.".rand(1,4).".17x16.disabled.gif";
$WEB["tr"][2]["Text"][0] = "Kayıt Taşı ana sayfası.";
$WEB["tr"][2]["Text"][1] = "Kayıt Taşı ana sayfası.";

$WEB["tr"][3]["Name"] = "Sabit Tanımlar";
$WEB["tr"][3]["Title"] = "Sabit Tanımlar";
$WEB["tr"][3]["Root"] = 0;
$WEB["tr"][3]["Node"] = 3;
$WEB["tr"][3]["Order"] = 3;
$WEB["tr"][3]["Type"] = "Page";
$WEB["tr"][3]["Icon"] = "arac.".rand(1,4).".17x16.disabled.gif";
$WEB["tr"][3]["Text"][0] = "Sabit Tanımlar ana sayfası.";
$WEB["tr"][3]["Text"][1] = "Sabit Tanımlar ana sayfası.";

$WEB["tr"][4]["Name"] = "Listeler";
$WEB["tr"][4]["Title"] = "Listeler";
$WEB["tr"][4]["Root"] = 0;
$WEB["tr"][4]["Node"] = 4;
$WEB["tr"][4]["Order"] = 4;
$WEB["tr"][4]["Type"] = "Page";
$WEB["tr"][4]["Icon"] = "arac.".rand(1,4).".17x16.disabled.gif";
$WEB["tr"][4]["Text"][0] = "Listeler ana sayfası.";
$WEB["tr"][4]["Text"][1] = "Listeler ana sayfası.";

$WEB["tr"][5]["Name"] = "Yönetici";
$WEB["tr"][5]["Title"] = "Yönetici";
$WEB["tr"][5]["Root"] = 0;
$WEB["tr"][5]["Node"] = 5;
$WEB["tr"][5]["Order"] = 5;
$WEB["tr"][5]["Type"] = "Page";
$WEB["tr"][5]["Icon"] = "arac.".rand(1,4).".17x16.disabled.gif";
$WEB["tr"][5]["Text"][0] = "Makanik ana sayfası.";
$WEB["tr"][5]["Text"][1] = "Makanik ana sayfası.";

$WEB["tr"][6]["Name"] = "İçeri Aktar";
$WEB["tr"][6]["Title"] = "İçeri Aktar";
$WEB["tr"][6]["Root"] = 0;
$WEB["tr"][6]["Node"] = 6;
$WEB["tr"][6]["Order"] = 6;
$WEB["tr"][6]["Type"] = "Page";
$WEB["tr"][6]["Icon"] = "arac.".rand(1,4).".17x16.disabled.gif";
$WEB["tr"][6]["Text"][0] = "Organik ana sayfası.";
$WEB["tr"][6]["Text"][1] = "Organik ana sayfası.";

$WEB["tr"][7]["Name"] = "Mesajlar";
$WEB["tr"][7]["Title"] = "Mesajlar";
$WEB["tr"][7]["Root"] = 0;
$WEB["tr"][7]["Node"] = 7;
$WEB["tr"][7]["Order"] = 7;
$WEB["tr"][7]["Type"] = "Page";
$WEB["tr"][7]["Icon"] = "arac.".rand(1,4).".17x16.disabled.gif";
$WEB["tr"][7]["Text"][0] = "Kimyasal ana sayfası.";
$WEB["tr"][7]["Text"][1] = "Kimyasal ana sayfasi.";

$WEB["tr"][8]["Name"] = "Raporlar";
$WEB["tr"][8]["Title"] = "Raporlar";
$WEB["tr"][8]["Root"] = 0;
$WEB["tr"][8]["Node"] = 8;
$WEB["tr"][8]["Order"] = 8;
$WEB["tr"][8]["Type"] = "Page";
$WEB["tr"][8]["Icon"] = "arac.".rand(1,4).".17x16.disabled.gif";
$WEB["tr"][8]["Text"][0] = "Katı ana sayfası.";
$WEB["tr"][8]["Text"][1] = "Katı ana sayfası.";

$WEB["tr"][101]["Name"] = "Organizasyon ve Güzergah";
$WEB["tr"][101]["Title"] = "Organizasyon ve Güzergah";
$WEB["tr"][101]["Root"] = 1;
$WEB["tr"][101]["Node"] = 101;
$WEB["tr"][101]["Order"] = 1;
$WEB["tr"][101]["Type"] = "Form";
$WEB["tr"][101]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][101]["Text"][0] = "Organizasyon ve Güzergah ekle ana sayfası.";
$WEB["tr"][101]["Text"][1] = "Organizasyon ve Güzergah ekle ana sayfası.";

$WEB["tr"][102]["Name"] = "Araç";
$WEB["tr"][102]["Title"] = "Araç";
$WEB["tr"][102]["Root"] = 1;
$WEB["tr"][102]["Node"] = 102;
$WEB["tr"][102]["Order"] = 2;
$WEB["tr"][102]["Type"] = "Form";
$WEB["tr"][102]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][102]["Text"][0] = "Araç ekle ana sayfası.";
$WEB["tr"][102]["Text"][1] = "Araç ekle ana sayfası.";

$WEB["tr"][103]["Name"] = "Yolcu";
$WEB["tr"][103]["Title"] = "Yolcu";
$WEB["tr"][103]["Root"] = 1;
$WEB["tr"][103]["Node"] = 103;
$WEB["tr"][103]["Order"] = 3;
$WEB["tr"][103]["Type"] = "Form";
$WEB["tr"][103]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][103]["Text"][0] = "Yolcu ekle ana sayfası.";
$WEB["tr"][103]["Text"][1] = "Yolcu ekle ana sayfası.";

$WEB["tr"][201]["Name"] = "Organizasyon ve Güzergah";
$WEB["tr"][201]["Title"] = "Organizasyon ve Güzergah";
$WEB["tr"][201]["Root"] = 2;
$WEB["tr"][201]["Node"] = 201;
$WEB["tr"][201]["Order"] = 1;
$WEB["tr"][201]["Type"] = "Form";
$WEB["tr"][201]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][201]["Text"][0] = "Organizasyon ve Güzergah ekle ana sayfası.";
$WEB["tr"][201]["Text"][1] = "Organizasyon ve Güzergah ekle ana sayfası.";

$WEB["tr"][202]["Name"] = "Araç";
$WEB["tr"][202]["Title"] = "Araç";
$WEB["tr"][202]["Root"] = 2;
$WEB["tr"][202]["Node"] = 202;
$WEB["tr"][202]["Order"] = 2;
$WEB["tr"][202]["Type"] = "Form";
$WEB["tr"][202]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][202]["Text"][0] = "Araç ekle ana sayfası.";
$WEB["tr"][202]["Text"][1] = "Araç ekle ana sayfası.";

$WEB["tr"][203]["Name"] = "Yolcu";
$WEB["tr"][203]["Title"] = "Yolcu";
$WEB["tr"][203]["Root"] = 2;
$WEB["tr"][203]["Node"] = 203;
$WEB["tr"][203]["Order"] = 3;
$WEB["tr"][203]["Type"] = "Form";
$WEB["tr"][203]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][203]["Text"][0] = "Yolcu ekle ana sayfası.";
$WEB["tr"][203]["Text"][1] = "Yolcu ekle ana sayfası.";

$WEB["tr"][204]["Name"] = "Org. Arac Yolcu Taşı";
$WEB["tr"][204]["Title"] = "Org. Arac Yolcu Taşı";
$WEB["tr"][204]["Root"] = 2;
$WEB["tr"][204]["Node"] = 204;
$WEB["tr"][204]["Order"] = 4;
$WEB["tr"][204]["Type"] = "Form";
$WEB["tr"][204]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][204]["Text"][0] = "Org. Arac Yolcu Taşı ana sayfası.";
$WEB["tr"][204]["Text"][1] = "Org. Arac Yolcu Taşı ana sayfası.";

$WEB["tr"][205]["Name"] = "Org. Arac Yolcu kopyala";
$WEB["tr"][205]["Title"] = "Org. Arac Yolcu kopyala";
$WEB["tr"][205]["Root"] = 2;
$WEB["tr"][205]["Node"] = 205;
$WEB["tr"][205]["Order"] = 5;
$WEB["tr"][205]["Type"] = "Form";
$WEB["tr"][205]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][205]["Text"][0] = "Org. Arac Yolcu kopyala ana sayfası.";
$WEB["tr"][205]["Text"][1] = "Org. Arac Yolcu kopyala ana sayfası.";

$WEB["tr"][301]["Name"] = "Organizasyon";
$WEB["tr"][301]["Title"] = "Organizasyon";
$WEB["tr"][301]["Root"] = 3;
$WEB["tr"][301]["Node"] = 301;
$WEB["tr"][301]["Order"] = 1;
$WEB["tr"][301]["Type"] = "Form";
$WEB["tr"][301]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][301]["Text"][0] = "Organizasyon ekle ana sayfası.";
$WEB["tr"][301]["Text"][1] = "Organizasyon ekle ana sayfası.";

$WEB["tr"][302]["Name"] = "Araç";
$WEB["tr"][302]["Title"] = "Araç";
$WEB["tr"][302]["Root"] = 3;
$WEB["tr"][302]["Node"] = 302;
$WEB["tr"][302]["Order"] = 2;
$WEB["tr"][302]["Type"] = "Form";
$WEB["tr"][302]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][302]["Text"][0] = "Araç ekle ana sayfası.";
$WEB["tr"][302]["Text"][1] = "Araç ekle ana sayfası.";

$WEB["tr"][303]["Name"] = "Hesap Planı";
$WEB["tr"][303]["Title"] = "Hesap Planı";
$WEB["tr"][303]["Root"] = 3;
$WEB["tr"][303]["Node"] = 303;
$WEB["tr"][303]["Order"] = 3;
$WEB["tr"][303]["Type"] = "Form";
$WEB["tr"][303]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][303]["Text"][0] = "Hesap Planı ana sayfası.";
$WEB["tr"][303]["Text"][1] = "Hesap Planı ana sayfası.";

$WEB["tr"][401]["Name"] = "Organizasyon";
$WEB["tr"][401]["Title"] = "Organizasyon";
$WEB["tr"][401]["Root"] = 4;
$WEB["tr"][401]["Node"] = 401;
$WEB["tr"][401]["Order"] = 1;
$WEB["tr"][401]["Type"] = "Form";
$WEB["tr"][401]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][401]["Text"][0] = "Organizasyon ekle ana sayfası.";
$WEB["tr"][401]["Text"][1] = "Organizasyon ekle ana sayfası.";

$WEB["tr"][402]["Name"] = "Araç";
$WEB["tr"][402]["Title"] = "Araç";
$WEB["tr"][402]["Root"] = 4;
$WEB["tr"][402]["Node"] = 402;
$WEB["tr"][402]["Order"] = 2;
$WEB["tr"][402]["Type"] = "Form";
$WEB["tr"][402]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][402]["Text"][0] = "Araç ekle ana sayfası.";
$WEB["tr"][402]["Text"][1] = "Araç ekle ana sayfası.";

$WEB["tr"][403]["Name"] = "Yolcu Nakit Akışı";
$WEB["tr"][403]["Title"] = "Yolcu Nakit Akışı";
$WEB["tr"][403]["Root"] = 4;
$WEB["tr"][403]["Node"] = 403;
$WEB["tr"][403]["Order"] = 3;
$WEB["tr"][403]["Type"] = "Form";
$WEB["tr"][403]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][403]["Text"][0] = "Yolcu Nakit Akışı ana sayfası.";
$WEB["tr"][403]["Text"][1] = "Yolcu Nakit Akışı ana sayfası.";

$WEB["tr"][404]["Name"] = "Güzergahlar";
$WEB["tr"][404]["Title"] = "Güzergahlar";
$WEB["tr"][404]["Root"] = 4;
$WEB["tr"][404]["Node"] = 404;
$WEB["tr"][404]["Order"] = 4;
$WEB["tr"][404]["Type"] = "Form";
$WEB["tr"][404]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][404]["Text"][0] = "Güzergahlar ana sayfası.";
$WEB["tr"][404]["Text"][1] = "Güzergahlar ana sayfası.";

$WEB["tr"][501]["Name"] = "Personel Yetkileri";
$WEB["tr"][501]["Title"] = "Personel Yetkileri";
$WEB["tr"][501]["Root"] = 5;
$WEB["tr"][501]["Node"] = 501;
$WEB["tr"][501]["Order"] = 1;
$WEB["tr"][501]["Type"] = "Form";
$WEB["tr"][501]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][501]["Text"][0] = "Personel Yetkileri ekle ana sayfası.";
$WEB["tr"][501]["Text"][1] = "Personel Yetkileri ekle ana sayfası.";

$WEB["tr"][502]["Name"] = "Personel Kabul";
$WEB["tr"][502]["Title"] = "Personel Kabul";
$WEB["tr"][502]["Root"] = 5;
$WEB["tr"][502]["Node"] = 502;
$WEB["tr"][502]["Order"] = 2;
$WEB["tr"][502]["Type"] = "Form";
$WEB["tr"][502]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][502]["Text"][0] = "Personel Kabul ana sayfası.";
$WEB["tr"][502]["Text"][1] = "Personel Kabul ana sayfası.";

$WEB["tr"][503]["Name"] = "Personel İptal";
$WEB["tr"][503]["Title"] = "Personel İptal";
$WEB["tr"][503]["Root"] = 5;
$WEB["tr"][503]["Node"] = 503;
$WEB["tr"][503]["Order"] = 3;
$WEB["tr"][503]["Type"] = "Form";
$WEB["tr"][503]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][503]["Text"][0] = "Personel İptal ana sayfası.";
$WEB["tr"][503]["Text"][1] = "Personel İptal ana sayfası.";

$WEB["tr"][504]["Name"] = "Şema Taşıma İşlemi";
$WEB["tr"][504]["Title"] = "Şema Taşıma İşlemi";
$WEB["tr"][504]["Root"] = 5;
$WEB["tr"][504]["Node"] = 504;
$WEB["tr"][504]["Order"] = 4;
$WEB["tr"][504]["Type"] = "Form";
$WEB["tr"][504]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][504]["Text"][0] = "Şema Taşıma İşlemi ana sayfası.";
$WEB["tr"][504]["Text"][1] = "Şema Taşıma İşlemi ana sayfası.";

$WEB["tr"][505]["Name"] = "Araç Gelir ve Gider";
$WEB["tr"][505]["Title"] = "Araç Gelir ve Gider";
$WEB["tr"][505]["Root"] = 5;
$WEB["tr"][505]["Node"] = 505;
$WEB["tr"][505]["Order"] = 5;
$WEB["tr"][505]["Type"] = "Form";
$WEB["tr"][505]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][505]["Text"][0] = "Araç Gelir ve Gider ana sayfası.";
$WEB["tr"][505]["Text"][1] = "Araç Gelir ve Gider ana sayfası.";

$WEB["tr"][506]["Name"] = "Kar ve Zarar Similasyonu";
$WEB["tr"][506]["Title"] = "Kar ve Zarar Similasyonu";
$WEB["tr"][506]["Root"] = 5;
$WEB["tr"][506]["Node"] = 506;
$WEB["tr"][506]["Order"] = 6;
$WEB["tr"][506]["Type"] = "Form";
$WEB["tr"][506]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][506]["Text"][0] = "Nakit Akışı ana sayfası.";
$WEB["tr"][506]["Text"][1] = "Nakit Akışı ana sayfası.";

$WEB["tr"][507]["Name"] = "Yevmiye Güncelleme";
$WEB["tr"][507]["Title"] = "Yevmiye Güncelleme";
$WEB["tr"][507]["Root"] = 5;
$WEB["tr"][507]["Node"] = 507;
$WEB["tr"][507]["Order"] = 7;
$WEB["tr"][507]["Type"] = "Form";
$WEB["tr"][507]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][507]["Text"][0] = "Yevmiye Güncelleme ana sayfası.";
$WEB["tr"][507]["Text"][1] = "Yevmiye Güncelleme ana sayfası.";

$WEB["tr"][601]["Name"] = "Organizasyon ve Güzergah";
$WEB["tr"][601]["Title"] = "Organizasyon ve Güzergah";
$WEB["tr"][601]["Root"] = 6;
$WEB["tr"][601]["Node"] = 601;
$WEB["tr"][601]["Order"] = 1;
$WEB["tr"][601]["Type"] = "Form";
$WEB["tr"][601]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][601]["Text"][0] = "Organizasyon ve Güzergah ana sayfası.";
$WEB["tr"][601]["Text"][1] = "Organizasyon ve Güzergah ana sayfası.";

$WEB["tr"][602]["Name"] = "Araç";
$WEB["tr"][602]["Title"] = "Araç";
$WEB["tr"][602]["Root"] = 6;
$WEB["tr"][602]["Node"] = 602;
$WEB["tr"][602]["Order"] = 2;
$WEB["tr"][602]["Type"] = "Form";
$WEB["tr"][602]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][602]["Text"][0] = "Araç ana sayfası.";
$WEB["tr"][602]["Text"][1] = "Araç ana sayfası.";

$WEB["tr"][603]["Name"] = "Yolcu";
$WEB["tr"][603]["Title"] = "Yolcu";
$WEB["tr"][603]["Root"] = 6;
$WEB["tr"][603]["Node"] = 603;
$WEB["tr"][603]["Order"] = 3;
$WEB["tr"][603]["Type"] = "Form";
$WEB["tr"][603]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][603]["Text"][0] = "Yolcu ana sayfası.";
$WEB["tr"][603]["Text"][1] = "Yolcu ana sayfası.";

$WEB["tr"][604]["Name"] = "Organizasyon Tanımları";
$WEB["tr"][604]["Title"] = "Organizasyon Tanımları";
$WEB["tr"][604]["Root"] = 6;
$WEB["tr"][604]["Node"] = 604;
$WEB["tr"][604]["Order"] = 4;
$WEB["tr"][604]["Type"] = "Form";
$WEB["tr"][604]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][604]["Text"][0] = "Organizasyon Tanımları ana sayfası.";
$WEB["tr"][604]["Text"][1] = "Organizasyon Tanımları ana sayfası.";

$WEB["tr"][605]["Name"] = "Araç Tanımları";
$WEB["tr"][605]["Title"] = "Araç Tanımları";
$WEB["tr"][605]["Root"] = 6;
$WEB["tr"][605]["Node"] = 605;
$WEB["tr"][605]["Order"] = 5;
$WEB["tr"][605]["Type"] = "Form";
$WEB["tr"][605]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][605]["Text"][0] = "Araç Tanımları ana sayfası.";
$WEB["tr"][605]["Text"][1] = "Araç Tanımları ana sayfası.";

$WEB["tr"][606]["Name"] = "Araç Tanımları CSV";
$WEB["tr"][606]["Title"] = "Araç Tanımları CSV";
$WEB["tr"][606]["Root"] = 6;
$WEB["tr"][606]["Node"] = 606;
$WEB["tr"][606]["Order"] = 6;
$WEB["tr"][606]["Type"] = "Form";
$WEB["tr"][606]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][606]["Text"][0] = "Araç Tanımları CSV ana sayfası.";
$WEB["tr"][606]["Text"][1] = "Araç Tanımları CSV ana sayfası.";

$WEB["tr"][607]["Name"] = "Şema Org. Araç CSV";
$WEB["tr"][607]["Title"] = "Şema Org. Araç CSV";
$WEB["tr"][607]["Root"] = 6;
$WEB["tr"][607]["Node"] = 607;
$WEB["tr"][607]["Order"] = 7;
$WEB["tr"][607]["Type"] = "Form";
$WEB["tr"][607]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][607]["Text"][0] = "Şema Org. Araç CSV ana sayfası.";
$WEB["tr"][607]["Text"][1] = "Şema Org. Araç CSV ana sayfası.";

$WEB["tr"][701]["Name"] = "Yeni Mesaj";
$WEB["tr"][701]["Title"] = "Yeni Mesaj";
$WEB["tr"][701]["Root"] = 7;
$WEB["tr"][701]["Node"] = 701;
$WEB["tr"][701]["Order"] = 1;
$WEB["tr"][701]["Type"] = "Form";
$WEB["tr"][701]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][701]["Text"][0] = "Yeni Mesaj ana sayfası.";
$WEB["tr"][701]["Text"][1] = "Yeni Mesaj ana sayfası.";

$WEB["tr"][702]["Name"] = "Gelen Mesaj";
$WEB["tr"][702]["Title"] = "Gelen Mesaj";
$WEB["tr"][702]["Root"] = 7;
$WEB["tr"][702]["Node"] = 702;
$WEB["tr"][702]["Order"] = 2;
$WEB["tr"][702]["Type"] = "Form";
$WEB["tr"][702]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][702]["Text"][0] = "Gelen Mesaj ana sayfası.";
$WEB["tr"][702]["Text"][1] = "Gelen Mesaj ana sayfası.";

$WEB["tr"][703]["Name"] = "Giden Mesaj";
$WEB["tr"][703]["Title"] = "Giden Mesaj";
$WEB["tr"][703]["Root"] = 7;
$WEB["tr"][703]["Node"] = 703;
$WEB["tr"][703]["Order"] = 3;
$WEB["tr"][703]["Type"] = "Form";
$WEB["tr"][703]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][703]["Text"][0] = "Giden Mesaj ana sayfası.";
$WEB["tr"][703]["Text"][1] = "Giden Mesaj ana sayfası.";

$WEB["tr"][704]["Name"] = "Silinmiş Mesaj";
$WEB["tr"][704]["Title"] = "Silinmiş Mesaj";
$WEB["tr"][704]["Root"] = 7;
$WEB["tr"][704]["Node"] = 704;
$WEB["tr"][704]["Order"] = 4;
$WEB["tr"][704]["Type"] = "Form";
$WEB["tr"][704]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][704]["Text"][0] = "Silinmiş Mesaj ana sayfası.";
$WEB["tr"][704]["Text"][1] = "Silinmiş Mesaj ana sayfası.";

$WEB["tr"][801]["Name"] = "Kayıtlı Raporlar";
$WEB["tr"][801]["Title"] = "Kayıtlı Raporlar";
$WEB["tr"][801]["Root"] = 8;
$WEB["tr"][801]["Node"] = 801;
$WEB["tr"][801]["Order"] = 1;
$WEB["tr"][801]["Type"] = "Form";
$WEB["tr"][801]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][801]["Text"][0] = "Kayıtlı Raporlar ana sayfası.";
$WEB["tr"][801]["Text"][1] = "Kayıtlı Raporlar ana sayfası.";

$WEB["tr"][802]["Name"] = "Organizasyon ve Güzergah";
$WEB["tr"][802]["Title"] = "Organizasyon ve Güzergah";
$WEB["tr"][802]["Root"] = 8;
$WEB["tr"][802]["Node"] = 802;
$WEB["tr"][802]["Order"] = 2;
$WEB["tr"][802]["Type"] = "Form";
$WEB["tr"][802]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][802]["Text"][0] = "Organizasyon ve Güzergah ana sayfası.";
$WEB["tr"][802]["Text"][1] = "Organizasyon ve Güzergah ana sayfası.";

$WEB["tr"][803]["Name"] = "Araç";
$WEB["tr"][803]["Title"] = "Araç";
$WEB["tr"][803]["Root"] = 8;
$WEB["tr"][803]["Node"] = 803;
$WEB["tr"][803]["Order"] = 3;
$WEB["tr"][803]["Type"] = "Form";
$WEB["tr"][803]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][803]["Text"][0] = "Araç ana sayfası.";
$WEB["tr"][803]["Text"][1] = "Araç ana sayfası.";

$WEB["tr"][804]["Name"] = "Yolcu";
$WEB["tr"][804]["Title"] = "Yolcu";
$WEB["tr"][804]["Root"] = 8;
$WEB["tr"][804]["Node"] = 804;
$WEB["tr"][804]["Order"] = 4;
$WEB["tr"][804]["Type"] = "Form";
$WEB["tr"][804]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][804]["Text"][0] = "Yolcu ana sayfası.";
$WEB["tr"][804]["Text"][1] = "Yolcu ana sayfası.";

$WEB["tr"][805]["Name"] = "Org. Araç Yolcu";
$WEB["tr"][805]["Title"] = "Org. Araç Yolcu";
$WEB["tr"][805]["Root"] = 8;
$WEB["tr"][805]["Node"] = 805;
$WEB["tr"][805]["Order"] = 5;
$WEB["tr"][805]["Type"] = "Form";
$WEB["tr"][805]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][805]["Text"][0] = "Org. Araç Yolcu ana sayfası.";
$WEB["tr"][805]["Text"][1] = "Org. Araç Yolcu ana sayfası.";

$WEB["tr"][806]["Name"] = "Hesap Planları";
$WEB["tr"][806]["Title"] = "Hesap Planları";
$WEB["tr"][806]["Root"] = 8;
$WEB["tr"][806]["Node"] = 806;
$WEB["tr"][806]["Order"] = 6;
$WEB["tr"][806]["Type"] = "Form";
$WEB["tr"][806]["Icon"] = "arac.".rand(1,4).".17x16.gif";
$WEB["tr"][806]["Text"][0] = "Hesap Planları CSV ana sayfası.";
$WEB["tr"][806]["Text"][1] = "Hesap Planları CSV ana sayfası.";
?>