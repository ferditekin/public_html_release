<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

	global $template;
?>
<table align="center" cellpadding="0" width="100%">
          <tr>
            <td valign="top">
              <fieldset>
              
          <legend><strong><img title="TAŞIMACILIK SİSTEMİ" src="<?php print $template; ?>polimore.16x16.gif" width="16" height="16" alt="TAŞIMACILIK SİSTEMİ" align="absmiddle"/> 
          <font color="#F83D12" size="2">TAŞIMACILIK SİSTEMİ</font></strong></legend>
          <table border="0" align="center" width="100%">
            <tr> 
              <td valign="top"> <fieldset>
                <legend><strong>1. KAYIT EKLE</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.1 <strong> Organizasyon/Güzergah</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.1.1<strong> Organizasyon/Güzergah Kaydı Ekleme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.1.2<strong> Organizasyon/Güzergah Kaydı Silme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.1.3<strong> Organizasyon/Güzergah Kaydı Belgelendirme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />1.1.3.1<strong> Organizasyon Gelirleri</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.1.3.1.1<strong> Tahsil Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.1.3.1.2<strong> Mahsup Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.1.3.1.3<strong> Fatura Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />1.1.3.2<strong> Organizasyon Giderleri</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.1.3.2.1<strong> Tediye Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.1.3.2.2<strong> Mahsup Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.1.4<strong> Organizasyon/Güzergah Kaydı Taşıma</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.1.5<strong> Organizasyon/Güzergah Kaydı Kopyalama</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.1.6<strong> Organizasyon/Güzergah Kaydı Düzenleme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.2 <strong> Araç</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.2.1<strong> Araç Kaydı Ekleme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.2.2<strong> Araç Kaydı Silme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.2.3<strong> Araç Kaydı Belgelendirme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />1.2.3.1<strong> Araç Gelirleri</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.2.3.1.1<strong> Tahsil Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.2.3.1.2<strong> Mahsup Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.2.3.1.3<strong> Fatura Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />1.2.3.2<strong> Araç Giderleri</strong><br>
				<img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.2.3.2.1<strong> Tediye Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.2.3.2.2<strong> Mahsup Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.2.4<strong> Araç Kaydı Taşıma</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.2.5<strong> Araç Kaydı Kopyalama</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.2.6<strong> Araç Haraket Fişi</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.2.7<strong> Araç Kaydı Düzenleme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.3 <strong> Yolcu</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.3.1<strong> Yolcu Kaydı Ekleme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.3.2<strong> Yolcu Kaydı Silme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.3.3<strong> Yolcu Kaydı Belgelendirme</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />1.3.3.1<strong> Yolcu Gelirleri</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.3.3.1.1<strong> Tahsil Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.3.3.1.2<strong> Mahsup Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="25" height="1" />1.3.3.1.3<strong> Fatura Fişi + (Benzersiz Kontrol Barcodlu)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.3.4<strong> Yolcu Kaydı Taşıma</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.3.5<strong> Yolcu Kaydı Kopyalama</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />1.3.6<strong> Yolcu Kaydı Düzenleme</strong><br>
                </fieldset>
                <fieldset>
                <legend><strong>2. KAYIT TAŞI</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />2.1 <strong> Organizasyon/Güzergah</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />2.1.1 <strong> Organizasyon/Güzergah Kaydını Farklı Şema veya Bölümlere Taşıma</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />2.2 <strong> Araç</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />2.2.1 <strong> Araç Kaydını Farklı Şema veya Bölümlere Taşıma</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />2.3 <strong> Yolcu</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />2.3.1 <strong> Yolcu Kaydını Farklı Şema veya Bölümlere Taşıma</strong><br />
                </fieldset>
                <fieldset>
                <legend><strong>3. SABİT TANIMLAR (FİRMA ÜYELİĞİ)</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />3.1 <strong>Araç</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />3.2 <strong>Organizasyon</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />3.3 <strong>Muhasebe Hesap Planı</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />3.3.1 <strong>Hesap Planı Oluşturma</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />3.3.2 <strong>Birden Fazla Hesap Planı Oluşturma</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />3.3.2.1 <strong>Merkez Hesap Planı</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />3.3.2.2 <strong>Şube Hesap Planı</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />3.3.2.3 <strong>Kurum Hesap Planı</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />3.3.2.4 <strong>Taşeron Hesap Planı</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />3.3.3 <strong>Hesap Planları Arası Konsolide Raporlar</strong><br />
                </fieldset>
                <fieldset>
                <legend><strong>4. LİSTELER (FİRMA ÜYELİĞİ)</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />4.1 <strong> Araç</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.1.1 <strong>Sabit Araç Listesi</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.1.2 <strong>Sabit Araç Kaydı Güncelleme</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.1.3 <strong>Sabit Araç Kaydı Silme</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />4.2 <strong> Organizasyon</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.2.1 <strong>Sabit Organizasyon Listesi</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.2.2 <strong>Sabit Organizasyon Kaydı Güncelleme</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.2.3 <strong>Sabit Organizasyon Kaydı Silme</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />4.3 <strong> Güzergah</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.3.1 <strong>Sabit Güzergah Listesi</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />4.4 <strong> Yolcu Nakit Akışları</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.4.1 <strong>Ödenen Taksitler Listesi</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.4.2 <strong>Ödenmeyen Taksitler Listesi</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />4.4.3 <strong>Yolcu Bakiye Extresi</strong><br />
                </fieldset>
                </td>
              <td valign="top"> 
                <fieldset>
                <legend><strong>5. YÖNETİCİ (FİRMA ÜYELİĞİ)</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />5.1 <strong> Personel Yetkileri</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />5.1.1 <strong>Bireysel Güzergah Araç Yolcu</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />5.1.2 <strong>Tüm Güzergahlar</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />5.1.3 <strong>Tüm Araçlar</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />5.1.4 <strong>Tüm Yolcular</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />5.1.5 <strong>Tüm Güzergah Araç Yolcu</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />5.1.6 <strong>Tüm Güzergah Araç Yolcu Personel</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />5.1.7 <strong>Tüm Bireysel Güzergah Araç Yönetim</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />5.2 <strong> Personel Kabul</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />5.3 <strong> Personel İptal</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />5.4 <strong> Şema Taşıma İşlemi</strong> <br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />5.5 <strong> Toplu Araç Gelir/Giderleri Ekleme</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />5.6 <strong> Yolcu Kar Zarar Similasyonu</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />5.7 <strong> Toplu Araç Yevmiyeleri Düzenleme</strong><br />
                </fieldset>
				<fieldset>
                <legend><strong>6. İÇERİ AKTAR </strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />6.1 <strong> Organizasyon/Güzergah (EXCEL)</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />6.2 <strong> Araç (EXCEL)</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />6.3 <strong> Yolcu (EXCEL)</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />6.4 <strong> Organizasyon Tanımları (EXCEL)</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />6.5 <strong> Araç Tanımları (EXCEL)</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />6.6 <strong> Araç Tanımları (CSV)</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />6.7 <strong> Şema, Organizasyon ve Araç (CSV)</strong><br />
				</fieldset>
				<fieldset>
                <legend><strong>7. MESAJ (FİRMA ÜYELİĞİ)</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />7.1 <strong>Yeni Mesaj </strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />7.1.1 <strong>Firma İçi Mesajlaşma </strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />7.1.2 <strong>Firma İçi Toplu Mesaj Gönderme</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />7.2 <strong>Gelen Mesaj </strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />7.3 <strong>Giden Mesaj </strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />7.4 <strong>Silinmiş Mesaj </strong> 
                </fieldset>
				<fieldset>
                <legend><strong>8. RAPORLAR (FİRMA ÜYELİĞİ)</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />8.1 <strong> Kayıtlı Raporlar</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />8.2 <strong> Organizasyon/Güzergah</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.2.1<strong> Organizasyon/Güzergah Raporu Kaydet</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.2.2<strong> Organizasyon/Güzergah Raporu Listele</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.2.3<strong> Organizasyon/Güzergah Raporu EXCEL Çıktısı</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />8.3 <strong> Araç</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.3.1<strong> Araç Raporu Kaydet</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.3.2<strong> Araç Raporu Listele</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.3.3<strong> Araç Raporu EXCEL Çıktısı</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />8.4 <strong> Yolcu</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.4.1<strong> Yolcu Raporu Kaydet</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.4.2<strong> Yolcu Raporu Listele</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.4.3<strong> Yolcu Raporu EXCEL Çıktısı</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />8.5 <strong> Organizasyon/Güzergah, Araç ve Yolcu</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.5.1<strong> Org., Araç ve Yolcu Raporu Kaydet</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.5.2<strong> Org., Araç ve Yolcu Raporu Listele</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.5.3<strong> Org., Araç ve Yolcu Raporu EXCEL Çıktısı</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />8.6 <strong> Hesap Planları</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.6.1<strong> Şemaya Göre</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.1.1<strong> Organizasyon/Güzergah (Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.1.2<strong> Araç (Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.1.3<strong> Yolcu (Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.1.4<strong> Organizasyon/Güzergah (Araç Yolcu Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.6.2<strong> Hesap Planına Göre</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.2.1<strong> Organizasyon/Güzergah (Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.2.2<strong> Araç (Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.2.3<strong> Yolcu (Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.2.4<strong> Organizasyon/Güzergah (Araç Yolcu Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />8.6.3<strong> Şemaya ve Hesap Planına Göre</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.3.1<strong> Organizasyon/Güzergah (Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.3.2<strong> Araç (Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.3.3<strong> Yolcu (Geçici ve Detaylı Mizan)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />8.6.3.4<strong> Organizasyon/Güzergah (Araç Yolcu Geçici ve Detaylı Mizan)</strong><br>
                </fieldset>
				<fieldset>
                <legend><strong>9. ORGANİZASYON ŞEMASI</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />9.1 <strong>Şema Oluştur </strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />9.2 <strong>Şema Sil </strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />9.3 <strong>Şema Alt Bölümü Ekle</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />9.4 <strong>Şema Alt Bölümü Sil</strong> <br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />9.5 <strong>Şema Alt Bölümü Düzenle</strong> <br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />9.6 <strong>Şema Yapısı Görüntüle</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />9.7 <strong>Şema Bileşenlerini Görüntüle</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />9.7.1 <strong>Organizasyon/Güzergah</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />9.7.2 <strong>Araç</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />9.7.3 <strong>Yolcu</strong><br />
                </fieldset>
                </td>
            </tr>
            <tr> 
              <td valign="middle"><fieldset>
                <legend><strong>10. ÜYELİK</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.1 <strong>Kayıt Ol</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />10.1.1<strong> Bireysel Üyelik</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />10.1.2<strong> Firma Çalışanı</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />10.1.2.1<strong> Üye Olduktan Sonra Firmanızla İletişime Geçiniz</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />10.1.3<strong> Firma Üyeliği (+ Personel Yönetimi)</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />10.1.3.1<strong> Üye Olduktan Sonra Bizimle İletişime Geçiniz</strong><br>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.2 <strong>Şifremi Unuttum</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.3 <strong>Paylaş</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.4 <strong>Üyelik Bilgilerimi Değiştir</strong> </fieldset></td>
              <td valign="middle"><fieldset>
                <legend><strong>11. GÖRÜNÜM ve EXTRALAR</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />11.1 <strong>Görünüm Yönetimi </strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />11.2 <strong>Dil Yönetimi </strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />11.2.1 <strong><img src="<?php print $template; ?>tr.gif" width="16" height="11" align="absmiddle" /> Türkçe</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />11.3 <strong>Barcod </strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />11.3.1 <strong>Organizasyon/Güzergah Barcod Kontrolü</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />11.3.2 <strong>Araç Barcod Kontrolü</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="20" height="1" />11.3.2.1 <strong>Benzinlik İstasyonu Evrak Kontrolü</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="15" height="1" />11.3.3 <strong>Yolcu Barcod Kontrolü</strong><br />
                </strong> </fieldset>
              </td>
            </tr>
			<tr>
              <td valign="middle"><fieldset>
                <legend><strong>12. YARDIM</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />12.1 <strong>Bölümler İçi Uyarı Mesajları</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />12.2 <strong>Bölümler İçin Yardım Baloncukları</strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />12.3 <strong>Bölümler İçin Kullanım Klavuzu</strong><br />
                </fieldset></td>
              <td valign="middle"> 
              </td>
            </tr>
            <tr> 
              <td colspan="2" valign="middle"> <fieldset>
<strong>TAŞIMACILIK SİSTEMİ (TRANSPORT)</strong><br/> 
<strong>http://transport.polimore.com</strong>
<br/><br/>
Günümüz koşullarında, mevcut internet olanaklarından yararlanarak hem ulaşım hizmeti almak isteyenleri hemde ulaşım hizmeti verenleri aynı ortamda buluşturuyoruz. Bu sayede uzun dönemli veya kısa dönemli taşımacılıkta hızlı ve etkin hizmet ortamı yaratmış olacağız. Boşa geçen araştırma zamanınızı burada değerledirerek taşımacılık hizmeti teklifi alabilecek veya verilen tekliflere cevap verebileceksiniz.
<br/><br/>
<strong>Taşımacılık Sistemi İki Ana Bölümden Oluşmaktadır:</strong><br/>
<strong>Birincisi:</strong> Ulaşım hizmeti almak isteyenler kişisel olarak organizasyonlarını belirleyip teklif alabilirler.<br/>
<strong>İkincisi:</strong> Toplu taşımacılık hizmeti veren kuruluşlar burada bulunan teklifleri değerlendirip cevaplayabilir yada servis verdiği organizasyonların kayıtlarını tutabilir, takip ve kontrol edebilir.
<br/><br/>
<strong>Üyelik Çeşitleri:</strong><br/>
<strong>Bireysel Üyelik:</strong><br/>
&nbsp;&nbsp;&nbsp;<strong>1.</strong> Tüm üyelik işlemleri için birinci adımdır.<br/>
&nbsp;&nbsp;&nbsp;<strong>2.</strong> Üyelikten sonra taşımacılık hizmeti için sistemdeki firmalardan teklif alabilir.<br/>
&nbsp;&nbsp;&nbsp;<strong>3.</strong> Taşımacılık firması sahibi olanlar üyelik sonrasında firma üyeliklerini aktif hale getirebilirler.<br/>
&nbsp;&nbsp;&nbsp;<strong>4.</strong> Herhangi firmaya bağlı olarak çalışmak isteyen personeller firmaya dahil olabilirler.<br/>
<strong>Firma Çalışanı:</strong><br/>
&nbsp;&nbsp;&nbsp;<strong>1.</strong> Bireysel üyelik aşaması tamamlandıktan sonra firmanızla irtibata geçiniz.<br/>
<strong>Firma Üyeliği:</strong><br/>
&nbsp;&nbsp;&nbsp;<strong>1.</strong> Bireysel üyelik aşaması tamamlandıktan sonra firma üyeliği için bizimle irtibata geçiniz.<br/>
&nbsp;&nbsp;&nbsp;<strong>2.</strong> Firma üyeliğine sahip olanlar kendi firmasını ve personellerini buradan yönetebilir.<br/>
              
              <br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" /><strong><font color="#F83D12">Bilgi:</font> 
                <font color="#000000"> &nbsp;&nbsp;i&nbsp; n <img src="<?php print $template; ?>blank.gif" width="1" height="1" />f &nbsp;o &nbsp;<code> <img src="<?php print $template; ?>blank.gif" width="1" height="1" />@&nbsp;</code> p&nbsp; o &nbsp; l i m &nbsp;o <img src="<?php print $template; ?>blank.gif" width="1" height="1" />r e &nbsp;<code>. </code> c &nbsp; o m </font></strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" /><strong><font color="#F83D12">Destek:</font> 
                <font color="#000000"> &nbsp;&nbsp;s &nbsp;u p&nbsp; p<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> o&nbsp; r<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> t <code>&nbsp;<img src="<?php print $template; ?>blank.gif" width="1" height="1" />@ </code> &nbsp;p o l &nbsp; i m o&nbsp; r e &nbsp;<code> &nbsp;. </code> c&nbsp; o &nbsp;m </font>
                </strong> </fieldset></td>
            </tr>
          </table>
              </fieldset></td>
          <tr>
        </table>