<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

$WEB["tr"][0]["Name"] = "Refund";
$WEB["tr"][0]["Title"] = "Refund";
$WEB["tr"][0]["Root"] = 0;
$WEB["tr"][0]["Node"] = 0;
$WEB["tr"][0]["Type"] = "Page";
$WEB["tr"][0]["Order"] = 1;
$WEB["tr"][0]["Icon"] = "";
$WEB["tr"][0]["Text"][0] = "Refund ana sayfası.";
$WEB["tr"][0]["Text"][1] = "Refund ana sayfası.";

$WEB["tr"][1]["Name"] = "Fatura";
$WEB["tr"][1]["Title"] = "Fatura";
$WEB["tr"][1]["Root"] = 0;
$WEB["tr"][1]["Node"] = 1;
$WEB["tr"][1]["Order"] = 1;
$WEB["tr"][1]["Type"] = "Page";
$WEB["tr"][1]["Icon"] = "menu.2.gif";
$WEB["tr"][1]["Text"][0] = "Fatura ana sayfası.";
$WEB["tr"][1]["Text"][1] = "Fatura ana sayfası.";

$WEB["tr"][2]["Name"] = "İcmal";
$WEB["tr"][2]["Title"] = "İcmal";
$WEB["tr"][2]["Root"] = 0;
$WEB["tr"][2]["Node"] = 2;
$WEB["tr"][2]["Order"] = 2;
$WEB["tr"][2]["Type"] = "Page";
$WEB["tr"][2]["Icon"] = "menu.2.gif";
$WEB["tr"][2]["Text"][0] = "İcmal ana sayfası.";
$WEB["tr"][2]["Text"][1] = "İcmal ana sayfası.";

$WEB["tr"][3]["Name"] = "Tanımlar";
$WEB["tr"][3]["Title"] = "Tanımlar";
$WEB["tr"][3]["Root"] = 0;
$WEB["tr"][3]["Node"] = 3;
$WEB["tr"][3]["Order"] = 3;
$WEB["tr"][3]["Type"] = "Page";
$WEB["tr"][3]["Icon"] = "menu.2.gif";
$WEB["tr"][3]["Text"][0] = "Tanımlar ana sayfası.";
$WEB["tr"][3]["Text"][1] = "Tanımlar ana sayfası.";

$WEB["tr"][4]["Name"] = "Fatura Listeleri";
$WEB["tr"][4]["Title"] = "Fatura Listeleri";
$WEB["tr"][4]["Root"] = 0;
$WEB["tr"][4]["Node"] = 4;
$WEB["tr"][4]["Order"] = 4;
$WEB["tr"][4]["Type"] = "Page";
$WEB["tr"][4]["Icon"] = "menu.2.gif";
$WEB["tr"][4]["Text"][0] = "Fatura Listeler ana sayfası.";
$WEB["tr"][4]["Text"][1] = "Fatura Listeler ana sayfası.";

$WEB["tr"][5]["Name"] = "İcmal Listeleri";
$WEB["tr"][5]["Title"] = "İcmal Listeleri";
$WEB["tr"][5]["Root"] = 0;
$WEB["tr"][5]["Node"] = 5;
$WEB["tr"][5]["Order"] = 5;
$WEB["tr"][5]["Type"] = "Page";
$WEB["tr"][5]["Icon"] = "menu.2.gif";
$WEB["tr"][5]["Text"][0] = "İcmal Listeleri ana sayfası.";
$WEB["tr"][5]["Text"][1] = "İcmal Listeleri ana sayfası.";

$WEB["tr"][6]["Name"] = "Mesajlar";
$WEB["tr"][6]["Title"] = "Mesajlar";
$WEB["tr"][6]["Root"] = 0;
$WEB["tr"][6]["Node"] = 6;
$WEB["tr"][6]["Order"] = 6;
$WEB["tr"][6]["Type"] = "Page";
$WEB["tr"][6]["Icon"] = "menu.2.gif";
$WEB["tr"][6]["Text"][0] = "Mesajlar ana sayfası.";
$WEB["tr"][6]["Text"][1] = "Mesajlar ana sayfası.";

$WEB["tr"][7]["Name"] = "Yönetici";
$WEB["tr"][7]["Title"] = "Yönetici";
$WEB["tr"][7]["Root"] = 0;
$WEB["tr"][7]["Node"] = 7;
$WEB["tr"][7]["Order"] = 7;
$WEB["tr"][7]["Type"] = "Page";
$WEB["tr"][7]["Icon"] = "menu.2.gif";
$WEB["tr"][7]["Text"][0] = "Yönetici ana sayfası.";
$WEB["tr"][7]["Text"][1] = "Yönetici ana sayfasi.";

