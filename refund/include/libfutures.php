<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $template;
?>
<table style="margin: 0 auto; border: 0px;" cellpadding="0" width="100%">
          <tr>
            <td valign="top">
              <fieldset>
              
          <legend><b><img title="REFUND" src="<?php print $HOSTNAME.$template; ?>polimore.16x16.gif" width="16" height="16" alt="REFUND" style="margin: 0 auto; border: 0px;"/> 
          <span style="color: #F83D12">REFUND</span></b></legend>
          <table style="margin: 0 auto; border: 0px;" width="100%">
            <tr> 
              <td valign="top"> <fieldset>
                <legend><b>1. FATURA</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura 1" />1.1 <b> Fatura Ekle</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura 2" />1.2 <b> Fatura Aktar (Dosyadan)</b><br />
                </fieldset>
                <fieldset>
                <legend><b>2. İCMAL</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal 1" />2.1 <b> Onay Kaldır</b><br />
                </fieldset>
                <fieldset>
                <legend><b>3. SABİT TANIMLAR</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="sabitler 1" />3.1 <b>Seyehat Acentası</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="sabitler 2"/>3.2 <b>Uçuş Şirketi</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="sabitler 3"/>3.3 <b>Acenta Rehberi</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="sabitler 4"/>3.4 <b>Müşteri Oteli</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="sabitler 5"/>3.5 <b>Otel Rehberi</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="sabitler 6"/>3.6 <b>Alışveriş Rehberi</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="sabitler 7"/>3.7 <b>Şube Hesap Planı</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="sabitler 8"/>3.8 <b>Hata Kodu</b><br />
                </fieldset>
                <fieldset>
                <legend><b>4. FATURA LİSTELERİ</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura listeleri 1" />4.1 <b> İşlemdeki Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura listeleri 2"/>4.2 <b> Faturalar (Fatura Tarihine Göre)</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura listeleri 3"/>4.3 <b> Faturalar (Onay Tarihine Göre)</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura listeleri 4"/>4.4 <b> Faturalar (Müşteri Uçuş Tarihine Göre)</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura listeleri 5"/>4.5 <b> Beklemeli Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura listeleri 6"/>4.6 <b> Hatalı Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura listeleri 7"/>4.7 <b> İadeli Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura listeleri 8"/>4.8 <b> Onaylanmış Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura listeleri 9"/>4.9 <b> Arşivlenmiş Faturalar</b><br />
                </fieldset>
				<fieldset>
                <legend><b>8. RAPORLAR </b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura raporlar 1" />8.1 <b> Kayıtlı Sorgular</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="fatura raporlar 2" />8.2 <b> Fatura/İcmal Raporları</b><br />
                </fieldset>
                </td>
              <td valign="top"> 
                <fieldset>
                <legend><b>5. İCMAL LİSTELERİ</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal listeleri 1" />5.1 <b> İşlemdeki Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal listeleri 2" />5.2 <b> Faturalar (Fatura Tarihine Göre)</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal listeleri 3" />5.3 <b> Faturalar (Onay Tarihine Göre)</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal listeleri 4" />5.4 <b> Faturalar (Müşteri Uçuş Tarihine Göre)</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal listeleri 5" />5.5 <b> Beklemeli Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal listeleri 6"/>5.6 <b> Hatalı Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal listeleri 7"/>5.7 <b> İadeli Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal listeleri 8"/>5.8 <b> Onaylanmış Faturalar</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="icmal listeleri 9"/>5.9 <b> Arşivlenmiş Faturalar</b><br />
                </fieldset>
				<fieldset>
                <legend><b>6. MESAJ</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="mesaj 1" />6.1 <b>Yeni Mesaj </b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="mesaj 2" />6.2 <b>Gelen Mesaj </b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="mesaj 3" />6.3 <b>Giden Mesaj </b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="mesaj 4" />6.4 <b>Silinmiş Mesaj </b> 
                </fieldset>
                <fieldset>
                <legend><b>7. YÖNETİCİ</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 1" />7.1 <b> Personel Kabul</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 2" />7.2 <b> Personel İptal</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 3" />7.3 <b> Personel Yetkileri</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 4" />7.3.1 <b>Firma Yöneticisi</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 5" />7.3.2 <b>Firma Personel Yöneticisi</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 6" />7.3.3 <b>Firma Bayi Operatörü</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 7" />7.3.4 <b>Bayi Yöneticisi</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 8"/>7.3.5 <b>Bayi Personel Yöneticisi</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 9" />7.3.6 <b>Bayi Operatörü</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 10" />7.3.7 <b>Operatör</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="yonetici 11" />7.4 <b> Hesap Taşıma İşlemi</b> <br />
                </fieldset>
                </td>
            </tr>
            <tr> 
              <td valign="middle"><fieldset>
                <legend><b>9. ÜYELİK</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="uyelik 1" />9.1 <b>Kayıt Ol</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="uyelik 2" />9.1.1<b> Bireysel Üyelik</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="uyelik 3" />9.1.2<b> Firma Bayisi</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="uyelik 4" />9.1.3<b> Firma Çalışanı</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="uyelik 5" />9.1.4<b> Firma Üyeliği (+ Personel Yönetimi)</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="uyelik 6" />9.2 <b>Şifremi Unuttum</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="uyelik 7" />9.3 <b>Paylaş</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="uyelik 8" />9.4 <b>Üyelik Bilgilerimi Değiştir</b> </fieldset></td>
              <td valign="middle"><fieldset>
                <legend><b>10. GÖRÜNÜM ve EXTRALAR</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="gorunum ve extra 1" />10.1 <b>Görünüm Yönetimi </b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="gorunum ve extra 2" />10.2 <b>Dil Yönetimi </b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="15" height="1" style="margin: 0 auto; border: 0px;" alt="gorunum ve extra 3" />10.2.1 <b><img src="<?php print $HOSTNAME.$template; ?>tr.gif" width="16" height="11" style="margin: 0 auto; border: 0px;" alt="dil turkce 3" /> Türkçe</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="gorunum ve extra 4" />10.3 <b>Barcodlu Evrak Kontrolü</b><br />
                </fieldset>
        <fieldset>
                <legend><b>11. YARDIM</b></legend>
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="yardim 1" />11.1 <b>Bölümler İçi Uyarı Mesajları</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="yardim 2" />11.2 <b>Bölümler İçin Yardım Baloncukları</b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="yardim 3" />11.3 <b>Bölümler İçin Kullanım Klavuzu</b><br />
                </fieldset>
              </td>
            </tr>
            <tr>
                  <td colspan="2" class='copyright'>
                  <fieldset><legend>REFUND (Business)</legend>
                   <a href="<?php echo $HOSTNAME; ?>REFUND%20(Business).pdf" class='table_a_ttext1lb' title='REFUND (Business)'>Enterprise unlimited installation is avaliable for the company (30-500). Send request for on-demand about REFUND (Business) information.</a>
                   </fieldset>
                  </td>
            </tr>
            <tr> 
              <td colspan="2" valign="middle"> <fieldset><legend>
