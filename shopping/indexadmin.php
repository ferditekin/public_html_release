<?php
ini_set('default_charset','utf-8');
require_once("header.php");

if(isset($_GET['LOGOUT']))
{
	$_SESSION['Username'] = '';
	$_SESSION['Password'] = '';
	unset($_SESSION['Username']);
	unset($_SESSION['Password']);
}
?>
<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html version="-//W3C//DTD XHTML 1.1//EN" 
lang="tr" 
dir="ltr" 
xml:lang="tr" 
xmlns="http://www.w3.org/1999/xhtml" 
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" 
xsi:schemaLocation="http://www.w3.org/1999/xhtml http://www.w3.org/MarkUp/SCHEMA/xhtml11.xsd" 
>
<head>
<title>Shopping Yönetici Paneli</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta http-equiv="Expires" content="<?php echo date('D, d M Y H:m:s \G\M\T'); ?>" />
<link rel="shortcut icon" href="favicon.ico" />
<link rel="stylesheet" href="COMPONENT.css" type="text/css" />
</head>

<body>
<table width="740" cellpadding="5" cellspacing="0" border="0" style="margin: 0px auto;" >
  <tr>
    <td><table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
          <td><a href="indexadmin.php" title="Shopping Yönetici Paneli"><img src="img/shopping.84.75.logo.01.png" style="border: 0;" alt="Shopping Yönetici Paneli" /></a></td>
          <td>
			<table width="100%" border="0">
              <tr> 
                <td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow1">
                    <tr>
                      <td align="left" valign="top"><img src="img/tl.gif" width="12" height="14" alt="corner_tl" /></td>
                      <td align="right" valign="top">
						<a href="indexadmin.php?Category=OK&amp;C=-1" title="Kategoriler" style="color:white">Kategoriler</a> 
                        |
						<a href="indexadmin.php?Product=OK&amp;C=-1" title="Ürünler" style="color:white" >Ürünler</a> 
						<?php
							echo ' | <a href="indexadmin.php';
							if(isset($_GET['C']) && $_GET['C']!='') echo '?Product=OK&amp;C='.$_GET['C'];
							echo '" title="Yönetici Oturumunu Aç"><img src="img/login.user.01.png" width="24" height="24" alt="Username" style="border: 0; vertical-align:top" /> </a>';
							echo ' | <a href="indexadmin.php?LOGOUT=OK" title="Yönetici Oturumunu Kapat"><img src="img/logout.01.black.png" style="border: 0; vertical-align:top"  width="24" height="24" alt="Logout" /></a>';
						?>
					  </td>
                      <td align="right" valign="top"><img src="img/tr.gif" width="12" height="14" alt="corner_tr" /></td>
                    </tr>
                  </table></td>
              </tr>
              <tr> 
                <td>
				  <table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow2">
					<tr> 
						<td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" />
						</td>
						<td align="right" valign="top">
							<?php
							if(isset($_SESSION['ProductCount']))
							{
								if($_SESSION['ProductCount'] > 0)
								{
									echo '<div style="text-align: left; vertical-align: top; padding-right: 0px; padding-bottom: 0px;">';
									echo '<a href="index.php?S=OK&amp;I=0" title="Siparişlerin hazır seni bekliyor.">';
									echo '<b>'.$_SESSION['ProductCount'].'</b> Adet siparişin hazır <img src="img/shopping.32.32.black.png" style="border: 0;" alt="Siparişin seni hazır bekliyor." width="32" height="32" />';
									echo '</a> ';
									echo '<img src="img/blank.gif" width="4" height="38" alt="corner_blank" />';
									echo '</div>';									
								}
								else echo '<img src="img/blank.gif" width="4" height="38" alt="corner_blank" />';
							}
							else echo '<img src="img/blank.gif" width="4" height="38" alt="corner_blank" />';
							?>
						</td>
						<td align="right" valign="bottom">
							<form style="margin: 0px; margin-top: 0px; margin-left: 0px" action="index.php" name="formsearch2" method="post">
							<div style="text-align: right; vertical-align: middle; padding-right: 0px; padding-bottom: 0px;">
							<span class="blink1">Ürün ara (en az 2 karakter ile)</span>
							<input name="search" type="text" size="10" id="search" />
							<input name="SubmitSearch" type="submit" id="SubmitSearch" value="Ara" /> 
							</div>
							</form>
							<img src="img/br.gif" width="14" height="12" alt="corner_br" />
						</td>
					</tr>
                  </table></td>
              </tr>
            </table></td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td class="cattable4"> 
      <?php 
		  if(isset($_SESSION['Username']))
		  {
		  		if($_SESSION['Username'] != '')
				{
					if(isset($_GET['Category']) && $_GET['Category'] == 'OK')
					{
						if(isset($_GET['CategoryID']))
						{
							require_once('categoryadmin.php');
						}
						else
						{
							require_once('categoryadmin.php');
						}
					}

					if(isset($_GET['Product']) && $_GET["Product"] == 'OK')
					{
						if(isset($_GET['ProductID']))
						{
							require_once('productadmin.php');
						}
						else
						{
							require_once('productadmin.php');
						}
					}

					if(isset($_GET['Product']) == '' && isset($_GET["Category"])== '' && isset($_SESSION["Username"]))
					{
						echo '<br /><img src="img/shopping.84.75.logo.01.png" alt="ALIŞVERİŞ SEPETİ üzerinden KOLAY >> Düzenle" style="border: 0;" /> Yönetim PANEL\'inize erişiminiz GÜVEN\'li bir şekilde sağlanmıştır.';
						echo '<br /> | ';
						echo '<br />|<br />| ---> <a href="indexadmin.php?Category=OK&amp;C=-1" title="Kategoriler Listesi"><img src="img/shopping.category.01.png" style="border: 0;" alt="KATAGORİLERİ >> Düzenle" /><img src="img/edit.32.32.black.png" alt="KATAGORİLERİ >> Düzenle" style="border: 0;" /><b>KATAGORİLER</b> </a> listenize PANEL\'den erişebilirsiniz.';
						echo '<br />|<br />| ---> <a href="indexadmin.php?Product=OK&amp;C=-1" title="Ürünler Listesi"><img src="img/shopping.product.01.png" style="border: 0;" alt="ÜRÜNLERİ >> Düzenle" /><img src="img/edit.32.32.black.png" alt="ÜRÜNLERİ >> Düzenle" style="border: 0;" /><b>ÜRÜNLER</b> </a> listenize PANEL\'den erişebilirsiniz.';
						echo '<br />|<br />| ---> <a href="index.php" title="ALIŞVERİŞ SEPETİNDEN ERİŞİMİNİZ AÇILMIŞTIR"><img src="img/logo.3.png" alt="ALIŞVERİŞ SEPETİ üzerinden KOLAY >> Düzenle" style="border: 0;" /><img src="img/shopping.basket.01.png" alt="ALIŞVERİŞ SEPETİ üzerinden KOLAY >> Düzenle" style="border: 0;" /><img src="img/shopping.product.01.png" alt="ALIŞVERİŞ SEPETİ üzerinden KOLAY >> Düzenle" style="border: 0;" /><img src="img/shopping.32.32.black.png" alt="ALIŞVERİŞ SEPETİ üzerinden KOLAY >> Düzenle" style="border: 0;" /><img src="img/edit.32.32.black.png" style="border: 0;" alt="SEPET Üzerinden KOLAY >> Düzenleme" /> <b>ALIŞVERİŞ SEPETİ</b> </a> üzerinden KOLAY düzenleme aktif.';
					}
					else
					{
						;
					}	
				}
		  }
		  else
		  {
				echo 
				'
					  <form name="formgiris" method="post" action="indexadmin.php">
						<table style="margin: 0px auto;" cellpadding="0" cellspacing="0" >
						  <tr> 
							<td><table width="100%"  border="0" cellpadding="0" cellspacing="0" class="innershadow3">
								<tr> 
								  <td align="left" valign="top"><img src="img/tl.gif" width="14" height="14" alt="corner_tl" /><b>Giriş</b></td>
								  <td align="left"><img src="img/blank.gif" width="1" height="14" alt="corner_tr" /></td>
								  <td align="right" valign="top"><img src="img/tr.gif" width="14" height="14" alt="corner_tr" /></td>
								</tr>
							  </table></td>
						  </tr>
						  <tr> 
							<td class="cattable2">
							  <table width="100%">
								<tr valign="middle"> 
								  <td><img src="img/login.user.01.png" width="32" height="32" alt="Username" /></td>
								  <td>Kullanıcı Adı : </td>
								  <td><input name="username" type="text" id="username" /></td>
								</tr>
								<tr valign="middle"> 
								  <td><img src="img/login.01.png" width="32" height="32" alt="Password" /></td>
								  <td>Şifre : </td>
								  <td><input name="password" type="password" id="password" /></td>
								</tr>
								<tr valign="middle"> 
								  <td colspan="3" align="right"> <input name="SubmitGiris" type="submit" id="SubmitGiris" value="Giriş" /> 
								  </td>
								</tr>
							  </table></td>
						  </tr>
						  <tr> 

							<td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow4">
								<tr> 
								  <td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" /></td>
								  <td align="right" valign="bottom"><img src="img/blank.gif" width="1" height="38" alt="corner_blank" /></td>
								  <td align="right" valign="bottom"><img src="img/br.gif" width="14" height="12" alt="corner_br" /></td>
								</tr>
							  </table></td>
						  </tr>
						</table>
					  </form>
				';
		  }
	  ?>
    </td> 
  </tr>
  <tr>
    <td align="center">
		<a href="index.php" title="Shopping Basket">
  		<?php 
			echo '<span class="blink4">'.date('Y');
		?>
		&copy;
		<?php
			echo ''.$Company.'</span>';
		?>
		</a>
		<?php echo '<span class="polimore2"> <br />Designed by Polimore</span>'; ?>
		<p><a href="https://validator.w3.org/check?uri=referer"><img src="https://www.w3.org/Icons/valid-xhtml11" alt="Valid XHTML 1.1" height="31" width="88" /></a></p>
	</td>
  </tr>
</table>
</body>
</html>
<?php
// require_once("footer.php");
?>