$WEB["tr"][8]["Name"] = "Raporlar";
$WEB["tr"][8]["Title"] = "Raporlar";
$WEB["tr"][8]["Root"] = 0;
$WEB["tr"][8]["Node"] = 8;
$WEB["tr"][8]["Order"] = 8;
$WEB["tr"][8]["Type"] = "Page";
$WEB["tr"][8]["Icon"] = "menu.2.gif";
$WEB["tr"][8]["Text"][0] = "Raporlar ana sayfası.";
$WEB["tr"][8]["Text"][1] = "Raporlar ana sayfası.";

$WEB["tr"][101]["Name"] = "Fatura Ekle";
$WEB["tr"][101]["Title"] = "Fatura Ekle";
$WEB["tr"][101]["Root"] = 1;
$WEB["tr"][101]["Node"] = 101;
$WEB["tr"][101]["Order"] = 1;
$WEB["tr"][101]["Type"] = "Form";
$WEB["tr"][101]["Icon"] = "menu.4.gif";
$WEB["tr"][101]["Text"][0] = "Fatura Ekle ana sayfası.";
$WEB["tr"][101]["Text"][1] = "Fatura Ekle ana sayfası.";

$WEB["tr"][102]["Name"] = "Fatura Aktar (Magaza)";
$WEB["tr"][102]["Title"] = "Fatura Aktar (Magaza)";
$WEB["tr"][102]["Root"] = 1;
$WEB["tr"][102]["Node"] = 102;
$WEB["tr"][102]["Order"] = 2;
$WEB["tr"][102]["Type"] = "Form";
$WEB["tr"][102]["Icon"] = "menu.4.gif";
$WEB["tr"][102]["Text"][0] = "Fatura Aktar ana sayfası.";
$WEB["tr"][102]["Text"][1] = "Fatura Aktar ana sayfası.";

$WEB["tr"][103]["Name"] = "Fatura Aktar (Danışman)";
$WEB["tr"][103]["Title"] = "Fatura Aktar (Danışman)";
$WEB["tr"][103]["Root"] = 1;
$WEB["tr"][103]["Node"] = 103;
$WEB["tr"][103]["Order"] = 3;
$WEB["tr"][103]["Type"] = "Form";
$WEB["tr"][103]["Icon"] = "menu.4.gif";
$WEB["tr"][103]["Text"][0] = "Fatura Aktar ana sayfası.";
$WEB["tr"][103]["Text"][1] = "Fatura Aktar ana sayfası.";

$WEB["tr"][201]["Name"] = "Onay Kaldır";
$WEB["tr"][201]["Title"] = "Onay Kaldır";
$WEB["tr"][201]["Root"] = 2;
$WEB["tr"][201]["Node"] = 201;
$WEB["tr"][201]["Order"] = 1;
$WEB["tr"][201]["Type"] = "Form";
$WEB["tr"][201]["Icon"] = "menu.4.gif";
$WEB["tr"][201]["Text"][0] = "Onay Kaldır ana sayfası.";
$WEB["tr"][201]["Text"][1] = "Onay Kaldır ana sayfası.";

$WEB["tr"][301]["Name"] = "Seyehat Acentası";
$WEB["tr"][301]["Title"] = "Seyehat Acentası";
$WEB["tr"][301]["Root"] = 3;
$WEB["tr"][301]["Node"] = 301;
$WEB["tr"][301]["Order"] = 1;
$WEB["tr"][301]["Type"] = "Form";
$WEB["tr"][301]["Icon"] = "menu.4.gif";
$WEB["tr"][301]["Text"][0] = "Seyehat Acentası ana sayfası.";
$WEB["tr"][301]["Text"][1] = "Seyehat Acentası ana sayfası.";

$WEB["tr"][302]["Name"] = "Uçuş Şirketi";
$WEB["tr"][302]["Title"] = "Uçuş Şirketi";
$WEB["tr"][302]["Root"] = 3;
$WEB["tr"][302]["Node"] = 302;
$WEB["tr"][302]["Order"] = 2;
$WEB["tr"][302]["Type"] = "Form";
$WEB["tr"][302]["Icon"] = "menu.4.gif";
$WEB["tr"][302]["Text"][0] = "Uçuş Şirketi ana sayfası.";
$WEB["tr"][302]["Text"][1] = "Uçuş Şirketi ana sayfası.";

$WEB["tr"][303]["Name"] = "Acenta Rehberi";
$WEB["tr"][303]["Title"] = "Acenta Rehberi";
$WEB["tr"][303]["Root"] = 3;
$WEB["tr"][303]["Node"] = 303;
$WEB["tr"][303]["Order"] = 3;
$WEB["tr"][303]["Type"] = "Form";
$WEB["tr"][303]["Icon"] = "menu.4.gif";
$WEB["tr"][303]["Text"][0] = "Acenta Rehberi ana sayfası.";
$WEB["tr"][303]["Text"][1] = "Acenta Rehberi ana sayfası.";