<b>GERİ ÖDEME KONTROL SİSTEMİ (REFUND)</b></legend><br /> 
<b>http://refund.polimore.com</b>
<br /><br />
Polimore Refund (Geri Ödeme Kontrol Sistemi) kdv istisnası ticaretini geliştirici ve özendirici bir sistemdir. Bu sistemde kdv istisnası hizmeti veren firmalar, bu hizmetten yararlanan firma bayileri ve firma personelleri yer alabilmektedirler.
<br /><br />
Kdv istisnası yurtdışı alışverişlerinizde gümrük vergisinden muafiyeti sağlamaktadır. Faturanızın kdv istisnasından yararlanabilmesi için, gümrükten geçiş öncesinde, kdv istisnası hizmeti veren firmalardan hizmet almanız gerekmektedir. Bizim sistemimiz ise bu hizmetlerin takip ve kontrolü için hazırlanmış iş, hizmet ve servis ağıdır. Polimore Refund, bu alanda sadece firmaların ihtiyaçlarına yönelik bir ağ sistemidir. Firmamız bu alanlarda danışmanlık veya doğrudan hizmet vermemektedir.
<br /><br />
<b>Üyelik Çeşitleri:</b><br />
<b>Bireysel Üyelik:</b><br />
&nbsp;&nbsp;&nbsp;<b>1.</b> Tüm üyelik işlemleri için birinci adımdır.<br />
&nbsp;&nbsp;&nbsp;<b>2.</b> Üyelikten sonra vergi istisnası hizmeti için sistemdeki firmalardan hizmet alınabilir.<br />
&nbsp;&nbsp;&nbsp;<b>3.</b> Herhangi firmaya bağlı olarak çalışmak isteyen personeller kendi firmalarına dahil olabilirler.<br />
&nbsp;&nbsp;&nbsp;<b>4.</b> Vergi istisnası hizmeti veren firmalar üyelik sonrasında firma üyeliklerini aktif hale getirebilirler.<br />
<b>Firma Bayisi:</b><br />
&nbsp;&nbsp;&nbsp;<b>1.</b> Bireysel üyelik aşaması tamamlandıktan sonra <code>Refund &rarr; Bilgi Değişikliği</code> bölümünde bulunan firmalardan bir tanesine istek gönderin.<br />
<b>Firma Çalışanı:</b><br />
&nbsp;&nbsp;&nbsp;<b>1.</b> Bireysel üyelik aşaması tamamlandıktan sonra <code>Refund &rarr; Bilgi Değişikliği</code> bölümünde kendi firmanıza istek gönderin.<br />
<b>Firma Üyeliği:</b><br />
&nbsp;&nbsp;&nbsp;<b>1.</b> Bireysel üyelik aşaması tamamlandıktan sonra <code>Refund &rarr; Destek Merkezi</code> bölümünden bizimle iletişime geçin.<br />
&nbsp;&nbsp;&nbsp;<b>2.</b> Firma üyeliğine sahip olanlar kendi firmasını ve personellerini <code>Refund &rarr; Yönetici</code> bölümünden yönetebilir.<br />
              <br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="bilgi 1" /><b><span style="color: #F83D12">Bilgi:</span> 
                <span style="color: #000000"> &nbsp;&nbsp;i&nbsp; n f &nbsp;o &nbsp;<code> @&nbsp;<img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="1" height="1" style="margin: 0 auto; border: 0px;" alt="bilgi 2" /></code> p&nbsp; o &nbsp;l i m &nbsp;o r<img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="1" height="1" style="margin: 0 auto; border: 0px;" alt="bilgi 2.1" /> e &nbsp;<code>. </code> c&nbsp; o m </span></b><br />
                <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="10" height="1" style="margin: 0 auto; border: 0px;" alt="destek 1" /><b><span style="color: #F83D12">Destek:</span> 
                <span style="color: #000000"> &nbsp;&nbsp;s &nbsp;u p&nbsp; p o&nbsp; r <img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="1" height="1" style="margin: 0 auto; border: 0px;" alt="destek 1" /> t <code>&nbsp;@<img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="1" height="1" style="margin: 0 auto; border: 0px;" alt="destek 2" /> </code> &nbsp;p o l&nbsp; i m o&nbsp; r<img src="<?php print $HOSTNAME.$template; ?>blank.gif" width="1" height="1" style="margin: 0 auto; border: 0px;" alt="destek 2.1" /> e &nbsp;<code> . </code> c&nbsp; o &nbsp;m </span>
                </b> </fieldset></td>
            </tr>
          </table>
         </fieldset></td>
        </tr>
        </table>