$WEB["tr"][304]["Name"] = "Müşteri Oteli";
$WEB["tr"][304]["Title"] = "Müşteri Oteli";
$WEB["tr"][304]["Root"] = 3;
$WEB["tr"][304]["Node"] = 304;
$WEB["tr"][304]["Order"] = 4;
$WEB["tr"][304]["Type"] = "Form";
$WEB["tr"][304]["Icon"] = "menu.4.gif";
$WEB["tr"][304]["Text"][0] = "Müşteri Oteli ana sayfası.";
$WEB["tr"][304]["Text"][1] = "Müşteri Oteli ana sayfası.";

$WEB["tr"][305]["Name"] = "Otel Rehberi";
$WEB["tr"][305]["Title"] = "Otel Rehberi";
$WEB["tr"][305]["Root"] = 3;
$WEB["tr"][305]["Node"] = 305;
$WEB["tr"][305]["Order"] = 5;
$WEB["tr"][305]["Type"] = "Form";
$WEB["tr"][305]["Icon"] = "menu.4.gif";
$WEB["tr"][305]["Text"][0] = "Otel Rehberi ana sayfası.";
$WEB["tr"][305]["Text"][1] = "Otel Rehberi ana sayfası.";

$WEB["tr"][306]["Name"] = "Alışveriş Rehberi";
$WEB["tr"][306]["Title"] = "Alışveriş Rehberi";
$WEB["tr"][306]["Root"] = 3;
$WEB["tr"][306]["Node"] = 306;
$WEB["tr"][306]["Order"] = 6;
$WEB["tr"][306]["Type"] = "Form";
$WEB["tr"][306]["Icon"] = "menu.4.gif";
$WEB["tr"][306]["Text"][0] = "Alışveriş Rehberi ana sayfası.";
$WEB["tr"][306]["Text"][1] = "Alışveriş Rehberi ana sayfası.";

$WEB["tr"][307]["Name"] = "Hata Kodu";
$WEB["tr"][307]["Title"] = "Hata Kodu";
$WEB["tr"][307]["Root"] = 3;
$WEB["tr"][307]["Node"] = 307;
$WEB["tr"][307]["Order"] = 7;
$WEB["tr"][307]["Type"] = "Form";
$WEB["tr"][307]["Icon"] = "menu.4.gif";
$WEB["tr"][307]["Text"][0] = "Hata Kodu ana sayfası.";
$WEB["tr"][307]["Text"][1] = "Hata Kodu ana sayfası.";

$WEB["tr"][701]["Name"] = "Personel Kabul";
$WEB["tr"][701]["Title"] = "Personel Kabul";
$WEB["tr"][701]["Root"] = 7;
$WEB["tr"][701]["Node"] = 701;
$WEB["tr"][701]["Order"] = 1;
$WEB["tr"][701]["Type"] = "Form";
$WEB["tr"][701]["Icon"] = "menu.4.gif";
$WEB["tr"][701]["Text"][0] = "Personel Kabul ana sayfası.";
$WEB["tr"][701]["Text"][1] = "Personel Kabul ana sayfası.";

$WEB["tr"][702]["Name"] = "Personel İptal";
$WEB["tr"][702]["Title"] = "Personel İptal";
$WEB["tr"][702]["Root"] = 7;
$WEB["tr"][702]["Node"] = 702;
$WEB["tr"][702]["Order"] = 2;
$WEB["tr"][702]["Type"] = "Form";
$WEB["tr"][702]["Icon"] = "menu.4.gif";
$WEB["tr"][702]["Text"][0] = "Personel İptal ana sayfası.";
$WEB["tr"][702]["Text"][1] = "Personel İptal ana sayfası.";

$WEB["tr"][703]["Name"] = "Personel Yetkileri";
$WEB["tr"][703]["Title"] = "Personel Yetkileri";
$WEB["tr"][703]["Root"] = 7;
$WEB["tr"][703]["Node"] = 703;
$WEB["tr"][703]["Order"] = 3;
$WEB["tr"][703]["Type"] = "Form";
$WEB["tr"][703]["Icon"] = "menu.4.gif";
$WEB["tr"][703]["Text"][0] = "Personel Yetkileri ana sayfası.";
$WEB["tr"][703]["Text"][1] = "Personel Yetkileri ana sayfası.";

$WEB["tr"][704]["Name"] = "Hesap Taşıma İşlemi";
$WEB["tr"][704]["Title"] = "Hesap Taşıma İşlemi";
$WEB["tr"][704]["Root"] = 7;
$WEB["tr"][704]["Node"] = 704;
$WEB["tr"][704]["Order"] = 4;
$WEB["tr"][704]["Type"] = "Form";
$WEB["tr"][704]["Icon"] = "menu.4.gif";
$WEB["tr"][704]["Text"][0] = "Hesap Taşıma İşlemi ana sayfası.";
$WEB["tr"][704]["Text"][1] = "Hesap Taşıma İşlemi ana sayfası.";

$WEB["tr"][601]["Name"] = "Yeni Mesaj";
$WEB["tr"][601]["Title"] = "Yeni Mesaj";
$WEB["tr"][601]["Root"] = 6;
$WEB["tr"][601]["Node"] = 601;
$WEB["tr"][601]["Order"] = 1;
$WEB["tr"][601]["Type"] = "Form";
$WEB["tr"][601]["Icon"] = "menu.4.gif";
$WEB["tr"][601]["Text"][0] = "Yeni Mesaj ana sayfası.";
$WEB["tr"][601]["Text"][1] = "Yeni Mesaj ana sayfası.";

$WEB["tr"][602]["Name"] = "Gelen Mesaj";
$WEB["tr"][602]["Title"] = "Gelen Mesaj";
$WEB["tr"][602]["Root"] = 6;
$WEB["tr"][602]["Node"] = 602;
$WEB["tr"][602]["Order"] = 2;
$WEB["tr"][602]["Type"] = "Form";
$WEB["tr"][602]["Icon"] = "menu.4.gif";
$WEB["tr"][602]["Text"][0] = "Gelen Mesaj ana sayfası.";
$WEB["tr"][602]["Text"][1] = "Gelen Mesaj ana sayfası.";

$WEB["tr"][603]["Name"] = "Giden Mesaj";
$WEB["tr"][603]["Title"] = "Giden Mesaj";
$WEB["tr"][603]["Root"] = 6;
$WEB["tr"][603]["Node"] = 603;
$WEB["tr"][603]["Order"] = 3;
$WEB["tr"][603]["Type"] = "Form";
$WEB["tr"][603]["Icon"] = "menu.4.gif";
$WEB["tr"][603]["Text"][0] = "Giden Mesaj ana sayfası.";
$WEB["tr"][603]["Text"][1] = "Giden Mesaj ana sayfası.";

$WEB["tr"][604]["Name"] = "Silinmiş Mesaj";
$WEB["tr"][604]["Title"] = "Silinmiş Mesaj";
$WEB["tr"][604]["Root"] = 6;
$WEB["tr"][604]["Node"] = 604;
$WEB["tr"][604]["Order"] = 4;
$WEB["tr"][604]["Type"] = "Form";
$WEB["tr"][604]["Icon"] = "menu.4.gif";
$WEB["tr"][604]["Text"][0] = "Silinmiş Mesaj ana sayfası.";
$WEB["tr"][604]["Text"][1] = "Silinmiş Mesaj ana sayfası.";

$WEB["tr"][801]["Name"] = "Kayıtlı Sorgular";
$WEB["tr"][801]["Title"] = "Kayıtlı Sorgular";
$WEB["tr"][801]["Root"] = 8;
$WEB["tr"][801]["Node"] = 801;
$WEB["tr"][801]["Order"] = 1;
$WEB["tr"][801]["Type"] = "Form";
$WEB["tr"][801]["Icon"] = "menu.4.gif";
$WEB["tr"][801]["Text"][0] = "Kayıtlı Sorgular ana sayfası.";
$WEB["tr"][801]["Text"][1] = "Kayıtlı Sorgular ana sayfası.";

$WEB["tr"][802]["Name"] = "Faturalar";
$WEB["tr"][802]["Title"] = "Faturalar";
$WEB["tr"][802]["Root"] = 8;
$WEB["tr"][802]["Node"] = 802;
$WEB["tr"][802]["Order"] = 2;
$WEB["tr"][802]["Type"] = "Form";
$WEB["tr"][802]["Icon"] = "menu.4.gif";
$WEB["tr"][802]["Text"][0] = "Faturalar ana sayfası.";
$WEB["tr"][802]["Text"][1] = "Faturalar ana sayfası.";

$WEB["tr"][803]["Name"] = "Fatura Durum Özeti";
$WEB["tr"][803]["Title"] = "Faturalar";
$WEB["tr"][803]["Root"] = 8;
$WEB["tr"][803]["Node"] = 803;
$WEB["tr"][803]["Order"] = 3;
$WEB["tr"][803]["Type"] = "Form";
$WEB["tr"][803]["Icon"] = "menu.4.gif";
$WEB["tr"][803]["Text"][0] = "Fatura Durum Özeti ana sayfası.";
$WEB["tr"][803]["Text"][1] = "Fatura Durum Özeti ana sayfası.";
?>